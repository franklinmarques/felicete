<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Apontamento_materiais extends MY_Controller
{
    public function ajax_list()
    {
        $empresa = $this->session->userdata('empresa');
        parse_str($this->input->post('busca'), $busca);

        $sql = "SELECT a.id,
                       b.municipio,
                       x.escola,
                       e.id_supervisor,
                       (CASE x.turno 
                             WHEN 'M' THEN 1
                             WHEN 'T' THEN 2
                             WHEN 'N' THEN 3
                             ELSE 0 END) AS id_turno,
                       a.aluno,
                       a.id_alocacao,
                       x.turno
                 FROM cd_alocacoes b
                 INNER JOIN cd_alocados x
                            ON b.id = x.id_alocacao
                 INNER JOIN cd_diretorias c ON 
                            c.nome = b.diretoria AND 
                            c.depto = b.depto AND 
                            c.id_empresa = b.id_empresa AND 
                            c.municipio = b.municipio
                 INNER JOIN cd_escolas d ON 
                            d.id_diretoria = c.id
                 INNER JOIN cd_supervisores e ON 
                            e.id_escola = d.id
                 INNER JOIN usuarios f ON
                            f.id = e.id_supervisor
                            AND f.nome = b.supervisor
                 LEFT JOIN cd_matriculados a 
                           ON a.id_alocacao = b.id
                           AND a.escola = x.escola
                           AND a.turno = x.turno
                           AND a.status IN ('A','N')
                 WHERE c.id_empresa = '$empresa'
                       AND DATE_FORMAT(b.data, '%Y-%m') = '{$busca['ano']}-{$busca['mes']}'";
        if ($busca['depto']) {
            $sql .= " AND c.depto = '{$busca['depto']}'";
        }
        $sql .= " AND c.id = '{$busca['diretoria']}'";
        if ($busca['supervisor']) {
            $sql .= " AND e.id_supervisor = '{$busca['supervisor']}'";
        }
        $sql .= ' GROUP BY b.municipio, x.escola, x.turno, a.aluno, a.turno 
                  ORDER BY a.escola ASC, a.turno, a.aluno ASC';

        $config = ['search' => ['s.escola', 's.aluno']];
        $this->load->library('dataTables', $config);

        $output = $this->datatables->query($sql);

        $matriculados = array_filter(array_column($output->data, 'id'));

        $frequencias = $this->db
            ->select('a.id, a.id_matriculado, a.status')
            ->select(["DATE_FORMAT(a.data, '%e') AS dia"], false)
            ->select('COUNT(c.id) AS qtde_consumo', false)
            ->join('cd_matriculados b', 'b.id = a.id_matriculado AND a.data <= NOW()')
            ->join('cd_consumos c', 'c.id_frequencia = a.id', 'left')
            ->where_in('b.id', count($matriculados) > 0 ? $matriculados : [0])
            ->group_by(['b.id', 'a.id'])
            ->get('cd_frequencias a')
            ->result();

        $apontamento = [];
        foreach ($frequencias as $frequencia) {
            $apontamento[$frequencia->id_matriculado][$frequencia->dia] = [
                $frequencia->id,
                $frequencia->status,
                $frequencia->qtde_consumo,
            ];
        }

        $data = [];

        foreach ($output->data as $row) {
            $rowData = [
                $row->id,
                $row->municipio,
                $row->escola,
                $row->id_supervisor,
                $row->turno,
                $row->aluno,
                $row->id_alocacao,
            ];
            for ($i = 1; $i <= 31; $i++) {
                $rowData[] = $apontamento[$row->id][$i] ?? [];
            }

            $data[] = $rowData;
        }

        $this->load->library('Calendar');
        $diasSemana = $this->calendar->get_day_names('long');
        $semana = [];
        for ($i = 1; $i <= 7; $i++) {
            $semana[$i] = $diasSemana[date('w', mktime(0, 0, 0, $busca['mes'], $i, $busca['ano']))];
        }

        $output->calendar = [
            'mes' => $busca['mes'],
            'ano' => $busca['ano'],
            'mes_ano' => $this->calendar->get_month_name($busca['mes']) . ' ' . $busca['ano'],
            'qtde_dias' => date('t', mktime(0, 0, 0, $busca['mes'], 1, $busca['ano'])),
            'semana' => $semana,
        ];

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $idFrequencia = $this->input->post('id_frequencia');

        $qb = $this->db;
        if ($idFrequencia) {
            $qb->select('a.id, a.nome, a.tipo, IFNULL(b.qtde, 0) AS qtde', false)
                ->join('cd_consumos b', "b.id_insumo = a.id AND b.id_frequencia = '$idFrequencia'", 'left');
        } else {
            $qb->select('a.id, a.nome, a.tipo, 0 AS qtde', false);
        }
        $rows = $qb
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->order_by('a.id', 'asc')
            ->get('cd_insumos a')
            ->result();

        $this->load->library('table');
        $this->table->set_template([
            'table_open' => '<table class="table table-condensed" style="width: 100%;">',
        ]);

        if (count($rows) > 0) {
            foreach ($rows as $row) {
                $this->table->add_row(
                    $row->nome, form_input([
                    'name' => "qtde_insumos[$row->id]",
                    'value' => $row->qtde,
                    'type' => 'number',
                    'class' => 'form-control qtde_insumos text-right input-sm',
                    'style' => 'width: 100px;',
                ]), $row->tipo);
            }
        } else {
            $this->table->add_row('<span class="text-center">Nenhum insumo encontrado.</span>');
        }

        $data['qtde_insumos'] = $this->table->generate();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $data = $this->input->post();
        $id = $data['id'];
        $insumos = $data['qtde_insumos'];
        unset($data['id'], $data['qtde_insumos']);

        $this->db->trans_start();

        if (array_filter($insumos) or !empty($data['status'])) {
            if ($id) {
                $this->db->update('cd_frequencias', $data, ['id' => $id]);
            } else {
                $this->db->insert('cd_frequencias', $data);
                $id = $this->db->insert_id();
            }

            $rows = $this->db
                ->select('id, id_insumo')
                ->where('id_frequencia', $id)
                ->get('cd_consumos')
                ->result();
            $consumo = [];
            foreach ($rows as $row) {
                $consumo[$row->id_insumo] = $row->id;
            }
        } else {
            $this->db->delete('cd_frequencias', ['id' => $id]);
        }

        foreach ($insumos as $idInsumo => $qtde) {
            $data = [
                'id_frequencia' => $id,
                'id_insumo' => $idInsumo,
                'qtde' => $qtde,
            ];

            if (isset($consumo[$idInsumo])) {
                if ($qtde > 0) {
                    $this->db->update('cd_consumos', $data, ['id' => $consumo[$idInsumo]]);
                } else {
                    $this->db->delete('cd_consumos', ['id' => $consumo[$idInsumo]]);
                }
            } elseif ($qtde > 0) {
                $this->db->insert('cd_consumos', $data);
            }
        }

        $this->db->trans_complete();
        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $status = $this->db->delete('cd_frequencias', ['id' => $this->input->post('id')]);

        echo json_encode(['status' => $status !== false]);
    }
}
