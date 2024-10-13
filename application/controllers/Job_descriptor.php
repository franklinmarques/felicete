<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Job_descriptor extends MY_Controller
{
    public function index()
    {
        $data['id_empresa'] = $this->session->userdata('empresa');

        $deptos = $this->db
            ->select('DISTINCT(nome) AS nome', false)
            ->where('id_empresa', $data['id_empresa'])
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result();

        $data['depto'] = ['' => 'Todos'];
        foreach ($deptos as $depto) {
            $data['depto'][$depto->nome] = $depto->nome;
        }

        $areas = $this->db
            ->select('DISTINCT(a.nome) AS nome', false)
            ->join('empresa_departamentos b', 'b.id = a.id_departamento')
            ->where('b.id_empresa', $data['id_empresa'])
            ->order_by('nome', 'asc')
            ->get('empresa_areas a')
            ->result();

        $data['area'] = ['' => 'Todas'];
        foreach ($areas as $area) {
            $data['area'][$area->nome] = $area->nome;
        }

        $setores = $this->db
            ->select('DISTINCT(a.nome) AS nome', false)
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->join('empresa_departamentos c', 'c.id = b.id_departamento')
            ->where('c.id_empresa', $data['id_empresa'])
            ->order_by('nome', 'asc')
            ->get('empresa_setores a')
            ->result();

        $data['setor'] = ['' => 'Todos'];
        foreach ($setores as $setor) {
            $data['setor'][$setor->nome] = $setor->nome;
        }

        $cargos = $this->db
            ->select('DISTINCT(nome) AS nome', false)
            ->where('id_empresa', $data['id_empresa'])
            ->order_by('nome', 'asc')
            ->get('empresa_cargos')
            ->result();

        $data['cargo'] = ['' => 'Todos'];
        foreach ($cargos as $cargo) {
            $data['cargo'][$cargo->nome] = $cargo->nome;
        }

        $funcoes = $this->db
            ->select('DISTINCT(a.nome) AS nome', false)
            ->join('empresa_cargos b', 'b.id = a.id_cargo')
            ->where('b.id_empresa', $data['id_empresa'])
            ->order_by('nome', 'asc')
            ->get('empresa_funcoes a')
            ->result();

        $data['funcao'] = ['' => 'Todas'];
        foreach ($funcoes as $funcao) {
            $data['funcao'][$funcao->nome] = $funcao->nome;
        }

        $jobDescriptors = $this->db
            ->select('id, versao')
            ->where('id_empresa', $data['id_empresa'])
            ->order_by('data', 'asc')
            ->get('job_descriptor')
            ->result();

        $data['versao'] = ['' => 'Todas'];
        foreach ($jobDescriptors as $jobDescriptor) {
            $data['versao'][$jobDescriptor->id] = $jobDescriptor->versao;
        }

        $usuarios = $this->db
            ->select('id, nome')
            ->where('id_empresa', $data['id_empresa'])
            ->where('tipo', 'funcionario')
            ->where('status', 1)
            ->order_by('nome', 'asc')
            ->get('usuarios')
            ->result();

        $data['respondentes'] = [];
        foreach ($usuarios as $usuario) {
            $data['respondentes'][$usuario->id] = $usuario->nome;
        }

        $cargosReferencia = $this->db
            ->select('id, nome')
            ->where('id_empresa', $data['id_empresa'])
            ->order_by('nome', 'asc')
            ->get('empresa_cargos')
            ->result();

        $data['cargosReferencia'] = ['' => 'selecione...'] + array_column($cargosReferencia, 'nome', 'id');

        $this->load->view('job_descriptor', $data);
    }

    //--------------------------------------------------------------------

    public function atualizar_filtro()
    {
        $data['id_empresa'] = $this->session->userdata('empresa');
        $post = $this->input->post();

        $qb = $this->db
            ->select('DISTINCT(a.nome) AS nome')
            ->join('empresa_departamentos b', 'b.id = a.id_departamento')
            ->where('b.id_empresa', $data['id_empresa']);
        if (!empty($post['depto'])) {
            $qb->where('b.nome', $post['depto']);
        }
        $areas = $qb
            ->order_by('a.nome', 'asc')
            ->get('empresa_areas a')
            ->result();

        $option['area'] = ['' => 'Todas'];
        foreach ($areas as $area) {
            $option['area'][$area->nome] = $area->nome;
        }

        $qb = $this->db
            ->select('DISTINCT(a.nome) AS nome')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->join('empresa_departamentos c', 'c.id = b.id_departamento')
            ->where('c.id_empresa', $data['id_empresa']);
        if (!empty($post['depto'])) {
            $qb->where('c.nome', $post['depto']);
        }
        if (!empty($post['area'])) {
            $qb->where('b.nome', $post['area']);
        }
        $setores = $qb
            ->order_by('a.nome', 'asc')
            ->get('empresa_setores a')
            ->result();

        $option['setor'] = ['' => 'Todos'];
        foreach ($setores as $setor) {
            $option['setor'][$setor->nome] = $setor->nome;
        }

        $qb = $this->db
            ->select('DISTINCT(a.nome) AS nome')
            ->join('empresa_cargos b', 'b.id = a.id_cargo')
            ->where('b.id_empresa', $data['id_empresa']);
        if ($post['cargo']) {
            $qb->where('b.nome', $post['cargo']);
        }
        $funcoes = $qb
            ->order_by('a.nome', 'asc')
            ->get('empresa_funcoes a')
            ->result();

        $option['funcao'] = ['' => 'Todas'];
        foreach ($funcoes as $funcao) {
            $option['funcao'][$funcao->nome] = $funcao->nome;
        }

        $qb = $this->db
            ->select('a.id, a.versao')
            ->join('empresa_cargos b', 'b.id = a.id_cargo')
            ->join('empresa_funcoes c', 'c.id = a.id_funcao')
            ->where('a.id_empresa', $data['id_empresa']);
        if ($post['cargo']) {
            $qb->where('b.nome', $post['cargo']);
        }
        if ($post['funcao']) {
            $qb->where('c.nome', $post['funcao']);
        }
        $jobDescriptors = $qb
            ->order_by('a.data', 'asc')
            ->get('job_descriptor a')
            ->result();

        $option['versao'] = ['' => 'Todas'];
        foreach ($jobDescriptors as $jobDescriptor) {
            $option['versao'][$jobDescriptor->id] = $jobDescriptor->versao;
        }

        $data['funcao'] = form_dropdown('funcao', $option['funcao'], $post['funcao'], 'onchange="atualizarFiltro()" class="form-control input-sm"');
        $data['versao'] = form_dropdown('versao', $option['versao'], $post['versao'], 'onchange="atualizarFiltro()" class="form-control input-sm"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        parse_str($this->input->post('busca'), $busca);

        $qb = $this->db
            ->select('a.nome AS cargo, b.nome AS funcao', false)
            ->select(["CONCAT(a.familia_cbo, '-', b.ocupacao_cbo) AS cbo"], false)
            ->select('c.id, , c.versao, c.data, a.id AS id_cargo, b.id AS id_funcao', false)
            ->join('empresa_funcoes b', 'b.id_cargo = a.id')
            ->join('job_descriptor c', 'c.id_cargo = a.id AND c.id_funcao = b.id', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if (!empty($busca['cargo'])) {
            $qb->where('a.nome', $busca['cargo']);
        }
        if (!empty($busca['funcao'])) {
            $qb->where('b.nome', $busca['funcao']);
        }
        if (!empty($busca['versao'])) {
            $qb->where('c.id', $busca['versao']);
        }
        $sql = $qb
            ->order_by('a.nome', 'asc')
            ->order_by('b.nome', 'asc')
            ->get_compiled_select('empresa_cargos a');

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            if ($row->id) {
                $acoes = '<button class="btn btn-sm btn-info" onclick="editVersao(\'' . $row->id . '\')" title="Editar versão de cargo/função"><i class="glyphicon glyphicon-pencil"></i></button>
                          <button class="btn btn-sm btn-danger" onclick="deleteVersao(\'' . $row->id . '\')" title="Excluir versão de cargo/função"><i class="glyphicon glyphicon-trash"></i></button>
                          <button class="btn btn-sm btn-info" onclick="editRespondentes(\'' . $row->id . '\')" title="Respondentes">Respondentes</button>
                          <a class="btn btn-sm btn-primary" href="' . site_url('job_descriptor/relatorio/' . $row->id) . '" title="Visualizar"><i class="glyphicon glyphicon-list-alt"></i> Visualizar</a>';
            } else {
                $acoes = '<button class="btn btn-sm btn-info disabled" title="Editar versão de cargo/função"><i class="glyphicon glyphicon-pencil"></i></button>
                          <button class="btn btn-sm btn-danger disabled" title="Excluir versão de cargo/função"><i class="glyphicon glyphicon-trash"></i></button>
                          <button class="btn btn-sm btn-info disabled" title="Respondentes">Respondentes</button>
                          <button class="btn btn-sm btn-primary disabled" title="Visualizar"><i class="glyphicon glyphicon-list-alt"></i> Visualizar</button>';
            }
            $data[] = [
                $row->cargo,
                $row->funcao,
                $row->cbo,
                '<button class="btn btn-sm btn-info" onclick="addVersao(\'' . $row->id_cargo . '\', \'' . $row->id_funcao . '\')" title="Adicionar versão de cargo/função"><i class="glyphicon glyphicon-plus"></i> Versão</button>',
                $row->versao,
                $acoes,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_versao_anterior()
    {
        $row = $this->db
            ->where('id', $this->input->post('id_versao_referencia'))
            ->order_by('data', 'desc')
            ->limit(1)
            ->get('job_descriptor')
            ->row();

        $data = [];
        if ($row) {
            $estruturas = [
                'sumario' => $row->sumario,
                'formacao_experiencia' => $row->formacao_experiencia,
                'condicoes_gerais_exercicio' => $row->condicoes_gerais_exercicio,
                'codigo_internacional_ciuo88' => $row->codigo_internacional_ciuo88,
                'notas' => $row->notas,
                'recursos_trabalho' => $row->recursos_trabalho,
                'atividades' => $row->atividades,
                'responsabilidades' => $row->responsabilidades,
                'conhecimentos_habilidades' => $row->conhecimentos_habilidades,
                'habilidades_basicas' => $row->habilidades_basicas,
                'habilidades_intermediarias' => $row->habilidades_intermediarias,
                'habilidades_avancadas' => $row->habilidades_avancadas,
                'ambiente_trabalho' => $row->ambiente_trabalho,
                'condicoes_trabalho' => $row->condicoes_trabalho,
                'esforcos_fisicos' => $row->esforcos_fisicos,
                'grau_autonomia' => $row->grau_autonomia,
                'grau_complexidade' => $row->grau_complexidade,
                'grau_iniciativa' => $row->grau_iniciativa,
                'competencias_tecnicas' => $row->competencias_tecnicas,
                'competencias_comportamentais' => $row->competencias_comportamentais,
                'tempo_experiencia' => $row->tempo_experiencia,
                'formacao_minima' => $row->formacao_minima,
                'formacao_plena' => $row->formacao_plena,
                'esforcos_mentais' => $row->esforcos_mentais,
                'grau_pressao' => $row->grau_pressao,
            ];
            $data = [
                'id_versao_anterior' => null,
                'estruturas' => array_keys(array_filter($estruturas)),
                'campo_livre1' => $row->campo_livre1,
                'campo_livre2' => $row->campo_livre2,
                'campo_livre3' => $row->campo_livre3,
                'campo_livre4' => $row->campo_livre4,
                'campo_livre5' => $row->campo_livre5,
            ];
            $copiarEstrutura = $this->input->post('copiar_estrutura');
            if ($copiarEstrutura) {
                $data['id_versao_anterior'] = $row->id;
            }
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function adicionar_versao()
    {
        $funcoes = $this->db
            ->select('id, nome')
            ->where('id_cargo', $this->input->post('id_cargo'))
            ->order_by('nome', 'asc')
            ->get('empresa_funcoes')
            ->result();

        $funcoes = ['' => 'selecione...'] + array_column($funcoes, 'nome', 'id');

        $versoes = $this->db
            ->select('a.id, a.versao')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('a.id_cargo', $this->input->post('id_cargo'))
            ->where('a.id_funcao', $this->input->post('id_funcao'))
            ->order_by('a.versao', 'asc')
            ->get('job_descriptor a')
            ->result();

        $versoes = ['' => 'selecione...'] + array_column($versoes, 'versao', 'id');

        $data = [
            'funcao_referencia' => form_dropdown('', $funcoes, $this->input->post('id_funcao')),
            'versao_referencia' => form_dropdown('', $versoes, ''),
        ];

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function montar_funcoes_referencia()
    {
        $funcoes = $this->db
            ->select('id, nome')
            ->where('id_cargo', $this->input->post('id_cargo'))
            ->order_by('nome', 'asc')
            ->get('empresa_funcoes')
            ->result();

        $funcoes = ['' => 'selecione...'] + array_column($funcoes, 'nome', 'id');

        $data['funcao_referencia'] = form_dropdown('', $funcoes, '');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function montar_versoes_referencia()
    {
        $versoes = $this->db
            ->select('a.id, a.versao')
            ->join('job_descriptor b', 'a.id != b.id AND a.id_empresa = b.id_empresa AND b.id_cargo = a.id_cargo AND b.id_funcao = a.id_funcao', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('a.id_cargo', $this->input->post('id_cargo'))
            ->where('a.id_funcao', $this->input->post('id_funcao'))
            ->order_by('a.versao', 'asc')
            ->get('job_descriptor a')
            ->result();

        $versoes = ['' => 'selecione...'] + array_column($versoes, 'versao', 'id');

        $data['versao_referencia'] = form_dropdown('', $versoes, '');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $id = $this->input->post('id');

        $row = $this->db
            ->get_where('job_descriptor', ['id' => $id])
            ->row();

        $estruturas = [
            'sumario' => $row->sumario,
            'formacao_experiencia' => $row->formacao_experiencia,
            'condicoes_gerais_exercicio' => $row->condicoes_gerais_exercicio,
            'codigo_internacional_ciuo88' => $row->codigo_internacional_ciuo88,
            'notas' => $row->notas,
            'recursos_trabalho' => $row->recursos_trabalho,
            'atividades' => $row->atividades,
            'responsabilidades' => $row->responsabilidades,
            'conhecimentos_habilidades' => $row->conhecimentos_habilidades,
            'habilidades_basicas' => $row->habilidades_basicas,
            'habilidades_intermediarias' => $row->habilidades_intermediarias,
            'habilidades_avancadas' => $row->habilidades_avancadas,
            'ambiente_trabalho' => $row->ambiente_trabalho,
            'condicoes_trabalho' => $row->condicoes_trabalho,
            'esforcos_fisicos' => $row->esforcos_fisicos,
            'grau_autonomia' => $row->grau_autonomia,
            'grau_complexidade' => $row->grau_complexidade,
            'grau_iniciativa' => $row->grau_iniciativa,
            'competencias_tecnicas' => $row->competencias_tecnicas,
            'competencias_comportamentais' => $row->competencias_comportamentais,
            'tempo_experiencia' => $row->tempo_experiencia,
            'formacao_minima' => $row->formacao_minima,
            'formacao_plena' => $row->formacao_plena,
            'esforcos_mentais' => $row->esforcos_mentais,
            'grau_pressao' => $row->grau_pressao,
        ];

        $versoes = $this->db
            ->select('a.id, a.versao')
            ->join('job_descriptor b', 'a.id != b.id AND a.id_empresa = b.id_empresa AND b.id_cargo = a.id_cargo AND b.id_funcao = a.id_funcao')
            ->where('b.id', $id)
            ->order_by('a.versao', 'asc')
            ->get('job_descriptor a')
            ->result();

        $versoes = ['' => 'selecione...'] + array_column($versoes, 'versao', 'id');

        $data = [
            'id' => $row->id,
            'id_empresa' => $row->id_empresa,
            'id_cargo' => $row->id_cargo,
            'id_funcao' => $row->id_funcao,
            'versao' => $row->versao,
            'versao_homologada' => $row->versao_homologada,
            'estruturas' => array_keys(array_filter($estruturas)),
            'campo_livre1' => $row->campo_livre1,
            'campo_livre2' => $row->campo_livre2,
            'campo_livre3' => $row->campo_livre3,
            'campo_livre4' => $row->campo_livre4,
            'campo_livre5' => $row->campo_livre5,
            'versao_referencia' => form_dropdown('', $versoes, ''),
        ];

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_respondentes(string $id = null)
    {
        $row = $this->db
            ->get_where('job_descriptor', ['id' => $id])
            ->row();

        $data['id_descritor'] = $row->id;

        $respondentes = $this->db
            ->get_where('job_descriptor_respondentes', ['id_descritor' => $row->id])
            ->result();

        $data['id_usuario'] = [];
        foreach ($respondentes as $respondente) {
            $data['id_usuario'][] = $respondente->id_usuario;
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();
        if (strlen($data['versao']) == 0) {
            exit(json_encode(['erro' => 'O nome da versão é obrigatório']));
        }
        if (empty($data['id_empresa'])) {
            $data['id_empresa'] = $this->session->userdata('empresa');
        }
        $estruturas = $data['estruturas'] ?? [];
        unset($data['id'], $data['estruturas']);

        foreach ($estruturas as $estrutura) {
            $data[$estrutura] = 1;
        }

        $status = $this->db->insert('job_descriptor', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->input->post();
        if (strlen($data['versao']) == 0) {
            exit(json_encode(['erro' => 'O nome da versão é obrigatório']));
        }
        if (empty($data['id_empresa'])) {
            $data['id_empresa'] = $this->session->userdata('empresa');
        }
        if (empty($data['versao_homologada'])) {
            $data['versao_homologada'] = null;
        }
        $id = $data['id'];
        $estrutura = isset($data['estruturas']) ? array_combine($data['estruturas'], $data['estruturas']) : [];
        unset($data['id'], $data['estruturas']);

        $data['sumario'] = !empty($estrutura['sumario']);
        $data['formacao_experiencia'] = !empty($estrutura['formacao_experiencia']);
        $data['condicoes_gerais_exercicio'] = !empty($estrutura['condicoes_gerais_exercicio']);
        $data['codigo_internacional_ciuo88'] = !empty($estrutura['codigo_internacional_ciuo88']);
        $data['notas'] = !empty($estrutura['notas']);
        $data['recursos_trabalho'] = !empty($estrutura['recursos_trabalho']);
        $data['atividades'] = !empty($estrutura['atividades']);
        $data['responsabilidades'] = !empty($estrutura['responsabilidades']);
        $data['conhecimentos_habilidades'] = !empty($estrutura['conhecimentos_habilidades']);
        $data['habilidades_basicas'] = !empty($estrutura['habilidades_basicas']);
        $data['habilidades_intermediarias'] = !empty($estrutura['habilidades_intermediarias']);
        $data['habilidades_avancadas'] = !empty($estrutura['habilidades_avancadas']);
        $data['ambiente_trabalho'] = !empty($estrutura['ambiente_trabalho']);
        $data['condicoes_trabalho'] = !empty($estrutura['condicoes_trabalho']);
        $data['esforcos_fisicos'] = !empty($estrutura['esforcos_fisicos']);
        $data['grau_autonomia'] = !empty($estrutura['grau_autonomia']);
        $data['grau_complexidade'] = !empty($estrutura['grau_complexidade']);
        $data['grau_iniciativa'] = !empty($estrutura['grau_iniciativa']);
        $data['competencias_tecnicas'] = !empty($estrutura['competencias_tecnicas']);
        $data['competencias_comportamentais'] = !empty($estrutura['competencias_comportamentais']);
        $data['tempo_experiencia'] = !empty($estrutura['tempo_experiencia']);
        $data['formacao_minima'] = !empty($estrutura['formacao_minima']);
        $data['formacao_plena'] = !empty($estrutura['formacao_plena']);
        $data['esforcos_mentais'] = !empty($estrutura['esforcos_mentais']);
        $data['grau_pressao'] = !empty($estrutura['grau_pressao']);

        if (strlen($data['campo_livre1']) == 0) {
            $data['campo_livre1'] = null;
        }
        if (strlen($data['campo_livre2']) == 0) {
            $data['campo_livre2'] = null;
        }
        if (strlen($data['campo_livre3']) == 0) {
            $data['campo_livre3'] = null;
        }
        if (strlen($data['campo_livre4']) == 0) {
            $data['campo_livre4'] = null;
        }
        if (strlen($data['campo_livre5']) == 0) {
            $data['campo_livre5'] = null;
        }

        $status = $this->db->update('job_descriptor', $data, ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_save_respondentes()
    {
        $idDescritor = $this->input->post('id_descritor');
        $idUsuarios = $this->input->post('id_usuario');
        if (empty($idUsuarios)) {
            $idUsuarios = [];
        }

        $this->db->trans_start();

        $this->db
            ->where('id_descritor', $idDescritor)
            ->where_not_in('id_usuario', $idUsuarios + [0])
            ->delete('job_descriptor_respondentes');

        $respondentes = $this->db
            ->select('id_usuario')
            ->where('id_descritor', $idDescritor)
            ->get('job_descriptor_respondentes')
            ->result();

        $usuariosExistentes = array_column($respondentes, 'id_usuario');

        $consolidados = $this->db
            ->select('a.id_versao_anterior, c.*', false)
            ->join('job_descriptor b', 'b.id = a.id_versao_anterior')
            ->join('job_descriptor_consolidados c', 'c.id_descritor = b.id')
            ->where('a.id', $idDescritor)
            ->get('job_descriptor a')
            ->row_array();

        if (empty($consolidados)) {
            $consolidados = [];
        }

        if (!empty($consolidados['id_versao_anterior'])) {
            $jobDescriptor = $this->db
                ->get_where('job_descriptor', ['id' => $consolidados['id_versao_anterior']])
                ->row_array();

            unset($consolidados['id_versao_anterior'], $consolidados['id_descritor']);
            $consolidados = array_intersect_key($consolidados, array_filter($jobDescriptor));
        }

        $data = [];
        foreach ($idUsuarios as $idUsuario) {
            if (!in_array($idUsuario, $usuariosExistentes)) {
                $data[] = array_merge(['id_descritor' => $idDescritor, 'id_usuario' => $idUsuario], $consolidados);
            }
        }

        if ($data) {
            $this->db->insert_batch('job_descriptor_respondentes', $data);
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);

    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $status = $this->db->delete('job_descriptor', ['id' => $this->input->post('id')]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function relatorio()
    {
        $this->ajax_relatorio();
    }

    //--------------------------------------------------------------------

    public function ajax_relatorio($pdf = false)
    {
        $id = $this->uri->rsegment(3, 0);
        if ($pdf !== true) {
            $pdf = false;
        }

        $data = ['is_pdf' => $pdf];

        $data['empresa'] = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $data['jobDescriptor'] = $this->db
            ->select('a.*, c.nome AS cargo, d.nome AS funcao', false)
            ->select(["IFNULL(CONCAT(c.familia_cbo, '-', d.ocupacao_cbo), '--') AS cbo"], false)
            ->join('empresa_cargos c', 'c.id = a.id_cargo')
            ->join('empresa_funcoes d', 'd.id = a.id_funcao')
            ->where('a.id', $id)
            ->get('job_descriptor a')
            ->row();

        $respondentes = $this->db
            ->select('a.*, b.nome')
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->where('a.id_descritor', $id)
            ->order_by('b.nome', 'asc')
            ->get('job_descriptor_respondentes a')
            ->result();

        $data['usuarios'] = ['Agrupados' => ['' => 'Consolidado (sem edição)', 'consolidado' => 'Consolidado (com edição)']];

        foreach ($respondentes as $respondente) {
            $data['usuarios']['Individuais'][$respondente->id] = $respondente->nome;
        }

        $data['estruturas'] = [
            'sumario' => 'Descrição sumária',
            'formacao_experiencia' => 'Formação e experiência',
            'condicoes_gerais_exercicio' => 'Condições gerais de exercício',
            'codigo_internacional_ciuo88' => 'Código Internacional CIUO88',
            'notas' => 'Notas',
            'recursos_trabalho' => 'Recursos de trabalho',
            'atividades' => 'Atribuições e atividades',
            'responsabilidades' => 'Responsabilidades',
            'conhecimentos_habilidades' => 'Conhecimentos e habilidades',
            'habilidades_basicas' => 'Conhecimentos e habilidades - Básicas',
            'habilidades_intermediarias' => 'Conhecimentos e habilidades - Intermediárias',
            'habilidades_avancadas' => 'Conhecimentos e habilidades - Avançadas',
            'ambiente_trabalho' => 'Especificações gerais - Ambiente de trabalho',
            'condicoes_trabalho' => 'Especificações gerais - Condições de trabalho',
            'esforcos_fisicos' => 'Especificações gerais - Esforços físicos',
            'grau_autonomia' => 'Especificações gerais - Grau de autonomia',
            'grau_complexidade' => 'Especificações gerais - Grau de complexidade',
            'grau_iniciativa' => 'Especificações gerais - Grau de iniciativa',
            'competencias_tecnicas' => 'Competências Técnicas',
            'competencias_comportamentais' => 'Competências Comportamentais',
            'tempo_experiencia' => 'Tempo de experiência no cargo/função',
            'formacao_minima' => 'Formação/escolaridade mínima',
            'formacao_plena' => 'Formação/escolaridade para exercício pleno',
            'esforcos_mentais' => 'Esforços mentais',
            'grau_pressao' => 'Grau de pressão/estresse',
            'campo_livre1' => $data['jobDescriptor']->campo_livre1,
            'campo_livre2' => $data['jobDescriptor']->campo_livre2,
            'campo_livre3' => $data['jobDescriptor']->campo_livre3,
            'campo_livre4' => $data['jobDescriptor']->campo_livre4,
            'campo_livre5' => $data['jobDescriptor']->campo_livre5,
        ];

        $estruturas = array_intersect_key(array_filter((array)$data['jobDescriptor'], function ($v, $k) {
            $matches = preg_match('/campo_livre/', $k);
            return ($matches and strlen($v) > 0 or !$matches and $v === '1');
        }, ARRAY_FILTER_USE_BOTH), $data['estruturas']);

        $data['estruturas'] = array_intersect_key($data['estruturas'], $estruturas);
        $data['consolidado'] = [];

        $consolidados = $this->db
            ->get_where('job_descriptor_consolidados', ['id_descritor' => $id])
            ->row_array();

        $data['id_consolidado'] = $consolidados['id_descritor'] ?? null;

        foreach (array_keys($estruturas) as $estrutura) {
            $data['consolidado'][$estrutura] = $consolidados[$estrutura] ?? null;
            foreach ($respondentes as $respondente) {
                $data['respondentes'][$estrutura][$respondente->id] = $respondente->$estrutura;
            }
        }

        if ($pdf) {
            return $this->load->view('job_descriptor_pdf', $data, true);
        }

        $this->load->view('job_descriptor_relatorio', $data);
    }
}
