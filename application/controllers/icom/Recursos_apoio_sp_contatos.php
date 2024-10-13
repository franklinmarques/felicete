<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recursos_apoio_sp_contatos extends MY_Controller
{
    public function exportar_todos()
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

    public function remover_todos()
    {
        $this->load->model('icom_sp_contato_model', 'IcomSpContatoModel');

        $this->IcomSpContatoModel->where('id_empresa', $this->session->userdata('empresa'))->delete() or exit(json_encode(['erro' => $this->IcomSpContatoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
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

    public function ajax_edit()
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

    public function ajax_save()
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

    public function ajax_delete()
    {
        $this->load->model('icom_sp_contato_model', 'IcomSpContatoModel');

        $this->IcomSpContatoModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomSpContatoModel->errors()]));

        echo json_encode(['status' => true]);
    }
}
