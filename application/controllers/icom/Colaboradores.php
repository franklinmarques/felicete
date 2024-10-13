<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Colaboradores extends MY_Controller
{
    public function index()
    {
        $empresa = $this->session->userdata('empresa');

        $deptos = $this->db
            ->select('id, nome')
            ->where('id_empresa', $empresa)
            ->where('nome', 'ICOM')
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result();

        $areas = $this->db
            ->select('id, nome')
            ->where_in('id_departamento', array_column($deptos, 'id'))
            ->order_by('nome', 'asc')
            ->get('empresa_areas')
            ->result();

        $setores = $this->db
            ->select('id, nome')
            ->where_in('id_area', array_column($areas, 'id'))
            ->order_by('nome', 'asc')
            ->get('empresa_setores')
            ->result();

        $data = [
            'id_empresa' => $empresa,
            'deptos' => array_column($deptos, 'nome', 'id'),
            'areas' => ['' => 'Todas'] + array_column($areas, 'nome', 'id'),
            'setores' => ['' => 'Todos'] + array_column($setores, 'nome', 'id'),
            'depto_atual' => '',
            'area_atual' => '',
            'setor_atual' => '',
        ];

        $this->load->view('icom/colaboradores', $data);
    }

    //--------------------------------------------------------------------

    public function filtrar_estrutura()
    {
        $depto = $this->input->post('id_depto');
        $area = $this->input->post('id_area');
        $setor = $this->input->post('id_setor');

        $data = $this->carregarEstrutura($depto, $area, $setor, true);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function montar_estrutura()
    {
        $depto = $this->input->post('id_depto');
        $area = $this->input->post('id_area');
        $setor = $this->input->post('id_setor');

        $data = $this->carregarEstrutura($depto, $area, $setor);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    private function carregarEstrutura(?string $idDepto = null, ?string $idArea = null, ?string $idSetor = null, ?bool $todos = false): array
    {
        $rowDeptos = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result();

        $deptos = ['' => ($todos ? 'Todos' : 'selecione...')] + array_column($rowDeptos, 'nome', 'id');

        $rowAreas = $this->db
            ->select('id, nome')
            ->where('id_departamento', $idDepto)
            ->order_by('nome', 'asc')
            ->get('empresa_areas')
            ->result();

        $areas = ['' => ($todos ? 'Todas' : 'selecione...')] + array_column($rowAreas, 'nome', 'id');

        $rowSetores = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->where('a.id_area', $idArea)
            ->where('b.id_departamento', $idDepto)
            ->order_by('a.nome', 'asc')
            ->get('empresa_setores a')
            ->result();

        $setores = ['' => ($todos ? 'Todos' : 'selecione...')] + array_column($rowSetores, 'nome', 'id');

        return [
            'deptos' => form_dropdown('id_depto', $deptos, $idDepto, 'onchange="filtrar_alocacao();" class="form-control input-sm"'),
            'areas' => form_dropdown('id_area', $areas, $idArea, 'onchange="filtrar_alocacao();" class="form-control input-sm"'),
            'setores' => form_dropdown('id_setor', $setores, $idSetor, 'class="form-control input-sm"'),
        ];
    }

    //--------------------------------------------------------------------

    public function listar()
    {
        parse_str($this->input->post('busca'), $busca);

        $qb = $this->db
            ->select(["a.nome, CONCAT_WS('/', b.nome, c.nome, d.nome) AS estrutura"], false)
            ->select('e.nome AS funcao, a.id')
            ->join('empresa_departamentos b', 'b.id = a.id_depto')
            ->join('empresa_areas c', 'c.id = a.id_area')
            ->join('empresa_setores d', 'd.id = a.id_setor')
            ->join('empresa_funcoes e', 'e.id = a.id_funcao')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where_in('a.status', [USUARIO_ATIVO, USUARIO_EM_EXPERIENCIA]);
        if ($busca['id_depto']) {
            $qb->where('b.id', $busca['id_depto']);
        }
        if ($busca['id_area']) {
            $qb->where('c.id', $busca['id_area']);
        }
        if ($busca['id_setor']) {
            $qb->where('d.id', $busca['id_setor']);
        }
        $query = $qb
            ->group_by('a.id')
            ->get('usuarios a');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->estrutura,
                $row->funcao,
                '<a class="btn btn-sm btn-primary" href="' . site_url('icom/colaboradores/editar/' . $row->id) . '" title="Edição rápida"><i class="glyphicon glyphicon-pencil"></i> Edição rápida</a>
                 <a class="btn btn-sm btn-primary" href="' . site_url('icom/colaboradores/editar/' . $row->id) . '" title="Treinamentos"><i class="glyphicon glyphicon-list-alt"></i> Treinamentos</a>
                 <a class="btn btn-sm btn-primary" href="' . site_url('icom/colaboradores/editar/' . $row->id) . '" title="PDIs"><i class="glyphicon glyphicon-list-alt"></i> PDIs</a>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function editar()
    {
        $funcionario = $this->db
            ->get_where('usuarios', ['id' => $this->uri->rsegment(3)])
            ->row();

        if (empty($funcionario)) {
            redirect(site_url('icom/colaboradores'));
        }

        if ($funcionario->hash_acesso) {
            $data['hash_acesso'] = json_decode($funcionario->hash_acesso);
        } else {
            $funcionario->hash_acesso = 'null';
        }

        $dataFormatada = date('d/m/Y', strtotime(str_replace('-', '/', $funcionario->data_admissao)));
        $funcionario->data_admissao = $dataFormatada;
        $dataFormatada2 = date('d/m/Y', strtotime(str_replace('-', '/', $funcionario->data_demissao)));
        $funcionario->data_demissao = $dataFormatada2;

        $funcionario->banco_horas_icom = $this->db
            ->query("SELECT TIME_FORMAT('$funcionario->banco_horas_icom', '%H:%i') AS hora")
            ->row()->hora;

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
        $data['tipo_conta_bancaria'] = [
            '' => 'selecione...',
            'C' => 'Corrente',
            'P' => 'Poupança',
        ];
        $data['pessoa_conta_bancaria'] = [
            '' => 'selecione...',
            'F' => 'Pessoa física',
            'J' => 'Pessoa jurídica',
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

        $this->load->view('icom/colaborador_perfil', $data);
    }

    //--------------------------------------------------------------------

    public function salvar()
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
        $data['email'] = $this->input->post('email');
        $data['senha'] = $this->input->post('senha');
        $data['data_admissao'] = $this->input->post('data_admissao');
        if (strlen($data['data_admissao'])) {
            $data['data_admissao'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_admissao'])));
        } else {
            $data['data_admissao'] = null;
        }
        $data['data_demissao'] = $this->input->post('data_demissao');
        if (strlen($data['data_demissao'])) {
            $data['data_demissao'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_demissao'])));
        } else {
            $data['data_demissao'] = null;
        }
        $data['senha'] = $this->input->post('senha');
        $data['confirmar_senha'] = $this->input->post('confirmar_senha');
        if (strlen($data['senha']) > 0 or strlen($data['confirmar_senha']) > 0) {
            if ($data['senha'] !== $data['confirmar_senha']) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo senha deve ser igual ao campo Confirmar Senha!']));
            }
            $this->load->library('auth');
            $data['senha'] = $this->auth->encryptPassword($data['senha']);
        } else {
            unset($data['senha']);
        }
        unset($data['confirmar_senha']);
        $data['nome_banco'] = $this->input->post('nome_banco');
        $data['agencia_bancaria'] = $this->input->post('agencia_bancaria');
        $data['conta_bancaria'] = $this->input->post('conta_bancaria');
        $data['tipo_conta_bancaria'] = $this->input->post('tipo_conta_bancaria');
        $bancoHorasICOM = $this->input->post('banco_horas_icom');
        $data['banco_horas_icom'] = $this->db
            ->query("SELECT TIME('$bancoHorasICOM') AS hora")
            ->row()->hora;

        if ($this->db->where('id', $funcionario->id)->update('usuarios', $data) == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao editar funcionário, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Funcionário editado com sucesso', 'redireciona' => 1, 'pagina' => site_url('icom/colaboradores')]);
    }

    //--------------------------------------------------------------------

    public function pdf()
    {
        $data['empresa'] = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $busca = $this->input->get();

        $qb = $this->db
            ->select(["a.nome, CONCAT_WS('/', b.nome, c.nome, d.nome) AS estrutura"], false)
            ->select(["DATE_FORMAT(a.data_admissao, '%d/%m/%Y') AS data_admissao"], false)
            ->select('e.nome AS funcao, a.id')
            ->join('empresa_departamentos b', 'b.id = a.id_depto')
            ->join('empresa_areas c', 'c.id = a.id_area')
            ->join('empresa_setores d', 'd.id = a.id_setor')
            ->join('empresa_funcoes e', 'e.id = a.id_funcao')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if (!empty($busca['id_depto'])) {
            $qb->where('b.id', $busca['id_depto']);
        }
        if (!empty($busca['id_area'])) {
            $qb->where('c.id', $busca['id_area']);
        }
        if (!empty($busca['id_setor'])) {
            $qb->where('d.id', $busca['id_setor']);
        }
        $data['colaboradores'] = $qb
            ->group_by('a.id')
            ->get('usuarios a')
            ->result();

        $this->load->library('m_pdf');

        $stylesheet = '#table thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5;} ';
        $stylesheet .= '#table tbody td { font-size: 12px; padding: 4px; vertical-align: top; } ';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->load->view('icom/colaboradores_pdf', $data, true));

        $this->m_pdf->pdf->Output('Colaboradores.pdf', 'D');
    }
}
