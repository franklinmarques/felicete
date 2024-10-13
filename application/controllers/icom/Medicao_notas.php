<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Medicao_notas extends MY_Controller
{
    public function index()
    {
        $data = [
            'id_usuario' => $this->session->userdata('id'),
            'nome_usuario' => $this->session->userdata('nome'),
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
            ]
        ];

        $this->load->view('icom/medicao_notas', $data);
    }

    //--------------------------------------------------------------------

    public function listar_medicao()
    {
        parse_str($this->input->post('filtro'), $filtro);

        $empresa = $this->session->userdata('empresa');
        $mes = $this->input->post('mes');
        $ano = $this->input->post('ano');
        $dataInicio = $filtro['data_inicio'];
        $dataTermino = $filtro['data_termino'];
        $colaborador = $filtro['profissional'];

        $qb = $this->db
            ->select('b.nome, a.data_hora, a.turno_evento, a.latitude, a.longitude', false)
            ->select('a.saldo_horas, a.saldo_horas_2, a.banco_horas, a.descontos_folha', false)
            ->select(['IFNULL(a.tipo_evento_entrada, a.turno_evento) AS tipo_evento_entrada, a.tipo_evento_saida'], false)
            ->select('a.justificativa, IFNULL(a.aceite_justificativa, a.modo_automatico) AS status')
            ->select('a.data_aceite, c.nome AS usuario_aceite, a.observacoes_aceite')
            ->select('a.aceite_justificativa, a.id, a.id_usuario')
            ->select(["IF(a.modo_automatico, 'Automática', 'Manual') AS modo_automatico"], false)
            ->select(["IF(a.entrada_automatica, 'A', 'M') AS entrada_automatica"], false)
            ->select(["IF(a.saida_automatica, 'A', 'M') AS saida_automatica"], false)
            ->select(["DATE_FORMAT(IFNULL(a.data_hora_entrada, a.data_hora), '%d/%m') AS data"], false)
            ->select(["TIME_FORMAT(IFNULL(a.data_hora_entrada, a.data_hora), '%H:%i') AS hora_entrada"], false)
            ->select(["DATE_FORMAT(a.data_hora_saida, '%d/%m') AS data_saida"], false)
            ->select(["TIME_FORMAT(a.data_hora_saida, '%H:%i') AS hora_saida"], false)
            ->select(["TIME_FORMAT(SEC_TO_TIME(TIMESTAMPDIFF(SECOND, IFNULL(a.data_hora_entrada, a.data_hora), a.data_hora_saida)), '%H:%i') AS total_horas"], false)
            ->select(["DATE_FORMAT(a.data_aceite, '%d/%m/%Y %H:%i') AS data_tratamento"], false)
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->join('usuarios c', 'c.id = a.id_usuario_aceite', 'left')
            ->group_start()
            ->where('b.id', $empresa)
            ->or_where('b.id_empresa', $empresa)
            ->group_end();
        if (!empty($dataInicio) or !empty($dataTermino)) {
            if (!empty($dataInicio)) {
                $dataInicio = date('Y-m-d 00:00:00', strtotime(str_replace('/', '-', $dataInicio)));
                $qb->where('a.data_hora >=', $dataInicio);
            }
            if (!empty($dataTermino)) {
                $dataTermino = date('Y-m-d 23:59:59', strtotime(str_replace('/', '-', $dataTermino)));
                $qb->where('a.data_hora <=', $dataTermino);
            }
        } else {
            $qb->where('YEAR(a.data_hora)', $ano)
                ->where('MONTH(a.data_hora)', $mes);
        }
        if (!empty($colaborador)) {
            $qb->where('a.id_usuario', $colaborador);
        }
        $query = $qb->get_compiled_select('usuarios_apontamentos_horas_2 a');

        $this->load->library('dataTables', ['search' => ['nome']]);

        $output = $this->datatables->query($query);

        $this->load->model('usuario_apontamento_hora_2_model', 'UsuarioApontamentoHora2Model');

        $turnoEvento = array_keys($this->UsuarioApontamentoHora2Model::TURNOS_EVENTO);
        $turnoEvento = array_combine($turnoEvento, $turnoEvento);

        $this->load->helper('time');

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->data,
                $row->hora_entrada,
                isset($turnoEvento[$row->tipo_evento_entrada]) ? $turnoEvento[$row->tipo_evento_entrada] . ' - ' . $row->entrada_automatica : null,
                $row->data_saida,
                $row->hora_saida,
                isset($turnoEvento[$row->tipo_evento_saida]) ? $turnoEvento[$row->tipo_evento_saida] . ' - ' . $row->saida_automatica : null,
                $row->total_horas,
                timeSimpleFormat($row->saldo_horas_2),
                timeSimpleFormat($row->banco_horas),
                timeSimpleFormat($row->descontos_folha),
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function listar_notas_fiscais()
    {
        parse_str($this->input->post('filtro'), $filtro);
        $ano = $this->input->post('ano');
        $semestre = $this->input->post('semestre');
        $mes = $this->input->post('mes');
        $idMes = intval($mes) - ($semestre > 1 ? 6 : 0);

        $timestampInicio = strtotime(str_replace('/', '-', $filtro['data_inicio']));
        $anoMesInicio = date('Y.m', $timestampInicio);

        $timestampTermino = strtotime(str_replace('/', '-', $filtro['data_termino']));
        $anoMesTermino = date('Y.m', $timestampTermino);

        $this->load->library('calendar');

        $nomeMes = $this->calendar->get_month_name($mes);

        $qb = $this->db
            ->select("'$nomeMes' AS mes")
            ->select('a.valor_total_pagto, a.nota_fiscal_pagto, a.data_emissao_pagto')
            ->select('a.codigo_alfa_pagto, a.status_pagto, a.id')
            ->select(["DATE_FORMAT(a.data_emissao_pagto, '%d/%m/%Y') AS data_emissao_pagto_de"], false)
            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->group_by('a.id');
        if (!empty($filtro['profissional'])) {
            $qb->where('a.id_usuario', $filtro['profissional']);
        }
        if (!empty($filtro['escola'])) {
            $qb->where('c.id_escola', $filtro['escola']);
        }
        if (!empty($filtro['data_inicio']) or !empty($filtro['data_termino'])) {
            if (!empty($filtro['data_inicio'])) {
                $qb->where("CAST(CONCAT(b.ano, '.', 'b.mes') AS DECIMAL(4,2)) >=", $anoMesInicio);
            }
            if (!empty($filtro['data_termino'])) {
                $qb->where("CAST(CONCAT(b.ano, '.', 'b.mes') AS DECIMAL(4,2)) >=", $anoMesTermino);
            }
        } else {
            $qb->where('b.ano', $ano)
                ->where('b.mes', $mes);
        }
        $sql = $qb->get_compiled_select('icom_alocados a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $this->load->model('icom_alocado_model', 'IcomAlocadoModel');

        $statusPagamento = $this->IcomAlocadoModel::STATUS_PAGTO;

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->mes,
                number_format($row->valor_total_pagto, 2, ',', '.'),
                $row->nota_fiscal_pagto,
                $row->data_emissao_pagto_de,
                $row->codigo_alfa_pagto,
                $statusPagamento[$row->status_pagto] ?? null,
                '<button class="btn btn-sm btn-info" onclick="editNotaFiscal(\'' . $row->id . '\', \'' . $idMes . '\')" title="Editar nota fiscal"><i class="glyphicon glyphicon-pencil"></i></button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function editar_nota_fiscal()
    {
        $data = $this->db
            ->select('id, nota_fiscal_pagto, codigo_alfa_pagto, status_pagto')
            ->select(["DATE_FORMAT(data_emissao_pagto, '%d/%m/%Y') AS data_emissao_pagto"], false)
            ->where('id', $this->input->post('id'))
            ->get('icom_alocados')
            ->row();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Nota fiscal não encontrada.']));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function atualizar_nota_fiscal()
    {
        $post = $this->input->post();
        $id = $post['id'];

        $this->load->library('entities');
        $data = $this->entities->create('IcomAlocado', $post);

        if (strlen($data->nota_fiscal_pagto) == 0) {
            $data->nota_fiscal_pagto = null;
        }
        if (strlen($data->data_emissao_pagto) == 0) {
            $data->data_emissao_pagto = null;
        }
        if (strlen($data->codigo_alfa_pagto) == 0) {
            $data->codigo_alfa_pagto = null;
        }
        if (strlen($data->status_pagto) == 0) {
            $data->status_pagto = null;
        }

        $this->load->model('icom_alocado_model', 'IcomAlocadoModel');

        $this->IcomAlocadoModel->setValidationLabel('nota_fiscal_pagto', 'Número Nota');
        $this->IcomAlocadoModel->setValidationLabel('data_emissao_pagto', 'Data Emissão');
        $this->IcomAlocadoModel->setValidationLabel('codigo_alfa_pagto', 'Código Alfa');
        $this->IcomAlocadoModel->setValidationLabel('status_pagto', 'Status');

        $this->IcomAlocadoModel->update($id, $data) or exit(json_encode(['erro' => $this->IcomAlocadoModel->errors()]));

        echo json_encode(['status' => true]);

    }
}
