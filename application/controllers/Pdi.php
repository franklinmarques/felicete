<?php

defined('BASEPATH') or exit('No direct script access allowed');

class PDI extends MY_Controller
{
    public function index()
    {
        $this->gerenciar();
    }

    //--------------------------------------------------------------------

    public function gerenciar()
    {
        $row = $this->db
            ->get_where('usuarios', ['id' => $this->uri->rsegment(3)])
            ->row();

        $data = [
            'id_usuario' => $row->id,
            'nome_usuario' => $row->nome,
            'funcao_usuario' => $row->funcao,
        ];

        $this->load->view('pdi', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $idUsuario = $this->input->post('id_usuario');

        $sql = $this->db
            ->select('nome, data_inicio, data_termino, id', false)
            ->where('id_usuario', $idUsuario)
            ->get_compiled_select('pdi');

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                dateFormat($row->data_inicio),
                dateFormat($row->data_termino),
                '<button class="btn btn-sm btn-info" onclick="editPdi(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deletePdi(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                 <a class="btn btn-sm btn-primary" href="' . site_url('pdi_desenvolvimento/gerenciar/' . $idUsuario . '/' . $row->id) . '"><i class="glyphicon glyphicon-plus"></i> Plano de desenvolvimento</a>
                 <a class="btn btn-sm btn-primary" href="' . site_url('pdi/relatorio/' . $row->id) . '"><i class="glyphicon glyphicon-list-alt"></i> Relatório</a>
                 <a class="btn btn-sm btn-info" href="' . site_url('pdi/pdf_relatorio/' . $row->id) . '" target="_blank"><i class="fa fa-print"></i> Imprimir</a>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(string $id = null)
    {
        $data = $this->db
            ->get_where('pdi', ['id' => $id])
            ->row();

        if ($data->data_inicio) {
            $dataFormatada = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_inicio)));
            $data->data_inicio = $dataFormatada;
        }
        if ($data->data_termino) {
            $dataFimFormatada = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_termino)));
            $data->data_termino = $dataFimFormatada;
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();

        if ($data['data_inicio']) {
            $data['data_inicio'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_inicio'])));
        }
        if ($data['data_termino']) {
            $data['data_termino'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_termino'])));
        }

        $status = (bool)$this->db->insert('pdi', $data);

        echo json_encode(['status' => $status]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->input->post();

        if ($data['data_inicio']) {
            $data['data_inicio'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_inicio'])));
        }
        if ($data['data_termino']) {
            $data['data_termino'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_termino'])));
        }

        $status = (bool)$this->db->update('pdi', $data, ['id' => $data['id']]);

        echo json_encode(['status' => $status]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete(string $id = null)
    {
        $status = (bool)$this->db->delete('pdi', ['id' => $id]);

        echo json_encode(['status' => $status]);
    }

    //--------------------------------------------------------------------

    public function relatorio(string $idPdi = null, ?bool $pdf = false)
    {
        if (empty($idPdi)) {
            $idPdi = $this->uri->rsegment(3);
        }

        $vars['foto'] = 'imagens/usuarios/' . $this->session->userdata('foto');
        $vars['foto_descricao'] = 'imagens/usuarios/' . $this->session->userdata('foto_descricao');

        $sql = "SELECT a.nome,
                       b.nome AS colaborador,
                       b.nome AS cargo,
                       b.funcao,
                       CONCAT_WS('/', b.depto, b.area, b.setor) AS depto,
                       DATE_FORMAT(a.data_inicio,'%d/%m/%Y') AS data_inicio, 
                       DATE_FORMAT(a.data_termino,'%d/%m/%Y') AS data_termino, 
                       DATE_FORMAT(curdate(),'%d/%m/%Y') AS data_atual, 
                       (case when curdate() between a.data_inicio and a.data_termino
                            then 'ok' 
                            else 'expirado' end) AS data_valida
                FROM pdi a
                LEFT JOIN usuarios b ON
                            b.id = a.id_usuario 
                LEFT JOIN funcionarios_cargos d ON
                            d.id_usuario = b.id 
                LEFT JOIN cargos c ON
                            c.id = d.id_cargo 
                LEFT JOIN pdi_desenvolvimento e ON
                          e.id_pdi = a.id
                WHERE a.id = '$idPdi'";

        $vars['dadosPDI'] = $this->db
            ->query($sql)
            ->row();

        $query = "SELECT competencia,
                         descricao,
                         expectativa,
                         resultado,
                         DATE_FORMAT(data_inicio,'%d/%m/%Y') AS data_inicio, 
                         DATE_FORMAT(data_termino,'%d/%m/%Y') AS data_termino, 
                         status
                 FROM pdi_desenvolvimento
                 WHERE id_pdi = '$idPdi' 
                 ORDER BY data_inicio ASC, 
                          data_termino ASC";

        $vars['itensPDI'] = $this->db->query($query)->result();

        $vars['is_pdf'] = $pdf;

        if ($pdf) {
            return $this->load->view('getpdi_relatorio', $vars, true);
        }

        $this->load->view('pdi_relatorio', $vars);
    }

    //--------------------------------------------------------------------

    public function pdf_relatorio()
    {
        $this->load->library('m_pdf');

        $stylesheet = 'table.pdi thead th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= 'table.pdi tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= 'table.pdi tbody tr th { font-size: 11px; padding: 2px; } ';
        $stylesheet .= 'table.pdi tbody tr:nth-child(2) td { border-top: 1px solid #ddd;} ';
        $stylesheet .= 'table.pdi tbody td { font-size: 12px; padding: 1px; border-top: 1px solid #ddd;} ';
        $stylesheet .= 'table.pdi tbody td strong { font-weight: bold; } ';

        $stylesheet .= 'table.desenvolvimento thead tr.success th { background-color: #dff0d8; }';
        $stylesheet .= 'table.desenvolvimento thead th { font-size: 12px; padding: 5px; border-bottom: 2px solid #ddd; } ';
        $stylesheet .= 'table.desenvolvimento thead tr.active td { background-color: #e5e5e5; }';
        $stylesheet .= 'table.desenvolvimento tbody td { font-size: 12px; padding: 5px; border-top: 1px solid #ddd; word-wrap: break-word;} ';
        $stylesheet .= 'table.desenvolvimento tbody td:nth-child(2) + td { text-align: center; }';
        $stylesheet .= 'table.desenvolvimento tbody td.success { background-color: #dff0d8; }';
        $stylesheet .= 'table.desenvolvimento tbody td.info { background-color: #d9edf7; }';
        $stylesheet .= 'table.desenvolvimento tbody td.warning { background-color: #fcf8e3; }';
        $stylesheet .= 'table.desenvolvimento tbody td.danger { background-color: #f2dede; }';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->relatorio($this->uri->rsegment(3), true));
        $this->m_pdf->pdf->SetHTMLFooter('<table style="width:100%; text-align: center; page-break-inside: avoid; font-size: 12px; padding: 5px;">
                <tr>
                    <td style="width:50%;">Data:_____/_____/__________</td>
                    <td>________________________________________</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Assinatura do colaborador</td>
                </tr>
                <tr>
                    <td colspan="2"><br><br><br></td>
                </tr>
            </table>
            <div style="border-top: 5px solid #ddd;"></div>');

        $sql = "SELECT b.nome 
                FROM pdi a 
                INNER JOIN usuarios b ON 
                           b.id = a.id_usuario 
                WHERE a.id = {$this->uri->rsegment(3)}";

        $row = $this->db->query($sql)->row();

        $this->m_pdf->pdf->Output('PDI-' . $row->nome . '.pdf', 'D');
    }
}
