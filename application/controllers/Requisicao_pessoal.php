<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Requisicao_pessoal extends MY_Controller
{
    public function index()
    {
        $this->initialize();
    }

    //--------------------------------------------------------------------

    public function admfin()
    {
        $this->initialize('ADM-FIN');
    }

    //--------------------------------------------------------------------

    public function cd()
    {
        $this->initialize('CD');
    }

    //--------------------------------------------------------------------

    public function cdh()
    {
        $this->initialize('CDH');
    }

    //--------------------------------------------------------------------

    public function ei()
    {
        $this->initialize('EI');
    }

    //--------------------------------------------------------------------

    public function gexec()
    {
        $this->initialize('GExec');
    }

    //--------------------------------------------------------------------

    public function icom()
    {
        $this->initialize('ICOM');
    }

    //--------------------------------------------------------------------

    public function papd()
    {
        $this->initialize('PAPD');
    }

    //--------------------------------------------------------------------

    public function st()
    {
        $this->initialize('ST');
    }

    //--------------------------------------------------------------------

    private function initialize(?string $modulo = null): void
    {
        $id = $this->session->userdata('id');
        $empresa = $this->session->userdata('empresa');
        $tipo = $this->session->userdata('tipo');
        $nivelAcesso = $this->session->userdata('nivel');

        $usuario = $this->db
            ->select('depto, id_depto, area, setor')
            ->where('id', $id)
            ->get('usuarios')
            ->row();

        $this->load->model('requisicao_pessoal_model', 'RequisicaoPessoalModel');

        $data = [
            'tipo' => $tipo,
            'nivel' => $nivelAcesso,
            'depto' => '',
            'id_depto' => '',
            'usuario' => (array)$usuario,
            'deptos' => [],
            'areas' => [],
            'setores' => [],
            'cargos' => ['' => 'selecione...'],
            'funcoes' => ['' => 'selecione...'],
            'modulo' => '',
            'regimes_contratacao' => $this->RequisicaoPessoalModel::REGIMES_CONTRATACAO,
        ];

        if ($tipo != 'empresa') {
            $data['depto'] = $usuario->depto;
            $data['id_depto'] = $usuario->id_depto;
        }

        $data['deptos'] = ['' => 'Todos'];
        if ($tipo != 'funcionario') {
            $data['areas'] = ['' => 'Todas'];
            $data['setores'] = ['' => 'Todos'];
        }

        switch ($modulo) {
            case 'CDH':
            case 'GExec':
            case 'ICOM':
            case 'ADM-FIN':
                $data['modulo'] = '';
                break;
            case 'CD':
                $data['modulo'] = 'Cuidadores';
                break;
            case 'EI':
                $data['modulo'] = 'Educação Inclusiva';
                break;
            case 'PAPD':
                $data['modulo'] = 'Pacientes';
                break;
            case 'ST':
                $data['modulo'] = 'Serviços Terceirizados';
        }

        $qb = $this->db
            ->select('id, nome')
            ->where('id_empresa', $empresa);
        if ($tipo == 'funcionario' and !in_array($nivelAcesso, [7, 8, 18])) {
            $qb->where('nome', $usuario->depto);
        }
        $deptos = $qb
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result();

        foreach ($deptos as $depto) {
            $data['deptos'][$depto->id] = $depto->nome;
        }

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_departamentos b', 'b.id = a.id_departamento')
            ->where('b.id_empresa', $empresa);
        if ($tipo == 'funcionario' and !in_array($nivelAcesso, [7, 8, 18])) {
            $qb->where('b.nome', $usuario->depto)
                ->where('a.nome', $usuario->area);
        }
        $areas = $this->db
            ->order_by('a.nome', 'asc')
            ->get('empresa_areas a')
            ->result();

        foreach ($areas as $area) {
            $data['areas'][$area->id] = $area->nome;
        }

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->join('empresa_departamentos c', 'c.id = b.id_departamento')
            ->where('c.id_empresa', $empresa);
        if ($tipo == 'funcionario' and !in_array($nivelAcesso, [7, 8, 18])) {
            $qb->where('c.nome', $usuario->depto)
                ->where('b.nome', $usuario->area)
                ->where('a.nome', $usuario->setor);
        }
        $setores = $this->db
            ->order_by('a.nome', 'asc')
            ->get('empresa_setores a')
            ->result();

        foreach ($setores as $setor) {
            $data['setores'][$setor->id] = $setor->nome;
        }

        $qb = $this->db
            ->select('id, nome')
            ->where('id_empresa', $empresa)
            ->where_in('tipo', ['funcionario', 'selecionador']);
        if ($tipo == 'funcionario' and !in_array($nivelAcesso, [7, 8, 18])) {
            $qb->where('id', $id);
        } else {
            $data['requisitantes'] = ['' => 'selecione...'];
        }
        $requisitantes = $qb
            ->order_by('nome', 'asc')
            ->get('usuarios')
            ->result();

        foreach ($requisitantes as $requisitante) {
            $data['requisitantes'][$requisitante->id] = $requisitante->nome;
        }

        $cargos = $this->db
            ->select('id, nome')
            ->where('id_empresa', $empresa)
            ->order_by('nome', 'asc')
            ->get('empresa_cargos')
            ->result();

        foreach ($cargos as $cargo) {
            $data['cargos'][$cargo->id] = $cargo->nome;
        }

        $funcoes = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_cargos b', 'b.id = a.id_cargo')
            ->where('b.id_empresa', $empresa)
            ->order_by('a.nome', 'asc')
            ->get('empresa_funcoes a')
            ->result();

        foreach ($funcoes as $funcao) {
            $data['funcoes'][$funcao->id] = $funcao->nome;
        }

        $municipios = $this->db
            ->select('DISTINCT(municipio) AS municipio', false)
            ->where('id_empresa', $empresa)
            ->where('CHAR_LENGTH(municipio) > 0', null, false)
            ->order_by('municipio', 'asc')
            ->get('requisicoes_pessoal')
            ->result();

        $data['municipios'] = ['' => 'Todos'] + array_column($municipios, 'municipio', 'municipio');

        $sqlAprovadores = $this->db
            ->select('a.id_usuario AS id, b.nome')
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->order_by('b.nome', 'asc')
            ->get('requisicoes_pessoal_aprovadores a')
            ->result();

        $aprovadores = ['' => 'selecione...'] + array_column($sqlAprovadores, 'nome', 'id');
        $data['aprovado_por'] = form_dropdown('aprovado_por', $aprovadores, '');

        $data['idUsuario'] = $tipo == 'funcionario' ? $id : '';
        $data['aprovadores'] = true;

        $this->load->view('requisicao_pessoal', $data);
    }

    //--------------------------------------------------------------------

    public function atualizar_estrutura(?bool $retorno = false)
    {
        $id = $this->session->userdata('id');
        $empresa = $this->session->userdata('empresa');
        $tipo = $this->session->userdata('tipo');
        $idDepto = $this->input->post('id_depto');
        $idArea = $this->input->post('id_area');
        $idSetor = $this->input->post('id_setor');
        $requisitanteInterno = $this->input->post('requisitante_interno');
        $requisitanteExterno = $this->input->post('requisitante_externo');

        $isPost = is_array($this->input->post());
        if (($tipo == 'funcionario' and !in_array($this->session->userdata('nivel'), [7, 8, 18])) and $isPost == false) {
            $usuario = $this->db
                ->select('b.id AS id_depto, c.id AS id_area, d.id AS id_setor, a.id AS id_requisitante')
                ->join('empresa_departamentos b', 'b.nome = a.depto')
                ->join('empresa_areas c', 'c.nome = a.area')
                ->join('empresa_setores d', 'd.nome = a.setor')
                ->where('a.id', $this->session->userdata('id'))
                ->get('usuarios a')
                ->row();

            $idDepto = $usuario->id_depto;
            $idArea = $usuario->id_area;
            $idSetor = $usuario->id_setor;
            $requisitanteInterno = $usuario->id_requisitante;
            $requisitanteExterno = $usuario->id_requisitante;
        }

        $filtro = [
            'deptos' => ['' => 'Todos'],
            'areas' => ['' => 'Todas'],
            'setores' => ['' => 'Todos'],
            'requisitantes' => ['' => 'selecione...'],
        ];

        $deptos = $this->db
            ->select('id, nome')
            ->where('id_empresa', $empresa)
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result();

        foreach ($deptos as $depto) {
            $filtro['deptos'][$depto->id] = $depto->nome;
        }

        $areas = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_departamentos b', 'b.id = a.id_departamento')
            ->where('b.id_empresa', $empresa)
            ->where('b.id', $idDepto)
            ->order_by('a.nome', 'asc')
            ->get('empresa_areas a')
            ->result();

        foreach ($areas as $area) {
            $filtro['areas'][$area->id] = $area->nome;
        }

        $setores = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->join('empresa_departamentos c', 'c.id = b.id_departamento')
            ->where('c.id_empresa', $empresa)
            ->where('b.id', $idArea)
            ->where('c.id', $idDepto)
            ->order_by('a.nome', 'asc')
            ->get('empresa_setores a')
            ->result();

        foreach ($setores as $setor) {
            $filtro['setores'][$setor->id] = $setor->nome;
        }

        $niveisAcessoRequisitante = [
            NIVEL_ACESSO_SELECIONADOR,
            NIVEL_ACESSO_PRESIDENTE,
            NIVEL_ACESSO_GERENTE,
            NIVEL_ACESSO_COORDENADOR,
            NIVEL_ACESSO_SUPERVISOR,
            NIVEL_ACESSO_DIRETOR,
            NIVEL_ACESSO_SUPERVISOR_REQUISITANTE,
        ];

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_departamentos b', 'b.nome = a.depto', 'left')
            ->join('empresa_areas c', 'c.nome = a.area', 'left')
            ->join('empresa_setores d', 'd.nome = a.setor', 'left')
            ->where('a.id_empresa', $empresa)
            ->where('a.status', 1)
            ->where_in('a.tipo', ['funcionario', 'selecionador'])
            ->where_in('a.nivel_acesso', $niveisAcessoRequisitante);
        if ($tipo == 'funcionari') {
            $qb->where('a.id', $id);
        } else {
            if ($idDepto) {
                $qb->where('b.id', $idDepto);
            }
            $filtro['requisitantes'] = ['' => 'selecione...'];
        }
        $requisitantes = $qb
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        foreach ($requisitantes as $requisitante) {
            $filtro['requisitantes'][$requisitante->id] = $requisitante->nome;
        }

        $data['depto'] = form_dropdown('id_depto', $filtro['deptos'], $idDepto, 'id="depto" class="form-control estrutura"');
        $data['area'] = form_dropdown('id_area', $filtro['areas'], $idArea, 'id="area" class="form-control estrutura"');
        $data['setor'] = form_dropdown('id_setor', $filtro['setores'], $idSetor, 'id="setor" class="form-control estrutura"');
        $data['requisitante_interno'] = form_dropdown('requisitante_interno', $filtro['requisitantes'], $requisitanteInterno, 'class="form-control"');
        $data['requisitante_externo'] = form_dropdown('requisitante_externo', $filtro['requisitantes'], $requisitanteExterno, 'class="form-control"');

        if ($retorno) {
            return $data;
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function atualizar_funcao(?bool $retorno = false)
    {
        $empresa = $this->session->userdata('empresa');
        $idCargo = $this->input->post('id_cargo');
        $idFuncao = $this->input->post('id_funcao');

        $funcoes = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_cargos b', 'b.id = a.id_cargo')
            ->where('b.id_empresa', $empresa)
            ->where('b.id', $idCargo)
            ->order_by('a.nome', 'asc')
            ->get('empresa_funcoes a')
            ->result();

        $options = ['' => 'selecione...'];
        foreach ($funcoes as $funcao) {
            $options[$funcao->id] = $funcao->nome;
        }

        $data['funcao'] = form_dropdown('id_funcao', $options, $idFuncao, 'class="form-control"');

        if ($retorno) {
            return $data;
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function atualizar_municipio()
    {
        $municipio = $this->input->post('municipio');

        $municipios = $this->db
            ->select('DISTINCT(municipio) AS municipio', false)
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('CHAR_LENGTH(municipio) > 0', null, false)
            ->order_by('municipio', 'asc')
            ->get('requisicoes_pessoal')
            ->result();

        $municipios = ['' => 'Todos'] + array_column($municipios, 'municipio', 'municipio');

        $data['municipios'] = form_dropdown('', $municipios, $municipio);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $post = $this->input->post();
        $nivelUsuario = $this->session->userdata('nivel');
        $representante = $this->session->userdata('id');

        $usuario = $this->db
            ->select('nome, id_depto, depto')
            ->where('id', $representante)
            ->get('usuarios')
            ->row_array();

        $qb = $this->db
            ->select('a.id, a.numero, a.data_abertura, a.data_fechamento, a.data_cancelamento')
            ->select('a.justificativa_contratacao, a.status, a.estagio, a.selecionador')
            ->select(["CONCAT_WS('/', b.nome, c.nome) AS cargo_funcao"], false)
            ->select(["CONCAT_WS('/', d.nome, e.nome) AS depto_area"], false)
            ->select('a.numero_vagas, a.previsao_inicio, a.tipo_vaga')
            ->select('a.numero_vagas AS numero_vagas_fechadas, NULL AS numero_vagas_abertas', false)
            ->select(["DATE_FORMAT(a.data_abertura, '%d/%m/%Y') AS data_abertura_de"], false)
            ->select(["DATE_FORMAT(a.data_fechamento, '%d/%m/%Y') AS data_fechamento_de"], false)
            ->select(["DATE_FORMAT(a.data_cancelamento, '%d/%m/%Y') AS data_cancelamento_de"], false)
            ->select(["DATE_FORMAT(a.previsao_inicio, '%d/%m/%Y') AS previsao_inicio_de"], false)
            ->select(["CONCAT_WS(' - ', CONCAT_WS('/', d.nome, e.nome), f.nome) AS estrutura"], false)
            ->select(["IF(a.tipo_vaga = 'I', g.nome, a.requisitante_externo) AS requisitante"], false)
            ->select('a.requisitante_interno, a.aprovado_por, a.data_aprovacao, a.requisicao_confidencial, a.data_processo_seletivo')
            ->join('empresa_cargos b', 'b.id = a.id_cargo', 'left')
            ->join('empresa_funcoes c', 'c.id = a.id_funcao', 'left')
            ->join('empresa_departamentos d', 'd.id = a.id_depto', 'left')
            ->join('empresa_areas e', 'e.id = a.id_area', 'left')
            ->join('empresa_setores f', 'f.id = a.id_setor', 'left')
            ->join('usuarios g', 'g.id = a.requisitante_interno', 'left')
            ->join('empresa_departamentos h', 'h.id = g.id_depto OR h.nome = g.depto', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if ($this->session->userdata('tipo') == 'funcionario') {
            if (in_array($nivelUsuario, [NIVEL_ACESSO_COORDENADOR, NIVEL_ACESSO_SUPERVISOR])) {
                $qb->where('a.id_depto', $usuario['id_depto']);
            } else {
                $qb->group_start()
                    ->where('g.id', $representante)
                    ->or_where('a.aprovado_por', $representante)
                    ->group_end();
            }
        }
        if (!empty($post['status'])) {
            $qb->where_in('a.status', explode(',', $post['status']) + ['']);
        }
        if (!empty($post['estagio'])) {
            $qb->where('a.estagio', $post['estagio']);
        }
        if (!empty($post['municipio'])) {
            $qb->where('a.municipio', $post['municipio']);
        }
        if (!empty($post['depto'])) {
            $qb->where('a.id_depto', $post['depto']);
        }
        if (!empty($post['cargo'])) {
            $qb->where('a.id_cargo', $post['cargo']);
        }
        if (!empty($post['data_inicio'])) {
            $dataInicio = date('Y-m-d', strtotime(str_replace('/', '-', $post['data_inicio'])));
            $qb->where('a.data_abertura >=', $dataInicio);
        }
        if (!empty($post['data_termino'])) {
            $dataTermino = date('Y-m-d', strtotime(str_replace('/', '-', $post['data_termino'])));
            $qb->where('a.data_abertura <=', $dataTermino);
        }
        $sql = $qb->get_compiled_select('requisicoes_pessoal a');

        $config = ['search' =>
            [
                'numero',
                'id',
                'data_abertura',
                'data_fechamento',
                'data_cancelamento',
                'status',
                'estagio',
                'selecionador',
                'numero_vagas',
                'cargo_funcao',
                'depto_area',
                'previsao_inicio',
            ]
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->query($sql);

        $this->load->model('requisicao_pessoal_model', 'RequisicaoPessoalModel');

        $data = [];

        foreach ($output->data as $row) {
            $funcaoPublicarVaga = $row->requisicao_confidencial === '1' ? 'publicarVagaConfidencial' : 'publicarVaga';

            if (in_array($this->session->userdata('tipo'), ['empresa', 'selecionador', 'selecionador requisitante']) or
                in_array($this->session->userdata('nivel'), [1, 3, 6, 7, 8, 9, 10, 18]) or
                $this->session->userdata('depto') == 'Gestão de Pessoas') {
                if ($row->status === 'D') {
                    if ($this->session->userdata('tipo') == 'empresa') {
                        $acoes = '<button type="button" class="btn btn-sm btn-info" onclick="editRequisicao(\'' . $row->id . '\')" title="Editar"><i class="glyphicon glyphicon-pencil"></i></button>
                                  <button type="button" class="btn btn-sm btn-danger" disabled="" title="Excluir"><i class="glyphicon glyphicon-trash"></i> </button>
                                  <button type="button" class="btn btn-sm btn-info" disabled="" title="Editar status">Status </button>
                                  <button type="button" class="btn btn-sm btn-success" disabled="" title="Publicar vaga">Publicar</button>
                                  <a class="btn btn-sm btn-primary" disabled="" title="Processo Seletivo">Processo</a>
                                  <button type="button" class="btn btn-sm btn-info" disabled="" title="Mostrar aprovados">Aprovados</button>
                                  <a class="btn btn-sm btn-primary" disabled="" title="Imprimir requisição de pessoal"><i class="glyphicon glyphicon-print"></i></a>';
                    } else {
                        $acoes = '<button type="button" class="btn btn-sm btn-info" disabled="" title="Editar"><i class="glyphicon glyphicon-pencil"></i></button>
                                  <button type="button" class="btn btn-sm btn-danger" disabled="" title="Excluir"><i class="glyphicon glyphicon-trash"></i> </button>
                                  <button type="button" class="btn btn-sm btn-info" disabled="" title="Editar status">Status </button>
                                  <button type="button" class="btn btn-sm btn-success" disabled="" title="Publicar vaga">Publicar</button>
                                  <a class="btn btn-sm btn-primary" disabled="" title="Processo Seletivo">Processo</a>
                                  <button type="button" class="btn btn-sm btn-info" disabled="" title="Mostrar aprovados">Aprovados</button>
                                  <a class="btn btn-sm btn-primary" disabled="" title="Imprimir requisição de pessoal"><i class="glyphicon glyphicon-print"></i></a>';
                    }
                } elseif ($this->session->userdata('tipo') == 'empresa') {
                    $acoes = '<button type="button" class="btn btn-sm btn-info" onclick="editRequisicao(\'' . $row->id . '\')" title="Editar"><i class="glyphicon glyphicon-pencil"></i></button>
                              <button type="button" class="btn btn-sm btn-danger" onclick="deleteRequisicao(\'' . $row->id . '\')" title="Excluir"><i class="glyphicon glyphicon-trash"></i> </button>
                              <button type="button" class="btn btn-sm btn-info" onclick="editStatus(\'' . $row->id . '\')" title="Editar status">Status </button>
                              <button type="button" class="btn btn-sm btn-success" onclick="' . $funcaoPublicarVaga . '(\'' . $row->id . '\')" title="Publicar vaga">Publicar</button>
                              <a class="btn btn-sm btn-primary" href="' . site_url('/recrutamento_presencial_cargos/gerenciar/' . $row->id) . '" title="Processo Seletivo">Processo</a>
                              <button type="button" class="btn btn-sm btn-info" onclick="mostrarAprovados(\'' . $row->id . '\')" title="Mostrar aprovados">Aprovados</button>
                              <a class="btn btn-sm btn-primary" href="' . site_url('requisicao_pessoal/relatorio/' . $row->id) . '" title="Imprimir requisição de pessoal"><i class="glyphicon glyphicon-print"></i></a>';
                } elseif (in_array($this->session->userdata('nivel'), [6])) {
                    $acoes = '<button type="button" class="btn btn-sm btn-info" onclick="editRequisicao(\'' . $row->id . '\')" title="Editar"><i class="glyphicon glyphicon-pencil"></i></button>
                              <button type="button" class="btn btn-sm btn-danger disabled" title="Excluir"><i class="glyphicon glyphicon-trash"></i> </button>
                              <button type="button" class="btn btn-sm btn-info" onclick="editStatus(\'' . $row->id . '\')" title="Editar status">Status </button>
                              <button type="button" class="btn btn-sm btn-success" onclick="' . $funcaoPublicarVaga . '(\'' . $row->id . '\')" title="Publicar vaga">Publicar</button>
                              <a class="btn btn-sm btn-primary" href="' . site_url('/recrutamento_presencial_cargos/gerenciar/' . $row->id) . '" title="Processo Seletivo">Processo</a>
                              <button type="button" class="btn btn-sm btn-info" onclick="mostrarAprovados(\'' . $row->id . '\')" title="Mostrar aprovados">Aprovados</button>
                              <a class="btn btn-sm btn-primary" href="' . site_url('requisicao_pessoal/relatorio/' . $row->id) . '" title="Imprimir requisição de pessoal"><i class="glyphicon glyphicon-print"></i></a>';
                } elseif (strlen($row->data_processo_seletivo) > 0) {
                    $acoes = '<button type="button" class="btn btn-sm btn-info" onclick="editRequisicao(\'' . $row->id . '\')" title="Editar"><i class="glyphicon glyphicon-pencil"></i></button>
                              <button type="button" class="btn btn-sm btn-danger" onclick="deleteRequisicao(\'' . $row->id . '\')" title="Excluir"><i class="glyphicon glyphicon-trash"></i> </button>
                              <button type="button" class="btn btn-sm btn-info" disabled onclick="editStatus(\'' . $row->id . '\')" title="Editar status">Status </button>
                              <button type="button" class="btn btn-sm btn-success" disabled onclick="' . $funcaoPublicarVaga . '(\'' . $row->id . '\')" title="Publicar vaga">Publicar</button>
                              <a class="btn btn-sm btn-primary" disabled href="' . site_url('/recrutamento_presencial_cargos/gerenciar/' . $row->id) . '" title="Processo Seletivo">Processo</a>
                              <button type="button" class="btn btn-sm btn-info" onclick="mostrarAprovados(\'' . $row->id . '\')" title="Mostrar aprovados">Aprovados</button>
                              <a class="btn btn-sm btn-primary" href="' . site_url('requisicao_pessoal/relatorio/' . $row->id) . '" title="Imprimir requisição de pessoal"><i class="glyphicon glyphicon-print"></i></a>';
                } else {
                    $acoes = '<button type="button" class="btn btn-sm btn-info" onclick="editRequisicao(\'' . $row->id . '\')" title="Editar"><i class="glyphicon glyphicon-pencil"></i></button>
                              <button type="button" class="btn btn-sm btn-danger" onclick="deleteRequisicao(\'' . $row->id . '\')" title="Excluir"><i class="glyphicon glyphicon-trash"></i> </button>
                              <button type="button" class="btn btn-sm btn-info" disabled onclick="editStatus(\'' . $row->id . '\')" title="Editar status">Status </button>
                              <button type="button" class="btn btn-sm btn-success" disabled onclick="' . $funcaoPublicarVaga . '(\'' . $row->id . '\')" title="Publicar vaga">Publicar</button>
                              <a class="btn btn-sm btn-primary" disabled href="' . site_url('/recrutamento_presencial_cargos/gerenciar/' . $row->id) . '" title="Processo Seletivo">Processo</a>
                              <button type="button" class="btn btn-sm btn-info" onclick="mostrarAprovados(\'' . $row->id . '\')" title="Mostrar aprovados">Aprovados</button>
                              <a class="btn btn-sm btn-primary" href="' . site_url('requisicao_pessoal/relatorio/' . $row->id) . '" title="Imprimir requisição de pessoal"><i class="glyphicon glyphicon-print"></i></a>';
                }
            } else {
                $acoes = '<button type="button" class="btn btn-sm btn-info disabled" title="Editar"><i class="glyphicon glyphicon-pencil"></i></button>
                          <button type="button" class="btn btn-sm btn-danger disabled" title="Excluir"><i class="glyphicon glyphicon-trash"></i> </button>
                          <button type="button" class="btn btn-sm btn-info disabled" title="Editar status">Status </button>
                          <button type="button" class="btn btn-sm btn-success disabled" title="Publicar vaga">Publicar</button>
                          <button type="button" class="btn btn-sm btn-primary disabled" title="Processo Seletivo">Processo</button>
                          <button type="button" class="btn btn-sm btn-info" onclick="mostrarAprovados(\'' . $row->id . '\')" title="Mostrar aprovados">Aprovados</button>
                          <a class="btn btn-sm btn-primary" href="' . site_url('requisicao_pessoal/relatorio/' . $row->id) . '" title="Imprimir requisição de pessoal"><i class="glyphicon glyphicon-print"></i></a>';
            }

            $justificativaContratacao = $this->RequisicaoPessoalModel::JUSTIFICATIVAS_CONTRATACAO;
            $status = $this->RequisicaoPessoalModel::STATUS;
            $estagio = $this->RequisicaoPessoalModel::ESTAGIOS;

            $data[] = [
                $row->id,
                $row->data_abertura_de,
                $row->data_fechamento_de,
                $row->data_cancelamento_de,
                $justificativaContratacao[$row->justificativa_contratacao] ?? null,
                $status[$row->status] ?? null,
                $estagio[$row->estagio] ?? null,
                $row->selecionador,
                $row->numero_vagas,
                $row->cargo_funcao,
                $row->depto_area . ' - ' . $row->requisitante,
                $row->numero_vagas,
                $row->previsao_inicio_de,
                $row->cargo_funcao,
                $row->numero_vagas_fechadas,
                $row->numero_vagas_abertas,
                $acoes,
                $row->justificativa_contratacao,
                $row->data_aprovacao,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_aprovados()
    {
        $rows = $this->db
            ->select('c.nome')
            ->select("DATE_FORMAT(a.data_abertura, '%d/%m/%Y') AS data_abertura", false)
            ->select("DATE_FORMAT(a.data_fechamento, '%d/%m/%Y') AS data_fechamento", false)
            ->select("DATE_FORMAT(a.data_aprovacao, '%d/%m/%Y') AS data_aprovacao", false)
            ->select("DATE_FORMAT(b.data_selecao, '%d/%m/%Y') AS data_selecao", false)
            ->select("DATE_FORMAT(b.data_requisitante, '%d/%m/%Y') AS data_requisitante", false)
            ->select("DATE_FORMAT(b.data_admissao, '%d/%m/%Y') AS data_admissao", false)
            ->select('DATEDIFF(a.data_aprovacao, a.data_abertura) AS total_data_aprovacao', false)
            ->select('DATEDIFF(b.data_selecao, a.data_abertura) AS total_data_selecao', false)
            ->select('DATEDIFF(b.data_requisitante, a.data_abertura) AS total_data_requisitante', false)
            ->select('DATEDIFF(a.data_fechamento, a.data_abertura) AS total_data_fechamento', false)
            ->select('DATEDIFF(b.data_admissao, a.data_abertura) AS total_data_admissao', false)
            ->join('requisicoes_pessoal_candidatos b', 'b.id_requisicao = a.id', 'left')
            ->join('recrutamento_usuarios c', 'c.id = b.id_usuario', 'left')
            ->join('deficiencias d', 'd.id = c.deficiencia', 'left')
            ->where('a.id', $this->input->post('id'))
            ->where('b.aprovado', 1)
            ->get('requisicoes_pessoal a')
            ->result();

        $data = [];
        $totalDias = [];

        foreach ($rows as $row) {
            $data[] = [
                $row->nome,
                $row->data_abertura,
                $row->data_aprovacao,
                $row->data_selecao,
                $row->data_requisitante,
                $row->data_fechamento,
                $row->data_admissao,
            ];

            if (empty($totalDias)) {
                $totalDias = [
                    $row->total_data_aprovacao,
                    $row->total_data_selecao,
                    $row->total_data_requisitante,
                    $row->total_data_fechamento,
                    $row->total_data_admissao,
                ];
            }
        }

        $output = [
            'draw' => $this->input->post('draw'),
            'recordsTotal' => 1,
            'recordsFiltered' => 1,
            'data' => $data,
            'total_dias' => $totalDias,
        ];

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_next_id()
    {
        $empresa = $this->session->userdata('empresa');

        $data = $this->db
            ->select('IFNULL(MAX(id) + 1, 1) AS id', false)
            ->select("DATE_FORMAT(NOW(), '%d/%m/%Y') AS data_abertura", false)
            ->get_where('requisicoes_pessoal')
            ->row();

        $sqlAprovadores = $this->db
            ->select('a.id_usuario AS id, b.nome')
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->where('b.id_empresa', $empresa)
            ->order_by('b.nome', 'asc')
            ->get('requisicoes_pessoal_aprovadores a')
            ->result();

        $aprovadores = ['' => 'selecione...'] + array_column($sqlAprovadores, 'nome', 'id');
        $data->aprovado_por = form_dropdown('aprovado_por', $aprovadores, '');

        $data->departamento_informacoes = 'Nome do colaborador (1)
Nome do pai (1)
Nome da mãe (1)
Data de nascimento (1)
RG (1)
Data de emissão RG (1)
Órgão expedidor RG (1)
CPF (1)
PIS (1)
--------------------------
Nome do colaborador (2)
Nome do pai (2)
Nome da mãe (2)
Data de nascimento (2)
RG (2)
Data de emissão RG (2)
Órgão expedidor RG (2)
CPF (2)
PIS (2)';

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $this->load->model('requisicao_pessoal_model', 'RequisicaoPessoalModel');

        $data = $this->RequisicaoPessoalModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->RequisicaoPessoalModel->errors()]));
        }

        $data->data_abertura = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_abertura)));
        if ($data->data_fechamento) {
            $data->data_fechamento = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_fechamento)));
        }
        if ($data->data_solicitacao_exame) {
            $data->data_solicitacao_exame = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_solicitacao_exame)));
        }
        if ($data->data_suspensao) {
            $data->data_suspensao = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_suspensao)));
        }
        if ($data->data_cancelamento) {
            $data->data_cancelamento = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_cancelamento)));
        }
        if ($data->data_processo_seletivo) {
            $data->data_processo_seletivo = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_processo_seletivo)));
        }
        if ($data->previsao_inicio) {
            $data->previsao_inicio = date('d/m/Y', strtotime(str_replace('-', '/', $data->previsao_inicio)));
        }
        if ($data->data_aprovacao) {
            $data->data_aprovacao = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_aprovacao)));
        }
        if ($data->data_nascimento) {
            $data->data_nascimento = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_nascimento)));
        }
        if ($data->rg_data_emissao) {
            $data->rg_data_emissao = date('d/m/Y', strtotime(str_replace('-', '/', $data->rg_data_emissao)));
        }
        if (strlen($data->remuneracao_mensal) > 0) {
            $data->remuneracao_mensal = number_format($data->remuneracao_mensal, 2, ',', '.');
        }
        if (strlen($data->valor_vale_transporte) > 0) {
            $data->valor_vale_transporte = number_format($data->valor_vale_transporte, 2, ',', '.');
        }
        if (strlen($data->valor_vale_alimentacao) > 0) {
            $data->valor_vale_alimentacao = number_format($data->valor_vale_alimentacao, 2, ',', '.');
        }
        if (strlen($data->valor_vale_refeicao) > 0) {
            $data->valor_vale_refeicao = number_format($data->valor_vale_refeicao, 2, ',', '.');
        }
        if (strlen($data->valor_assistencia_medica) > 0) {
            $data->valor_assistencia_medica = number_format($data->valor_assistencia_medica, 2, ',', '.');
        }
        if (strlen($data->valor_plano_odontologico) > 0) {
            $data->valor_plano_odontologico = number_format($data->valor_plano_odontologico, 2, ',', '.');
        }
        if (strlen($data->valor_cesta_basica) > 0) {
            $data->valor_cesta_basica = number_format($data->valor_cesta_basica, 2, ',', '.');
        }
        if (strlen($data->valor_participacao_resultados) > 0) {
            $data->valor_participacao_resultados = number_format($data->valor_participacao_resultados, 2, ',', '.');
        }

        $_POST['id_depto'] = $data->id_depto;
        $_POST['id_area'] = $data->id_area;
        $_POST['id_setor'] = $data->id_setor;
        $_POST['id_cargo'] = $data->id_cargo;
        $_POST['id_funcao'] = $data->id_funcao;
        $_POST['tipo_vaga'] = $data->tipo_vaga;
        $_POST['requisitante_interno'] = $data->requisitante_interno;
        $_POST['requisitante_externo'] = $data->requisitante_externo;

        $estrutura = $this->atualizar_estrutura(true);
        $funcao = $this->atualizar_funcao(true);

        $sqlAprovadores = $this->db
            ->select('a.id_usuario AS id, b.nome')
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->order_by('b.nome', 'asc')
            ->get('requisicoes_pessoal_aprovadores a')
            ->result();

        $aprovadores = ['' => 'selecione...'] + array_column($sqlAprovadores, 'nome', 'id');
        $aprovadoPor = ['aprovado_por' => form_dropdown('aprovado_por', $aprovadores, $data->aprovado_por)];

        $input = array_merge($estrutura, $funcao, $aprovadoPor);

        $indicados = $this->db
            ->select('a.id AS id_indicado, a.nome AS nome_indicado')
            ->select('a.nome_mae AS nome_mae_indicado, a.nome_pai AS nome_pai_indicado')
            ->select(["DATE_FORMAT(a.data_nascimento, '%d/%m/%Y') AS data_nascimento_indicado"], false)
            ->select('rg AS rg_indicado, rg_orgao_emissor AS rg_orgao_emissor_indicado')
            ->select(["DATE_FORMAT(a.rg_data_emissao, '%d/%m/%Y') AS rg_data_emissao_indicado"], false)
            ->select('cpf AS cpf_indicado, pis AS pis_indicado')
            ->join('requisicoes_pessoal_candidatos b', 'b.id_usuario = a.id')
            ->where('b.aprovado_indicacao', 1)
            ->get('recrutamento_usuarios a')
            ->result_array();

        echo json_encode(['input' => $input, 'data' => $data, 'indicados' => $indicados]);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_status()
    {
        $data = $this->db
            ->select('id, observacoes_gerais')
            ->where('id', $this->input->post('id'))
            ->get('requisicoes_pessoal')
            ->row();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Requisição de Pessoal não encontrada ou excluída recentemente.']));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();
        $data1 = array_filter($data);
        unset($data1['numero'], $data1['regime_contratacao'], $data1['departamento_informacoes'], $data1['id'], $data1['tipo_vaga'], $data1['data_abertura'], $data1['status'], $data1['estagio']);

        if (empty($data1)) {
            exit(json_encode(['erro' => 'Alguns campos não estão preenchidos. Favor revisar o preenchimento.']));
        }

        unset($data1);

        $data['id_empresa'] = $this->session->userdata('empresa');
        if (strlen($data['data_abertura']) == 0) {
            exit(json_encode(['erro' => 'A data de abertura é obrigatória.']));
        }
        if (!empty($data['possui_indicacao'])) {
            if (strlen($data['colaboradores_indicados']) == 0) {
                exit(json_encode(['erro' => 'O campo Colaboradores Indicados é obrigatório.']));
            }
            if (strlen($data['indicador_responsavel']) == 0) {
                exit(json_encode(['erro' => 'O campo Responsável pela indicação é obrigatório.']));
            }
        } else {
            $data['possui_indicacao'] = null;
            $data['colaboradores_indicados'] = null;
            $data['indicador_responsavel'] = null;
        }

        if (empty($data['requisitante_interno'])) {
            if ($data['tipo_vaga'] == 'I') {
                exit(json_encode(['erro' => 'O requisitante interno é obrigatório.']));
            }
            $data['requisitante_interno'] = null;
        }
        if (strlen($data['requisitante_externo']) == 0) {
            if ($data['tipo_vaga'] == 'E') {
                exit(json_encode(['erro' => 'O requisitante externo é obrigatório.']));
            }
            $data['requisitante_externo'] = null;
        }
        if (empty($data['municipio'])) {
            $data['municipio'] = null;
        }
        if (empty($data['id_cargo'])) {
            $data['id_cargo'] = null;
        }
        if (strlen($data['cargo_externo']) == 0) {
            $data['cargo_externo'] = null;
        }
        if (empty($data['id_funcao'])) {
            $data['id_funcao'] = null;
        }
        if (strlen($data['funcao_externa']) == 0) {
            $data['funcao_externa'] = null;
        }
        if (isset($data['vagas_deficiente'])) {
            $data['vagas_deficiente'] = 1;
        } else {
            $data['vagas_deficiente'] = null;
        }
        if (isset($data['colaborador_substituto'])) {
            if (strlen($data['colaborador_substituto']) == 0) {
                $data['colaborador_substituto'] = null;
            }
        } else {
            $data['colaborador_substituto'] = null;
        }
        if (!empty($data['aprovado_por']) == false) {
            $data['aprovado_por'] = null;
        }
        if (isset($data['selecionador']) and strlen($data['selecionador']) == 0) {
            $data['selecionador'] = null;
        }

        $data['data_abertura'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_abertura'])));
        if ($data['previsao_inicio']) {
            $data['previsao_inicio'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['previsao_inicio'])));
        } else {
            $data['previsao_inicio'] = null;
        }
        if (!empty($data['data_solicitacao_exame'])) {
            $data['data_solicitacao_exame'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_solicitacao_exame'])));
        } else {
            $data['data_solicitacao_exame'] = null;
        }
        if (!empty($data['data_fechamento'])) {
            $data['data_fechamento'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_fechamento'])));
        } else {
            $data['data_fechamento'] = null;
        }
        if (!empty($data['data_suspensao'])) {
            $data['data_suspensao'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_suspensao'])));
        } else {
            $data['data_suspensao'] = null;
        }
        if (!empty($data['data_cancelamento'])) {
            $data['data_cancelamento'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_cancelamento'])));
        } else {
            $data['data_cancelamento'] = null;
        }
        if (!empty($data['data_processo_seletivo'])) {
            $data['data_processo_seletivo'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_processo_seletivo'])));
        } else {
            $data['data_processo_seletivo'] = null;
        }
        if (!empty($data['data_aprovacao'])) {
            $data['data_aprovacao'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_aprovacao'])));
        } else {
            $data['data_aprovacao'] = null;
        }
        if ($data['remuneracao_mensal']) {
            $data['remuneracao_mensal'] = str_replace(['.', ','], ['', '.'], $data['remuneracao_mensal']);
        } else {
            $data['remuneracao_mensal'] = null;
        }
        if (isset($data['valor_vale_transporte']) and strlen($data['valor_vale_transporte']) > 0) {
            $data['valor_vale_transporte'] = str_replace(['.', ','], ['', '.'], $data['valor_vale_transporte']);
        } else {
            $data['valor_vale_transporte'] = null;
        }
        if (isset($data['valor_vale_alimentacao']) and strlen($data['valor_vale_alimentacao']) > 0) {
            $data['valor_vale_alimentacao'] = str_replace(['.', ','], ['', '.'], $data['valor_vale_alimentacao']);
        } else {
            $data['valor_vale_alimentacao'] = null;
        }
        if (isset($data['valor_vale_refeicao']) and strlen($data['valor_vale_refeicao']) > 0) {
            $data['valor_vale_refeicao'] = str_replace(['.', ','], ['', '.'], $data['valor_vale_refeicao']);
        } else {
            $data['valor_vale_refeicao'] = null;
        }
        if (isset($data['valor_cesta_basica']) and strlen($data['valor_cesta_basica']) > 0) {
            $data['valor_cesta_basica'] = str_replace(['.', ','], ['', '.'], $data['valor_cesta_basica']);
        } else {
            $data['valor_cesta_basica'] = null;
        }
        if (isset($data['valor_assistencia_medica']) and strlen($data['valor_assistencia_medica']) > 0) {
            $data['valor_assistencia_medica'] = str_replace(['.', ','], ['', '.'], $data['valor_assistencia_medica']);
        } else {
            $data['valor_assistencia_medica'] = null;
        }
        if (isset($data['valor_plano_odontologico']) and strlen($data['valor_plano_odontologico']) > 0) {
            $data['valor_plano_odontologico'] = str_replace(['.', ','], ['', '.'], $data['valor_plano_odontologico']);
        } else {
            $data['valor_plano_odontologico'] = null;
        }
        if (isset($data['valor_participacao_resultados']) and strlen($data['valor_participacao_resultados']) > 0) {
            $data['valor_participacao_resultados'] = str_replace(['.', ','], ['', '.'], $data['valor_participacao_resultados']);
        } else {
            $data['valor_participacao_resultados'] = null;
        }

        if ($data['id_depto'] == '5' and $data['possui_indicacao']) { # Cuidadores
            if (!empty($data['data_nascimento'])) {
                $data['data_nascimento'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_nascimento'])));
            } else {
                exit(json_encode(['erro' => 'A data de nascimento é obrigatória.']));
            }
            if (!empty($data['rg_data_emissao'])) {
                $data['rg_data_emissao'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['rg_data_emissao'])));
            } else {
                exit(json_encode(['erro' => 'A data de emissão do RG é obrigatória.']));
            }
            if (!empty($data['nome_mae']) == false) {
                exit(json_encode(['erro' => 'O nome da mãe é obrigatório.']));
            }
            if (!empty($data['nome_pai']) == false) {
                exit(json_encode(['erro' => 'O nome do pai é obrigatório.']));
            }
            if (!empty($data['rg']) == false) {
                exit(json_encode(['erro' => 'O RG é obrigatório.']));
            }
            if (!empty($data['rg_orgao_emissor']) == false) {
                exit(json_encode(['erro' => 'O órgão emissor do RG é obrigatório.']));
            }
            if (!empty($data['cpf']) == false) {
                exit(json_encode(['erro' => 'O CPF é obrigatório.']));
            }
            if (!empty($data['pis']) == false) {
                exit(json_encode(['erro' => 'O PIS é obrigatório.']));
            }
            if (strlen($data['departamento_informacoes']) == 0) {
                $data['departamento_informacoes'] = null;
            }
        } else {
            $data['data_nascimento'] = null;
            $data['nome_mae'] = null;
            $data['nome_pai'] = null;
            $data['rg'] = null;
            $data['rg_data_emissao'] = null;
            $data['rg_orgao_emissor'] = null;
            $data['cpf'] = null;
            $data['pis'] = null;
            $data['departamento_informacoes'] = null;
        }

        $this->db->trans_start();

        if ($this->db->get_where('requisicoes_pessoal', ['id' => $data['id']])->num_rows()) {
            unset($data['id']);
        }

        $status = $this->db->insert('requisicoes_pessoal', $data);
        $id = $this->db->insert_id();

        $data2 = $data;
        $data2['id'] = $id;

        $this->salvarIndicados($data2);

        if ($status and $data['aprovado_por']) {
            $row = [
                'id_requisicao' => $data['id'] ?? $id,
                'id_usuario' => $data['aprovado_por'],
                'data_aprovacao' => $data['data_aprovacao'],
            ];

            $this->notificarAprovador($row);
        }

        if ($id) {
            $this->notificarApoio($id);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => 'Não foi possível salvar a Requisição de Pessoal.']));
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->input->post();
        $data1 = array_filter($data);
        unset($data1['numero'], $data1['regime_contratacao'], $data1['departamento_informacoes'], $data1['id'], $data1['tipo_vaga'], $data1['data_abertura'], $data1['status'], $data1['estagio']);

        if (empty($data1)) {
            exit(json_encode(['erro' => 'Alguns campos não estão preenchidos. Favor revisar o preenchimento.']));
        }

        unset($data1);

        $id = $data['id'];
        unset($data['id']);
        if (strlen($data['data_abertura']) == 0) {
            exit(json_encode(['erro' => 'A data de abertura é obrigatória.']));
        }
        if (!empty($data['possui_indicacao'])) {
            if (strlen($data['colaboradores_indicados']) == 0) {
                exit(json_encode(['erro' => 'O campo Colaboradores Indicados é obrigatório.']));
            }
            if (strlen($data['indicador_responsavel']) == 0) {
                exit(json_encode(['erro' => 'O campo Responsável pela indicação é obrigatório.']));
            }
        } else {
            $data['possui_indicacao'] = null;
            $data['colaboradores_indicados'] = null;
            $data['indicador_responsavel'] = null;
        }

        if (empty($data['requisitante_interno'])) {
            if ($data['tipo_vaga'] == 'I') {
                exit(json_encode(['erro' => 'O requisitante interno é obrigatório.']));
            }
            $data['requisitante_interno'] = null;
        }
        if (strlen($data['requisitante_externo']) == 0) {
            if ($data['tipo_vaga'] == 'E') {
                exit(json_encode(['erro' => 'O requisitante externo é obrigatório.']));
            }
            $data['requisitante_externo'] = null;
        }
        if (empty($data['municipio'])) {
            $data['municipio'] = null;
        }
        if (empty($data['id_cargo'])) {
            $data['id_cargo'] = null;
        }
        if (strlen($data['cargo_externo']) == 0) {
            $data['cargo_externo'] = null;
        }
        if (empty($data['id_funcao'])) {
            $data['id_funcao'] = null;
        }
        if (strlen($data['funcao_externa']) == 0) {
            $data['funcao_externa'] = null;
        }
        if (strlen($data['cargo_funcao_alternativo']) == 0) {
            $data['cargo_funcao_alternativo'] = null;
        }
        if (isset($data['vagas_deficiente'])) {
            $data['vagas_deficiente'] = 1;
        } else {
            $data['vagas_deficiente'] = null;
        }
        if (isset($data['colaborador_substituto'])) {
            if (strlen($data['colaborador_substituto']) == 0) {
                $data['colaborador_substituto'] = null;
            }
        } else {
            $data['colaborador_substituto'] = null;
        }
        if (!empty($data['aprovado_por']) == false) {
            $data['aprovado_por'] = null;
        }
        if (isset($data['selecionador']) and strlen($data['selecionador']) == 0) {
            $data['selecionador'] = null;
        }

        $data['data_abertura'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_abertura'])));
        if ($data['previsao_inicio']) {
            $data['previsao_inicio'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['previsao_inicio'])));
        } else {
            $data['previsao_inicio'] = null;
        }
        if (!empty($data['data_solicitacao_exame'])) {
            $data['data_solicitacao_exame'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_solicitacao_exame'])));
        } else {
            $data['data_solicitacao_exame'] = null;
        }
        if (!empty($data['data_fechamento'])) {
            $data['data_fechamento'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_fechamento'])));
        } else {
            $data['data_fechamento'] = null;
        }
        if (!empty($data['data_suspensao'])) {
            $data['data_suspensao'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_suspensao'])));
        } else {
            $data['data_suspensao'] = null;
        }
        if (!empty($data['data_cancelamento'])) {
            $data['data_cancelamento'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_cancelamento'])));
        } else {
            $data['data_cancelamento'] = null;
        }
        if (!empty($data['data_processo_seletivo'])) {
            $data['data_processo_seletivo'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_processo_seletivo'])));
        } else {
            $data['data_processo_seletivo'] = null;
        }
        if (!empty($data['data_aprovacao'])) {
            $data['data_aprovacao'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_aprovacao'])));
        } else {
            $data['data_aprovacao'] = null;
        }
        if ($data['remuneracao_mensal']) {
            $data['remuneracao_mensal'] = str_replace(['.', ','], ['', '.'], $data['remuneracao_mensal']);
        } else {
            $data['remuneracao_mensal'] = null;
        }
        if (isset($data['valor_vale_transporte']) and strlen($data['valor_vale_transporte']) > 0) {
            $data['valor_vale_transporte'] = str_replace(['.', ','], ['', '.'], $data['valor_vale_transporte']);
        } else {
            $data['valor_vale_transporte'] = null;
        }
        if (isset($data['valor_vale_alimentacao']) and strlen($data['valor_vale_alimentacao']) > 0) {
            $data['valor_vale_alimentacao'] = str_replace(['.', ','], ['', '.'], $data['valor_vale_alimentacao']);
        } else {
            $data['valor_vale_alimentacao'] = null;
        }
        if (isset($data['valor_vale_refeicao']) and strlen($data['valor_vale_refeicao']) > 0) {
            $data['valor_vale_refeicao'] = str_replace(['.', ','], ['', '.'], $data['valor_vale_refeicao']);
        } else {
            $data['valor_vale_refeicao'] = null;
        }
        if (isset($data['valor_cesta_basica']) and strlen($data['valor_cesta_basica']) > 0) {
            $data['valor_cesta_basica'] = str_replace(['.', ','], ['', '.'], $data['valor_cesta_basica']);
        } else {
            $data['valor_cesta_basica'] = null;
        }
        if (isset($data['valor_assistencia_medica']) and strlen($data['valor_assistencia_medica']) > 0) {
            $data['valor_assistencia_medica'] = str_replace(['.', ','], ['', '.'], $data['valor_assistencia_medica']);
        } else {
            $data['valor_assistencia_medica'] = null;
        }
        if (isset($data['valor_plano_odontologico']) and strlen($data['valor_plano_odontologico']) > 0) {
            $data['valor_plano_odontologico'] = str_replace(['.', ','], ['', '.'], $data['valor_plano_odontologico']);
        } else {
            $data['valor_plano_odontologico'] = null;
        }
        if (isset($data['valor_participacao_resultados']) and strlen($data['valor_participacao_resultados']) > 0) {
            $data['valor_participacao_resultados'] = str_replace(['.', ','], ['', '.'], $data['valor_participacao_resultados']);
        } else {
            $data['valor_participacao_resultados'] = null;
        }

        if ($data['id_depto'] == '5' and $data['possui_indicacao']) { // Cuidadores
            if (!empty($data['data_nascimento'])) {
                $data['data_nascimento'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_nascimento'])));
            } else {
                exit(json_encode(['erro' => 'A data de nascimento é obrigatória.']));
            }
            if (!empty($data['rg_data_emissao'])) {
                $data['rg_data_emissao'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['rg_data_emissao'])));
            } else {
                exit(json_encode(['erro' => 'A data de emissão do RG é obrigatória.']));
            }
            if (!empty($data['nome_mae']) == false) {
                exit(json_encode(['erro' => 'O nome da mãe é obrigatório.']));
            }
            if (!empty($data['nome_pai']) == false) {
                exit(json_encode(['erro' => 'O nome do pai é obrigatório.']));
            }
            if (!empty($data['rg']) == false) {
                exit(json_encode(['erro' => 'O RG é obrigatório.']));
            }
            if (!empty($data['rg_orgao_emissor']) == false) {
                exit(json_encode(['erro' => 'O órgão emissor do RG é obrigatório.']));
            }
            if (!empty($data['cpf']) == false) {
                exit(json_encode(['erro' => 'O CPF é obrigatório.']));
            }
            if (!empty($data['pis']) == false) {
                exit(json_encode(['erro' => 'O PIS é obrigatório.']));
            }
            if (strlen($data['departamento_informacoes']) == 0) {
                $data['departamento_informacoes'] = null;
            }
        } else {
            $data['data_nascimento'] = null;
            $data['nome_mae'] = null;
            $data['nome_pai'] = null;
            $data['rg'] = null;
            $data['rg_data_emissao'] = null;
            $data['rg_orgao_emissor'] = null;
            $data['cpf'] = null;
            $data['pis'] = null;
            $data['departamento_informacoes'] = null;
        }

        $checkboxes = [
            'vale_alimentacao',
            'vale_transporte',
            'vale_refeicao',
            'assistencia_medica',
            'plano_odontologico',
            'cesta_basica',
            'participacao_resultados',
            'exame_clinico',
            'audiometria',
            'laudo_cotas',
        ];

        foreach ($checkboxes as $checkbox) {
            if (!isset($data[$checkbox])) {
                $data[$checkbox] = null;
            }
        }

        $requisicao = $this->db
            ->select('aprovado_por')
            ->get_where('requisicoes_pessoal', ['id' => $id])
            ->row();

        $this->db->trans_start();

        $status = $this->db->update('requisicoes_pessoal', $data, ['id' => $id]);

        $this->salvarIndicados($data);

        if ($status and $requisicao->aprovado_por !== $data['aprovado_por']) {
            $row = [
                'id_requisicao' => $id,
                'id_usuario' => $data['aprovado_por'],
                'data_aprovacao' => $data['data_aprovacao'],
            ];

            $this->notificarAprovador($row);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => 'Não foi possível salvar a Requisição de Pessoal.']));
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    private function salvarIndicados(array $rows): void
    {
        if (isset($rows['id_indicado']) == false) {
            return;
        }

        $indicadosAExcluir = $this->db
            ->select('a.id, a.id_usuario')
            ->join('recrutamento_usuarios b', 'b.id = a.id_usuario')
            ->where('a.id_requisicao', $rows['id'])
            ->where('b.fonte_contratacao', 'Indicação')
            ->where('a.aprovado_indicacao', 1)
            ->where_not_in('b.id', $rows['id_indicado'] + [0])
            ->get('requisicoes_pessoal_candidatos')
            ->result();

        if ($indicadosAExcluir) {
            $this->db
                ->where_in('id', array_column($indicadosAExcluir, 'id'))
                ->delete('requisicoes_pessoal_candidatos');

            $this->db
                ->where_in('id', array_column($indicadosAExcluir, 'id_usuario'))
                ->delete('recrutamento_usuarios');
        }

        $postIndicados = [
            'id' => $rows['id_indicado'],
            'nome' => $rows['nome_indicado'],
            'nome_mae' => $rows['nome_mae_indicado'],
            'nome_pai' => $rows['nome_pai_indicado'],
            'data_nascimento' => array_map(function ($dataNascimento) {
                return date('Y-m-d', strtotime(str_replace('/', '-', $dataNascimento)));
            }, $rows['data_nascimento_indicado']),
            'rg' => $rows['rg_indicado'],
            'rg_data_emissao' => array_map(function ($rgDataEmissao) {
                return date('Y-m-d', strtotime(str_replace('/', '-', $rgDataEmissao)));
            }, $rows['rg_data_emissao_indicado']),
            'rg_orgao_emissor' => $rows['rg_orgao_emissor_indicado'],
            'cpf' => $rows['cpf_indicado'],
            'pis' => $rows['pis_indicado'],
        ];

        $dataGroup = [];

        foreach ($postIndicados as $indicado => $dadosIndicado) {
            foreach ($dadosIndicado as $dadoIndicado) {
                $dataGroup[$indicado][$dadoIndicado] = $dadoIndicado;
            }
        }

        $idNovosIndicados = [];

        foreach ($dataGroup as $k => $data) {
            if (strlen($data['nome']) == 0) {
                exit(json_encode(['erro' => 'O nome do Indicador ' . ($k + 1) . ' é obrigatório.']));
            }

            $cpfEmUso = $this->db
                ->where('cpf', $data['cpf'])
                ->where('id !=', $data['id'])
                ->get('recrutamento_usuarios')
                ->num_rows();

            if ($cpfEmUso) {
                exit(json_encode(['erro' => 'O CPF do Indicador ' . ($k + 1) . ' já está em uso.']));
            }

            if ($data['id']) {
                $this->db->update('recrutamento_usuarios', $data, ['id' => $data['id']]);
            } else {
                $data['id_empresa'] = $this->session->userdata('empresa');
                $data['token'] = uniqid();
                $data['nivel_acesso'] = 'C';
                $data['status'] = 'A';

                $this->db->insert('recrutamento_usuarios', $data);
                $idNovosIndicados[] = $this->db->insert_id();
            }
        }

        if ($idNovosIndicados) {
            $dadosCandidato = [
                'id_requisicao' => $rows['id'],
                'status' => 'A',
                'aprovado' => 1,
                'aprovado_indicacao' => 1,
            ];

            foreach ($idNovosIndicados as $idNovoIndicado) {
                $dadosCandidato['id_usuario'] = $idNovoIndicado;

                $this->db->insert('requisicoes_pessoal_candidatos', $dadosCandidato);
            }
        }
    }

    //--------------------------------------------------------------------

    public function salvar_status()
    {
        $observacoesGerais = $this->input->post('observacoes_gerais');

        if (strlen($observacoesGerais) == 0) {
            $observacoesGerais = null;
        }

        $this->db->trans_start();

        $this->db
            ->set('observacoes_gerais', $observacoesGerais)
            ->where('id', $this->input->post('id'))
            ->update('requisicoes_pessoal');

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => 'Não foi possível salvar o status.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('requisicao_pessoal_model', 'RequisicaoPessoalModel');

        $this->RequisicaoPessoalModel->update($this->input->post('id'), ['status' => 'D']) or exit(json_encode(['erro' => $this->RequisicaoPessoalModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    private function notificarAprovador(array $data)
    {
        $remetente = $this->db
            ->select('id, nome, email')
            ->where('id', $this->session->userdata('id'))
            ->get('usuarios')
            ->row();

        $destinatario = $this->db
            ->select('id, nome, email')
            ->where('id', $data['id_usuario'])
            ->where('status', 1)
            ->get('usuarios')
            ->row();

        $this->load->library('email');

        $email['id_remetente'] = $remetente->id;
        $email['data_cadastro'] = date('Y-m-d H:i:s');
        $email['titulo'] = 'Requisição de Pessoal - Aumento de Quadro';
        $email['mensagem'] = '<p>Caro colaborador, você tem uma requisição de pessoal solicitando "Aumento de quadro", aguardando sua aprovação.</p><p>Para maiores detalhes e aprovação da mesma, faça por gentileza o login na Plataforma de Gestão Operacional ANGEL, selecionando a opção Gestão de Processos Seletivos / Gerenciar Requisições de Pessoal. Nesta opção você terá acesso à requisição de dados.</p><p>Requisição n&ordm; ' . $data['id_requisicao'] . '</p><p>Grato pela atenção.</p>';

        $this->email
            ->from($remetente->email, $remetente->nome)
            ->to($destinatario->email)
            ->subject($email['titulo'])
            ->set_mailtype('html')
            ->message($email['mensagem']);

        if ($this->email->send()) {
            $email['id_destinatario'] = $destinatario->id;

            $this->db->insert('mensagens_recebidas', $email);
            $this->db->insert('mensagens_enviadas', $email);
        }

        $this->email->clear();
    }

    //--------------------------------------------------------------------

    private function notificarApoio(?int $id): void
    {
        $remetente = $this->db
            ->select('a.id, a.nome, a.email, b.id AS id_depto')
            ->join('empresa_departamentos b', 'b.id = a.id_depto OR b.nome = a.depto', 'left')
            ->where('a.id', $this->session->userdata('id'))
            ->get('usuarios a')
            ->row();

        $destinatarios = $this->db
            ->select('b.id, a.email')
            ->join('usuarios b', 'b.email = a.email', 'left')
            ->join('empresa_departamentos c', 'c.id = b.id_depto OR c.nome = b.depto', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('b.status', 1)
            ->where("(a.tipo_email = 1 AND ((a.tipo_usuario = 5 AND c.id = '$remetente->id_depto') OR a.tipo_usuario != 5) OR a.tipo_email IN (3, 4))")
            ->get('requisicoes_pessoal_emails a')
            ->result();

        $email['titulo'] = 'Requisição de Pessoal - Ativação de contratação';
        $email['mensagem'] = 'Uma nova solicitação foi criada, veja anexo.';
        $filename = 'arquivos/temp/Requisição - ' . $id . '.pdf';
        $this->pdf();

        $requisicaoPessoal = $this->db
            ->select('b.nome AS depto')
            ->join('empresa_departamentos b', 'b.id = a.id_depto', 'left')
            ->where('a.id', $id)
            ->get('requisicoes_pessoal a')
            ->row();

        $this->load->library('email');

        $emailCC = $requisicaoPessoal->depto === 'Cuidadores';
        $this->email->attach($filename);
        foreach ($destinatarios as $k => $destinatarioApoio) {
            $this->email->from($remetente->email, $remetente->nome);
            $this->email->to($destinatarioApoio->email);
            if ($emailCC) {
                $this->email->cc('wendell@angel-sp.org.br');
                $emailCC = false;
            }
            $this->email->subject($email['titulo']);
            $this->email->message($email['mensagem']);

            if ($this->email->send() and $destinatarioApoio->id) {
                $email['id_destinatario'] = $destinatarioApoio->id;

                $this->db->query($this->db->insert_string('mensagens_recebidas', $email));
                $this->db->query($this->db->insert_string('mensagens_enviadas', $email));
            }

            $this->email->clear($k === array_keys($destinatarios)[count($destinatarios) - 1]);
        }

        @unlink($filename);
    }

    //--------------------------------------------------------------------

    public function ativar_contratacao()
    {
        $rowDeptos = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result();

        $deptos = array_column($rowDeptos, 'nome', 'id');
        $data['depto'] = form_dropdown('', ['' => 'Todos'] + $deptos, '');

        $data['area'] = form_dropdown('', ['' => 'Todas'], '');
        $data['setor'] = form_dropdown('', ['' => 'Todos'], '');

        $rowEmails = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where_in('tipo_email', [2, 3])
            ->order_by('email', 'asc')
            ->get('requisicoes_pessoal_emails')
            ->result();

        $emails = array_column($rowEmails, 'email', 'id');

        $data['emails'] = form_dropdown('', ['' => 'selecione...'] + $emails, '');
        $data['mensagem'] = 'Favor promover o agendamento de exame médico admissional para os colaboradores abaixo!';

        $dadosCandidatos = $this->db
            ->select('c.nome, c.rg, c.pis, c.cpf, e.nome AS cargo, f.nome AS funcao', false)
            ->select("DATE_FORMAT(c.data_nascimento, '%d/%m/%Y') AS data_nascimento", false)
            ->select('a.centro_custo, a.local_trabalho', false)
            ->join('requisicoes_pessoal_candidatos b', 'b.id_requisicao = a.id', 'left')
            ->join('recrutamento_usuarios c', 'c.id = b.id_usuario', 'left')
            ->join('deficiencias d', 'd.id = c.deficiencia', 'left')
            ->join('empresa_cargos e', 'e.id = a.id_cargo', 'left')
            ->join('empresa_funcoes f', 'f.id = a.id_funcao', 'left')
            ->where('a.id', $this->input->post('id'))
            ->where('b.aprovado', 1)
            ->get('requisicoes_pessoal a')
            ->result();

        $dados = '';

        foreach ($dadosCandidatos as $k => $dadosCandidato) {
            $dados .= 'Candidato ' . ($k + 1) . "
            Nome: $dadosCandidato->nome
            RG: $dadosCandidato->rg
            Data de nascimento: $dadosCandidato->data_nascimento
            PIS: $dadosCandidato->pis
            CPF: $dadosCandidato->cpf
            Cargo: $dadosCandidato->cargo
            Função: $dadosCandidato->funcao
            Centro de custo: $dadosCandidato->centro_custo
            Local de trabalho: $dadosCandidato->local_trabalho
            ";
        }

        $data['dados'] = $dados;

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function filtrar_email_contratacao()
    {
        $depto = $this->input->post('depto');
        $area = $this->input->post('area');
        $setor = $this->input->post('setor');
        $email = $this->input->post('email');

        $rowsAreas = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_departamentos b', 'b.id = a.id_departamento')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('a.id_departamento', $depto)
            ->order_by('a.nome', 'asc')
            ->get('empresa_areas a')
            ->result();

        $areas = array_column($rowsAreas, 'nome', 'id');

        $rowsSetores = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->join('empresa_departamentos c', 'c.id = b.id_departamento')
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->where('c.id', $depto)
            ->where('b.id', $area)
            ->order_by('a.nome', 'asc')
            ->get('empresa_setores a')
            ->result();

        $setores = array_column($rowsSetores, 'nome', 'id');


        $qb = $this->db
            ->select('a.id, a.email')
            ->join('usuarios b', 'b.email = a.email')
            ->join('empresa_areas c', 'c.id = b.id_area OR c.nome = b.area', 'left')
            ->join('empresa_setores d', 'd.id = b.id_setor OR d.nome = b.setor', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('b.status', 1)
            ->where_in('a.tipo_email', [2, 3]);
        if ($depto) {
            $qb->where('c.id_departamento', $depto);
        }
        if ($area) {
            $qb->where('c.id', $area);
        }
        if ($setor) {
            $qb->where('d.id', $setor);
        }
        $rowEmails = $qb
            ->order_by('a.email', 'asc')
            ->get('requisicoes_pessoal_emails a')
            ->result();

        $emails = array_column($rowEmails, 'email', 'id');

        $data['area'] = form_dropdown('', ['' => 'Todas'] + $areas, $area);
        $data['setor'] = form_dropdown('', ['' => 'Todos'] + $setores, $setor);
        $data['emails'] = form_dropdown('', ['' => 'selecione...'] + $emails, $email);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function enviar_email()
    {
        $remetente = $this->db
            ->select('id, nome, email')
            ->where('id', $this->session->userdata('id'))
            ->get('usuarios')
            ->row();

        $destinatarios = $this->db
            ->select('b.id, a.email, a.colaborador, a.tipo_email')
            ->join('usuarios b', 'b.email = a.email', 'left')
            ->where('a.id', $this->input->post('emails'))
            ->where('b.status', 1)
            ->where_in('a.tipo_email', [2, 3, 4])
            ->get('requisicoes_pessoal_emails a')
            ->result();

        $filename = 'arquivos/temp/Requisição - ' . $this->input->post('id') . '.pdf';
        $this->pdf();

        $this->load->library('email');

        $data = [
            'id_remetente' => $remetente->email,
            'titulo' => 'Requisição de Pessoal - Ativação de contratação',
            'data_cadastro' => date('Y-m-d H:i:s'),
        ];

        $mensagem = $this->input->post('mensagem');
        $mensagem .= '<hr>' . nl2br($this->input->post('dados_candidatos'));
        $this->email->attach($filename);

        foreach ($destinatarios as $k => $destinatario) {
            $data['id_destinatario'] = $destinatario->id;
            $data['mensagem'] = $mensagem;

            $this->email->from($remetente->email, $remetente->nome);
            $this->email->to($destinatario->email);
            $this->email->subject($data['titulo']);
            $this->email->message($data['mensagem']);

            if (!$this->email->send()) {
                unlink($filename);
                exit(json_encode(['erro' => 'Erro ao enviar e-mail.']));
            }

            $this->email->clear($k === array_keys($destinatarios)[count($destinatarios) - 1]);

            if (empty($destinatario->id)) {
                continue;
            }

            $this->db->trans_start();

            $this->db->insert('mensagens_recebidas', $data);
            $this->db->insert('mensagens_enviadas', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() == false) {
                unlink($filename);
                exit(json_encode(['erro' => 'Erro ao notificar o destinatário.']));
            }
        }

        unlink($filename);

        $status = $this->db
            ->set('data_solicitacao_exame', date('Y-m-d H:i:s'))
            ->where('id', $this->input->post('id'))
            ->update('requisicoes_pessoal');

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function relatorio($id)
    {
        $this->ajax_relatorio();
    }

    //--------------------------------------------------------------------

    public function ajax_relatorio(?bool $pdf = false)
    {
        $usuario = $this->db
            ->select('foto, foto_descricao')
            ->get_where('usuarios', ['id' => $this->session->userdata('empresa')])
            ->row();

        $data['foto'] = 'imagens/usuarios/' . $usuario->foto;
        $data['foto_descricao'] = 'imagens/usuarios/' . $usuario->foto_descricao;

        $sql = "SELECT a.id, 
                       a.numero,
                       DATE_FORMAT(a.data_abertura, '%d/%m/%Y') AS data_abertura,
                       DATE_FORMAT(a.data_fechamento, '%d/%m/%Y') AS data_fechamento,
                       DATE_FORMAT(a.data_suspensao, '%d/%m/%Y') AS data_suspensao,
                       DATE_FORMAT(a.data_cancelamento, '%d/%m/%Y') AS data_cancelamento,
                       DATE_FORMAT(a.data_processo_seletivo, '%d/%m/%Y') AS data_processo_seletivo,
                       IF(a.tipo_vaga = 'I', b.nome, b2.nome) AS requisitante,
                       CASE a.requisicao_confidencial
                            WHEN 0 THEN 'Não confidencial'
                            WHEN 1 THEN 'Confidencial'
                            ELSE 'Indefinida' END AS requisicao_confidencial,
                       CASE a.tipo_vaga
                            WHEN 'I' THEN 'Interno'
                            WHEN 'E' THEN 'Externo'
                            ELSE 'Indefinida' END AS tipo_vaga,
                       CONCAT_WS('/', c.nome, d.nome, e.nome) AS estrutura,
                       a.numero_contrato,
                       CASE a.regime_contratacao 
                            WHEN 1 THEN 'CLT'
                            WHEN 2 THEN 'MEI'
                            WHEN 3 THEN 'PJ'
                            WHEN 4 THEN 'Autônomo'
                            WHEN 5 THEN 'ME'
                            WHEN 6 THEN 'LTDA'
                            WHEN 7 THEN 'MEI - Esporádico'
                            WHEN 8 THEN 'Temporário'
                            WHEN 9 THEN 'Cliente'
                            WHEN 10 THEN 'Estágio'
                            END AS regime_contratacao,
                       a.centro_custo,
                       f.nome AS cargo,
                       g.nome AS funcao,
                       a.cargo_funcao_alternativo,
                       a.numero_vagas,
                       a.vagas_deficiente,
                       CASE a.justificativa_contratacao 
                            WHEN 'A' THEN 'Aumento de quadro'
                            WHEN 'S' THEN 'Substituição'
                            WHEN 'T' THEN 'Transferência'
                            END AS justificativa_contratacao,
                       a.colaborador_substituto,
                       a.possui_indicacao,
                       a.colaboradores_indicados,
                       a.indicador_responsavel,
                       CASE WHEN a.vale_alimentacao > 0 THEN 'Vale alimentacao' END AS vale_alimentacao,
                       CASE WHEN a.vale_transporte > 0 THEN 'Vale transporte' END AS vale_transporte,
                       CASE WHEN a.vale_refeicao > 0 THEN 'Vale refeição' END AS vale_refeicao,
                       CASE WHEN a.assistencia_medica > 0 THEN 'Assistência médica' END AS assistencia_medica,
                       CASE WHEN a.plano_odontologico > 0 THEN 'Plano odontológico' END AS plano_odontologico,
                       CASE WHEN a.cesta_basica > 0 THEN 'Cesta básica' END AS cesta_basica,
                       CASE WHEN a.participacao_resultados > 0 THEN 'Ajuda de custo' END AS participacao_resultados,
                       NULL AS beneficios,
                       CONCAT('R$ ', FORMAT(a.remuneracao_mensal, 2, 'de_DE')) AS remuneracao_mensal,
                       a.horario_trabalho,
                       DATE_FORMAT(a.previsao_inicio, '%d/%m/%Y') AS previsao_inicio,
                       a.local_trabalho,
                       a.municipio,
                       CASE WHEN a.exame_clinico > 0 THEN 'Exame clínico' END AS exame_clinico,
                       CASE WHEN a.audiometria > 0 THEN 'Audiometria' END AS audiometria,
                       CASE WHEN a.laudo_cotas > 0 THEN 'Laudo_cotas' END AS laudo_cotas,
                       a.exame_outros,
                       NULL AS exames_necessarios,
                       a.perfil_geral,
                       a.competencias_tecnicas,
                       a.competencias_comportamentais,
                       a.atividades_associadas,
                       a.observacoes,
                       a.id_depto,
                       a.nome_pai,
                       a.nome_mae,
                       DATE_FORMAT(a.data_nascimento, '%d/%m/%Y') AS data_nascimento,
                       a.rg,
                       DATE_FORMAT(a.rg_data_emissao, '%d/%m/%Y') AS rg_data_emissao,
                       a.rg_orgao_emissor,
                       a.cpf,
                       a.pis,
                       a.departamento_informacoes,
                       NULL AS candidatos_aprovados
                FROM requisicoes_pessoal a
                LEFT JOIN empresa_cargos f ON
                           f.id = a.id_cargo
                LEFT JOIN empresa_funcoes g ON
                           g.id = a.id_funcao
                LEFT JOIN empresa_departamentos c 
                           ON c.id = a.id_depto
                LEFT JOIN empresa_areas d 
                           ON d.id = a.id_area
                LEFT JOIN empresa_setores e
                           ON e.id = a.id_setor
                LEFT JOIN usuarios b
                           ON b.id = a.requisitante_interno
                LEFT JOIN usuarios b2
                           ON b2.id = a.requisitante_externo
                WHERE a.id_empresa = '{$this->session->userdata('empresa')}' 
                      AND a.id = '{$this->uri->rsegment(3, $this->input->post('id'))}'";

        $row = $this->db->query($sql)->row();

        $beneficios = [
            $row->vale_alimentacao,
            $row->vale_transporte,
            $row->vale_refeicao,
            $row->assistencia_medica,
            $row->plano_odontologico,
            $row->cesta_basica,
            $row->participacao_resultados,
        ];

        $examesNecessarios = [
            $row->exame_clinico,
            $row->audiometria,
            $row->laudo_cotas,
            $row->exame_outros,
        ];

        $row->beneficios = implode(';<br>', array_filter($beneficios));
        $row->exames_necessarios = implode(';<br>', array_filter($examesNecessarios));

        $candidatosAprovados = $this->db
            ->select('b.nome')
            ->select("DATE_FORMAT(a.data_admissao, '%d/%m/%Y') AS data_admissao", false)
            ->join('recrutamento_usuarios b', 'b.id = a.id_usuario')
            ->where('a.id_requisicao', $row->id)
            ->where('a.aprovado', 1)
            ->get('requisicoes_pessoal_candidatos a')
            ->result();

        $row->candidatos_aprovados = $candidatosAprovados;

        $data['row'] = $row;
        $data['is_pdf'] = $pdf;

        if ($pdf) {
            $data['mostrar_aprovados'] = $this->input->get_post('aprovados');

            return $this->load->view('requisicao_pessoal_pdf', $data, true);
        }

        $this->load->view('requisicao_pessoal_relatorio', $data);
    }

    //--------------------------------------------------------------------

    public function pdf()
    {
        $this->load->library('m_pdf');

        $stylesheet = 'table.requisicao thead th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; }';
        $stylesheet .= 'table.requisicao tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= 'table.requisicao tbody tr th { font-size: 12px; padding: 2px; } ';
        $stylesheet .= 'table.requisicao tbody td { font-size: 12px; padding: 1px; border-top: 1px solid #ddd; }';
        $stylesheet .= 'table.requisicao tbody td strong { font-weight: bold; } ';

        $stylesheet .= 'table.dados thead th { font-size: 12px; padding: 5px; border-bottom: 2px solid #ddd; }';
        $stylesheet .= 'table.dados thead tr.active td { background-color: #e5e5e5; }';
        $stylesheet .= 'table.dados tbody td { font-size: 12px; padding: 5px; border-top: 1px solid #ddd; }';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->ajax_relatorio(true));

        if ($this->input->post('id')) {
            $this->m_pdf->pdf->Output('arquivos/temp/Requisição - ' . $this->input->post('id') . '.pdf', 'F');
        } else {
            $this->m_pdf->pdf->Output('Requisição - ' . $this->uri->rsegment(3) . '.pdf', 'D');
        }
    }

    //--------------------------------------------------------------------

    public function publicar_vaga()
    {
        $data = $this->db
            ->select('a.id_empresa')
            ->select('a.data_abertura')
            ->select(["IF(a.status = 'A', 1, 0) AS status"], false)
            ->select('a.id AS id_requisicao_pessoal')
            ->select('a.id_cargo')
            ->select('a.id_funcao')
            ->select('a.id_funcao')
            ->select('a.cargo_funcao_alternativo')
            ->select('a.perfil_geral AS perfil_profissional_desejado')
            ->select('a.numero_vagas AS quantidade')
            ->select('d.estado AS estado_vaga')
            ->select('a.municipio AS cidade_vaga')
            ->select('a.local_trabalho AS bairro_vaga')
            ->select('a.regime_contratacao AS tipo_vinculo')
            ->select(['IFNULL(a.remuneracao_mensal, 0) AS remuneracao'], false)
            ->select("(CASE a.vale_transporte WHEN 1 THEN 'vale transporte' END) AS vale_transporte", false)
            ->select("(CASE a.vale_alimentacao WHEN 1 THEN 'vale alimentação' END) AS vale_alimentacao", false)
            ->select("(CASE a.vale_refeicao WHEN 1 THEN 'vale refeição' END) AS vale_refeicao", false)
            ->select("(CASE a.cesta_basica WHEN 1 THEN 'cesta básica' END) AS cesta_basica", false)
            ->select("(CASE a.assistencia_medica WHEN 1 THEN 'assistência médica' END) AS assistencia_medica", false)
            ->select("(CASE a.plano_odontologico WHEN 1 THEN 'plano odontológico' END) AS plano_odontologico", false)
            ->select("(CASE a.participacao_resultados WHEN 1 THEN 'ajuda de custo' END) AS participacao_resultados", false)
            ->select('NULL AS beneficios', false)
            ->select('a.horario_trabalho')
            ->select(["CONCAT(b.nome, ' ', b.telefone) AS contato_selecionador"], false)
            ->join('usuarios b', 'b.nome = a.selecionador', 'left')
            ->join('municipios c', 'c.municipio = a.municipio', 'left')
            ->join('estados d', 'd.cod_uf = c.cod_uf', 'left')
            ->where('a.id', $this->input->post('id'))
            ->get('requisicoes_pessoal a')
            ->row_array();

        $camposBeneficios = [
            'vale_transporte' => $data['vale_transporte'],
            'vale_alimentacao' => $data['vale_alimentacao'],
            'vale_refeicao' => $data['vale_refeicao'],
            'cesta_basica' => $data['cesta_basica'],
            'assistencia_medica' => $data['assistencia_medica'],
            'plano_odontologico' => $data['plano_odontologico'],
            'participacao_resultados' => $data['participacao_resultados'],
        ];

        $beneficios = array_filter($camposBeneficios);

        if (count($beneficios)) {
            $data['beneficios'] = ucfirst(implode(', ', $beneficios));
        }

        $data = array_diff_key($data, $camposBeneficios);

        $oldData = $this->db
            ->select('codigo')
            ->where('id_requisicao_pessoal', $this->input->post('id'))
            ->get('gestao_vagas')
            ->row();

        $this->db->trans_start();

        if ($oldData) {
            $this->db->update('gestao_vagas', $data, ['codigo' => $oldData->codigo]);
        } else {
            $this->db->insert('gestao_vagas', $data);
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();

        echo json_encode(['status' => $status]);
    }

    //--------------------------------------------------------------------

    public function informar_pendencia()
    {
        $data = $this->input->post();

        if (empty($data['id'])) {
            exit(json_encode(['erro' => 'Requisição de Pessoal não encontrada ou inexistente.']));
        }

        $selecionador = $this->db
            ->select('id, nome, email')
            ->where('id', $this->session->userdata('id'))
            ->get('usuarios')
            ->row();

        $requisitante = $this->db
            ->select('id, nome, email')
            ->where('id', $data['requisitante_interno'])
            ->get('usuarios')
            ->row();

        $this->load->library('email');

        $emailEnviado = $this->email
            ->from($selecionador->email, $selecionador->nome)
            ->to($requisitante->email)
            ->subject("Pendência na Requisição de Pessoal  Nº {$data['id']}.")
            ->message(nl2br($data['descricao_pendencias']))
            ->send();

        if ($emailEnviado == false) {
            exit(json_encode(['erro' => 'Erro ao enviar e-mail.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function teste(string $modulo = null)
    {
        $id = $this->session->userdata('id');
        $empresa = $this->session->userdata('empresa');
        $tipo = $this->session->userdata('tipo');
        $nivelAcesso = $this->session->userdata('nivel');

        $usuario = $this->db
            ->select('depto, id_depto, area, setor')
            ->where('id', $id)
            ->get('usuarios')
            ->row();

        $data = [
            'tipo' => $tipo,
            'nivel' => $nivelAcesso,
            'depto' => '',
            'id_depto' => '',
            'usuario' => (array)$usuario,
            'deptos' => [],
            'areas' => [],
            'setores' => [],
            'cargos' => ['' => 'selecione...'],
            'funcoes' => ['' => 'selecione...'],
            'modulo' => '',
        ];

        if ($tipo != 'empresa') {
            $data['depto'] = $usuario->depto;
            $data['id_depto'] = $usuario->id_depto;
        }

        $data['deptos'] = ['' => 'Todos'];
        if ($tipo != 'funcionario') {
            $data['areas'] = ['' => 'Todas'];
            $data['setores'] = ['' => 'Todos'];
        }

        switch ($modulo) {
            case 'CDH':
            case 'GExec':
            case 'ICOM':
            case 'ADM-FIN':
                $data['modulo'] = '';
                break;
            case 'CD':
                $data['modulo'] = 'Cuidadores';
                break;
            case 'EI':
                $data['modulo'] = 'Educação Inclusiva';
                break;
            case 'PAPD':
                $data['modulo'] = 'Pacientes';
                break;
            case 'ST':
                $data['modulo'] = 'Serviços Terceirizados';
                break;
            default:
                show_404();
        }

        $qb = $this->db
            ->select('id, nome')
            ->where('id_empresa', $empresa);
        if ($tipo == 'funcionario' and !in_array($nivelAcesso, [7, 8, 18])) {
            $qb->where('nome', $usuario->depto);
        }
        $deptos = $qb
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result();

        foreach ($deptos as $depto) {
            $data['deptos'][$depto->id] = $depto->nome;
        }

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_departamentos b', 'b.id = a.id_departamento')
            ->where('b.id_empresa', $empresa);
        if ($tipo == 'funcionario' and !in_array($nivelAcesso, [7, 8, 18])) {
            $qb->where('b.nome', $usuario->depto)
                ->where('a.nome', $usuario->area);
        }
        $areas = $qb
            ->order_by('a.nome', 'asc')
            ->get('empresa_areas a')
            ->result();

        foreach ($areas as $area) {
            $data['areas'][$area->id] = $area->nome;
        }

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->join('empresa_departamentos c', 'c.id = b.id_departamento')
            ->where('c.id_empresa', $empresa);
        if ($tipo == 'funcionario' and !in_array($nivelAcesso, [7, 8, 18])) {
            $qb->where('c.nome', $usuario->depto)
                ->where('b.nome', $usuario->area)
                ->where('a.nome', $usuario->setor);
        }
        $setores = $this->db
            ->order_by('a.nome', 'asc')
            ->get('empresa_setores a')
            ->result();

        foreach ($setores as $setor) {
            $data['setores'][$setor->id] = $setor->nome;
        }

        $qb = $this->db
            ->select('id, nome')
            ->where('id_empresa', $empresa)
            ->where_in('tipo', ['funcionario', 'selecionador']);
        if ($tipo == 'funcionario' and !in_array($nivelAcesso, [7, 8, 18])) {
            $qb->where('id', $id);
        } else {
            $data['requisitantes'] = ['' => 'selecione...'];
        }
        $requisitantes = $qb
            ->order_by('nome', 'asc')
            ->get('usuarios')
            ->result();

        foreach ($requisitantes as $requisitante) {
            $data['requisitantes'][$requisitante->id] = $requisitante->nome;
        }

        $cargos = $this->db
            ->select('id, nome')
            ->where('id_empresa', $empresa)
            ->order_by('nome', 'asc')
            ->get('empresa_cargos')
            ->result();

        foreach ($cargos as $cargo) {
            $data['cargos'][$cargo->id] = $cargo->nome;
        }

        $funcoes = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_cargos b', 'b.id = a.id_cargo')
            ->where('b.id_empresa', $empresa)
            ->order_by('a.nome', 'asc')
            ->get('empresa_funcoes a')
            ->result();

        foreach ($funcoes as $funcao) {
            $data['funcoes'][$funcao->id] = $funcao->nome;
        }

        $municipios = $this->db
            ->select('DISTINCT(municipio) AS municipio', false)
            ->where('id_empresa', $empresa)
            ->where('CHAR_LENGTH(municipio) > 0', null, false)
            ->order_by('municipio', 'asc')
            ->get('requisicoes_pessoal')
            ->result();

        $data['municipios'] = ['' => 'Todos'] + array_column($municipios, 'municipio', 'municipio');

        $sqlAprovadores = $this->db
            ->select('a.id_usuario AS id, b.nome')
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->order_by('b.nome', 'asc')
            ->get('requisicoes_pessoal_aprovadores a')
            ->result();

        $aprovadores = ['' => 'selecione...'] + array_column($sqlAprovadores, 'nome', 'id');
        $data['aprovado_por'] = form_dropdown('aprovado_por', $aprovadores, '');

        $data['idUsuario'] = $tipo == 'funcionario' ? $id : '';
        $data['aprovadores'] = true;

        $this->load->view('requisicao_pessoal_new', $data);
    }

    //--------------------------------------------------------------------

    public function relatorio_consolidado($isPdf = false)
    {
        $usuario = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $dataInicio = $this->input->get('data_inicio');
        $dataTermino = $this->input->get('data_termino');

        $data = [
            'foto' => 'imagens/usuarios/' . $usuario->foto,
            'foto_descricao' => 'imagens/usuarios/' . $usuario->foto_descricao,
            'requisicao' => '',
            'nome_requisicao' => '',
            'numero_vagas' => '',
            'numero_contratados' => '',
            'data_abertura' => '',
            'nome_requisitante' => '',
            'previsao_inicio' => '',
            'cargo_funcao' => '',
            'data_aprovacao' => '',
            'aprovado_por' => '',
            'tempo_aprovacao' => '',
            'dias_restantes' => '',
            'spa' => '',
            'local_trabalho' => '',
            'is_pdf' => $isPdf,
        ];

        $qb = $this->db
            ->join('requisicoes_pessoal_candidatos b', 'b.id_requisicao = a.id')
            ->where("(b.status != 'E' OR b.status IS NULL)", null, false);
        if ($dataInicio) {
            $qb->where('a.data_abertura >=', $dataInicio);
        }
        if ($dataTermino) {
            $qb->where('a.data_abertura <=', $dataTermino);
        }
        $subQuery = $qb->get_compiled_select('requisicoes_pessoal a');

        $data['qtdeCandidatosTrabalhados'] = $this->db
            ->query($subQuery)
            ->num_rows();

        $data['qtdeCandidatosEntrevistadosRh'] = $this->db
            ->query($subQuery . ' AND b.resultado_selecao IS NOT NULL')
            ->num_rows();

        $data['qtdeCandidatosAprovadosRh'] = $this->db
            ->query($subQuery . " AND b.resultado_selecao = 'X'")
            ->num_rows();

        $data['qtdeCandidatosEntrevistadosRequisitante'] = $this->db
            ->query($subQuery . ' AND b.resultado_requisitante IS NOT NULL')
            ->num_rows();

        $data['qtdeCandidatosAprovadosRequisitante'] = $this->db
            ->query($subQuery . " AND b.resultado_requisitante IN ('C', 'X')")
            ->num_rows();

        $data['qtdeCandidatosAntecedentesCriminais'] = $this->db
            ->query($subQuery . ' AND b.antecedentes_criminais = 1')
            ->num_rows();

        $data['qtdeCandidatosRestricoesFinanceiras'] = $this->db
            ->query($subQuery . ' AND b.restricoes_financeiras = 1')
            ->num_rows();

        $data['qtdeCandidatosAptosExameMedico'] = $this->db
            ->query($subQuery . ' AND b.resultado_exame_admissional = 1')
            ->num_rows();

        $data['qtdeCandidatosContratados'] = $this->db
            ->query($subQuery . ' AND b.aprovado = 1')
            ->num_rows();

        if ($isPdf) {
            return $this->load->view('requisicao_pessoal_pdf_consolidado', $data, true);
        }

        $this->load->view('requisicao_pessoal_relatorio_consolidado', $data);
    }

    //--------------------------------------------------------------------

    public function pdf_consolidado()
    {
        $this->load->library('m_pdf');

        $stylesheet = '#table thead tr th { border-top: 4px solid #ddd; padding-top: 8px; } ';
        $stylesheet .= 'table.consolidado {  border: 1px solid #333; margin-bottom: 0px; } ';
        $stylesheet .= 'table.consolidado thead tr th { font-size: 14px; padding: 4px; background-color: #f5f5f5; border: 1px solid #333;  } ';
        $stylesheet .= 'table.consolidado tbody tr td { font-size: 13px; padding: 4px; vertical-align: top; border: 1px solid #333;  } ';

        $this->m_pdf->pdf->setTopMargin(80);
        $this->m_pdf->pdf->AddPage('P');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->relatorio_consolidado(true));

        $nome = 'Relatório Consolidado de Requisição de Pessoal';

        $this->m_pdf->pdf->Output($nome . '.pdf', 'D');
    }
}
