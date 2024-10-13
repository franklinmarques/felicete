<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Pesquisa_avaliados extends MY_Controller
{
    public function index()
    {
        $this->gerenciar();
    }

    //--------------------------------------------------------------------

    public function gerenciar()
    {
        $sql = "SELECT a.id
                FROM pesquisa a 
                INNER JOIN pesquisa_modelos b ON 
                           b.id = a.id_modelo 
                WHERE a.id = {$this->uri->rsegment(3)}";

        $pesquisa = $this->db->query($sql)->row();

        if (empty($pesquisa)) {
            show_404();
        }

        $empresa = $this->session->userdata('empresa');
        $arrSql = ['depto', 'area', 'setor', 'cargo', 'funcao'];

        $data = array_combine($arrSql, array_pad([], count($arrSql), []));

        foreach ($arrSql as $field) {
            $sql = "SELECT TRIM($field) AS $field 
                    FROM usuarios 
                    WHERE id_empresa = '$empresa' AND
                     	  status = 1 AND NOT
                          ($field IS NULL OR $field = '')
                    GROUP BY $field";

            $rows = $this->db->query($sql)->result_array();

            $data[$field] = ['' => 'Todos'];
            foreach ($rows as $row) {
                $data[$field][$row[$field]] = $row[$field];
            }
        }

        $data['id_empresa'] = $empresa;
        $data['pesquisa'] = $pesquisa->id;

        $avaliadores = $this->db
            ->select('nome, id')
            ->where('id_empresa', $data['id_empresa'])
            ->where('status', 1)
            ->order_by('nome', 'asc')
            ->get('usuarios')
            ->result();

        $data['avaliadores'] = [];
        foreach ($avaliadores as $avaliador) {
            $data['avaliadores'][$avaliador->id] = $avaliador->nome;
        }

        $data['avaliado'] = ['' => 'selecione...'] + $data['avaliadores'];

        $this->load->view('pesquisa_avaliados', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $id = null)
    {
        if (empty($id)) {
            $id = $this->session->userdata('empresa');
        }

        $sql = "SELECT b.nome, 
                       CONCAT_WS('/', trim(b.cargo), trim(b.funcao)) AS cargo,
                       CONCAT_WS('/', trim(b.depto), trim(b.area), trim(b.setor)) AS depto,
                       a.id
                FROM pesquisa_avaliados a
                INNER JOIN usuarios b ON 
                           b.id = a.id_avaliado
                INNER JOIN pesquisa c ON 
                           c.id = a.id_pesquisa
                INNER JOIN pesquisa_modelos d ON 
                           d.id = c.id_modelo AND 
                           d.tipo = 'P'
                WHERE a.id_pesquisa = '$id'";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->cargo,
                $row->depto,
                '<button class="btn btn-sm btn-info" title="Editar" onclick="editParticipante(\'' . $row->id . '\')"><i class="glyphicon glyphicon-plus"></i> Entrevistados</button>
                 <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteParticipante(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                 <a class="btn btn-sm btn-primary" href="' . site_url('pesquisa_avaliados/relatorio/' . $row->id) . '/1" title="Relatório consolidado"><i class="glyphicon glyphicon-list-alt"></i> R. Cons.</a>
                 <a class="btn btn-sm btn-primary" href="' . site_url('pesquisa_avaliados/relatorio/' . $row->id) . '/2" title="Relatório individual" ><i class="glyphicon glyphicon-list-alt"></i> R. Ind.</a>
                 <a class="btn btn-sm btn-primary" href="' . site_url('pesquisa/status/' . $id) . '" title="Status"><i class="glyphicon glyphicon-info-sign"></i> Status</a>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(string $id = null)
    {
        $row = $this->db
            ->get_where('pesquisa_avaliados', ['id' => $id])
            ->row();

        $data['id'] = $row->id;
        $data['avaliado'] = $row->id_avaliado;

        $avaliadores = $this->db
            ->get_where('pesquisa_avaliadores', ['id_avaliado' => $row->id])
            ->result();

        $data['avaliadores'] = [];
        foreach ($avaliadores as $avaliador) {
            $data['avaliadores'][] = $avaliador->id_avaliador;
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_avaliados(string $id = null)
    {
        $sql = "SELECT a.id 
                FROM usuarios a
                INNER JOIN pesquisa_avaliados b ON 
                           b.id_avaliado = a.id
                WHERE a.id_empresa = '{$this->session->userdata('empresa')}' AND 
                      b.id_pesquisa = '$id'
                ORDER BY nome ASC";

        $avaliados = $this->db->query($sql)->result();

        $data = [];
        foreach ($avaliados as $avaliado) {
            $data[] = $avaliado->id;
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_avaliadores()
    {
        $where = array_filter($this->input->post());
        $selecionados = '';
        if (isset($where['selecionados'])) {
            $selecionados = explode(',', $where['selecionados']);
            unset($where['selecionados']);
        }

        $qb = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'));
        foreach ($where as $k => $value) {
            $qb->where($k, $value);
        }
        if ($selecionados) {
            $qb->or_where_in('id', $selecionados);
        }
        $rows = $qb
            ->order_by('nome', 'ASC')
            ->get('usuarios')
            ->result();

        $options = [];
        foreach ($rows as $row) {
            $options[$row->id] = $row->nome;
        }

        $data['avaliado'] = form_dropdown('avaliado', ['' => 'selecione...'] + $options, '', 'class="form-control filtro input-sm"');
        $data['avaliadores'] = form_multiselect('avaliadores', $options, [], 'size="10" id="avaliadores" class="demo2"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $avaliadores = $this->input->post('avaliadores');
        if (empty($avaliadores)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Nenhum avaliador incluso']));
        }

        $data['id_pesquisa'] = $this->input->post('pesquisa');
        $data['id_avaliado'] = $this->input->post('avaliado');
        if (empty($data['id_avaliado'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Nenhum avaliado incluso']));
        }

        $this->db->trans_begin();

        $this->db->query($this->db->insert_string('pesquisa_avaliados', $data));

        $pesquisa = $data['id_pesquisa'];
        $avaliado = $this->db->insert_id();

        if ($this->db->trans_status()) {
            foreach ($avaliadores as $avaliador) {
                $data = [
                    'id_pesquisa' => $pesquisa,
                    'id_avaliado' => $avaliado,
                    'id_avaliador' => $avaliador,
                ];

                $this->db->query($this->db->insert_string('pesquisa_avaliadores', $data));
            }
        }

        $status = $this->db->trans_status();
        if ($status === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $avaliadores = $this->input->post('avaliadores');
        if (empty($avaliadores)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Nenhum avaliador incluso']));
        }

        $data['id'] = $this->input->post('id');
        $data['id_pesquisa'] = $this->input->post('pesquisa');
        $data['id_avaliado'] = $this->input->post('avaliado');

        $this->db->trans_begin();

        $this->db->query($this->db->update_string('pesquisa_avaliados', $data, ['id' => $data['id']]));

        if ($this->db->trans_status()) {
            $strAvaliadores = implode(',', $avaliadores);

            $delete = "DELETE FROM pesquisa_avaliadores 
                       WHERE id_avaliado = {$data['id']} AND 
                             id_avaliador NOT IN ($strAvaliadores)";

            $this->db->query($delete);

            $select = "SELECT id, id_avaliador 
                       FROM pesquisa_avaliadores 
                       WHERE id_avaliado = {$data['id']}";

            $rows = $this->db->query($select)->result();

            $arrAvaliadores = [];
            foreach ($rows as $row) {
                $arrAvaliadores[$row->id] = $row->id_avaliador;
            }

            $keysAvaliadores = array_flip($arrAvaliadores);
            $avaliado = $data['id'];
            $pesquisa = $data['id_pesquisa'];

            foreach ($avaliadores as $avaliador) {
                $data = [
                    'id_avaliado' => $avaliado,
                    'id_pesquisa' => $pesquisa,
                    'id_avaliador' => $avaliador,
                ];

                if (in_array($avaliador, $arrAvaliadores)) {
                    $where = ['id' => $keysAvaliadores[$avaliador]];

                    $this->db->query($this->db->update_string('pesquisa_avaliadores', $data, $where));
                } else {
                    $this->db->query($this->db->insert_string('pesquisa_avaliadores', $data));
                }
            }
        }

        $status = $this->db->trans_status();
        if ($status === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete(string $id = null)
    {
        $status = $this->db->delete('pesquisa_avaliados', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function relatorio(string $idPerfil = null, string $tipo = '1', ?bool $pdf = false)
    {
        if (empty($idPerfil)) {
            $idPerfil = $this->uri->rsegment(3);
        }

        $data['empresa'] = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $sql = "SELECT a.id, 
                       b.nome, 
                       b.tipo, 
                       DATE_FORMAT(a.data_inicio, '%d/%m/%Y') AS data_inicio, 
                       DATE_FORMAT(a.data_termino, '%d/%m/%Y') AS data_termino
                FROM pesquisa a 
                INNER JOIN pesquisa_modelos b ON 
                           b.id = a.id_modelo 
                INNER JOIN pesquisa_avaliados c ON 
                           c.id_pesquisa = a.id
                INNER JOIN usuarios d ON
                           d.id = c.id_avaliado
                WHERE c.id = '$idPerfil'";

        $row = $this->db->query($sql)->row();

        $data['pesquisa'] = $row;

        $sql2 = "SELECT c.id,
                        d.nome,
                        d.funcao,
                        CONCAT_WS('/', d.depto, d.area, d.setor) AS depto,
                        DATE_FORMAT(d.data_admissao, '%d/%m/%Y') AS data_admissao
                 FROM pesquisa a 
                 INNER JOIN pesquisa_modelos b ON 
                            b.id = a.id_modelo 
                 INNER JOIN pesquisa_avaliados c ON 
                            c.id_pesquisa = a.id
                 INNER JOIN usuarios d ON
                            d.id = c.id_avaliado
                 WHERE c.id = '$idPerfil'";

        $avaliado = $this->db->query($sql2)->row();

        $data['avaliado'] = $avaliado;

        $sql3 = "SELECT a.id,
                        c.nome
                 FROM pesquisa_avaliadores a 
                 INNER JOIN pesquisa_avaliados b ON 
                            b.id = a.id_avaliado 
                 INNER JOIN usuarios c ON
                           c.id = a.id_avaliador
                 WHERE b.id = '$idPerfil'";

        $rows2 = $this->db->query($sql3)->result();

        $avaliadores = [];
        foreach ($rows2 as $row2) {
            $avaliadores[$row2->id] = $row2->nome;
        }
        $data['avaliadores'] = $avaliadores;

        if ($tipo == 2) {
            $sql4 = "SELECT a.id,
                            b.nome,
                            b.funcao,
                            CONCAT_WS('/', b.depto, b.area, b.setor) AS depto,
                            DATE_FORMAT(b.data_admissao, '%d/%m/%Y') AS data_admissao
                     FROM pesquisa_avaliadores a 
                     INNER JOIN usuarios b ON
                                b.id = a.id_avaliador
                     WHERE a.id = '{$rows2[0]->id}'";

            $selcionado = $this->db->query($sql4)->row();

            $data['selecionado'] = $selcionado;
        }

        $data['is_pdf'] = $pdf;

        if ($pdf) {
            $avaliador = $this->input->get('avaliador');

            $data['data'] = $this->getRelatorio($idPerfil, $avaliador);
            $data['omitirAvaliadores'] = $this->input->get('omitirAvaliadores');

            return $this->load->view('getpesquisa_relatorio', $data, true);
        }

        $this->load->view('pesquisa_relatorio', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_relatorio(string $id = null)
    {
        $idAvaliador = $this->input->post('avaliador');

        $data = $this->getRelatorio($id, $idAvaliador);

        $output = [
            'draw' => $this->input->post('draw'),
            'data' => $data,
        ];

        if ($idAvaliador) {
            $sql = "SELECT b.funcao,
                           CONCAT_WS('/', b.depto, b.area, b.setor) AS depto,
                           DATE_FORMAT(b.data_admissao, '%d/%m/%Y') AS data_admissao
                    FROM pesquisa_avaliadores a 
                    INNER JOIN usuarios b ON
                               b.id = a.id_avaliador
                    WHERE a.id = '$idAvaliador'";

            $row = $this->db->query($sql)->row();

            $output['selecionado'] = $row;
        }
        //output to json format
        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    private function getRelatorio(?int $id, ?int $idAvaliador): array
    {
        if ($idAvaliador) {
            $avaliadores = 1;
            $strAvaliadores = (string)$idAvaliador;
        } else {
            $sql2 = "SELECT a.id
                     FROM pesquisa_avaliadores a 
                     INNER JOIN pesquisa_avaliados b ON 
                                b.id = a.id_avaliado 
                     WHERE b.id = '$id'";

            $rows = $this->db->query($sql2)->result();

            $arrAvaliadores = [];
            foreach ($rows as $row) {
                $arrAvaliadores[] = $row->id;
            }
            $avaliadores = count($arrAvaliadores);
            $strAvaliadores = implode(',', $arrAvaliadores);
        }

        $sql3 = "SELECT a.id,
                        a.pergunta 
                 FROM pesquisa_perguntas a 
                 INNER JOIN pesquisa_modelos b ON 
                            b.id = a.id_modelo 
                 INNER JOIN pesquisa c ON
                            c.id_modelo = b.id
                 INNER JOIN pesquisa_avaliados d ON 
                            d.id_pesquisa = c.id
                 WHERE d.id = '$id' AND 
                       (a.id_categoria IS NULL OR a.id_categoria = 0)";

        $perguntas = $this->db->query($sql3)->result();

        $data = [];

        foreach ($perguntas as $pergunta) {

            $sql = "SELECT a.id, 
                           a.alternativa, 
                           a.peso, 
                           (CASE (SELECT count(d.id_alternativa) 
                                  FROM pesquisa_resultados d 
                                  WHERE d.id_avaliador IN ($strAvaliadores) AND 
                                        d.id_pergunta = b.id) 
                                WHEN 0 THEN null 
                                ELSE COUNT(c.id_avaliador) END) AS consolidado
                    FROM pesquisa_alternativas a
                    INNER JOIN pesquisa_modelos a2 ON 
                              a2.id = a.id_modelo
                    LEFT JOIN pesquisa_perguntas b ON 
                               b.id = a.id_pergunta OR 
                               (a.id_pergunta IS NULL AND b.id_modelo = a2.id)
                    LEFT JOIN pesquisa_resultados c ON 
                              c.id_pergunta = b.id AND c.id_alternativa = a.id AND 
                              c.id_avaliador IN ($strAvaliadores) 
                    WHERE b.id = '$pergunta->id' 
                    GROUP BY a.id";

            $alternativas = $this->db->query($sql)->result();

            foreach ($alternativas as $alternativa) {
                $data[] = [
                    $pergunta->pergunta,
                    $alternativa->alternativa,
                    $alternativa->peso,
                    $alternativa->consolidado !== null && $alternativa->consolidado > 0 ? $alternativa->peso : null,
                    $alternativa->consolidado,
                    $alternativa->consolidado !== null ? round($alternativa->consolidado / $avaliadores * 100, 2) : null,
                ];
            }
        }

        return $data;
    }

    //--------------------------------------------------------------------

    public function pdf_relatorio()
    {
        $this->load->library('m_pdf');

        $stylesheet = 'table.pesquisa thead th { font-size: 11px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= 'table.pesquisa tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= 'table.pesquisa tbody tr th { font-size: 11px; padding: 2px; } ';
        $stylesheet .= 'table.pesquisa tbody tr:nth-child(2) td { border-top: 1px solid #ddd;} ';
        $stylesheet .= 'table.pesquisa tbody td { font-size: 11px; padding: 5px; border-top: 1px solid #ddd;} ';
        $stylesheet .= 'table.pesquisa tbody td strong { font-weight: bold; } ';

        $stylesheet .= 'table.resultado tr th, table.resultado tr td { font-size: 11px; padding: 5px; } ';
        $stylesheet .= 'table.resultado thead tr th { background-color: #f5f5f5; } ';
        $stylesheet .= 'table.resultado thead tr th.text-center { width: auto; } ';
        $stylesheet .= 'table.resultado tbody tr th { background-color: #dff0d8; } ';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->relatorio($this->uri->rsegment(3), $this->uri->rsegment(4), true));

        $sql = "SELECT d.nome, 
                       CASE b.tipo
                       WHEN 'C' THEN 'Clima Organizacional'
                       WHEN 'P' THEN 'Perfil Profissional'
                       WHEN 'M' THEN 'Perfil Profissional'
                       WHEN 'E' THEN 'Personalidade-Eneagrama'
                       WHEN 'D' THEN 'Personalidade-DISC'
                       WHEN 'N' THEN 'Potencial-NineBox'
                       ELSE 'Pesquisa' END AS tipo
                FROM pesquisa a 
                INNER JOIN pesquisa_modelos b ON 
                           b.id = a.id_modelo
                INNER JOIN pesquisa_avaliados c ON 
                           c.id_pesquisa = a.id
                INNER JOIN usuarios d ON 
                           d.id = c.id_avaliado
                WHERE c.id = {$this->uri->rsegment(3)}";

        $row = $this->db->query($sql)->row();

        $this->m_pdf->pdf->Output($row->tipo . ' - ' . $row->nome . '.pdf', 'D');
    }
}
