<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Apontamento_totalizacao extends MY_Controller
{
    public function editar_pagamento_prestadores()
    {
        $data = $this->montarPlanilhaPagamentoPrestadores();
        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function aprovar_pagamento_prestadores()
    {
        $data = [
            'data_aprovacao_pagto' => date('Y-m-d H:i:s'),
            'id_usuario_aprovador_pagto' => $this->session->userdata('id'),
        ];

        $this->load->model('icom_alocacao_model', 'IcomAlocacaoModel');

        if ($this->IcomAlocacaoModel->update($this->input->post('id'), $data) == false) {
            exit(json_encode(['erro' => $this->IcomAlocacaoModel->errors()]));
        }

        $data['nome_aprovador_pagto'] = $this->session->userdata('nome');
        $data['data_aprovacao_pagto'] = datetimeFormat($data['data_aprovacao_pagto'], true);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function salvar_pagamento_prestadores()
    {
        $recalculado = $this->input->post('recalculado');
        if ($recalculado) {
            $data = $this->db
                ->select('d.id, a.id_alocacao, a.id AS id_alocado, a.nome_usuario')
                ->select('a.desconto_folha, a.qtde_horas_pagto, a.valor_total_pagto')
                ->select(["(CASE c.categoria WHEN 'MEI' THEN c.qtde_horas_mei WHEN 'CLT' THEN c.qtde_meses_clt END) AS qtde_horas_mes"], false)
                ->select('a.id_usuario_aprovador_pagto, a.nome_aprovador_pagto, a.data_aprovacao_pagto')
                ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
                ->join('icom_postos c', 'c.id_usuario = a.id_usuario AND c.id_setor = b.id_setor', 'left')
                ->join('icom_alocados_pagamentos d', 'd.id_alocacao = b.id AND d.id_alocado = a.id', 'left')
                ->where('a.id_alocacao', $this->input->post('id'))
                ->group_by('a.id')
                ->get('icom_alocados a')
                ->result();
        } else {
            $data = $this->db
                ->select('d.id, a.id_alocacao, a.id AS id_alocado, a.nome_usuario')
                ->select(['IFNULL(d.desconto_folha, a.desconto_folha) AS desconto_folha'], false)
                ->select(["IFNULL(d.qtde_horas_mes, (CASE c.categoria WHEN 'MEI' THEN c.qtde_horas_mei WHEN 'CLT' THEN c.qtde_meses_clt END)) AS qtde_horas_mes"], false)
                ->select(['IFNULL(d.qtde_horas_pagto, a.qtde_horas_pagto) AS qtde_horas_pagto'], false)
                ->select(['IFNULL(d.valor_total_pagto, a.valor_total_pagto) AS valor_total_pagto'], false)
                ->select('a.id_usuario_aprovador_pagto, a.nome_aprovador_pagto, a.data_aprovacao_pagto')
                ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
                ->join('icom_postos c', 'c.id_usuario = a.id_usuario AND c.id_setor = b.id_setor', 'left')
                ->join('icom_alocados_pagamentos d', 'd.id_alocacao = b.id AND d.id_alocado = a.id', 'left')
                ->where('a.id_alocacao', $this->input->post('id'))
                ->group_by('a.id')
                ->get('icom_alocados a')
                ->result();
        }

        $this->db->trans_start();
        if ($data) {
            $this->load->model('icom_alocacao_model', 'IcomAlocacaoModel');

            $alocacao = [
                'data_aprovacao_pagto' => strToDate($this->input->post('data_aprovacao_pagto')),
                'id_usuario_aprovador_pagto' => $this->input->post('id_usuario_aprovador_pagto'),
            ];
            $this->IcomAlocacaoModel->update($this->input->post('id'), $alocacao);
        }

        $this->load->model('icom_alocado_pagamento_model', 'IcomAlocadoPagamentoModel');

        foreach ($data as $row) {
            $this->IcomAlocadoPagamentoModel->save($row);
        }
        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => $this->IcomAlocadoPagamentoModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function pdf_pagamento_prestadores()
    {
        $this->load->library('m_pdf');

        $stylesheet = '#table thead tr th { border-top: 4px solid #ddd; padding-top: 8px; } ';
        $stylesheet .= '#table { border-bottom: 1px solid #ddd; } ';
        $stylesheet .= '#periodo { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#periodo thead th { font-size: 11px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '#periodo tbody td { font-size: 11px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';
        $stylesheet .= 'p strong { font-weight: bold; }';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);

        $data = $this->montarPlanilhaPagamentoPrestadores(true);
        $this->m_pdf->pdf->writeHTML($data['planilha']);

        $this->m_pdf->pdf->Output("PP-{$data['nome_aprovador_pagto']} - {$data['mesAno']}.pdf", 'D');
    }

    //--------------------------------------------------------------------

    private function montarPlanilhaPagamentoPrestadores(?bool $isPdf = false): array
    {
        if ($this->input->post_get('id')) {
            $this->load->model('icom_alocacao_model', 'IcomAlocacaoModel');
            $alocacao = $this->IcomAlocacaoModel->findOne($this->input->post_get('id'));
            $busca = (array)$alocacao;
        } elseif ($isPdf === true) {
            $busca = $this->input->get();
        } else {
            $busca = $this->input->post();
        }

        $alocacao = $this->db
            ->select('a.*, b.nome AS departamento, c.nome AS setor, d.nome AS nome_aprovador_pagto', false)
            ->join('empresa_departamentos b', 'b.id = a.id_depto')
            ->join('empresa_setores c', 'c.id = a.id_setor')
            ->join('usuarios d', 'd.id = a.id_usuario_aprovador_pagto', 'left')
            ->where('a.id_empresa', $busca['id_empresa'])
            ->where('a.id_depto', $busca['id_depto'])
            ->where('a.id_area', $busca['id_area'])
            ->where('a.id_setor', $busca['id_setor'])
            ->where('a.mes', $busca['mes'])
            ->where('a.ano', $busca['ano'])
            ->get('icom_alocacoes a')
            ->row();

        if (empty($alocacao)) {
            exit(json_encode(['erro' => 'O mês não foi alocado.']));
        }

        $this->load->model('icom_alocado_pagamento_model', 'IcomAlocadoPagamentoModel');

        $alocados = $this->IcomAlocadoPagamentoModel
            ->where('id_alocacao', $alocacao->id)
            ->findAll();

        $recalcular = $this->input->post('recalcular');

        if (empty($alocados) or $recalcular) {
            $alocados = $this->db
                ->select('a.*, c.categoria, c.qtde_horas_mei, c.qtde_meses_clt, c.valor_hora_mei, c.valor_mes_clt')
                ->select("(CASE c.categoria WHEN 'MEI' THEN c.qtde_horas_mei WHEN 'CLT' THEN c.qtde_meses_clt END) AS qtde_horas_mes")
                ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
                ->join('icom_postos c', 'c.id_usuario = a.id_usuario AND c.id_setor = b.id_setor', 'left')
                ->where('a.id_alocacao', $alocacao->id)
                ->get('icom_alocados a')
                ->result();
        }

        $empresa = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $usuario = $this->db
            ->select('a.nome, a.email, b.nome AS departamento')
            ->join('empresa_departamentos b', 'b.id = a.id_depto OR b.nome = a.depto', 'left')
            ->where('a.id', $this->session->userdata('id'))
            ->get('usuarios a')
            ->row();

        $this->load->library('Calendar');
        $this->load->helper('time');

        $this->load->helper('time');
        if ($recalcular) {
            if ($alocacao->data_aprovacao_pagto) {
                $alocacao->id_usuario_aprovador_pagto = $this->session->userdata('id');
                $alocacao->nome_aprovador_pagto = $this->session->userdata('nome');
                $alocacao->data_aprovacao_pagto = date('Y-m-d H:i:s');
            }
        }

        $planilha = [
            'empresa' => $empresa,
            'usuario' => $usuario,
            'alocacao' => $alocacao,
            'alocados' => $alocados,
            'is_pdf' => $isPdf === true,
            'mesAno' => $this->calendar->get_month_name($alocacao->mes) . '/' . $alocacao->ano,
            'mesAtual' => $this->calendar->get_month_name(date('m')),
            'query_string' => http_build_query($busca),
        ];

        return [
            'id' => $alocacao->id,
            'recalculado' => ($recalcular ? '1' : null),
            'id_usuario_aprovador_pagto' => $alocacao->id_usuario_aprovador_pagto,
            'nome_aprovador_pagto' => $alocacao->nome_aprovador_pagto,
            'data_aprovacao_pagto' => datetimeFormat($alocacao->data_aprovacao_pagto, true),
            'mesAno' => $planilha['mesAno'],
            'planilha' => $this->load->view('icom/planilha_pagamento_prestadores', $planilha, true),
        ];
    }

    //--------------------------------------------------------------------

    public function xlsx_pagamento_prestadores()
    {
        $this->load->library('phpSpreadsheet');

        $this->phpspreadsheet->sheet->setCellValue('A1', 'Estabelecimento');
        $this->phpspreadsheet->sheet->setCellValue('B1', 'Documento');
        $this->phpspreadsheet->sheet->setCellValue('C1', 'Número do documento');
        $this->phpspreadsheet->sheet->setCellValue('D1', 'Série do documento fiscal');
        $this->phpspreadsheet->sheet->setCellValue('E1', 'Fornecedor (CNPJ)');
        $this->phpspreadsheet->sheet->setCellValue('F1', 'Tipo de recebimento');
        $this->phpspreadsheet->sheet->setCellValue('G1', 'Data de emissão');
        $this->phpspreadsheet->sheet->setCellValue('H1', 'Data de entrada da nota');
        $this->phpspreadsheet->sheet->setCellValue('I1', 'Tipo de desconto');
        $this->phpspreadsheet->sheet->setCellValue('J1', 'Natureza da operação');
        $this->phpspreadsheet->sheet->setCellValue('K1', 'Produto ou serviço');
        $this->phpspreadsheet->sheet->setCellValue('L1', 'Quantidade');
        $this->phpspreadsheet->sheet->setCellValue('M1', 'Valor unitário');
        $this->phpspreadsheet->sheet->setCellValue('N1', 'Operação fiscal');
        $this->phpspreadsheet->sheet->setCellValue('O1', 'Data de vencimento');
        $this->phpspreadsheet->sheet->setCellValue('P1', 'Valor a pagar');
        $this->phpspreadsheet->sheet->setCellValue('Q1', 'Forma de pagamento');
        $this->phpspreadsheet->sheet->setCellValue('R1', 'Grupo contábil');
        $this->phpspreadsheet->sheet->setCellValue('S1', 'Percentual de rateio');
        $this->phpspreadsheet->sheet->setCellValue('T1', 'Valor do rateio');
        $this->phpspreadsheet->sheet->setCellValue('U1', 'Tipo de visão');
        $this->phpspreadsheet->sheet->setCellValue('V1', 'Visão');
        $this->phpspreadsheet->sheet->setCellValue('W1', 'Tipo de visão do projeto');
        $this->phpspreadsheet->sheet->setCellValue('X1', 'Visão do projeto');
        $this->phpspreadsheet->sheet->setCellValue('Y1', 'Código de verificação');

        $this->phpspreadsheet->sheet->getStyle('A1:Y1')
            ->applyFromArray([
                'font' => [
                    'bold' => true,
                ],
            ]);

        $this->load->model('icom_alocacao_model', 'IcomAlocacaoModel');

        $alocacao = $this->IcomAlocacaoModel->findOne($this->input->get('id'));

        $alocados = $this->db
            ->select(['IFNULL(b.data_aprovacao_pagto, a.data_aprovacao_pagto) AS data_aprovacao_pagto'], false)
            ->select('a.data_emissao_nota, a.data_liberacao_pagto, a.nota_fiscal_pagto')
            ->select('a.data_emissao_pagto, a.codigo_alfa_pagto, a.status_pagto, a.valor_total_pagto')
            ->join('icom_alocados_pagamentos b', 'b.id_alocado = a.id', 'left')
            ->where('a.id_alocacao', $alocacao->id)
            ->get('icom_alocados a')
            ->result();

        $rows = 2;

        foreach ($alocados as $alocado) {
            $this->phpspreadsheet->sheet->setCellValue('A' . $rows, '01001');
            $this->phpspreadsheet->sheet->setCellValue('B' . $rows, 'NFSe - NOTA FISCAL DE SERVIÇO ELETRÔNICA');
            $this->phpspreadsheet->sheet->setCellValue('C' . $rows, $alocado->nota_fiscal_pagto);
            $this->phpspreadsheet->sheet->setCellValue('D' . $rows, null);
            $this->phpspreadsheet->sheet->setCellValue('E' . $rows, 'ER 012 - Entrada prest. serviço geral s/OC');
            $this->phpspreadsheet->sheet->setCellValue('F' . $rows, null);
            if ($alocado->data_emissao_nota) {
                $this->phpspreadsheet->sheet->setCellValue('G' . $rows,
                    \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel(strtotime($alocado->data_emissao_nota)));
                $this->phpspreadsheet->sheet->getStyle('G' . $rows)
                    ->getNumberFormat()
                    ->setFormatCode(
                        \PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_DATE_DDMMYYYY
                    );
            }
            if ($alocado->data_liberacao_pagto) {
                $this->phpspreadsheet->sheet->setCellValue('H' . $rows,
                    \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel(strtotime($alocado->data_liberacao_pagto)));
                $this->phpspreadsheet->sheet->getStyle('H' . $rows)
                    ->getNumberFormat()
                    ->setFormatCode(
                        \PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_DATE_DDMMYYYY
                    );
            }
            $this->phpspreadsheet->sheet->setCellValue('I' . $rows, 'Capa');
            $this->phpspreadsheet->sheet->setCellValue('J' . $rows, 'E933');
            $this->phpspreadsheet->sheet->setCellValue('K' . $rows, 'SERVIÇOS DE ASSESSORIA');
            $this->phpspreadsheet->sheet->setCellValue('L' . $rows, 1);
            $this->phpspreadsheet->sheet->setCellValue('M' . $rows, priceFormat($alocado->valor_total_pagto));
            $this->phpspreadsheet->sheet->setCellValue('N' . $rows, 'E933N01');
            if ($alocado->data_aprovacao_pagto) {
                $this->phpspreadsheet->sheet->setCellValue('O' . $rows,
                    \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel(strtotime($alocado->data_aprovacao_pagto)));
                $this->phpspreadsheet->sheet->getStyle('O' . $rows)
                    ->getNumberFormat()
                    ->setFormatCode(
                        \PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_DATE_DDMMYYYY
                    );
            }
            $this->phpspreadsheet->sheet->setCellValue('P' . $rows, priceFormat($alocado->valor_total_pagto));
            $this->phpspreadsheet->sheet->setCellValue('Q' . $rows, 'CNAB');
            $this->phpspreadsheet->sheet->setCellValue('R' . $rows, 3511);
            $this->phpspreadsheet->sheet->setCellValue('S' . $rows, 100);
            $this->phpspreadsheet->sheet->setCellValue('T' . $rows, priceFormat($alocado->valor_total_pagto));
            $this->phpspreadsheet->sheet->setCellValue('U' . $rows, 'CCUSTO');
            $this->phpspreadsheet->sheet->setCellValue('V' . $rows, 512010001);
            $this->phpspreadsheet->sheet->setCellValue('W' . $rows, 'PROJ');
            $this->phpspreadsheet->sheet->setCellValue('X' . $rows, null);
            $this->phpspreadsheet->sheet->setCellValue('Y' . $rows, null);
            $rows++;
        }

        $this->load->library('calendar');
        $mesAno = $this->calendar->get_month_name($alocacao->mes) . '-' . $alocacao->ano;

        $fileName = "arquivos/temp/PagPrest_$mesAno.xlsx";

        $this->phpspreadsheet->writer->save($fileName);
        header('Content-Type: application/vnd.ms-excel');
        redirect(base_url($fileName));
    }

    //--------------------------------------------------------------------

    public function pdf()
    {
        $data = $this->db
            ->select('id AS id_empresa, foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row_array();

        $busca = $this->input->get();
        $busca['id_empresa'] = $data['id_empresa'];

        $this->load->library('Calendar');
        $mesAno = ucfirst($this->calendar->get_month_name($busca['mes'])) . '/' . $busca['ano'];
        $data['mes_ano'] = $mesAno;

        $estruturas = $this->db
            ->select('a.nome AS depto, b.nome AS area, c.nome AS setor')
            ->join('empresa_areas b', 'b.id_departamento = a.id')
            ->join('empresa_setores c', 'c.id_area = b.id')
            ->where('a.id', $busca['id_depto'])
            ->where('b.id', $busca['id_area'])
            ->where('c.id', $busca['id_setor'])
            ->get('empresa_departamentos a')
            ->row();

        $data['depto'] = $estruturas->depto ?? '';
        $data['area'] = $estruturas->area ?? '';
        $data['setor'] = $estruturas->setor ?? '';

        $this->load->library('m_pdf');

        $stylesheet = '#totalizacao thead tr th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= '#totalizacao thead tr, #totalizacao tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= '#totalizacao tbody td { font-size: 11px; padding: 5px; } ';
        $stylesheet .= '#table thead th { font-size: 12px; padding: 5px; background-color: #f5f5f5;} ';
        $stylesheet .= '#table tbody td { font-size: 12px; padding: 5px; vertical-align: top; } ';

        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $data['rows'] = $this->montarTotalizacao($busca);
        $this->m_pdf->pdf->writeHTML($this->load->view('icom/pdf_totalizacao', $data, true));
        unset($data);

        $this->m_pdf->pdf->Output('Totalização_' . $mesAno . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        parse_str($this->input->post('busca'), $busca);

        $output = $this->montarTotalizacao($busca);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    private function montarTotalizacao(array $busca = [])
    {
        $idUsuario = $this->input->post('id_usuario');

        $query = $this->db
            ->select('a.nome_usuario')
            ->select(["TIME_FORMAT(a.horario_entrada, '%H:%i') AS horario_entrada"], false)
            ->select(["TIME_FORMAT(a.horario_saida, '%H:%i') AS horario_saida"], false)
            ->select(['IFNULL(c.banco_horas_icom_2, c.banco_horas_icom) AS banco_horas'], false)
            ->select(['SUM(IF(TIME_TO_SEC(e.saldo_horas_2) > 0, FLOOR(TIME_TO_SEC(e.saldo_horas_2) / 60) * 60, 0)) AS saldo_positivo'], false)
            ->select(['SUM(IF(TIME_TO_SEC(e.saldo_horas_2) < 0, FLOOR(TIME_TO_SEC(e.saldo_horas_2) / 60) * 60, 0)) AS saldo_negativo'], false)
            ->select(['SUM(IFNULL(FLOOR(TIME_TO_SEC(e.saldo_horas_2) / 60) * 60, 0)) AS saldo_banco_horas'], false)
            ->select(['IFNULL(TIME_TO_SEC(a.desconto_folha), 0) AS desconto_folha'], false)
            ->select(['(SELECT SUM(TIME_TO_SEC(d.hora_extra)) FROM icom_apontamentos d WHERE d.id_alocado = a.id) AS hora_extra'], false)
            ->select(['a.id, a.id_usuario, a.status_pagto, NULL as alert'], false)
            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
            ->join('usuarios c', 'c.id = a.id_usuario')
            ->join('usuarios_apontamentos_horas_2 e', 'e.id_usuario = c.id AND YEAR(e.data_hora) = b.ano AND MONTH(e.data_hora) = b.mes', 'left')
            ->where('b.id_empresa', $busca['id_empresa'])
            ->where('b.id_depto', $busca['id_depto'])
            ->where('b.id_area', $busca['id_area'])
            ->where('b.id_setor', $busca['id_setor'])
            ->where('b.mes', $busca['mes'])
            ->where('b.ano', $busca['ano'])
            ->group_start()
            ->where('a.id_usuario', $idUsuario)
            ->or_where("CHAR_LENGTH('$idUsuario') = 0")
            ->group_end()
            ->group_by('a.id_usuario')
            ->order_by('a.nome_usuario', 'asc')
            ->get('icom_alocados a');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $data = [];

        $this->load->helper('time');

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome_usuario,
                $row->horario_entrada,
                $row->horario_saida,
                timeSimpleFormat($row->banco_horas),
                secToTime($row->saldo_positivo, false),
                secToTime($row->saldo_negativo, false),
                secToTime($row->saldo_banco_horas, false),
                secToTime($row->desconto_folha, false),
                secToTime($row->hora_extra, false),
                $row->id,
                $row->status_pagto,
            ];
        }

        $colaboradores = ['' => 'Todos'] + array_column($output->data, 'nome_usuario', 'id_usuario');

        $output->data = $data;
        $output->colaboradores = form_dropdown('', $colaboradores, $idUsuario);

        return $output;
    }

    //--------------------------------------------------------------------

    public function editar_pagamento_prestador()
    {
        $data = $this->montarPlanilhaPagamentoPrestador();
        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function aprovar_pagamento_prestador()
    {
        $data = [
            'data_aprovacao_pagto' => date('Y-m-d H:i:s'),
            'id_usuario_aprovador_pagto' => $this->session->userdata('id'),
            'nome_aprovador_pagto' => $this->session->userdata('nome'),
        ];

        $this->load->model('icom_alocado_model', 'IcomAlocadoModel');

        if ($this->IcomAlocadoModel->update($this->input->post('id'), $data) == false) {
            exit(json_encode(['erro' => $this->IcomAlocadoModel->errors()]));
        }

        $data['data_aprovacao_pagto'] = datetimeFormat($data['data_aprovacao_pagto'], true);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function salvar_pagamento_prestador()
    {
        $post = $this->input->post();
        $id = $post['id'];
        unset($post['id']);

        $this->load->library('entities');
        $data = $this->entities->create('IcomAlocado', $post);

        $this->load->model('icom_alocado_model', 'IcomAlocadoModel');

        $this->IcomAlocadoModel->setValidationLabel('nota_fiscal_pagto', 'Nota Fiscal');
        $this->IcomAlocadoModel->setValidationLabel('data_emissao_pagto', 'Data Emissão');
        $this->IcomAlocadoModel->setValidationLabel('codigo_alfa_pagto', 'Código Alfa');
        $this->IcomAlocadoModel->setValidationLabel('status_pagto', 'Status');
        $this->IcomAlocadoModel->setValidationLabel('justificativa_pagto', 'Justificativa');
        $this->IcomAlocadoModel->setValidationLabel('data_liberacao_pagto', 'Data de Liberação de Pagamento');
        $this->IcomAlocadoModel->setValidationLabel('data_emissao_nota', 'Data de Emissão da Nota');
        $this->IcomAlocadoModel->setValidationLabel('observacoes_pagto', 'Observações');
        $this->IcomAlocadoModel->setValidationLabel('qtde_horas_pagto', 'Quantidade');
        $this->IcomAlocadoModel->setValidationLabel('valor_total_pagto', 'Valor Total (R$)');

        $this->IcomAlocadoModel->update($id, $data) or exit(json_encode(['erro' => $this->IcomAlocadoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function pdf_pagamento_prestador()
    {
        $this->load->library('m_pdf');

        $stylesheet = '#table thead tr th { border-top: 4px solid #ddd; padding-top: 8px; } ';
        $stylesheet .= '#table { border-bottom: 1px solid #ddd; } ';
        $stylesheet .= '#periodo { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#periodo thead th { font-size: 11px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '#periodo tbody td { font-size: 11px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';
        $stylesheet .= 'p strong { font-weight: bold; }';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);

        $data = $this->montarPlanilhaPagamentoPrestador(true);
        $this->m_pdf->pdf->writeHTML($data['planilha']);

        $this->m_pdf->pdf->Output("PP-{$data['colaborador']} - {$data['mesAno']}.pdf", 'D');
    }

    //--------------------------------------------------------------------

    private function montarPlanilhaPagamentoPrestador(?bool $isPdf = false): array
    {
        $id = $this->input->get_post('id');

        $this->load->model('icom_alocado_model', 'IcomAlocadoModel');

        $alocado = $this->IcomAlocadoModel->findOne($id);

        if (empty($alocado)) {
            exit(json_encode(['erro' => 'Nenhum colaborador alocado encontrado.']));
        }

        $empresa = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $usuario = $this->db
            ->select('a.nome, a.email, b.nome AS departamento')
            ->join('empresa_departamentos b', 'b.id = a.id_depto OR b.nome = a.depto', 'left')
            ->where('a.id', $this->session->userdata('id'))
            ->get('usuarios a')
            ->row();

        $colaborador = $this->db
            ->where('id', $alocado->id_usuario)
            ->get('usuarios')
            ->row();

        $alocacao = $this->db
            ->select('a.mes, a.ano, a.id_setor, b.nome AS departamento, c.nome AS setor', false)
            ->join('empresa_departamentos b', 'b.id = a.id_depto')
            ->join('empresa_setores c', 'c.id = a.id_setor')
            ->where('a.id', $alocado->id_alocacao)
            ->get('icom_alocacoes a')
            ->row();

        $posto = $this->db
            ->select('b.*, c.nome AS supervisor', false)
            ->join('icom_postos b', "b.id_setor = '$alocacao->id_setor' AND b.id_usuario = a.id_usuario", 'left')
            ->join('usuarios c', 'c.id = b.id_supervisor', 'left')
            ->where('a.id', $id)
            ->get('icom_alocados a')
            ->row();

        $recalcular = $this->input->post('recalcular');

        $this->load->helper('time');

        if ($recalcular) {
            if ($alocado->data_aprovacao_pagto) {
                $alocado->id_usuario_aprovador_pagto = $this->session->userdata('id');
                $alocado->nome_aprovador_pagto = $this->session->userdata('nome');
                $alocado->data_aprovacao_pagto = date('Y-m-d H:i:s');
            }
            $descontoFolha = (int)timeToSec($alocado->desconto_folha);
            if ($posto->categoria == 'MEI') {
                $alocado->qtde_horas_pagto = secToTime(timeToSec($posto->qtde_horas_mei) + $descontoFolha, false);
                $alocado->valor_total_pagto = $posto->valor_hora_mei * (timeToSec($alocado->qtde_horas_pagto) / 3600);
            } elseif ($posto->categoria == 'CLT') {
                $alocado->qtde_horas_pagto = secToTime(timeToSec($posto->qtde_meses_clt) + $descontoFolha, false);
                $alocado->valor_total_pagto = $posto->valor_mes_clt;
            }
        }

        $this->load->library('Calendar');

        $planilha = [
            'empresa' => $empresa,
            'usuario' => $usuario,
            'colaborador' => $colaborador,
            'alocado' => $alocado,
            'alocacao' => $alocacao,
            'posto' => $posto,
            'is_pdf' => $isPdf === true,
            'mesAno' => $this->calendar->get_month_name($alocacao->mes) . '/' . $alocacao->ano,
            'mesAtual' => $this->calendar->get_month_name(date('m')),
            'query_string' => "id=$id",
        ];

        return [
            'id' => $alocado->id,
            'id_usuario_aprovador_pagto' => $alocado->id_usuario_aprovador_pagto,
            'nota_fiscal_pagto' => $alocado->nota_fiscal_pagto,
            'data_emissao_pagto' => dateFormat($alocado->data_emissao_pagto),
            'codigo_alfa_pagto' => $alocado->codigo_alfa_pagto,
            'status_pagto' => $alocado->status_pagto,
            'justificativa_pagto' => $alocado->justificativa_pagto,
            'data_liberacao_pagto' => dateFormat($alocado->data_liberacao_pagto),
            'data_emissao_nota' => dateFormat($alocado->data_emissao_nota),
            'nome_aprovador_pagto' => $alocado->nome_aprovador_pagto,
            'data_aprovacao_pagto' => datetimeFormat($alocado->data_aprovacao_pagto, true),
            'colaborador' => $colaborador->nome,
            'mesAno' => $planilha['mesAno'],
            'planilha' => $this->load->view('icom/planilha_pagamento_prestador', $planilha, true),
        ];
    }
}
