<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recursos_apoio_sp_ligacoes_sac extends MY_Controller
{
    public function exportar_todas()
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

    public function remover_todas()
    {
        $this->load->model('icom_sp_ligacao_sac_model', 'IcomSpLigacaoSacModel');

        $this->IcomSpLigacaoSacModel->where('id_empresa', $this->session->userdata('empresa'))->delete() or exit(json_encode(['erro' => $this->IcomSpLigacaoSacModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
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

    public function ajax_edit()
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

    public function ajax_save()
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

    public function ajax_delete()
    {
        $this->load->model('icom_sp_ligacao_sac_model', 'IcomSpLigacaoSacModel');

        $this->IcomSpLigacaoSacModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomSpLigacaoSacModel->errors()]));

        echo json_encode(['status' => true]);
    }
}
