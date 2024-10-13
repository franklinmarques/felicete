<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Apontamento_controle_materiais extends MY_Controller
{
    public function ajax_list()
    {
        parse_str($this->input->post('busca'), $busca);
        $semestre = $busca['semestre'] ?? null;
        if (empty($semestre)) {
            $semestre = intval($busca['mes']) > 7 ? '2' : '1';
        }

        $sql = $this->db
            ->select('b.municipio, a.aluno, b.escola, b.ordem_servico, a.id')
            ->select(["CASE WHEN MONTH(e.data_substituicao1) < '{$busca['mes']}' || MONTH(e.data_substituicao2) < '{$busca['mes']}' THEN NULL ELSE f.cuidador END AS cuidador"], false)
            ->select(["CASE WHEN MONTH(e.data_substituicao1) <= '{$busca['mes']}' THEN g.nome ELSE NULL END AS cuidador_sub1"], false)
            ->select(["CASE WHEN MONTH(e.data_substituicao2) <= '{$busca['mes']}' THEN h.nome ELSE NULL END AS cuidador_sub2"], false)
            ->join('ei_alocacoes_escolas b', 'b.id = a.id_alocacao_escola')
            ->join('ei_alocacoes c', 'c.id = b.id_alocacao')
            ->join('ei_matriculados_turmas d', 'd.id_matriculado = a.id')
            ->join('ei_alocados_horarios e', 'e.id = d.id_alocado_horario')
            ->join('ei_alocados f', 'f.id = e.id_alocado AND f.id_alocacao_escola = b.id')
            ->join('usuarios g', 'g.id = e.id_cuidador_sub1', 'left')
            ->join('usuarios h', 'h.id = e.id_cuidador_sub2', 'left')
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->where('c.depto', $busca['depto'])
            ->where('c.id_diretoria', $busca['diretoria'])
            ->where('c.id_supervisor', $busca['supervisor'])
            ->where('c.ano', $busca['ano'])
            ->where('c.semestre', $semestre)
            ->group_by('a.id')
            ->get_compiled_select('ei_matriculados a');

        $config = ['search' => ['municipio', 'escola', 'ordem_servico', 'aluno']];
        $this->load->library('dataTables', $config);
        $output = $this->datatables->query($sql);

        $rowFrequencias = $this->db
            ->select('a.id_matriculado, a.status')
            ->select("DATE_FORMAT(a.data, '%d') AS dia", false)
            ->select('COUNT(b.id_frequencia) AS total_insumos', false)
            ->join('ei_controle_materiais b', 'b.id_frequencia = a.id', 'left')
            ->where_in('a.id_matriculado', array_column($output->data, 'id') + [0])
            ->where("DATE_FORMAT(a.data, '%Y-%m') =", "{$busca['ano']}-{$busca['mes']}")
            ->group_by('a.id')
            ->get('ei_frequencias a')
            ->result();

        $frequencias = [];
        $nomeDoStatus = [
            '' => 'Aluno presente',
            'AF' => 'Aluno faltou',
            'AI' => 'Aluno inativo',
        ];
        foreach ($rowFrequencias as $rowfrequencia) {
            $frequencias[$rowfrequencia->id_matriculado][intval($rowfrequencia->dia)] = [
                'status' => $rowfrequencia->status,
                'tipo' => $nomeDoStatus[$rowfrequencia->status] ?? null,
                'insumos' => $rowfrequencia->total_insumos,
            ];
        }

        $data = [];
        foreach ($output->data as $row) {
            $columns = [
                "<strong>Municipio:</strong> $row->municipio&emsp;
                <strong>Escola:</strong> $row->escola<br>
                <strong>Ordem de serviço:</strong> $row->ordem_servico 
                <strong>Cuidador(a):</strong> " . implode('; ', array_filter([$row->cuidador, $row->cuidador_sub1, $row->cuidador_sub2])),
                $row->aluno,
            ];
            for ($i = 1; $i <= 31; $i++) {
                $columns[] = $frequencias[$row->id][$i] ?? [];
            }
            $columns[] = $row->id;
            $data[] = $columns;
        }
        $output->data = $data;

        $this->load->library('Calendar');
        $diasSemana = $this->calendar->get_day_names('long');
        $semana = [];
        for ($i = 1; $i <= 7; $i++) {
            $semana[$i] = $diasSemana[date('w', mktime(0, 0, 0, $busca['mes'], $i, $busca['ano']))];
        }
        $nomeSemestre = '';
        if ($busca['mes'] == 7) {
            $nomeSemestre = " - $semestre&ordm; semestre";
        }
        $output->calendar = [
            'mes' => $busca['mes'],
            'ano' => $busca['ano'],
            'mes_ano' => $this->calendar->get_month_name($busca['mes']) . ' ' . $busca['ano'] . $nomeSemestre,
            'qtde_dias' => date('t', mktime(0, 0, 0, $busca['mes'], 1, $busca['ano'])),
            'semana' => $semana,
        ];

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $idMatriculado = $this->input->post('id_matriculado');
        $date = $this->input->post('date');

        $data = $this->db
            ->select('c.id AS id_frequencia, a.aluno, b.escola, b.municipio, b.ordem_servico, c.status')
            ->join('ei_alocacoes_escolas b', 'b.id = a.id_alocacao_escola')
            ->join('ei_frequencias c', "c.id_matriculado = a.id AND c.data = '$date'", 'left')
            ->where('a.id', $idMatriculado)
            ->get('ei_matriculados a')
            ->row();

        $qb = $this->db;
        if ($data->id_frequencia) {
            $qb->select('a.id, a.nome, a.tipo, IFNULL(b.qtde, 0) AS qtde, b.id_frequencia', false)
                ->join('ei_controle_materiais b', "b.id_insumo = a.id AND b.id_frequencia = '$data->id_frequencia'", 'left')
                ->join('ei_frequencias c', 'c.id = b.id_frequencia', 'left');
        } else {
            $qb->select('a.id, a.nome, a.tipo, 0 AS qtde', false);
        }
        $rows = $qb
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->order_by('a.id', 'asc')
            ->get('ei_insumos a')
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

        $data->qtde_insumos = $this->table->generate();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $data = $this->input->post();
        $id = $data['id'];
        $insumos = $data['qtde_insumos'];
        unset($data['id'], $data['qtde_insumos']);
        if (empty($insumos)) {
            $insumos = [];
        }
        if (strlen($data['status']) == 0) {
            $data['status'] = null;
        }

        $this->db->trans_start();

        if (array_filter($insumos) or $data['status']) {
            if ($id) {
                $this->db->update('ei_frequencias', $data, ['id' => $id]);
            } else {
                $this->db->insert('ei_frequencias', $data);
                $id = $this->db->insert_id();
            }

            $rows = $this->db
                ->select('id, id_insumo')
                ->where('id_frequencia', $id)
                ->get('ei_controle_materiais')
                ->result();

            $controleMaterial = [];
            foreach ($rows as $row) {
                $controleMaterial[$row->id_insumo] = $row->id;
            }
        } else {
            $this->db->delete('ei_frequencias', ['id' => $id]);
        }

        foreach ($insumos as $idInsumo => $qtde) {
            $data = [
                'id_frequencia' => $id,
                'id_insumo' => $idInsumo,
                'qtde' => $qtde,
            ];

            if (isset($controleMaterial[$idInsumo])) {
                if ($qtde > 0) {
                    $this->db->update('ei_controle_materiais', $data, ['id' => $controleMaterial[$idInsumo]]);
                } else {
                    $this->db->delete('ei_controle_materiais', ['id' => $controleMaterial[$idInsumo]]);
                }
            } elseif ($qtde > 0) {
                $this->db->insert('ei_controle_materiais', $data);
            }
        }

        $this->db->trans_complete();
        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $status = $this->db->delete('ei_frequencias', ['id' => $this->input->post('id')]);

        echo json_encode(['status' => $status !== false]);
    }
}
