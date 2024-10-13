<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Colaboradores extends MY_Controller
{
    public function index()
    {
        if ($this->session->userdata('tipo') == 'funcionario' and in_array($this->session->userdata('nivel'), [9, 10, 11])) {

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
                ->like('depto', 'Educação Inclusiva')
                ->get('usuarios')
                ->row();

            $data = $this->get_filtros_usuarios($filtro->depto);
        }

        $data['depto']['ICOM/Libras'] = 'ICOM/Libras';
        asort($data['depto']);

        $qb = $this->db;
        if ($this->session->userdata('tipo') == 'funcionario' and in_array($this->session->userdata('nivel'), [9, 10, 11])) {
            if (in_array($this->session->userdata('nivel'), [9, 10])) {
                $qb->select("depto, '' AS area, '' AS setor", false);
            } else {
                $qb->select('depto, area, setor');
            }
            $qb->where('id', $this->session->userdata('id'));
        } else {
            $qb->select("depto, '' AS area, '' AS setor", false)
                ->like('depto', 'Educação Inclusiva');
        }
        $status = $qb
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

        $this->load->view('pj/colaboradores', $data);
    }

    //--------------------------------------------------------------------

    public function filtrar()
    {
        $depto = $this->input->post('depto');
        $area = $this->input->post('area');
        $setor = $this->input->post('setor');
        $cargo = $this->input->post('cargo');
        $funcao = $this->input->post('funcao');

        $filtro = $this->get_filtros_usuarios($depto, $area, $setor, $cargo, $funcao);

        $data['area'] = form_dropdown('area', $filtro['area'], $area, 'class="form-control input-sm"');
        $data['setor'] = form_dropdown('setor', $filtro['setor'], $setor, 'class="form-control input-sm"');
        $data['cargo'] = form_dropdown('cargo', $filtro['cargo'], $cargo, 'class="form-control input-sm"');
        $data['funcao'] = form_dropdown('funcao', $filtro['funcao'], $funcao, 'class="form-control input-sm"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function listar()
    {
        parse_str($this->input->post('busca'), $busca);

        $qb = $this->db
            ->select('a.nome, b.nome AS funcao')
            ->select(["GROUP_CONCAT(DISTINCT c.nome ORDER BY c.nome ASC SEPARATOR ', ') AS documento"], false)
            ->select('MIN(c.data_inicio) AS data_inicio, MAX(c.data_termino) AS data_termino, a.id', false)
            ->select(["DATE_FORMAT(MIN(c.data_inicio), '%d/%m/%Y') AS data_inicio_de"], false)
            ->select(["DATE_FORMAT(MAX(c.data_termino), '%d/%m/%Y') AS data_termino_de"], false)
            ->join('empresa_funcoes b', 'b.id = a.id_funcao')
            ->join('usuarios_documentos c', 'c.id_usuario = a.id AND c.status_ativo = 1', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if (!empty($busca['status'])) {
            $qb->where('a.status', $busca['status']);
        }
        if (!empty($busca['depto'])) {
            if (strpos($busca['depto'], '/') !== false) {
                $qb->where_in('a.depto', explode('/', $busca['depto']));
            } else {
                $qb->where('a.depto', $busca['depto']);
            }
        }
        if (!empty($busca['area'])) {
            $qb->where('a.area', $busca['area']);
        }
        if (!empty($busca['setor'])) {
            $qb->where('a.setor', $busca['setor']);
        }
        if (!empty($busca['cargo'])) {
            $qb->where('a.cargo', $busca['cargo']);
        }
        if (!empty($busca['funcao'])) {
            $qb->where('a.funcao', $busca['funcao']);
        }
        if (!empty($busca['contrato'])) {
            $qb->where('a.contrato', $busca['contrato']);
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
                $row->funcao,
                $row->documento,
                $row->data_inicio_de,
                $row->data_termino_de,
                '<a class="btn btn-sm btn-primary" href="' . site_url('pj/colaboradores/editar_perfil/' . $row->id) . '" title="Edição rápida"><i class="fa fa-edit"></i> Edição rápida</a>
                 <button class="btn btn-sm btn-info" onclick="gerenciarContratos(\'' . $row->id . '\')" title="Gerenciar contratos"><i class="glyphicon glyphicon-plus"></i> Contratos</button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function editar_perfil()
    {
        $funcionario = $this->db
            ->where('id', $this->uri->rsegment(3, 0))
            ->get('usuarios')
            ->row();

        if (empty($funcionario)) {
            redirect(site_url('pj/colaboradores'));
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
            '7' => 'Afastado (aposentadoria)',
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

        $this->load->view('pj/colaborador', $data);
    }

    //--------------------------------------------------------------------

    public function salvar_perfil()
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
        $data['cnpj'] = $this->input->post('cnpj');
        $data['cpf'] = $this->input->post('cpf');
        $data['rg'] = $this->input->post('rg');
        $data['telefone'] = $this->input->post('telefone');
        $data['email'] = $this->input->post('email');
        $data['contrato'] = $this->input->post('contrato');
        $data['dataeditado'] = mdate('%Y-%m-%d %H:%i:%s');
        $data['status'] = $this->input->post('status');
        $data['nome_cartao'] = $this->input->post('nome_cartao');
        $data['valor_vt'] = $this->input->post('valor_vt');
        $data['nome_banco'] = $this->input->post('nome_banco');
        $data['agencia_bancaria'] = $this->input->post('agencia_bancaria');
        $data['conta_bancaria'] = $this->input->post('conta_bancaria');

        if (!$this->db->where('id', $funcionario->id)->update('usuarios', $data)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao editar funcionário, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Funcionário editado com sucesso', 'redireciona' => 1, 'pagina' => site_url('pj/colaboradores')]);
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

    //--------------------------------------------------------------------

    public function gerenciar_contratos()
    {
        $idUsuario = $this->input->post('id_usuario');

        $rowsCurriculos = $this->db
            ->select('id, nome, arquivo')
            ->where('id_usuario', $idUsuario)
            ->where('tipo', 1)
            ->order_by('nome', 'asc')
            ->get('usuarios_documentos')
            ->result();

        $idCurriculos = ['' => 'Novo CV...'] + array_filter(array_column($rowsCurriculos, 'nome', 'id'));

        $curriculos = ['' => 'selecione...'];
        foreach ($rowsCurriculos as $rowCurriculo) {
            $curriculos[convert_accented_characters($rowCurriculo->arquivo)] = $rowCurriculo->nome;
        }

        $rowsContratos = $this->db
            ->select('id, nome, arquivo')
            ->where('id_usuario', $idUsuario)
            ->where('tipo', 2)
            ->order_by('nome', 'asc')
            ->get('usuarios_documentos')
            ->result();

        $idContratos = ['' => 'Novo contrato...'] + array_filter(array_column($rowsContratos, 'nome', 'id'));

        $contratos = ['' => 'selecione...'];
        foreach ($rowsContratos as $rowContrato) {
            $contratos[convert_accented_characters($rowContrato->arquivo)] = $rowContrato->nome;
        }

        $data = [
            'curriculos' => form_dropdown('', $curriculos, ''),
            'contratos' => form_dropdown('', $contratos, ''),
            'id_curriculos' => form_dropdown('', $idCurriculos, ''),
            'id_contratos' => form_dropdown('', $idContratos, ''),
        ];

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function editar_contrato()
    {
        $data = $this->db
            ->select('id, nome, localidade, status_ativo')
            ->select(["DATE_FORMAT(data_inicio, '%d/%m/%Y') AS data_inicio"], false)
            ->select(["DATE_FORMAT(data_termino, '%d/%m/%Y') AS data_termino"], false)
            ->select(["TIME_FORMAT(qtde_horas_mensais, '%H:%i') AS qtde_horas_mensais"], false)
            ->select(["FORMAT(valor_hora_periodo, 2, 'de_DE') AS valor_hora_periodo"], false)
            ->select(["FORMAT(valor_mensal, 2, 'de_DE') AS valor_mensal"], false)
            ->where('id', $this->input->post('id'))
            ->get('usuarios_documentos')
            ->row();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Nenhum contrato encontrado.']));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function salvar_contrato()
    {
        if ($this->session->userdata('tipo') != 'empresa') {
            redirect(site_url('pj/colaboradores'));
        }

        $data = $this->input->post();
        $id = $data['id'];
        unset($data['id']);

        if ($data['id_usuario'] < 1) {
            exit(json_encode(['erro' => 'Erro ao salvar arquivo, id do colaborador não identificado.']));
        }

        $contratoExistente = $this->db
            ->where('id !=', $id)
            ->where('nome', $data['nome'])
            ->get('usuarios_documentos')
            ->num_rows();

        if ($contratoExistente) {
            exit(json_encode(['erro' => 'O campo Nome já está sendo utilizado em outro C.V. ou Contrato.']));
        }

        if (strlen($data['data_inicio']) > 0) {
            $data['data_inicio'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_inicio'])));
        }
        if (strlen($data['data_termino']) > 0) {
            $data['data_termino'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_termino'])));
        }
        if (strlen($data['valor_hora_periodo']) > 0) {
            $data['valor_hora_periodo'] = str_replace(['.', ','], ['', '.'], $data['valor_hora_periodo']);
        }
        if (strlen($data['valor_mensal']) > 0) {
            $data['valor_mensal'] = str_replace(['.', ','], ['', '.'], $data['valor_mensal']);
        }
        if (!isset($data['status_ativo'])) {
            $data['status_ativo'] = null;
        }

        if (isset($_FILES['arquivo']['tmp_name']) and !empty($_FILES['arquivo']['tmp_name'])) {
            $config['upload_path'] = './arquivos/documentos/colaborador/';
            $config['allowed_types'] = 'pdf';
            $config['max_size'] = '102400';

            $this->load->library('upload', $config);
            $_FILES['arquivo']['name'] = utf8_encode($_FILES['arquivo']['name']);

            if ($this->upload->do_upload('arquivo')) {
                $foto = $this->upload->data();
                $data['arquivo'] = $foto['file_name'];

                if ($foto['file_ext'] === '.doc' || $foto['file_ext'] === '.docx') {
                    shell_exec('unoconv -f pdf ' . $config['upload_path'] . $foto['file_name']);
                    $data['arquivo'] = $foto['raw_name'] . '.pdf';
                    unlink($config['upload_path'] . $foto['file_name']);
                }

            } else {
                exit(json_encode(['erro' => 'Erro no upload do arquivo: ' . $this->upload->display_errors()]));
            }
        }

        $this->db->trans_start();
        if ($id) {
            $this->db->update('usuarios_documentos', $data, ['id' => $id]);
        } else {
            $this->db->insert('usuarios_documentos', $data);
        }
        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => 'Erro ao salvar o arquivo.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir_contrato()
    {
        $data = $this->db
            ->select('id, arquivo')
            ->where('id', $this->input->post('id'))
            ->get('usuarios_documentos')
            ->row();

        $this->db->trans_start();
        $this->db->delete('usuarios_documentos', ['id' => $data->id]);

        $urlArquivo = './arquivos/documentos/colaborador/' . $data->arquivo;

        if (is_file($urlArquivo)) {
            if (!unlink($urlArquivo)) {
                exit(json_encode(['erro' => 'Não foi possível excluir o arquivo.']));
            }
        }

        $this->db->trans_complete();

        echo json_encode(['status' => true]);
    }
}
