<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Propostas extends MY_Controller
{
    public function index()
    {
        $empresa = $this->session->userdata('empresa');

        $deptos = $this->db
            ->select('id, nome')
            ->where('id_empresa', $empresa)
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result();

        $produtos = $this->db
            ->select('b.id, b.nome')
            ->join('icom_produtos b', 'b.id = a.id_produto')
            ->where('b.id_empresa', $empresa)
            ->group_by('b.id')
            ->order_by('b.nome', 'asc')
            ->get('icom_modelos_propostas a')
            ->result();

        $this->load->model('icom_proposta_model', 'IcomPropostaModel');

        $data = [
            'status' => $this->IcomPropostaModel::STATUS,
            'deptos' => ['' => 'Todos'] + array_column($deptos, 'nome', 'id'),
            'areas' => ['' => 'Todas'],
            'setores' => ['' => 'Todos'],
            'produtos' => ['' => 'selecione...'] + array_column($produtos, 'nome', 'id'),
            'depto_atual' => '',
            'area_atual' => '',
            'setor_atual' => '',
        ];

        $this->load->view('icom/propostas', $data);
    }

    //--------------------------------------------------------------------

    public function filtrar_estrutura()
    {
        $depto = $this->input->post('id_depto');
        $area = $this->input->post('id_area');
        $setor = $this->input->post('id_setor');
        $cliente = $this->input->post('id_cliente');

        $data = $this->carregarEstrutura($depto, $area, $setor, $cliente, true);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function montar_estrutura()
    {
        $depto = $this->input->post('id_depto');
        $area = $this->input->post('id_area');
        $setor = $this->input->post('id_setor');
        $cliente = $this->input->post('id_cliente');

        $data = $this->carregarEstrutura($depto, $area, $setor, $cliente);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    private function carregarEstrutura($idDepto = null, $idArea = null, $idSetor = null,
                                       $idCliente = null, ?bool $todos = false): array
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

        $rowClientes = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->get('icom_clientes')
            ->result();

        $clientes = ['' => ($todos ? 'Todos' : 'selecione...')] + array_column($rowClientes, 'nome', 'id');

        return [
            'deptos' => form_dropdown('id_depto', $deptos, $idDepto, 'onchange="filtrar_alocacao();" class="form-control input-sm"'),
            'areas' => form_dropdown('id_area', $areas, $idArea, 'onchange="filtrar_alocacao();" class="form-control input-sm"'),
            'setores' => form_dropdown('id_setor', $setores, $idSetor, 'class="form-control input-sm"'),
            'clientes' => form_dropdown('id_cliente', $clientes, $idCliente, 'class="form-control input-sm"'),
        ];
    }

    //--------------------------------------------------------------------

    public function filtrar_modelos_propostas()
    {
        $rows = $this->db
            ->select('a.id, a.nome')
            ->join('icom_produtos b', 'b.id = a.id_produto')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('b.id', $this->input->post('id'))
            ->order_by('a.nome', 'asc')
            ->get('icom_modelos_propostas a')
            ->result();

        $modelos = ['' => 'selecione...'] + array_column($rows, 'nome', 'id');

        $data['modelos_propostas'] = form_dropdown('', $modelos, $this->input->post('id_modelo_proposta'));

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function listar()
    {
        parse_str($this->input->post('busca'), $busca);

        $qb = $this->db
            ->select('a.codigo_alfa, a.status, a.descricao, b.nome AS nome_cliente')
            ->select(["DATE_FORMAT(a.data_entrega, '%d/%m/%Y') AS data_entrega"], false)
            ->select(["FORMAT(a.valor, 2, 'de_DE') AS valor"], false)
            ->select(["FORMAT(a.margem_liquida, 2, 'de_DE') AS margem_liquida, a.codigo"], false)
            ->join('icom_clientes b', 'b.id = a.id_cliente')
            ->join('empresa_setores c', 'c.id = a.id_setor')
            ->join('empresa_areas d', 'd.id = c.id_area')
            ->join('empresa_departamentos e', 'e.id = d.id_departamento')
            ->where('b.id_empresa', $this->session->userdata('empresa'));
        if ($busca['id_depto']) {
            $qb->where('e.id', $busca['id_depto']);
        }
        if ($busca['id_area']) {
            $qb->where('d.id', $busca['id_area']);
        }
        if ($busca['id_setor']) {
            $qb->where('c.id', $busca['id_setor']);
        }
        if ($busca['id_cliente']) {
            $qb->where('b.id', $busca['id_cliente']);
        }
        $query = $qb->get('icom_propostas a');

        $config = ['search' => ['codigo', 'descricao', 'nome_cliente']];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $this->load->model('icom_proposta_model', 'IcomPropostaModel');

        $status = $this->IcomPropostaModel::STATUS;
        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->codigo_alfa,
                $status[$row->status] ?? null,
                $row->descricao,
                $row->nome_cliente,
                $row->data_entrega,
                $row->valor,
                $row->margem_liquida,
                '<button type="button" class="btn btn-sm btn-info" onclick="editProposta(\'' . $row->codigo . '\')" title="Editar proposta"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button type="button" class="btn btn-sm btn-danger" onclick="deleteProposta(\'' . $row->codigo . '\')" title="Excluir proposta"><i class="glyphicon glyphicon-trash"></i></button>
                 <button type="button" class="btn btn-sm btn-info" onclick="visualizar(\'' . $row->codigo . '\')" title="Visualizard descrições">Visualizar</button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function editar()
    {
        $this->load->model('icom_proposta_model', 'IcomPropostaModel');

        $data = $this->IcomPropostaModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomPropostaModel->errors()]));
        }

        $data->valor = number_format($data->valor, 2, ',', '.');

        if ($data->data_entrega) {
            $data->data_entrega = date('d/m/Y', strtotime($data->data_entrega));
        } else {
            $data->data_entrega = date('d/m/Y');
        }

        if ($data->data_evento) {
            $data->data_evento = date('d/m/Y', strtotime($data->data_evento));
        }

        if ($data->quantidade_horas) {
            $data->quantidade_horas = number_format($data->quantidade_horas, 2, ',', '.');
        }

        $data->custo_produto_servico = number_format($data->custo_produto_servico, 2, ',', '.');

        $data->custo_administrativo = number_format($data->custo_administrativo, 2, ',', '.');

        $data->impostos = number_format($data->impostos, 2, ',', '.');

        if ($data->margem_liquida) {
            $data->margem_liquida = number_format($data->margem_liquida, 2, ',', '.');
        }

        $idEstrutura = $this->db
            ->select('a.codigo, a.id_setor, c.id_area, d.id_departamento', false)
            ->join('icom_clientes b', 'b.id = a.id_cliente')
            ->join('empresa_setores c', 'c.id = a.id_setor', 'left')
            ->join('empresa_areas d', 'd.id = c.id_area', 'left')
            ->where('a.codigo', $data->codigo)
            ->get('icom_propostas a')
            ->row();

        $estrutura = $this->carregarEstrutura($idEstrutura->id_departamento, $idEstrutura->id_area, $idEstrutura->id_setor, $data->id_cliente);

        $data->deptos = $estrutura['deptos'];
        $data->areas = $estrutura['areas'];
        $data->setores = $estrutura['setores'];
        $data->clientes = $estrutura['clientes'];

        $modelosPropostas = $this->db
            ->select('a.id, a.nome')
            ->join('icom_produtos b', 'b.id = a.id_produto')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('a.id', $data->id_modelo_proposta)
            ->order_by('a.nome', 'asc')
            ->get('icom_modelos_propostas a')
            ->result();

        $modelos = ['' => 'selecione...'] + array_column($modelosPropostas, 'nome', 'id');

        $data->modelos_propostas = form_dropdown('', $modelos, $data->id_modelo_proposta);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function completar_descricoes()
    {
        $data = $this->db
            ->select('descricao_abertura, descricao_objeto')
            ->select('descricao_complemento, descricao_condicoes_pagamento')
            ->where('id', $this->input->post('id'))
            ->get('icom_modelos_propostas')
            ->row_array();

        if (empty($data)) {
            $data = [
                'descricao_abertura' => null,
                'descricao_objeto' => null,
                'descricao_complemento' => null,
                'descricao_condicoes_pagamento' => null,
            ];
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function salvar()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomProposta', $this->input->post());

        $this->load->model('icom_proposta_model', 'IcomPropostaModel');

        $this->IcomPropostaModel->setValidationRule('id_depto', 'required|is_natural_no_zero|max_length[11]');
        $this->IcomPropostaModel->setValidationRule('id_area', 'required|is_natural_no_zero|max_length[11]');
        $this->IcomPropostaModel->setValidationRule('id_setor', 'required|is_natural_no_zero|max_length[11]');

        $this->IcomPropostaModel->setValidationLabel('codigo', 'Cód. Proposta');
        $this->IcomPropostaModel->setValidationLabel('codigo_alfa', 'Cód. Alfa da Proposta');
        $this->IcomPropostaModel->setValidationLabel('descricao', 'Descrição Proposta');
        $this->IcomPropostaModel->setValidationLabel('id_depto', 'Departamento');
        $this->IcomPropostaModel->setValidationLabel('id_area', 'Área');
        $this->IcomPropostaModel->setValidationLabel('id_setor', 'Setor');
        $this->IcomPropostaModel->setValidationLabel('id_cliente', 'Cliente');
        $this->IcomPropostaModel->setValidationLabel('tipo', 'Tipo Proposta');
        $this->IcomPropostaModel->setValidationLabel('id_produto', 'Produto');
        $this->IcomPropostaModel->setValidationLabel('id_modelo_proposta', 'Modelo');
        $this->IcomPropostaModel->setValidationLabel('descricao_abertura', 'Abertura');
        $this->IcomPropostaModel->setValidationLabel('descricao_objeto', 'Objeto');
        $this->IcomPropostaModel->setValidationLabel('descricao_complemento', 'Complemento');
        $this->IcomPropostaModel->setValidationLabel('descricao_condicoes_pagamento', 'Condições de Pagamento');
        $this->IcomPropostaModel->setValidationLabel('data_evento', 'Data Evento');
        $this->IcomPropostaModel->setValidationLabel('quantidade_horas', 'Quantidade de horas');
        $this->IcomPropostaModel->setValidationLabel('local_evento', 'Local Evento');
        $this->IcomPropostaModel->setValidationLabel('data_entrega', 'Data Entrega');
        $this->IcomPropostaModel->setValidationLabel('probabilidade_fechamento', 'Probabilidade Fechamento');
        $this->IcomPropostaModel->setValidationLabel('valor', 'Valor');
        $this->IcomPropostaModel->setValidationLabel('detalhes', 'Detalhes Proposta');
        $this->IcomPropostaModel->setValidationLabel('status', 'Status');
        $this->IcomPropostaModel->setValidationLabel('custo_produto_servico', 'Custo Produto/Serviço');
        $this->IcomPropostaModel->setValidationLabel('custo_administrativo', 'Custo Administrativo');
        $this->IcomPropostaModel->setValidationLabel('impostos', 'Impostos');
        $this->IcomPropostaModel->setValidationLabel('margem_liquida', 'Margem Líquida');
        $this->IcomPropostaModel->setValidationLabel('margem_liquida_percentual', 'Margem Líquida Percentual');
        $this->IcomPropostaModel->setValidationLabel('arquivo', 'Anexar Proposta');

        $this->IcomPropostaModel->validate($data) or exit(json_encode(['erro' => $this->IcomPropostaModel->errors()]));

        unset($data->id_depto, $data->id_area);

        $this->IcomPropostaModel->skipValidation();

        $this->IcomPropostaModel->save($data) or exit(json_encode(['erro' => $this->IcomPropostaModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir()
    {
        $this->load->model('icom_proposta_model', 'IcomPropostaModel');

        $this->IcomPropostaModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomPropostaModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function relatorio($isPdf = false)
    {
        $data = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row_array();

        $estrutura = $this->db
            ->select('c.nome AS depto, b.nome AS area, a.nome AS setor')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->join('empresa_departamentos c', 'c.id = b.id_departamento')
            ->where('a.id', $this->input->get('setor'))
            ->get('empresa_setores a')
            ->row();

        $data['depto'] = $estrutura->depto;
        $data['area'] = $estrutura->area;
        $data['setor'] = $estrutura->setor;

        $data['rows'] = $this->db
            ->select("a.codigo, (CASE a.status WHEN 'A' THEN 'Aberta' WHEN 'G' THEN 'Ganha' WHEN 'P' THEN 'Perdida' END) AS status", false)
            ->select('b.nome AS nome_cliente, a.descricao')
            ->select('b.contato_principal, b.telefone_contato_principal, b.email_contato_principal')
            ->join('icom_clientes b', 'b.id = a.id_cliente')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('a.codigo', $this->uri->rsegment(3))
            ->order_by('a.codigo', 'asc')
            ->get('icom_propostas a')
            ->result();

        $this->load->library('Calendar');

        $data['mes_ano'] = $this->calendar->get_month_name(date('m')) . '/' . date('Y');

        $data['is_pdf'] = $isPdf;

        if ($data['is_pdf']) {
            return $this->load->view('icom/pdf_propostas', $data, true);
        }

        $this->load->view('icom/relatorio_propostas', $data);
    }

    //--------------------------------------------------------------------

    public function pdf()
    {
        $this->load->library('m_pdf');

        $stylesheet = '#propostas thead tr th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= '#propostas thead tr, #medicao tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= '#propostas tbody td { font-size: 11px; padding: 5px; } ';
        $stylesheet .= '#table thead th { font-size: 12px; padding: 5px; background-color: #f5f5f5;} ';
        $stylesheet .= '#table tbody td { font-size: 12px; padding: 5px; vertical-align: top; } ';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->relatorio(true));

        $this->load->library('Calendar');

        $mesAno = $this->calendar->get_month_name(date('m')) . '/' . date('Y');

        $this->m_pdf->pdf->Output('Relatório de Propostas_' . $mesAno . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function visualizar()
    {
        $data = $this->gerarPDF();

        echo $data;
    }

    //--------------------------------------------------------------------

    private function gerarPDF(?bool $isPdf = false): string
    {
        $data = $this->db
            ->select(['IFNULL(a.codigo_alfa, a.codigo) AS nome_codigo'], false)
            ->select('a.codigo, a.descricao, b.nome AS cliente')
            ->select(["DATE_FORMAT(a.data_entrega, '%d/%m/%Y') AS data_entrega"], false)
            ->select('e.nome AS depto, d.nome AS area, c.nome AS setor')
            ->select('a.descricao_abertura, a.descricao_objeto')
            ->select('a.descricao_complemento, a.descricao_condicoes_pagamento')
            ->join('icom_clientes b', 'b.id = a.id_cliente', 'left')
            ->join('empresa_setores c', 'c.id = a.id_setor', 'left')
            ->join('empresa_areas d', 'd.id = c.id_area', 'left')
            ->join('empresa_departamentos e', 'e.id = d.id_departamento', 'left')
            ->where('a.codigo', $this->input->get('codigo'))
            ->get('icom_propostas a')
            ->row();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Relatório não encontrado ou excluído recentemente.']));
        }

        $empresa = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $data->foto = 'imagens/usuarios/' . $empresa->foto;
        $data->foto_descricao = 'imagens/usuarios/' . $empresa->foto_descricao;
        $data->is_pdf = $isPdf;

        return $this->load->view('icom/pdf_modelo_proposta', $data, true);
    }

    //--------------------------------------------------------------------

    public function imprimir()
    {
        $this->load->library('m_pdf');

        $stylesheet = 'table.proposta thead th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= 'table.proposta thead th { padding: 5px; border-top: 1px solid #ddd; border-bottom: 2px solid #ddd; } ';
        $stylesheet .= 'table.proposta tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= 'table.proposta tbody tr th { font-size: 11px; padding: 2px; } ';
        $stylesheet .= 'table.proposta tbody td { font-size: 12px; padding: 1px; border-top: 1px solid #ddd;} ';
        $stylesheet .= 'table.proposta tbody td strong { font-weight: bold; } ';
        $stylesheet .= 'div.dados p strong { font-weight: bold; } ';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->gerarPDF(true));

        $row = $this->db
            ->select(['IFNULL(codigo_alfa, codigo) AS nome_codigo'], false)
            ->where('codigo', $this->input->get('codigo'))
            ->get('icom_propostas')
            ->row();

        $this->m_pdf->pdf->Output('Proposta Técnico-Comercial - ' . $row->nome_codigo . '.pdf', 'D');
    }
}
