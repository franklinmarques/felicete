<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Colaboradores extends MY_Controller
{
    public function index()
    {
        if ($this->session->userdata('tipo') == 'funcionario') {

            $filtro = $this->db
                ->select('depto, area, setor')
                ->where('id', $this->session->userdata('id'))
                ->get('usuarios')
                ->row();

            if (in_array($this->session->userdata('nivel'), [9, 10])) {
                $data = $this->get_filtros_usuarios($filtro->depto);
                $data['depto'] = [$filtro->depto => $filtro->depto];
            } else {
                $data = $this->get_filtros_usuarios($filtro->depto, $filtro->area, $filtro->setor);
                $data['depto'] = [$filtro->depto => $filtro->depto];
                $data['area'] = [$filtro->area => $filtro->area];
                $data['setor'] = [$filtro->setor => $filtro->setor];
            }
        } else {
            $filtro = $this->db
                ->select('depto')
                ->like('depto', 'cuidadores')
                ->like('area', 'supervisão')
                ->or_like('area', 'cuidadores')
                ->limit(1)
                ->get('usuarios')
                ->row();

            $data = $this->get_filtros_usuarios($filtro->depto);
        }

        $qb = $this->db;
        if ($this->session->userdata('tipo') == 'funcionario') {
            if (in_array($this->session->userdata('nivel'), [9, 10])) {
                $qb->select("depto, '' AS area, '' AS setor", false);
            } else {
                $qb->select('depto, area, setor');
            }
            $qb->where('id', $this->session->userdata('id'));
        } else {
            $qb->select("depto, area, '' AS setor", false)
                ->like('depto', 'cuidadores')
                ->like('area', 'supervisão')
                ->or_like('area', 'cuidadores');
        }
        $status = $qb
            ->limit(1)
            ->get('usuarios')
            ->row();

        $data['depto_atual'] = $status->depto;
        $data['area_atual'] = $status->area;
        $data['setor_atual'] = $status->setor;

        $contratos = $this->db
            ->select('DISTINCT(contrato) AS nome', false)
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('CHAR_LENGTH(contrato) >', 0)
            ->get('usuarios')
            ->result();

        $data['contrato'] = ['' => 'selecione...'];
        foreach ($contratos as $contrato) {
            $data['contrato'][$contrato->nome] = $contrato->nome;
        }

        $this->load->view('cd/colaboradores', $data);
    }

    //--------------------------------------------------------------------

    public function atualizar_filtro()
    {
        $depto = $this->input->post('depto');
        $area = $this->input->post('area');
        $setor = $this->input->post('setor');
        $cargo = $this->input->post('cargo');
        $funcao = $this->input->post('funcao');

        $filtro = $this->get_filtros_usuarios($depto, $area, $setor, $cargo, $funcao);
        if ($this->session->userdata('tipo') == 'funcionario') {
            if (!in_array($this->session->userdata('nivel'), [9, 10])) {
                unset($filtro['area'][''], $filtro['setor']['']);
            }
            unset($filtro['depto']['']);
        }

        $data['area'] = form_dropdown('area', $filtro['area'], $area, 'class="form-control input-sm"');
        $data['setor'] = form_dropdown('setor', $filtro['setor'], $setor, 'class="form-control input-sm"');
        $data['cargo'] = form_dropdown('cargo', $filtro['cargo'], $cargo, 'class="form-control input-sm"');
        $data['funcao'] = form_dropdown('funcao', $filtro['funcao'], $funcao, 'class="form-control input-sm"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function novo()
    {
        $empresa = $this->session->userdata('empresa');
        $post = $this->input->post();
        $mes = empty($post['mes']) ? date('m') : $post['mes'];
        $ano = empty($post['ano']) ? date('Y') : $post['ano'];

        $numRows = $this->db
            ->where('id_empresa', $empresa)
            ->where('data', date('Y-m-t', mktime(0, 0, 0, $mes, 1, $ano)))
            ->where('depto', $post['depto'])
            ->where('area', $post['area'])
            ->where('setor', $post['setor'])
            ->get('alocacao')
            ->num_rows();

        if ($numRows) {
            exit;
        }

        $data = [
            'id_empresa' => $empresa,
            'data' => date('Y-m-t', mktime(0, 0, 0, $mes, 1, $ano)),
            'depto' => $post['depto'],
            'area' => $post['area'],
            'setor' => $post['setor'],
        ];

        $this->db->trans_start();

        $this->db->insert('alocacao', $data);
        $idAlocacao = $this->db->insert_id();

        $data2 = $this->db
            ->select("'$idAlocacao' AS id_alocacao, a.id AS id_usuario", false)
            ->select("'I' AS tipo_horario, 'P' AS nivel", false)
            ->where('a.depto', $post['depto'])
            ->where('a.area', $post['area'])
            ->where('a.setor', $post['setor'])
            ->get('usuarios a, (SELECT @rownum:=0) b')
            ->result_array();

        $this->db->insert_batch('alocacao_usuarios', $data2);

        $this->db->trans_complete();
        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function get_colaboradores()
    {
        parse_str($this->input->post('busca'), $busca);

        $qb = $this->db
            ->select('id, nome')
            ->select("CONCAT_WS('/', depto, area, setor) AS estrutura", false)
            ->select("CONCAT(cargo, '/', funcao) AS cargo_funcao", false)
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where_in('tipo', ['funcionario', 'selecionador']);
        if (!empty($busca['busca'])) {
            $qb->group_start()
                ->like('nome', $busca['busca'])
                ->or_like('email', $busca['busca'])
                ->group_end();
        }
        if (!empty($busca['pdi'])) {
            $qb->where("id IN (SELECT id_usuario FROM pdi WHERE status = '{$busca['pdi']}')", null, false);
        }
        if (!empty($busca['status'])) {
            $qb->where('status', $busca['status']);
        }
        if (!empty($busca['depto'])) {
            $qb->where('depto', $busca['depto']);
        }
        if (!empty($busca['area'])) {
            $qb->where('area', $busca['area']);
        }
        if (!empty($busca['setor'])) {
            $qb->where('setor', $busca['setor']);
        }
        if (!empty($busca['cargo'])) {
            $qb->where('cargo', $busca['cargo']);
        }
        if (!empty($busca['funcao'])) {
            $qb->where('funcao', $busca['funcao']);
        }
        if (!empty($busca['contrato'])) {
            $qb->where('contrato', $busca['contrato']);
        }
        $sql = $qb->get_compiled_select('usuarios');

        $config = [
            'select' => ['nome', 'estrutura', 'cargo_funcao', 'id'],
            'search' => ['nome', 'email'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                implode('/', array_filter(explode('/', $row->estrutura))),
                implode('/', array_filter(explode('/', $row->cargo_funcao))),
                '<a class="btn btn-primary btn-xs" href="' . site_url('cd/colaboradores/editar_perfil/' . $row->id) . '"><i class="fa fa-edit"></i> Edição rápida</a>
                 <a class="btn btn-success btn-xs" href="' . site_url('ead/cursos_funcionario/index/' . $row->id) . '"><i class="fa fa-graduation-cap"></i> Treinamentos</a>
                 <a class="btn btn-magenta btn-xs" href="' . site_url('pdi/gerenciar/' . $row->id) . '" style="background-color: #A0511D; color: #FFF;"><i class="fa fa-briefcase"></i> PDIs</a>',
            ];
        }
        $output->data = $data;

        $filtro = $this->get_filtros_usuarios($busca['depto'], $busca['area'], $busca['setor'], $busca['cargo'], $busca['funcao']);
        if ($this->session->userdata('tipo') == 'funcionario') {
            if (!in_array($this->session->userdata('nivel'), [9, 10])) {
                unset($filtro['area'][''], $filtro['setor']['']);
            }
            unset($filtro['depto']['']);
        }

        $output->areas = form_dropdown('', $filtro['area'], $busca['area']);
        $output->setores = form_dropdown('', $filtro['setor'], $busca['setor']);
        $output->cargos = form_dropdown('', $filtro['cargo'], $busca['cargo']);
        $output->funcoes = form_dropdown('', $filtro['funcao'], $busca['funcao']);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list3()
    {
        parse_str($this->input->post('busca'), $busca);

        $sql = "SELECT c.nome,
                       CONCAT_WS('/', c.depto, c.area, c.setor) AS estrutura,
                       CONCAT_WS('/', c.cargo, c.funcao) AS cargo_funcao,
                       c.id
                FROM alocacao_usuarios a
                INNER JOIN alocacao b ON 
                           b.id = a.id_alocacao 
                INNER JOIN usuarios c ON 
                           c.id = a.id_usuario 
                WHERE b.id_empresa = {$this->session->userdata('empresa')} GROUP BY c.id";

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->estrutura,
                $row->cargo_funcao,
                '<a class="btn btn-sm btn-primary" href="' . site_url('apontamento_colaboradores/editar_perfil/' . $row->id) . '" title="Edição rápida"><i class="glyphicon glyphicon-pencil"></i> </a>
                 <a class="btn btn-sm btn-success" href="' . site_url('ead/cursos_funcionario/index/' . $row->id) . '" target="_blank" title="Treinamentos"><i class="glyphicon glyphicon-plus"></i> Treinamentos</a>
                 <a class="btn btn-sm btn-warning" href="' . site_url('pdi/gerenciar/' . $row->id) . '" target="_blank" title="PDIs"><i class="glyphicon glyphicon-plus"></i> PDIs</a>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        parse_str($this->input->post('busca'), $busca);

        $sql = "SELECT c.nome,
                       c.depto,
                       c.area,
                       c.setor,
                       c.cargo, 
                       c.funcao,
                       a.id, 
                       c.id AS id_usuario
                FROM alocacao_usuarios a
                INNER JOIN alocacao b ON 
                           b.id = a.id_alocacao 
                INNER JOIN usuarios c ON 
                           c.id = a.id_usuario 
                WHERE b.id_empresa = {$this->session->userdata('empresa')} AND 
                      DATE_FORMAT(b.data, '%Y-%m') = '{$busca['ano']}-{$busca['mes']}'";
        if ($busca['depto']) {
            $sql .= " AND c.depto = '{$busca['depto']}'";
        }
        if ($busca['area']) {
            $sql .= " AND c.area = '{$busca['area']}'";
        }
        if ($busca['setor']) {
            $sql .= " AND c.setor = '{$busca['setor']}'";
        }
        if ($busca['cargo']) {
            $sql .= " AND c.cargo = '{$busca['cargo']}'";
        }
        if ($busca['funcao']) {
            $sql .= " AND c.funcao = '{$busca['funcao']}'";
        }
        $sql .= ' GROUP BY a.id';

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->depto,
                $row->area,
                $row->setor,
                $row->setor,
                $row->funcao,
                '<a class="btn btn-xs btn-success" href="' . site_url('ead/cursos_funcionario/index/' . $row->id_usuario) . '" target="_blank" title="Treinamentos"><i class="glyphicon glyphicon-plus"></i> Treinamentos</a>
                 <a class="btn btn-xs btn-warning" href="' . site_url('pdi/gerenciar/' . $row->id_usuario) . '" target="_blank" title="PDIs"><i class="glyphicon glyphicon-plus"></i> PDIs</a>
                 <button type="button" class="btn btn-xs btn-danger" onclick="deleteColaborador(\'' . $row->id . '\')" title="Excluir alocação de colaborador"><i class="glyphicon glyphicon-trash"></i> </button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_colaboradores()
    {
        parse_str($this->input->post('busca'), $busca);

        $qb = $this->db
            ->select('a.id, b.nome')
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->join('alocacao c', 'c.id = a.id_alocacao')
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->where("DATE_FORMAT(c.data, '%Y-%m') =", "{$busca['ano']}-{$busca['mes']}");
        if ($this->session->userdata('tipo') == 'funcionario') {
            $qb->where('c.depto', $busca['depto']);
        }
        $rows = $qb
            ->order_by('b.nome', 'asc')
            ->get('alocacao_usuarios a')
            ->result();

        $options = ['' => 'selecione...'];
        foreach ($rows as $row) {
            $options[$row->id] = $row->nome;
        }

        $data['id_bck'] = form_dropdown('id_bck', $options, '', 'class="form-control"');
        $data['id_usuario_sub1'] = form_dropdown('id_usuario_sub1', $options, '', 'class="form-control"');
        $data['id_usuario_sub2'] = form_dropdown('id_usuario_sub2', $options, '', 'class="form-control"');
        $data['id_alocado_bck'] = form_dropdown('id_alocado_bck', $options, '', 'class="form-control"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_setores()
    {
        $area = $this->input->post('area');
        $setor = $this->input->post('setor');

        $rows = $this->db
            ->select('DISTINCT(setor) AS nome', false)
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('area', $area)
            ->where('CHAR_LENGTH(setor) >', 0)
            ->get('usuarios')
            ->result();

        $options = ['' => 'selecione...'];
        foreach ($rows as $row) {
            $options[$row->nome] = $row->nome;
        }

        echo form_dropdown('setor', $options, $setor, 'id="setor" class="combobox form-control"');
    }

    //--------------------------------------------------------------------

    public function editar_perfil()
    {
        $funcionario = $this->db
            ->where('id', $this->uri->rsegment(3, 0))
            ->get('usuarios')
            ->row();

        if (empty($funcionario)) {
            redirect(site_url('cd/colaboradores'));
        }

        if (!$funcionario->hash_acesso) {
            $funcionario->hash_acesso = 'null';
        }

        $dataFormatada = date('d/m/Y', strtotime(str_replace('-', '/', $funcionario->data_admissao)));
        $funcionario->data_admissao = $dataFormatada;
        $data['row'] = $funcionario;
        $data['status'] = [
            '1' => 'Ativo',
            '2' => 'Inativo',
            '3' => 'Em experiência',
            '4' => 'Em desligamento',
            '5' => 'Desligado',
            '6' => 'Afastado (maternidade)',
            '7' => 'Afastado (aposentadoria/invalidez)',
            '8' => 'Afastado (doença)',
            '9' => 'Afastado (acidente)',
        ];

        $areas = $this->db
            ->select('DISTINCT(area) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('depto', $funcionario->depto)
            ->where('CHAR_LENGTH(area) >', 0)
            ->get('usuarios')
            ->result();

        $data['area'] = ['' => 'digite ou selecione...'];
        foreach ($areas as $area) {
            $data['area'][$area->nome] = $area->nome;
        }

        $setores = $this->db
            ->select('DISTINCT(setor) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('depto', $funcionario->depto)
            ->where('area', $funcionario->area)
            ->where('CHAR_LENGTH(setor) >', 0)
            ->get('usuarios')
            ->result();

        $data['setor'] = ['' => 'digite ou selecione...'];
        foreach ($setores as $setor) {
            $data['setor'][$setor->nome] = $setor->nome;
        }

        $contratos = $this->db
            ->select('DISTINCT(contrato) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('CHAR_LENGTH(contrato) >', 0)
            ->get('usuarios')
            ->result();

        $data['contrato'] = ['' => 'digite ou selecione...'];
        foreach ($contratos as $contrato) {
            $data['contrato'][$contrato->nome] = $contrato->nome;
        }

        $this->load->view('cd/coladorador', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $post = $this->input->post();
        $mesAno = strtotime($post['ano'] . '-' . $post['mes']);
        $post['data'] = date('Y-m-d', $mesAno);
        unset($post['id'], $post['mes'], $post['ano']);

        $row = $this->db
            ->select('depto, area, setor, cargo, funcao, contrato')
            ->where('id', $post['id_usuario'])
            ->get('usuarios')
            ->row_array();

        $data = array_merge($post, $row);
        $sql = "SELECT s.* 
                FROM (SELECT a.* 
                      FROM alocacao_postos a 
                      WHERE a.id_usuario = '{$data['id_usuario']}' 
                      ORDER BY a.data DESC 
                      LIMIT 1) s 
                WHERE s.depto = '{$data['depto']}' AND 
                      s.area = '{$data['area']}' AND 
                      s.setor = '{$data['setor']}' AND 
                      s.cargo = '{$data['cargo']}' AND 
                      s.funcao = '{$data['funcao']}' AND 
                      s.contrato = '{$data['contrato']}' AND 
                      s.total_dias_mensais = '{$data['total_dias_mensais']}' AND 
                      s.total_horas_diarias = '{$data['total_horas_diarias']}' AND 
                      s.valor_posto = '{$data['valor_posto']}' AND 
                      s.valor_dia = '{$data['valor_dia']}' AND 
                      s.valor_hora = '{$data['valor_hora']}'";
        $count = $this->db->query($sql)->num_rows();

        $row2 = $this->db
            ->select('id')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where("DATE_FORMAT(data, '%Y-%m') =", date('Y-m', $mesAno))
            ->get('alocacao')
            ->row();

        $data2 = [
            'id_alocacao' => $row2->id,
            'id_usuario' => $post['id_usuario'],
            'tipo_horario' => 'I',
            'nivel' => 'P',
        ];

        $this->db->trans_start();
        if ($count == 0) {
            $this->db->query($this->db->insert_string('alocacao_postos', $data));
        }
        $this->db->query($this->db->insert_string('alocacao_usuarios', $data2));
        $this->db->trans_complete();

        $status = $this->db->trans_status();
        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function save_perfil()
    {
        header('Content-type: text/json');
        $this->load->helper(['date']);

        $funcionario = $this->db
            ->where('id', $this->uri->rsegment(3, 0))
            ->where_in('tipo', ['funcionario', 'selecionador'])
            ->get('usuarios')
            ->row();

        if ($funcionario->id_empresa != $this->session->userdata('empresa')) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!']));
        }

        $data['area'] = $this->input->post('area');
        $data['setor'] = $this->input->post('setor');
        $data['contrato'] = $this->input->post('contrato');
        $data['dataeditado'] = mdate('%Y-%m-%d %H:%i:%s');
        $data['status'] = $this->input->post('status');
        $data['nome_cartao'] = $this->input->post('nome_cartao');
        $data['valor_vt'] = $this->input->post('valor_vt');

        if (!$this->db->where('id', $funcionario->id)->update('usuarios', $data)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao editar funcionário, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Funcionário editado com sucesso', 'redireciona' => 1, 'pagina' => site_url('cd/colaboradores')]);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $data = $this->db
            ->select('id, nome, area, setor, contrato, status')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('id', $this->input->post('id'))
            ->get('usuarios')
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $status = $this->db->delete('alocacao_usuarios', ['id' => $this->input->post('id')]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function pdf()
    {
        $data['empresa'] = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $get = $this->input->get();

        $qb = $this->db
            ->select("a.contrato, a.nome, DATE_FORMAT(a.data_admissao, '%d/%m/%Y') AS data_admissao", false)
            ->select("CONCAT_WS('/', a.depto, a.area, a.setor) AS estrutura", false)
            ->select("CONCAT_WS('/', a.cargo, a.funcao) AS cargo_funcao", false)
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if (isset($get['busca'])) {
            $qb->like('a.nome', $get['busca'])
                ->or_like('a.email', $get['busca']);
        }
        if (isset($get['pdi'])) {
            $qb->where_in('a.id', "(SELECT d.id_usuario FROM pdi d WHERE d.status = {$get['pdi']})");
        }
        if (isset($get['status'])) {
            $qb->where('a.status', $get['status']);
        }
        if (isset($get['depto'])) {
            $qb->where('a.depto', $get['depto']);
        }
        if (isset($get['area'])) {
            $qb->where('a.area', $get['area']);
        }
        if (isset($get['setor'])) {
            $qb->where('a.setor', $get['setor']);
        }
        if (isset($get['cargo'])) {
            $qb->where('a.cargo', $get['cargo']);
        }
        if (isset($get['funcao'])) {
            $qb->where('a.funcao', $get['funcao']);
        }
        if (isset($get['contrato'])) {
            $qb->where('a.contrato', $get['contrato']);
        }
        $data['colaboradores'] = $qb
            ->get('usuarios a')
            ->result();

        $this->load->library('m_pdf');

        $stylesheet = '#table thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5;} ';
        $stylesheet .= '#table tbody td { font-size: 12px; padding: 4px; vertical-align: top; } ';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->load->view('funcionarios_pdf', $data, true));

        $this->m_pdf->pdf->Output('Colaboradores.pdf', 'D');
    }
}
