<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recursos_apoio_cml extends MY_Controller
{
    public function index()
    {
        $empresa = $this->session->userdata('empresa');

        $arrDeptos = $this->db
            ->select('id, nome')
            ->where('id_empresa', $empresa)
            ->where('nome', 'ICOM')
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result();

        $deptos = array_column($arrDeptos, 'nome', 'id');

        if (count($deptos) === 1) {
            $arrAreas = $this->db
                ->select('a.id, a.nome')
                ->join('empresa_departamentos b', 'b.id = a.id_departamento')
                ->where_in('b.id', array_column($arrDeptos, 'id'))
                ->order_by('a.nome', 'asc')
                ->get('empresa_areas a')
                ->result();

            $areas = ['' => 'selecione...'] + array_column($arrAreas, 'nome', 'id');
        } else {
            $arrAreas = [];
            $areas = ['' => 'selecione...'];
        }

        if (count($deptos) === 1 and count($areas) > 1) {
            $arrSetores = $this->db
                ->select('a.id, a.nome')
                ->join('empresa_areas b', 'b.id = a.id_area')
                ->join('empresa_departamentos c', 'c.id = b.id_departamento')
                ->where_in('b.id', array_column($arrAreas, 'id'))
                ->where_in('c.id', array_column($arrDeptos, 'id'))
                ->order_by('a.nome', 'asc')
                ->get('empresa_setores a')
                ->result();

            $setores = ['' => 'selecione...'] + array_column($arrSetores, 'nome', 'id');
        } else {
            $setores = ['' => 'selecione...'];
        }

        $this->load->model('icom_alocado_model', 'IcomAlocadoModel');

        $nivelPerformance = [];
        foreach ($this->IcomAlocadoModel::NIVEIS_PERFORMANCE as $k => $nivel) {
            $nivelPerformance[] = '<strong>' . $k . '</strong> - ' . $nivel;
        }

        $areaAtual = $this->db
            ->select('id, ')
            ->where('nome', 'ICOM')
            ->get('empresa_areas')
            ->row();

        $setorAtual = $this->db
            ->select('id')
            ->where('nome', 'ICOM')
            ->get('empresa_setores')
            ->row();

        $rowSupervisores = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_setores b', 'b.id = a.id_setor OR b.nome = a.setor')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('a.status', 1)
            ->where('a.nivel_acesso', 10)
            ->where('b.id', $setorAtual->id ?? '')
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        $supervisores = ['' => 'Todos'] + array_column($rowSupervisores, 'nome', 'id');

        $this->load->model('Icom_apontamento_model', 'IcomApontamentoModel');

        $data = [
            'id_empresa' => $empresa,
            'tipo_evento' => ['' => 'selecione...'] + $this->IcomApontamentoModel::TIPOS_EVENTO,
            'nivel_performance' => implode('; ', $nivelPerformance),
            'deptos' => count($deptos) === 1 ? $deptos : ['' => 'selecione...'] + $deptos,
            'areas' => $areas,
            'setores' => $setores,
            'supervisores' => $supervisores,
            'depto_atual' => count($deptos) === 1 ? array_keys($deptos)[0] : '',
            'area_atual' => $areaAtual->id ?? '',
            'setor_atual' => $setorAtual->id ?? '',
            'meses' => [
                '01' => 'Janeiro',
                '02' => 'Fevereiro',
                '03' => 'Março',
                '04' => 'Abril',
                '05' => 'Maio',
                '06' => 'Junho',
                '07' => 'Julho',
                '08' => 'Agosto',
                '09' => 'Setembro',
                '10' => 'Outubro',
                '11' => 'Novembro',
                '12' => 'Dezembro',
            ],
        ];

        $this->load->model('icom_sp_ligacao_sac_model', 'IcomSpLigacaoSacModel');
        $this->load->model('icom_sp_item_model', 'IcomSpItemModel');

        $tipos = $this->IcomSpItemModel::TIPOS;

        $data['atendimentos'] = ['' => 'selecione...'] + $this->IcomSpLigacaoSacModel::TIPOS_ATENDIMENTO;
        $data['tipos_revezamento'] = array_intersect_key($tipos, array_flip([11]));
        $data['tipos_escala'] = array_intersect_key($tipos, array_flip([2, 3, 4, 5, 6, 7]));
        $data['tipos_pausa'] = array_intersect_key($tipos, array_flip([8, 9, 10]));
        $data['tipos_escalonamento'] = array_intersect_key($tipos, array_flip([12]));
        $data['tipos_script'] = $tipos;
        $data['tipos_manual'] = array_intersect_key($tipos, array_flip([1]));

        $estados = $this->db
            ->select('cod_uf, estado')
            ->order_by('estado', 'asc')
            ->get('estados')
            ->result_array();

        $data['estados'] = ['' => 'selecione...'] + array_column($estados, 'estado', 'cod_uf');
        $data['estados2'] = ['' => 'Todos'] + array_column($estados, 'estado', 'cod_uf');

        $this->load->view('icom/recursos_apoio_cml', $data);
    }

    //--------------------------------------------------------------------

    public function exportar_contatos()
    {
        $this->load->library('phpSpreadsheet');

        $this->phpspreadsheet->sheet->setCellValue('A1', 'Data');
        $this->phpspreadsheet->sheet->setCellValue('B1', 'Responsável');
        $this->phpspreadsheet->sheet->setCellValue('C1', 'E-mail');
        $this->phpspreadsheet->sheet->setCellValue('D1', 'Empresa');
        $this->phpspreadsheet->sheet->setCellValue('E1', 'Telefone');
        $this->phpspreadsheet->sheet->setCellValue('F1', 'Motivo da ligação');
        $this->phpspreadsheet->sheet->setCellValue('G1', 'Comercial');
        $this->phpspreadsheet->sheet->setCellValue('H1', 'Interesse?');

        $styleArray = [
            'font' => [
                'bold' => true,
                'color' => [
                    'rgb' => 'ffffff',
                ],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'rotation' => 90,
                'startColor' => [
                    'rgb' => '6c757d',
                ],
            ],
        ];

        $this->phpspreadsheet->sheet->getStyle('A1:H1')->applyFromArray($styleArray);

        $contatos = $this->db
            ->select('data, nome_responsavel, email, nome_empresa')
            ->select('telefone, motivo_ligacao, agente_comercial')
            ->select(["IF(possui_interesse = 1, 'Sim', 'Não') AS possui_interesse"], false)
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('data', 'asc')
            ->order_by('nome_responsavel', 'asc')
            ->get('icom_sp_contatos')
            ->result_array();

        $rows = 2;

        foreach ($contatos as $contato) {
            $this->phpspreadsheet->sheet->setCellValue('A' . $rows,
                \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel(strtotime($contato['data'])));
            $this->phpspreadsheet->sheet->getStyle('A' . $rows)
                ->getNumberFormat()
                ->setFormatCode(
                    \PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_DATE_DDMMYYYY
                );
            $this->phpspreadsheet->sheet->setCellValue('B' . $rows, $contato['nome_responsavel']);
            $this->phpspreadsheet->sheet->setCellValue('C' . $rows, $contato['email']);
            $this->phpspreadsheet->sheet->setCellValue('D' . $rows, $contato['nome_empresa']);
            $this->phpspreadsheet->sheet->setCellValue('E' . $rows, $contato['telefone']);
            $this->phpspreadsheet->sheet->setCellValue('F' . $rows, $contato['motivo_ligacao']);
            $this->phpspreadsheet->sheet->setCellValue('G' . $rows, $contato['agente_comercial']);
            $this->phpspreadsheet->sheet->setCellValue('H' . $rows, $contato['possui_interesse']);
            $rows++;
        }

        $fileName = 'arquivos/temp/Empresas_atendidas.xlsx';

        $this->phpspreadsheet->writer->save($fileName);
        header('Content-Type: application/vnd.ms-excel');

        redirect(base_url($fileName));
    }

    //--------------------------------------------------------------------

    public function exportar_ligacoes_sac()
    {
        $this->load->library('phpSpreadsheet');

        $this->phpspreadsheet->sheet->setCellValue('A1', 'Data');
        $this->phpspreadsheet->sheet->setCellValue('B1', 'Empresa');
        $this->phpspreadsheet->sheet->setCellValue('C1', 'Nº protocolo');
        $this->phpspreadsheet->sheet->setCellValue('D1', 'Telefone');
        $this->phpspreadsheet->sheet->setCellValue('E1', 'Atendimento');
        $this->phpspreadsheet->sheet->setCellValue('F1', 'Tipo de serviço/Motivo da ligação');

        $styleArray = [
            'font' => [
                'bold' => true,
                'color' => [
                    'rgb' => 'ffffff',
                ],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'rotation' => 90,
                'startColor' => [
                    'rgb' => '6c757d',
                ],
            ],
        ];

        $this->phpspreadsheet->sheet->getStyle('A1:H1')->applyFromArray($styleArray);

        $ligacoesSAC = $this->db
            ->select('data, nome_empresa, protocolo, telefone, atendimento, tipo_servico')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get('icom_sp_ligacoes_sac')
            ->result_array();

        $rows = 2;

        foreach ($ligacoesSAC as $ligacao) {
            $this->phpspreadsheet->sheet->setCellValue('A' . $rows,
                \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel(strtotime($ligacao['data'])));
            $this->phpspreadsheet->sheet->getStyle('A' . $rows)
                ->getNumberFormat()
                ->setFormatCode(
                    \PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_DATE_DDMMYYYY
                );
            $this->phpspreadsheet->sheet->setCellValue('B' . $rows, $ligacao['nome_empresa']);
            $this->phpspreadsheet->sheet->setCellValue('C' . $rows, $ligacao['protocolo']);
            $this->phpspreadsheet->sheet->setCellValue('D' . $rows, $ligacao['telefone']);
            $this->phpspreadsheet->sheet->setCellValue('E' . $rows, $ligacao['atendimento']);
            $this->phpspreadsheet->sheet->setCellValue('F' . $rows, $ligacao['tipo_servico']);
            $rows++;
        }

        $fileName = 'arquivos/temp/ligações_SAC.xlsx';

        $this->phpspreadsheet->writer->save($fileName);
        header('Content-Type: application/vnd.ms-excel');

        redirect(base_url($fileName));
    }

    //--------------------------------------------------------------------

    public function listar_contatos()
    {
        $sql = $this->db
            ->select('data, nome_responsavel, email, nome_empresa')
            ->select('telefone, motivo_ligacao, agente_comercial')
            ->select(["IF(possui_interesse = 1, 'Sim', 'Não') AS possui_interesse, id"], false)
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get_compiled_select('icom_sp_contatos');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                dateFormat($row->data),
                $row->nome_responsavel,
                $row->email,
                $row->nome_empresa,
                $row->telefone,
                $row->motivo_ligacao,
                $row->agente_comercial,
                $row->possui_interesse,
                '<button type="button" class="btn btn-info btn-sm" onclick="editContato(\'' . $row->id . '\')" title="Editar contato"><i class="glyphicon glyphicon-pencil"></i></button>
				 <button type="button" class="btn btn-danger btn-sm" onclick="deleteContato(\'' . $row->id . '\')" title="Excluir contato"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function listar_ligacoes()
    {
        $sql = $this->db
            ->select('data, nome_empresa, protocolo, telefone')
            ->select('atendimento, tipo_servico, id')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get_compiled_select('icom_sp_ligacoes_sac');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $this->load->model('icom_sp_ligacao_sac_model', 'IcomSpLigacaoSacModel');

        $atendimentos = $this->IcomSpLigacaoSacModel::TIPOS_ATENDIMENTO;

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                dateFormat($row->data),
                $row->nome_empresa,
                $row->protocolo,
                $row->telefone,
                $atendimentos[$row->atendimento] ?? null,
                $row->tipo_servico,
                '<button type="button" class="btn btn-info btn-sm" onclick="editLigacao(\'' . $row->id . '\')" title="Editar ligação"><i class="glyphicon glyphicon-pencil"></i></button>
				 <button type="button" class="btn btn-danger btn-sm" onclick="deleteLigacao(\'' . $row->id . '\')" title="Excluir ligação"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function editar_contato()
    {
        $this->load->model('icom_sp_contato_model', 'IcomSpContatoModel');

        $data = $this->IcomSpContatoModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpContatoModel->errors()]));
        }

        if ($data->data) {
            $data->data = date('d/m/Y', strtotime($data->data));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function salvar_contato()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomSpContato', $this->input->post());

        $this->load->model('icom_sp_contato_model', 'IcomSpContatoModel');

        $this->IcomSpContatoModel->setValidationLabel('data', 'Data');
        $this->IcomSpContatoModel->setValidationLabel('nome_responsavel', 'Responsável');
        $this->IcomSpContatoModel->setValidationLabel('nome_empresa', 'Empresa');
        $this->IcomSpContatoModel->setValidationLabel('telefone', 'Telefone');
        $this->IcomSpContatoModel->setValidationLabel('email', 'E-mail');
        $this->IcomSpContatoModel->setValidationLabel('motivo_ligacao', 'Motivo Ligação');
        $this->IcomSpContatoModel->setValidationLabel('agente_comercial', 'Agente Comercial');

        $this->IcomSpContatoModel->save($data) or exit(json_encode(['erro' => $this->IcomSpContatoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir_contato()
    {
        $this->load->model('icom_sp_contato_model', 'IcomSpContatoModel');

        $this->IcomSpContatoModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomSpContatoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function limpar_contatos()
    {
        $this->load->model('icom_sp_contato_model', 'IcomSpContatoModel');

        $this->IcomSpContatoModel->where('id_empresa', $this->session->userdata('empresa'))->delete() or exit(json_encode(['erro' => $this->IcomSpContatoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function editar_ligacao()
    {
        $this->load->model('icom_sp_ligacao_sac_model', 'IcomSpLigacaoSacModel');

        $data = $this->IcomSpLigacaoSacModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpLigacaoSacModel->errors()]));
        }

        if ($data->data) {
            $data->data = date('d/m/Y', strtotime($data->data));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function salvar_ligacao()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomSpLigacaoSac', $this->input->post());

        $this->load->model('icom_sp_ligacao_sac_model', 'IcomSpLigacaoSacModel');

        $this->IcomSpLigacaoSacModel->setValidationLabel('nome_empresa', 'Empresa');
        $this->IcomSpLigacaoSacModel->setValidationLabel('data', 'Data');
        $this->IcomSpLigacaoSacModel->setValidationLabel('protocolo', 'Protocolo');
        $this->IcomSpLigacaoSacModel->setValidationLabel('telefone', 'Telefone');
        $this->IcomSpLigacaoSacModel->setValidationLabel('atendimento', 'Atendimento');
        $this->IcomSpLigacaoSacModel->setValidationLabel('tipo_servico', 'Tipo de Serviço');

        $this->IcomSpLigacaoSacModel->save($data) or exit(json_encode(['erro' => $this->IcomSpLigacaoSacModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir_ligacao()
    {
        $this->load->model('icom_sp_ligacao_sac_model', 'IcomSpLigacaoSacModel');

        $this->IcomSpLigacaoSacModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomSpLigacaoSacModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function limpar_ligacoes_sac()
    {
        $this->load->model('icom_sp_ligacao_sac_model', 'IcomSpLigacaoSacModel');

        $this->IcomSpLigacaoSacModel->where('id_empresa', $this->session->userdata('empresa'))->delete() or exit(json_encode(['erro' => $this->IcomSpLigacaoSacModel->errors()]));

        echo json_encode(['status' => true]);
    }
}
