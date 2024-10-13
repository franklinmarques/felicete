<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Apontamento_desempenho extends MY_Controller
{
    public function pdf_avaliacao_performance()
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

        $stylesheet = '#avaliacao_performance thead tr th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= '#avaliacao_performance thead tr, #avaliacao_performance tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= '#avaliacao_performance tbody td { font-size: 11px; padding: 5px; } ';
        $stylesheet .= '#table thead th { font-size: 12px; padding: 5px; background-color: #f5f5f5;} ';
        $stylesheet .= '#table tbody td { font-size: 12px; padding: 5px; vertical-align: top; } ';

        $this->m_pdf->pdf->AddPage('P');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $data['rows'] = $this->montarAvaliacaoPerformance2($busca);;
        $this->m_pdf->pdf->writeHTML($this->load->view('icom/pdf_avaliacao_performance2', $data, true));
        unset($data);

        $this->m_pdf->pdf->Output('Avaliação de Desempenho ICOM - ' . $mesAno . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        parse_str($this->input->post('busca'), $busca);

        $output = $this->montarAvaliacaoPerformance2($busca);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    private function montarAvaliacaoPerformance2(array $busca = [])
    {
        $supervisor = $this->input->post_get('supervisor');
        $status = $this->input->post_get('status');

        $this->load->model('icom_alocacao_model', 'IcomAlocacaoModel');

        $query = $this->db
            ->select('a.id, c.nome AS nome_usuario')
            ->select('e.comportamental_1, e.comportamental_2, e.comportamental_3')
            ->select('e.comportamental_4, e.comportamental_5, e.comportamental_6')
            ->select('e.qualidade_1, e.qualidade_2, e.qualidade_3, e.qualidade_4, e.qualidade_5')
            ->select('e.qualidade_6, e.qualidade_7, e.qualidade_8, e.qualidade_9, e.qualidade_10')
            ->select('e.qualidade_11, e.qualidade_12, e.qualidade_13, e.qualidade_14, e.qualidade_15')
            ->select('e.infraestrutura_1, e.infraestrutura_2, e.infraestrutura_3')
            ->select('e.infraestrutura_4, e.infraestrutura_5, e.infraestrutura_6, e.infraestrutura_7')
            ->select('e.quantitativo_1, e.quantitativo_2, e.quantitativo_3, e.quantitativo_4')
            ->select('e.quantitativo_5, e.quantitativo_6, e.quantitativo_7')
            ->select('e.desempenho_cp, e.desempenho_mq, e.desempenho_dq, e.desempenho_global')
            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
            ->join('usuarios c', 'c.id = a.id_usuario')
            ->join('icom_postos d', 'd.id_setor = b.id_setor AND d.id_usuario = a.id_usuario', 'left')
            ->join('icom_alocados_feedbacks e', 'e.id_alocacao = b.id AND e.id_alocado = a.id', 'left')
            ->where('b.id_empresa', $busca['id_empresa'])
            ->where('b.id_depto', $busca['id_depto'])
            ->where('b.id_area', $busca['id_area'])
            ->where('b.id_setor', $busca['id_setor'])
            ->where('b.mes', $busca['mes'])
            ->where('b.ano', $busca['ano'])
            ->group_start()
            ->where('d.id_supervisor', $supervisor)
            ->or_where("CHAR_LENGTH('$supervisor')", 0)
            ->group_end()
            ->group_start()
            ->where_in('c.status', explode(',', $status) + [0])
            ->or_where("CHAR_LENGTH('$status')", 0)
            ->group_end()
            ->group_by('a.id')
            ->order_by('c.nome', 'asc')
            ->order_by('e.data', 'desc')
            ->get('icom_alocados a');

        $this->load->library('dataTables');
        $output = $this->datatables->generate($query);
        $this->load->helper('time');

        $pesos = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get('icom_dimensoes_avaliacao')
            ->row();
        $parametrosCp = $this->db->get('icom_parametros_comportamentais')->result();
        $parametrosMq = $this->db->get('icom_parametros_qualidade')->result();
        $parametrosDq = $this->db->get('icom_parametros_infraestrutura')->result();
        $parametrosQuantitativos = $this->db
            ->select('tipo, grau')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('posicao', 'asc')
            ->get('icom_parametros_quantitativos')
            ->result_array();
        $tiposQuantitativos = array_column($parametrosQuantitativos, 'tipo');
        $pesosCp = 0;
        $pesosMq = 0;
        $pesosDq = 0;
        $valorQuantitativo = function ($val, $pos) use ($tiposQuantitativos) {
            if (is_null($val) or strlen($val) == 0) {
                return null;
            }
            if (is_null($tipo = $tiposQuantitativos[$pos] ?? null)) {
                return null;
            }
            if (in_array($tipo, ['Numérico', 'Porcentagem'])) {
                return floatval($val);
            } elseif ($tipo == 'Data/hora') {
                return timeToSec($val);
            }
            return null;
        };
        $maximosQuantitativos = [
            max($valorQuantitativo(max(array_column($output->data, 'quantitativo_1') ?: [0]), 0) ?? 0, 1),
            max($valorQuantitativo(max(array_column($output->data, 'quantitativo_2') ?: [0]), 1) ?? 0, 1),
            max($valorQuantitativo(max(array_column($output->data, 'quantitativo_3') ?: [0]), 2) ?? 0, 1),
            max($valorQuantitativo(max(array_column($output->data, 'quantitativo_4') ?: [0]), 3) ?? 0, 1),
            max($valorQuantitativo(max(array_column($output->data, 'quantitativo_5') ?: [0]), 4) ?? 0, 1),
            max($valorQuantitativo(max(array_column($output->data, 'quantitativo_6') ?: [0]), 5) ?? 0, 1),
            max($valorQuantitativo(max(array_column($output->data, 'quantitativo_7') ?: [0]), 6) ?? 0, 1),
        ];
        // print_r($maximosQuantitativos[0]);exit;
        // $percentQ1 = 100 / max($valorQuantitativo(max(array_column($output->data, 'quantitativo_1') ?: [0]), 0) ?? 0, 1);
        // $percentQ2 = 100 / max($valorQuantitativo(max(array_column($output->data, 'quantitativo_2') ?: [0]), 1) ?? 0, 1);
        // $percentQ3 = 100 / max($valorQuantitativo(max(array_column($output->data, 'quantitativo_3') ?: [0]), 2) ?? 0, 1);
        // $percentQ4 = 100 / max($valorQuantitativo(max(array_column($output->data, 'quantitativo_4') ?: [0]), 3) ?? 0, 1);
        // $percentQ5 = 100 / max($valorQuantitativo(max(array_column($output->data, 'quantitativo_5') ?: [0]), 4) ?? 0, 1);
        // $percentQ6 = 100 / max($valorQuantitativo(max(array_column($output->data, 'quantitativo_6') ?: [0]), 5) ?? 0, 1);
        // $percentQ7 = 100 / max($valorQuantitativo(max(array_column($output->data, 'quantitativo_7') ?: [0]), 6) ?? 0, 1);
        foreach ($parametrosCp as $parametroCp) {
            if (!is_null($parametroCp->titulo)) {
                $pesosCp += $pesos->{'peso_comportamental_' . $parametroCp->posicao};
            }
        }
        foreach ($parametrosMq as $parametroMq) {
            if (!is_null($parametroMq->titulo)) {
                $pesosMq += $pesos->{'peso_qualidade_' . $parametroMq->posicao};
            }
        }
        foreach ($parametrosDq as $parametroDq) {
            if (!is_null($parametroDq->titulo)) {
                $pesosDq += $pesos->{'peso_infraestrutura_' . $parametroDq->posicao};
            }
        }
        $data = [];
        $mediaPerformance = array_pad([], 11, []);
        $somaPerformance = array_pad([], 7, []);
        foreach ($output->data as $row) {
            $mediaTotal = $row->desempenho_global;
            $mediaCp = $row->desempenho_cp;
            $mediaMq = $row->desempenho_mq;
            $mediaDq = $row->desempenho_dq;
            $mediaQ1 = $valorQuantitativo($row->quantitativo_1, 0);
            $mediaQ2 = $valorQuantitativo($row->quantitativo_2, 1);
            $mediaQ3 = $valorQuantitativo($row->quantitativo_3, 2);
            $mediaQ4 = $valorQuantitativo($row->quantitativo_4, 3);
            $mediaQ5 = $valorQuantitativo($row->quantitativo_5, 4);
            $mediaQ6 = $valorQuantitativo($row->quantitativo_6, 5);
            $mediaQ7 = $valorQuantitativo($row->quantitativo_7, 6);
            if (!is_null($mediaTotal)) {
                $mediaTotal = round(floatval(100 / max($pesosCp + $pesosMq + $pesosDq, 1) * $mediaTotal), 1);
                $mediaPerformance[0][] = $mediaTotal;
                $mediaTotal .= '%';
            }
            if (!is_null($mediaCp)) {
                $mediaCp = round(floatval(100 / max($pesosCp, 1) * $mediaCp), 1);
                $mediaPerformance[1][] = $mediaCp;
                $mediaCp .= '%';
            }
            if (!is_null($mediaMq)) {
                $mediaMq = round(floatval(100 / max($pesosMq, 1) * $mediaMq), 1);
                $mediaPerformance[2][] = $mediaMq;
                $mediaMq .= '%';
            }
            if (!is_null($mediaDq)) {
                $mediaDq = round(floatval(100 / max($pesosDq, 1) * $mediaDq), 1);
                $mediaPerformance[3][] = $mediaDq;
                $mediaDq .= '%';
            }
            if (!is_null($mediaQ1)) {
                if (is_numeric($mediaQ1)) {
                    $somaPerformance[0][] = $mediaQ1;
                    $mediaQ1 = round(floatval(100 / $maximosQuantitativos[0] * $mediaQ1), 1);
                }
                $mediaPerformance[4][] = $mediaQ1;
            }
            if (!is_null($mediaQ2)) {
                if (is_numeric($mediaQ2)) {
                    $somaPerformance[1][] = $mediaQ2;
                    $mediaQ2 = round(floatval(100 / $maximosQuantitativos[1] * $mediaQ2), 1);
                }
                $mediaPerformance[5][] = $mediaQ2;
            }
            if (!is_null($mediaQ3)) {
                if (is_numeric($mediaQ3)) {
                    $somaPerformance[2][] = $mediaQ3;
                    $mediaQ3 = round(floatval(100 / $maximosQuantitativos[2] * $mediaQ3), 1);
                }
                $mediaPerformance[6][] = $mediaQ3;
            }
            if (!is_null($mediaQ4)) {
                if (is_numeric($mediaQ4)) {
                    $somaPerformance[3][] = $mediaQ4;
                    $mediaQ4 = round(floatval(100 / $maximosQuantitativos[3] * $mediaQ4), 1);
                }
                $mediaPerformance[7][] = $mediaQ4;
            }
            if (!is_null($mediaQ5)) {
                if (is_numeric($mediaQ5)) {
                    $somaPerformance[4][] = $mediaQ5;
                    $mediaQ5 = round(floatval(100 / $maximosQuantitativos[4] * $mediaQ5), 1);
                }
                $mediaPerformance[8][] = $mediaQ5;
            }
            if (!is_null($mediaQ6)) {
                if (is_numeric($mediaQ6)) {
                    $somaPerformance[5][] = $mediaQ6;
                    $mediaQ6 = round(floatval(100 / $maximosQuantitativos[5] * $mediaQ6), 1);
                }
                $mediaPerformance[9][] = $mediaQ6;
            }
            if (!is_null($mediaQ7)) {
                if (is_numeric($mediaQ7)) {
                    $somaPerformance[6][] = $mediaQ7;
                    $mediaQ7 = round(floatval(100 / $maximosQuantitativos[6] * $mediaQ7), 1);
                }
                $mediaPerformance[10][] = $mediaQ7;
            }

            $data[] = [
                '<button type="button" class="btn btn-danger btn-xs" onclick="deleteAlocado(\'' . $row->id . '\')" title="Desalocar colaborador(a)"><i class="glyphicon glyphicon-trash"></i></button>
                 <button type="button" class="btn btn-info btn-xs" onclick="editAvaliacaoPerformance2(\'' . intval($row->id) . '\')" title="Avaliação de performance"><i class="fa fa-line-chart"></i></button>',
                $row->nome_usuario,
                str_replace('.', ',', $mediaTotal),
                str_replace('.', ',', $mediaCp),
                str_replace('.', ',', $mediaMq),
                str_replace('.', ',', $mediaDq),
                $row->quantitativo_1 . ($row->quantitativo_1 && $tiposQuantitativos[0] == 'Porcentagem' ? '%' : ''),
                $row->quantitativo_2 . ($row->quantitativo_2 && $tiposQuantitativos[1] == 'Porcentagem' ? '%' : ''),
                $row->quantitativo_3 . ($row->quantitativo_3 && $tiposQuantitativos[2] == 'Porcentagem' ? '%' : ''),
                $row->quantitativo_4 . ($row->quantitativo_4 && $tiposQuantitativos[3] == 'Porcentagem' ? '%' : ''),
                $row->quantitativo_5 . ($row->quantitativo_5 && $tiposQuantitativos[4] == 'Porcentagem' ? '%' : ''),
                $row->quantitativo_6 . ($row->quantitativo_6 && $tiposQuantitativos[5] == 'Porcentagem' ? '%' : ''),
                $row->quantitativo_7 . ($row->quantitativo_7 && $tiposQuantitativos[6] == 'Porcentagem' ? '%' : ''),
            ];
        }

        $output->data = $data;

        $somas = array_map(function ($vals) {
            return round(array_sum($vals) / max(count($vals), 1), 1);;
        }, $somaPerformance);
        $medias = array_map(function ($vals) {
            return round(array_sum($vals) / max(count($vals), 1), 1);
        }, $mediaPerformance);
        // print_r(array_sum($mediaPerformance[6]) / 3);exit;
        // print_r(timeToSec('02:00'));exit;

        $output->igual_abaixo_media = array_map(function ($vals, float $media) {
            if ($media == 0) {
                return '0%';
            }
            $valsFiltered = array_filter($vals, function ($val) use ($media) {
                return $val <= $media;
            });
            $percentual = round(100 / max(count($vals), 1) * count($valsFiltered), 1);
            return str_replace('.', ',', $percentual) . '%';
        }, $mediaPerformance, $medias);

        $output->acima_media = array_map(function ($vals, float $media) {
            if ($media == 0) {
                return '0%';
            }
            $valsFiltered = array_filter($vals, function ($val) use ($media) {
                return $val > $media;
            });
            $percentual = round(100 / max(count($vals), 1) * count($valsFiltered), 1);
            return str_replace('.', ',', $percentual) . '%';
        }, $mediaPerformance, $medias);

        $output->media = array_map(function ($media, $key) use ($tiposQuantitativos, $somas) {
            if ($key > 3) {
                $tipo = $tiposQuantitativos[$key - 4] ?? null;
                $soma = $somas[$key - 4];
                if ($tipo == 'Data/hora') {
                    return secToTime($soma, false);
                } elseif ($tipo == 'Porcentagem') {
                    return str_replace('.', ',', $soma) . '%';
                } elseif ($tipo == 'Numérico') {
                    return str_replace('.', ',', $soma);
                }
                return $media;
            }
            return str_replace('.', ',', $media) . '%';
        }, $medias, array_keys($medias));

        $output->quantitativo = array_merge([0, 0, 0, 0], array_map('intval', array_column($parametrosQuantitativos, 'grau')));
        $output->quantitativo_tipos = array_merge(array_pad([], 4, 'Texto'), $tiposQuantitativos);

        return $output;
    }


    private function montarAvaliacaoPerformance(array $busca = [])
    {
        $supervisor = $this->input->post_get('supervisor');
        $status = $this->input->post_get('status');

        $this->load->model('icom_alocacao_model', 'IcomAlocacaoModel');

        $alocacao = $this->IcomAlocacaoModel->where($busca)->first();
        $idAlocacao = $alocacao->id ?? null;

        $query = $this->db
            ->select('c.nome AS nome_usuario, a.id')
//            ->select('c.nome AS nome_usuario, a.id, a.comprometimento, a.pontualidade')
            ->select('e.comportamental_1, e.comportamental_2, e.comportamental_3')
            ->select('e.comportamental_4, e.comportamental_5, e.comportamental_6')
            ->select('e.qualidade_1, e.qualidade_2, e.qualidade_3, e.qualidade_4, e.qualidade_5')
            ->select('e.qualidade_6, e.qualidade_7, e.qualidade_8, e.qualidade_9, e.qualidade_10')
            ->select('e.qualidade_11, e.qualidade_12, e.qualidade_13, e.qualidade_14, e.qualidade_15')
            ->select('e.infraestrutura_1, e.infraestrutura_2, e.infraestrutura_3')
            ->select('e.infraestrutura_4, e.infraestrutura_5, e.infraestrutura_6, e.infraestrutura_7')
            ->select('e.desempenho_cp, e.desempenho_mq, e.desempenho_dq, e.desempenho_global')
            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
            ->join('usuarios c', 'c.id = a.id_usuario')
            ->join('icom_postos d', 'd.id_setor = b.id_setor AND d.id_usuario = a.id_usuario', 'left')
            ->join('icom_alocados_feedbacks e', 'e.id_alocacao = b.id AND e.id_alocado = a.id', 'left')
            ->where('b.id_empresa', $busca['id_empresa'])
            ->where('b.id_depto', $busca['id_depto'])
            ->where('b.id_area', $busca['id_area'])
            ->where('b.id_setor', $busca['id_setor'])
            ->where('b.mes', $busca['mes'])
            ->where('b.ano', $busca['ano'])
            ->group_start()
            ->where('d.id_supervisor', $supervisor)
            ->or_where("CHAR_LENGTH('$supervisor')", 0)
            ->group_end()
            ->group_start()
            ->where_in('c.status', explode(',', $status) + [0])
            ->or_where("CHAR_LENGTH('$status')", 0)
            ->group_end()
            ->group_by('a.id')
            ->order_by('c.nome', 'asc')
            ->order_by('e.data', 'desc')
            ->get('icom_alocados a');

        $this->load->library('dataTables');
        $output = $this->datatables->generate($query);

        $data = [];
        $mediaPerformance = [];
        $this->load->helper('time');

        foreach ($output->data as $row) {
            $mediaCp = ($row->comportamental_1 + $row->comportamental_2 + $row->comportamental_3 +
                    $row->comportamental_4 + $row->comportamental_5 + $row->comportamental_6) / 6;
            $mediaMq = ($row->qualidade_1 + $row->qualidade_2 + $row->qualidade_3 + $row->qualidade_4 +
                    $row->qualidade_5 + $row->qualidade_6 + $row->qualidade_7 + $row->qualidade_8 +
                    $row->qualidade_9 + $row->qualidade_10 + $row->qualidade_11 + $row->qualidade_12 +
                    $row->qualidade_13 + $row->qualidade_14 + $row->qualidade_15) / 15;

            $avaliacoesPerformance = [
//                null,
                $row->desempenho_global,
                $row->desempenho_cp,
                $mediaCp,
//                $row->comprometimento !== null ? (int)$row->comprometimento : null,
                $row->desempenho_mq,
//                $row->pontualidade !== null ? (int)$row->pontualidade : null,
                $row->comportamental_1 !== null ? (int)$row->comportamental_1 : null,
                $row->comportamental_2 !== null ? (int)$row->comportamental_2 : null,
                $row->comportamental_3 !== null ? (int)$row->comportamental_3 : null,
                $row->comportamental_4 !== null ? (int)$row->comportamental_4 : null,
                $row->comportamental_5 !== null ? (int)$row->comportamental_5 : null,
                $row->comportamental_6 !== null ? (int)$row->comportamental_6 : null,
                $mediaMq,
                $row->qualidade_1 !== null ? (int)$row->qualidade_1 : null,
                $row->qualidade_2 !== null ? (int)$row->qualidade_2 : null,
                $row->qualidade_3 !== null ? (int)$row->qualidade_3 : null,
                $row->qualidade_4 !== null ? (int)$row->qualidade_4 : null,
                $row->qualidade_5 !== null ? (int)$row->qualidade_5 : null,
                $row->desempenho_dq,
                $row->qualidade_6 !== null ? (int)$row->qualidade_6 : null,
                $row->qualidade_7 !== null ? (int)$row->qualidade_7 : null,
                $row->qualidade_8 !== null ? (int)$row->qualidade_8 : null,
                $row->qualidade_9 !== null ? (int)$row->qualidade_9 : null,
                $row->qualidade_10 !== null ? (int)$row->qualidade_10 : null,
                $row->qualidade_11 !== null ? (int)$row->qualidade_11 : null,
                $row->qualidade_12 !== null ? (int)$row->qualidade_12 : null,
                $row->qualidade_13 !== null ? (int)$row->qualidade_13 : null,
                $row->qualidade_14 !== null ? (int)$row->qualidade_14 : null,
                $row->qualidade_15 !== null ? (int)$row->qualidade_15 : null,
                null,
                $row->infraestrutura_1 !== null ? (int)$row->infraestrutura_1 : null,
                $row->infraestrutura_2 !== null ? (int)$row->infraestrutura_2 : null,
                $row->infraestrutura_3 !== null ? (int)$row->infraestrutura_3 : null,
                $row->infraestrutura_4 !== null ? (int)$row->infraestrutura_4 : null,
            ];

            $mediaPerformance[0][] = $row->desempenho_global;
            $mediaPerformance[1][] = $row->desempenho_cp;
            $mediaPerformance[2][] = $row->comportamental_1;
            $mediaPerformance[3][] = $row->comportamental_2;
            $mediaPerformance[4][] = $row->desempenho_mq;
//            $mediaPerformance[4][] = $row->comportamental_1;
            $mediaPerformance[5][] = $row->comportamental_3;
            $mediaPerformance[6][] = $row->comportamental_4;

//            $mediaPerformance[7][] = $mediaMq;
            $mediaPerformance[7][] = $row->desempenho_mq;
            $mediaPerformance[8][] = $row->qualidade_1;
            $mediaPerformance[9][] = $row->qualidade_2;
            $mediaPerformance[10][] = $row->qualidade_3;
            $mediaPerformance[11][] = $row->qualidade_4;
            $mediaPerformance[12][] = $row->qualidade_5;
            $mediaPerformance[13][] = $row->qualidade_6;
            $mediaPerformance[14][] = $row->qualidade_7;
            $mediaPerformance[15][] = $row->desempenho_dq;
//            $mediaPerformance[15][] = $row->qualidade_8;
            $mediaPerformance[16][] = $row->qualidade_9;
            $mediaPerformance[17][] = $row->qualidade_10;
            $mediaPerformance[18][] = $row->qualidade_11;
            $mediaPerformance[19][] = null;

//            $mediaPerformance[19][] = timeToSec($row->tempo_medio);
//            $mediaPerformance[20][] = $row->qtde_atendidas;
//            $mediaPerformance[21][] = $row->qtde_recusadas;
//            $mediaPerformance[22][] = $row->taxa_ocupacao;
//            $mediaPerformance[23][] = $row->taxa_absenteismo;
//            $mediaPerformance[24][] = $row->qtde_reclamacoes;

            $mediaPerformance[20][] = $row->infraestrutura_1;
            $mediaPerformance[21][] = $row->infraestrutura_2;
            $mediaPerformance[22][] = $row->infraestrutura_3;
            $mediaPerformance[23][] = $row->infraestrutura_4;
            $mediaPerformance[24][] = $row->infraestrutura_5;
            $mediaPerformance[25][] = $row->infraestrutura_6;

            $media = round(array_sum($avaliacoesPerformance) / max(count(array_filter($avaliacoesPerformance)), 1), 2);
//            $mediaPerformance[25][] = $media;
            $mediaPerformance[26][] = $row->desempenho_global;

            $data[] = array_merge(
                [$row->nome_usuario],
//                [
//                    '<button type="button" class="btn btn-info btn-xs" onclick="editAvaliacaoPerformance2(\'' . intval($row->id) . '\', \'cp\')" title="Avaliação de performance comportamental">CP</button>
//                     <button type="button" class="btn btn-info btn-xs" onclick="editAvaliacaoPerformance2(\'' . intval($row->id) . '\', \'mq\')" title="Monitoria de qualidade">MQ</button>
//                     <button type="button" class="btn btn-info btn-xs" onclick="editAvaliacaoPerformance2(\'' . intval($row->id) . '\', \'dq\')" title="Avaliação de performance quantitativa">DQ</button>'
//                ],
//                ['<button type="button" class="btn btn-info btn-xs" onclick="editAvaliacaoPerformance2(\'' . intval($row->id) . '\', \'cp\')" title="Avaliação de desempenho">Avaliação de desempenho</button>'],
                [],
                $avaliacoesPerformance,
                [$media > 0 ? str_replace('.', ',', $media) : null],
                [$row->id]
            );
        }

        $output->data = $data;

        /*$output->media = array_map(function ($value, $k) {
            $retorno = round(array_sum($value) / max(count(array_filter($value)), 1), 2);
            if ($k == 16) {
                return secToTime($retorno);
            }
            return str_replace('.', ',', $retorno);
        }, $mediaPerformance, array_keys($mediaPerformance));*/

        /*$output->media_real = array_map(function ($value1, $k1) {
            $retorno = array_sum($value1) / max(count(array_filter($value1)), 1);
            if ($k1 == 16) {
                return secToTime($retorno);
            }
            return $retorno;
        }, $mediaPerformance, array_keys($mediaPerformance));*/

        $output->media = array_map(function ($value) {
            $retorno = round(array_sum($value) / max(count(array_filter($value)), 1), 2);
            return str_replace('.', ',', $retorno);
        }, $mediaPerformance);

        $output->media_real = array_map(function ($value1) {
            return array_sum($value1) / max(count(array_filter($value1)), 1);
        }, $mediaPerformance);

        $output->abaixo_media = array_map(function ($value2) {
            $value2 = array_filter($value2);
            $total2 = max(count($value2), 1);
            $media2 = array_sum($value2) / $total2;

            $abaixoMedia = array_filter($value2, function ($v2) use ($media2) {
                return $v2 <= $media2;
            });

            $retorno = round(count($abaixoMedia) / $total2 * 100, 2);
            return str_replace('.', ',', $retorno);
        }, $mediaPerformance);

        $output->acima_media = array_map(function ($value3) {
            $value3 = array_filter($value3);
            $total3 = max(count($value3), 1);
            $media3 = array_sum($value3) / $total3;

            $acimaMedia = array_filter($value3, function ($v3) use ($media3) {
                return $v3 > $media3;
            });
            $retorno = round(count($acimaMedia) / $total3 * 100, 2);
            return str_replace('.', ',', $retorno);
        }, $mediaPerformance);

        return $output;
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $data = $this->db
            ->select('a.*, b.mes, b.ano, c.id AS id_feedback', false)
            ->select('c.descricao, c.descricao AS descricao_2, c.avaliacao_desempenho, c.plano_desenvolvimento_melhorias, c.resultado')
            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
            ->join('icom_alocados_feedbacks c', 'c.id_alocado = a.id AND YEAR(c.data) = b.ano AND MONTH(c.data) = b.mes', 'left')
            ->where('a.id', $this->input->post('id_alocado'))
            ->order_by('c.data', 'desc')
            ->get('icom_alocados a')
            ->row();

        if (empty($data)) {
            exit(json_encode(['erro' => 'A alocação do colaborador não foi encontrada para este mês.']));
        }

        $this->load->library('calendar');

        $data->taxa_ocupacao = str_replace('.', ',', $data->taxa_ocupacao);
        $data->taxa_absenteismo = str_replace('.', ',', $data->taxa_absenteismo);
        $data->dados = $data->nome_usuario;
        $data->nome_usuario_orientador = $this->session->userdata('nome');
        $data->data_feedback = date('d/m/Y');

        $this->load->helper('time');

        $this->load->model('icom_alocado_feedback_model', 'IcomAlocadoFeedbackModel');

        $feedbacks = $this->IcomAlocadoFeedbackModel
            ->select(["id, CONCAT_WS(' - ', DATE_FORMAT(data, '%d/%m/%Y'), nome_usuario_orientador) AS nome"], false)
            ->where('id_usuario', $data->id_usuario)
            ->order_by('nome_usuario_orientador', 'asc')
            ->order_by('data', 'asc')
            ->findAll();
        $idsFeedback = array_column($feedbacks, 'nome', 'id');

        $data->tipo_feedback = 0;

        $data->feedbacks = form_dropdown('', ['' => 'selecione...'] + $idsFeedback, $data->id_feedback);

        $chart = $this->getEvolucaoColaborador($this->input->post('id_alocado'));
        $chartMedia = $this->getEvolucaoMediaMensal($this->input->post('id_alocado'));

        $data->chart_cp = $chart['cp'];
        $data->chart_mq = $chart['mq'];
        $data->chart_dq1 = $chart['dq1'];
        $data->chart_dq2 = $chart['dq2'];
        $data->chart_dq3 = $chart['dq3'];
        $data->chart_media_cp = $chartMedia['cp'];
        $data->chart_media_mq = $chartMedia['mq'];
        $data->chart_media_dq1 = $chartMedia['dq1'];
        $data->chart_media_dq2 = $chartMedia['dq2'];
        $data->chart_media_dq3 = $chartMedia['dq3'];
        $data->chart_desempenho_global = $this->getDesempenhoGlobalMensal($this->input->post('id_alocado'));
        $data->chart_media_desempenho_global = $this->getMediaDesempenhoGlobalMensal($this->input->post('id_alocado'));

        $data->titulo_cp = new stdClass;
        $data->titulo_mq = new stdClass;
        $data->titulo_dq = new stdClass;
        $data->titulo_iq = new stdClass;
        $data->dropdown_cp = new stdClass;
        $data->dropdown_mq = new stdClass;
        $data->dropdown_dq = new stdClass;
        $data->popup_cp = new stdClass;
        $data->popup_mq = new stdClass;
        $data->popup_dq = new stdClass;
        $parametrosComportamentais = $this->db->get('icom_parametros_comportamentais')->result();
        $parametrosQualidades = $this->db->get('icom_parametros_qualidade')->result();
        $parametrosInfraestrutura = $this->db->get('icom_parametros_infraestrutura')->result();
        $parametrosQuantitativos = $this->db->get('icom_parametros_quantitativos')->result();
        $parametros = $this->db->get('icom_dimensoes_avaliacao')->row();
        foreach ($parametrosComportamentais as $k => $parametroComportamental) {
            $data->titulo_cp->{'comportamental_' . $parametroComportamental->posicao} = $parametroComportamental->titulo;
            $data->dropdown_cp->{'comportamental_' . $parametroComportamental->posicao} = $this->montarDropdownPeso($parametroComportamental);
            $data->popup_cp->{'comportamental_' . $parametroComportamental->posicao} = strval($parametros->{'descricao_comportamental_' . ($k + 1)});
        }
        foreach ($parametrosQualidades as $k => $parametroQualidade) {
            $data->titulo_mq->{'qualidade_' . $parametroQualidade->posicao} = $parametroQualidade->titulo;
            $data->dropdown_mq->{'qualidade_' . $parametroQualidade->posicao} = $this->montarDropdownPeso($parametroQualidade);
            $data->popup_mq->{'qualidade_' . $parametroQualidade->posicao} = strval($parametros->{'descricao_qualidade_' . ($k + 1)});
        }
        foreach ($parametrosInfraestrutura as $k => $parametroInfraestrutura) {
            $data->titulo_dq->{'infraestrutura_' . $parametroInfraestrutura->posicao} = $parametroInfraestrutura->titulo;
            $data->dropdown_dq->{'infraestrutura_' . $parametroInfraestrutura->posicao} = $this->montarDropdownPeso($parametroInfraestrutura);
            $data->popup_dq->{'infraestrutura_' . $parametroInfraestrutura->posicao} = strval($parametros->{'descricao_infraestrutura_' . ($k + 1)});
        }
        foreach ($parametrosQuantitativos as $parametroQuantitativo) {
            $data->titulo_iq->{'quantitativo_' . $parametroQuantitativo->posicao} = $parametroQuantitativo->titulo;
        }

        $qb = $this->db
            ->select('peso_comportamental_1, peso_comportamental_2, peso_comportamental_3')
            ->select('peso_comportamental_4, peso_comportamental_5, peso_comportamental_6')
            ->select('peso_qualidade_1, peso_qualidade_2, peso_qualidade_3, peso_qualidade_4, peso_qualidade_5')
            ->select('peso_qualidade_6, peso_qualidade_7, peso_qualidade_8, peso_qualidade_9, peso_qualidade_10')
            ->select('peso_qualidade_11, peso_qualidade_12, peso_qualidade_13, peso_qualidade_14, peso_qualidade_15')
            ->select('peso_infraestrutura_1, peso_infraestrutura_2, peso_infraestrutura_3, peso_infraestrutura_4')
            ->select('peso_infraestrutura_5, peso_infraestrutura_6, peso_infraestrutura_7');
        $pesos = $qb->where('id_empresa', $this->session->userdata('empresa'))
            ->get('icom_dimensoes_avaliacao')
            ->row();
        if (empty($pesos)) {
            $pesos = $qb->list_fields('icom_dimensoes_avaliacao');
            $pesos = array_combine($pesos, array_pad([], count($pesos), null));
        }
        $data->pesos = $pesos;

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    private function montarDropdownPeso($parametro): ?string
    {
        if (strlen($parametro->titulo) == 0) {
            return null;
        }
        $dropdown = '<select><option value="">selecione...</option>';
        if ($parametro->range_0) {
            $dropdown .= "<option value='$parametro->fator_0'>$parametro->range_0</option>";
        }
        if ($parametro->range_1) {
            $dropdown .= "<option value='$parametro->fator_1'>$parametro->range_1</option>";
        }
        if ($parametro->range_2) {
            $dropdown .= "<option value='$parametro->fator_2'>$parametro->range_2</option>";
        }
        if ($parametro->range_3) {
            $dropdown .= "<option value='$parametro->fator_3'>$parametro->range_3</option>";
        }
        if ($parametro->range_4) {
            $dropdown .= "<option value='$parametro->fator_4'>$parametro->range_4</option>";
        }
        $dropdown .= '</select>';
        return $dropdown;
    }

    //--------------------------------------------------------------------

    private function getEvolucaoColaborador($idAlocado): array
    {
        $alocado = $this->db
            ->where('id', $idAlocado)
            ->get('icom_alocados')
            ->row();

//        $this->load->model('icom_alocado_feedback_model', 'IcomAlocadoFeedbackModel');

//        $feedbacks = $this->IcomAlocadoFeedbackModel
//            ->where('id_usuario', $alocado->id_usuario)
//            ->order_by('nome_usuario_orientador', 'asc')
//            ->order_by('data', 'asc')
//            ->findAll();

        $feedbacks = $this->db
            ->select('a.*, b.mes, b.ano', false)
            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
            ->where('a.id_usuario', $alocado->id_usuario)
            ->where('a.id_alocacao', $alocado->id_alocacao)
            ->group_by(['b.ano', 'b.mes'])
            ->order_by('b.ano')
            ->order_by('b.mes')
            ->order_by('a.data', 'asc')
            ->get('icom_alocados_feedbacks a')
            ->result();

//        $alocadoMeses = $this->db
//            ->select('a.*, b.mes, b.ano', false)
//            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
//            ->where_in('a.id', array_column($feedbacks, 'id_alocado') + [0])
//            ->group_by(['b.ano', 'b.mes'])
//            ->order_by('b.ano')
//            ->order_by('b.mes')
//            ->get('icom_alocados_feedbacks a')
//            ->result();

        $chart = [
            'cp' => [],
            'mq' => [],
            'dq1' => [],
            'dq2' => [],
            'dq3' => [],
        ];
        foreach ($feedbacks as $row) {
            $chart['cp'][] = [
                $row->mes . '/' . $row->ano,
//                intval($row->comprometimento),
//                intval($row->pontualidade),
                intval($row->comportamental_1),
                intval($row->comportamental_2),
                intval($row->comportamental_3),
                intval($row->comportamental_4),
                intval($row->comportamental_5),
                intval($row->comportamental_6),
            ];
            $chart['mq'][] = [
                $row->mes . '/' . $row->ano,
                intval($row->qualidade_1),
                intval($row->qualidade_2),
                intval($row->qualidade_3),
                intval($row->qualidade_4),
                intval($row->qualidade_5),
                intval($row->qualidade_6),
                intval($row->qualidade_7),
                intval($row->qualidade_8),
                intval($row->qualidade_9),
                intval($row->qualidade_10),
                intval($row->qualidade_11),
                intval($row->qualidade_12),
                intval($row->qualidade_13),
                intval($row->qualidade_14),
                intval($row->qualidade_15),
            ];
            $chart['dq1'][] = [
                $row->mes . '/' . $row->ano,
                intval($row->infraestrutura_1),
//                intval(timeToSec($row->tempo_medio)),
            ];
            $chart['dq2'][] = [
                $row->mes . '/' . $row->ano,
                intval($row->infraestrutura_2),
                intval($row->infraestrutura_3),
                intval($row->infraestrutura_4),
//                intval($row->qtde_atendidas),
//                intval($row->qtde_recusadas),
//                intval($row->qtde_reclamacoes),
            ];
            $chart['dq3'][] = [
                $row->mes . '/' . $row->ano,
                intval($row->infraestrutura_5),
                intval($row->infraestrutura_6),
//                intval($row->taxa_ocupacao),
//                intval($row->taxa_absenteismo),
            ];
        }
        return $chart;
    }

    //--------------------------------------------------------------------

    private function getEvolucaoMediaMensal($idAlocado): array
    {
        $alocado = $this->db
            ->where('id', $idAlocado)
            ->get('icom_alocados')
            ->row();

//        $this->load->model('icom_alocado_feedback_model', 'IcomAlocadoFeedbackModel');
//
//        $feedbacks = $this->IcomAlocadoFeedbackModel
//            ->select('id_alocado')
//            ->where('id_usuario', $alocado->id_usuario)
//            ->order_by('nome_usuario_orientador', 'asc')
//            ->order_by('data', 'asc')
//            ->findAll();

        $feedbacks = $this->db
            ->select('a.*, b.mes, b.ano', false)
            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
            ->join('icom_alocacoes_medias_desempenho c', 'c.id_alocacao = b.id', 'left')
            ->where('a.id_usuario', $alocado->id_usuario)
            ->where('a.id_alocacao', $alocado->id_alocacao)
            ->group_by(['b.ano', 'b.mes'])
            ->order_by('b.ano')
            ->order_by('b.mes')
            ->order_by('a.data', 'asc')
            ->get('icom_alocados_feedbacks a')
            ->result();

//        $alocadoMeses = $this->db
//            ->select('c.*, b.mes, b.ano', false)
//            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
//            ->join('icom_alocacoes_medias_desempenho c', 'c.id_alocacao = b.id', 'left')
//            ->where_in('a.id', array_column($feedbacks, 'id_alocado') + [0])
//            ->group_by(['b.ano', 'b.mes'])
//            ->order_by('b.ano')
//            ->order_by('b.mes')
//            ->get('icom_alocados a')
//            ->result();

        $chart = [
            'cp' => [],
            'mq' => [],
            'dq1' => [],
            'dq2' => [],
            'dq3' => [],
        ];
        foreach ($feedbacks as $row) {
            $chart['cp'][] = [
                $row->mes . '/' . $row->ano,
//                intval($row->comprometimento),
//                intval($row->pontualidade),
                intval($row->comportamental_1),
                intval($row->comportamental_2),
                intval($row->comportamental_3),
                intval($row->comportamental_4),
                intval($row->comportamental_5),
                intval($row->comportamental_6),
            ];
            $chart['mq'][] = [
                $row->mes . '/' . $row->ano,
                floatval($row->qualidade_1),
                floatval($row->qualidade_2),
                floatval($row->qualidade_3),
                floatval($row->qualidade_4),
                floatval($row->qualidade_5),
                floatval($row->qualidade_6),
                floatval($row->qualidade_7),
                floatval($row->qualidade_8),
                floatval($row->qualidade_9),
                floatval($row->qualidade_10),
                floatval($row->qualidade_11),
                floatval($row->qualidade_12),
                floatval($row->qualidade_13),
                floatval($row->qualidade_14),
                floatval($row->qualidade_15),
            ];
            $chart['dq1'][] = [
                $row->mes . '/' . $row->ano,
                intval($row->infraestrutura_1),
//                intval(timeToSec($row->tempo_medio)),
            ];
            $chart['dq2'][] = [
                $row->mes . '/' . $row->ano,
                intval($row->infraestrutura_2),
                intval($row->infraestrutura_3),
                intval($row->infraestrutura_4),
//                intval($row->qtde_atendidas),
//                intval($row->qtde_recusadas),
//                intval($row->qtde_reclamacoes),
            ];
            $chart['dq3'][] = [
                $row->mes . '/' . $row->ano,
                intval($row->infraestrutura_5),
                intval($row->infraestrutura_6),
//                intval($row->taxa_ocupacao),
//                intval($row->taxa_absenteismo),
            ];
        }
        return $chart;
    }

    //--------------------------------------------------------------------

    private function getDesempenhoGlobalMensal($idAlocado): array
    {
        $alocado = $this->db
            ->where('id', $idAlocado)
            ->get('icom_alocados')
            ->row();

//        $this->load->model('icom_alocado_feedback_model', 'IcomAlocadoFeedbackModel');
//
//        $feedbacks = $this->IcomAlocadoFeedbackModel
//            ->select('id_alocado')
//            ->where('id_usuario', $alocado->id_usuario)
//            ->order_by('nome_usuario_orientador', 'asc')
//            ->order_by('data', 'asc')
//            ->findAll();

        $feedbacks = $this->db
            ->select('a.desempenho_global, b.mes, b.ano', false)
            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
            ->join('icom_alocacoes_medias_desempenho c', 'c.id_alocacao = b.id', 'left')
            ->where('a.id_usuario', $alocado->id_usuario)
            ->where('a.id_alocacao', $alocado->id_alocacao)
            ->group_by(['b.ano', 'b.mes'])
            ->order_by('b.ano')
            ->order_by('b.mes')
            ->order_by('a.data', 'asc')
            ->get('icom_alocados_feedbacks a')
            ->result();

//        $alocadoMeses = $this->db
//            ->select('a.*, b.mes, b.ano, a.desempenho_global', false)
//            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
//            ->where_in('a.id', array_column($feedbacks, 'id_alocado') + [0])
//            ->group_by(['b.ano', 'b.mes'])
//            ->order_by('b.ano')
//            ->order_by('b.mes')
//            ->get('icom_alocados a')
//            ->result();

        $chart = [];
        foreach ($feedbacks as $row) {
            $chart[] = [
                $row->mes . '/' . $row->ano,
                intval($row->desempenho_global),
            ];
        }
        return $chart;
    }

    private function getMediaDesempenhoGlobalMensal($idAlocado): array
    {
        $alocado = $this->db
            ->where('id', $idAlocado)
            ->get('icom_alocados')
            ->row();

//        $this->load->model('icom_alocado_feedback_model', 'IcomAlocadoFeedbackModel');
//
//        $feedbacks = $this->IcomAlocadoFeedbackModel
//            ->select('id_alocado')
//            ->where('id_usuario', $alocado->id_usuario)
//            ->order_by('nome_usuario_orientador', 'asc')
//            ->order_by('data', 'asc')
//            ->findAll();

        $feedbacks = $this->db
            ->select('a.desempenho_global, b.mes, b.ano', false)
            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
            ->join('icom_alocacoes_medias_desempenho c', 'c.id_alocacao = b.id', 'left')
            ->where('a.id_usuario', $alocado->id_usuario)
            ->where('a.id_alocacao', $alocado->id_alocacao)
            ->group_by(['b.ano', 'b.mes'])
            ->order_by('b.ano')
            ->order_by('b.mes')
            ->order_by('a.data', 'asc')
            ->get('icom_alocados_feedbacks a')
            ->result();

//        $alocadoMeses = $this->db
//            ->select('c.*, b.mes, b.ano, a.desempenho_global', false)
//            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
//            ->join('icom_alocacoes_medias_desempenho c', 'c.id_alocacao = b.id', 'left')
//            ->where_in('a.id', array_column($feedbacks, 'id_alocado') + [0])
//            ->group_by(['b.ano', 'b.mes'])
//            ->order_by('b.ano')
//            ->order_by('b.mes')
//            ->get('icom_alocados a')
//            ->result();

        $chart = [];
        foreach ($feedbacks as $row) {
            $chart[] = [
                $row->mes . '/' . $row->ano,
                intval($row->desempenho_global),
            ];
        }
        return $chart;
    }

    //--------------------------------------------------------------------

    public function ajax_edit_feedback()
    {
        $data = $this->db
            ->join('icom_alocados b', 'b.id = a.id_alocado')
            ->where('a.id', $this->input->post('id_feedback'))
            ->get('icom_alocados_feedbacks a')
            ->row_array();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function selecionar_feedback()
    {
        $this->load->model('icom_alocado_feedback_model', 'IcomAlocadoFeedbackModel');

        $data = $this->IcomAlocadoFeedbackModel
            ->select('id, id_alocado, id_usuario, data')
            ->select('descricao, avaliacao_desempenho, plano_desenvolvimento_melhorias, resultado')
            ->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => 'Nenhum colaborador alocado encontrado.']));
        }

        $usuario = $this->db
            ->select('nome')
            ->where('id', $data->id_usuario)
            ->get('usuarios')
            ->row();

        $qb = $this->db
            ->select('a.*, b.mes, b.ano', false)
            ->select('c.taxa_ocupacao, c.taxa_absenteismo', false)
            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
            ->join('icom_alocados c', 'c.id = a.id_alocado')
            ->where('a.id', $data->id);
        if (!empty($data->id_alocado)) {
            $qb->where('a.id_alocado', $data->id_alocado);
        } else {
            $qb->where('a.id_usuario', $data->id_usuario)
                ->where('b.ano', date('Y', strtotime($data->data)))
                ->where('b.mes', date('m', strtotime($data->data)));
        }
        $alocado = $qb
            ->get('icom_alocados_feedbacks a')
            ->row();

        $this->load->library('calendar');
        if ($alocado) {
            $alocado->taxa_ocupacao = str_replace('.', ',', $alocado->taxa_ocupacao);
            $alocado->taxa_absenteismo = str_replace('.', ',', $alocado->taxa_absenteismo);
        } else {
            $alocado = $this->db->list_fields('icom_alocados');
            $alocado = (object)array_combine($alocado, array_pad([], count($alocado), null));
            $alocado->mes = date('m', strtotime($data->data));
            $alocado->ano = date('Y', strtotime($data->data));
        }

        $pesos = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get('icom_dimensoes_avaliacao')
            ->row();
        $parametrosCp = $this->db->get('icom_parametros_comportamentais')->result();
        $parametrosMq = $this->db->get('icom_parametros_qualidade')->result();
        $parametrosDq = $this->db->get('icom_parametros_infraestrutura')->result();
        $pesosCp = 0;
        $pesosMq = 0;
        $pesosDq = 0;
        foreach ($parametrosCp as $parametroCp) {
            if (!is_null($parametroCp->titulo)) {
                $pesosCp += $pesos->{'peso_comportamental_' . $parametroCp->posicao};
            }
        }
        foreach ($parametrosMq as $parametroMq) {
            if (!is_null($parametroMq->titulo)) {
                $pesosMq += $pesos->{'peso_qualidade_' . $parametroMq->posicao};
            }
        }
        foreach ($parametrosDq as $parametroDq) {
            if (!is_null($parametroDq->titulo)) {
                $pesosDq += $pesos->{'peso_infraestrutura_' . $parametroDq->posicao};
            }
        }
        $alocado->desempenho_cp_percentual = number_format(floatval(100 / max($pesosCp, 1) * $alocado->desempenho_cp), 3, ',', '');
        $alocado->desempenho_mq_percentual = number_format(floatval(100 / max($pesosMq, 1) * $alocado->desempenho_mq), 3, ',', '');
        $alocado->desempenho_dq_percentual = number_format(floatval(100 / max($pesosDq, 1) * $alocado->desempenho_dq), 3, ',', '');
        $alocado->desempenho_global = number_format($alocado->desempenho_global, 3, ',', '');

        unset($alocado->id_usuario);
        $data->dados = $usuario->nome;
        $idFeedback = $alocado->id;
        $idAlocado = $alocado->id_alocado;
        $alocado->id = $idAlocado;
        $alocado->id_feedback = $idFeedback;
        unset($alocado->id_alocado);
        $data->alocado = $alocado;
        unset($data->id);
        unset($data->id_alocado);
        unset($data->id_usuario);
        unset($data->data);

        $data->nome_usuario_orientador = $this->session->userdata('nome');
        $data->data_feedback = date('d/m/Y');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function excluir_feedback()
    {
        $id = $this->input->post('id');

        $this->load->model('icom_alocado_feedback_model', 'IcomAlocadoFeedbackModel');

        $feedback = $this->IcomAlocadoFeedbackModel->findOne($id);

        $this->IcomAlocadoFeedbackModel->delete($id) or exit(json_encode(['erro' => $this->IcomAlocadoFeedbackModel->errors()]));

        $data = $this->db
            ->select('a.*, b.mes, b.ano', false)
            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
            ->where('a.id', $feedback->id_alocado)
            ->get('icom_alocados a')
            ->row();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Nenhum colaborador alocado encontrado.']));
        }

        $this->load->library('calendar');

        $nomeMes = $this->calendar->get_month_name($data->mes);

        $data->dados = $data->nome_usuario . '<br>' . ucfirst($nomeMes) . '/' . $data->ano;

        $this->load->helper('time');
//        $data->tempo_medio = timeSimpleFormat($data->tempo_medio);

        $feedbacks = $this->IcomAlocadoFeedbackModel
            ->select('id, nome_usuario_orientador')
            ->select(["DATE_FORMAT(data, '%d/%m/%Y') AS data"], false)
            ->where('id_usuario', $data->id_usuario)
            ->where('YEAR(data)', $data->ano)
            ->order_by('nome_usuario_orientador', 'asc')
            ->order_by('data', 'asc')
            ->findAll();

        if ($feedbacks) {
            $data->tipo_feedback = 1;
            $idsFeedback = [];
            foreach ($feedbacks as $feedback) {
                $idsFeedback[$feedback->id] = $feedback->data . ' - ' . $feedback->nome_usuario_orientador;
            }
        } else {
            $this->db
                ->set('comportamental_1', null)
                ->set('comportamental_2', null)
                ->set('comportamental_3', null)
                ->set('comportamental_4', null)
                ->set('comportamental_5', null)
                ->set('comportamental_6', null)
                ->set('qualidade_1', null)
                ->set('qualidade_2', null)
                ->set('qualidade_3', null)
                ->set('qualidade_4', null)
                ->set('qualidade_5', null)
                ->set('qualidade_6', null)
                ->set('qualidade_7', null)
                ->set('qualidade_8', null)
                ->set('qualidade_9', null)
                ->set('qualidade_10', null)
                ->set('qualidade_11', null)
                ->set('qualidade_12', null)
                ->set('qualidade_13', null)
                ->set('qualidade_14', null)
                ->set('qualidade_15', null)
                ->set('infraestrutura_1', null)
                ->set('infraestrutura_2', null)
                ->set('infraestrutura_3', null)
                ->set('infraestrutura_4', null)
                ->set('infraestrutura_5', null)
                ->set('infraestrutura_6', null)
                ->set('infraestrutura_7', null)
                ->set('peso_comportamental_1', null)
                ->set('peso_comportamental_2', null)
                ->set('peso_comportamental_3', null)
                ->set('peso_comportamental_4', null)
                ->set('peso_comportamental_5', null)
                ->set('peso_comportamental_6', null)
                ->set('peso_qualidade_1', null)
                ->set('peso_qualidade_2', null)
                ->set('peso_qualidade_3', null)
                ->set('peso_qualidade_4', null)
                ->set('peso_qualidade_5', null)
                ->set('peso_qualidade_6', null)
                ->set('peso_qualidade_7', null)
                ->set('peso_qualidade_8', null)
                ->set('peso_qualidade_9', null)
                ->set('peso_qualidade_10', null)
                ->set('peso_qualidade_11', null)
                ->set('peso_qualidade_12', null)
                ->set('peso_qualidade_13', null)
                ->set('peso_qualidade_14', null)
                ->set('peso_qualidade_15', null)
                ->set('peso_infraestrutura_1', null)
                ->set('peso_infraestrutura_2', null)
                ->set('peso_infraestrutura_3', null)
                ->set('peso_infraestrutura_4', null)
                ->set('peso_infraestrutura_5', null)
                ->set('peso_infraestrutura_6', null)
                ->set('peso_infraestrutura_7', null)
                ->set('quantitativo_1', null)
                ->set('quantitativo_2', null)
                ->set('quantitativo_3', null)
                ->set('quantitativo_4', null)
                ->set('quantitativo_5', null)
                ->set('quantitativo_6', null)
                ->set('quantitativo_7', null)
                ->set('evento_critico_comportamental', null)
                ->set('evento_critico_qualidade', null)
                ->set('desempenho_cp', null)
                ->set('desempenho_mq', null)
                ->set('desempenho_dq', null)
                ->set('desempenho_global', null)
                ->where('a.id', $feedback->id_alocado)
                ->update('icom_alocados a');
            $data->tipo_feedback = 0;
            $idsFeedback = ['' => 'selecione...'];
        }

        $data->id_feedback = array_keys($idsFeedback)[0] ?? '';
        $data->feedbacks = form_dropdown('', $idsFeedback, $data->id_feedback);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function imprimir_feedback()
    {
        $data = $this->db
            ->select(["a.*, DATE_FORMAT(a.data, '%d/%m/%Y') AS data_de"], false)
//            ->select('a.nome_usuario_orientador, a.avaliacao_desempenho, a.plano_desenvolvimento_melhorias')
//            ->join('icom_alocados b', 'b.id = a.id_alocado')
            ->where('a.id', $this->input->get('id'))
            ->get('icom_alocados_feedbacks a')
            ->row_array();

        $pesos = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get('icom_dimensoes_avaliacao')
            ->row();
        $parametrosCp = $this->db->get('icom_parametros_comportamentais')->result();
        $parametrosMq = $this->db->get('icom_parametros_qualidade')->result();
        $parametrosDq = $this->db->get('icom_parametros_infraestrutura')->result();
        $pesosCp = 0;
        $pesosMq = 0;
        $pesosDq = 0;
        foreach ($parametrosCp as $parametroCp) {
            if (!is_null($parametroCp->titulo)) {
                $pesosCp += $pesos->{'peso_comportamental_' . $parametroCp->posicao};
            }
        }
        foreach ($parametrosMq as $parametroMq) {
            if (!is_null($parametroMq->titulo)) {
                $pesosMq += $pesos->{'peso_qualidade_' . $parametroMq->posicao};
            }
        }
        foreach ($parametrosDq as $parametroDq) {
            if (!is_null($parametroDq->titulo)) {
                $pesosDq += $pesos->{'peso_infraestrutura_' . $parametroDq->posicao};
            }
        }
        $data['desempenho_cp_percentual'] = floatval(100 / max($pesosCp, 1) * $data['desempenho_cp']);
        $data['desempenho_mq_percentual'] = floatval(100 / max($pesosMq, 1) * $data['desempenho_mq']);
        $data['desempenho_dq_percentual'] = floatval(100 / max($pesosDq, 1) * $data['desempenho_dq']);

        $empresa = $this->db
            ->select('id AS id_empresa, foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();
        $data['foto'] = $empresa->foto;
        $data['foto_descricao'] = $empresa->foto_descricao;
        $data['data_nome_usuario_orientador'] = $data['data_de'] . ' - ' . $data['nome_usuario_orientador'];

        $data['mes_ano'] = $this->input->get('mes_ano');

        $montarDropdownPeso = function ($parametro, $tipo) use ($data) {
            $dropdown = [];
            for ($i = 0; $i <= 4; $i++) {
                if ($parametro->{'range_' . $i}) {
                    $dropdown[$parametro->{'fator_' . $i}] = $parametro->{'range_' . $i};
                }
            }
            if ($tipo == 'quantitativo') {
                return $data[$tipo . '_' . $parametro->posicao] ?? false;
            }
            $peso = $data[$tipo . '_' . $parametro->posicao] ?? null;
            return $dropdown[$peso] ?? false;
        };

        $parametrosComportamentais = $this->db->where('titulo IS NOT NULL')->get('icom_parametros_comportamentais')->result();
        $parametrosQualidades = $this->db->where('titulo IS NOT NULL')->get('icom_parametros_qualidade')->result();
        $parametrosInfraestrutura = $this->db->where('titulo IS NOT NULL')->get('icom_parametros_infraestrutura')->result();
        $parametrosQuantitativos = $this->db->where('titulo IS NOT NULL')->get('icom_parametros_quantitativos')->result();
        $data['comportamental'] = $data['qualidade'] = $data['infraestrutura'] = $data['quantitativo'] = [];
        foreach ($parametrosComportamentais as $k => $parametroComportamental) {
            if (($valor = $montarDropdownPeso($parametroComportamental, 'comportamental')) !== false) {
                $data['comportamental'][] = [
                    'descricao' => $parametroComportamental->titulo,
                    'valor' => $valor,
                ];
            }
        }
        foreach ($parametrosQualidades as $k => $parametroQualidade) {
            if (($valor = $montarDropdownPeso($parametroQualidade, 'qualidade')) !== false) {
                $data['qualidade'][] = [
                    'descricao' => $parametroQualidade->titulo,
                    'valor' => $valor,
                ];
            }
        }
        foreach ($parametrosInfraestrutura as $k => $parametroInfraestrutura) {
            if (($valor = $montarDropdownPeso($parametroInfraestrutura, 'infraestrutura')) !== false) {
                $data['infraestrutura'][] = [
                    'descricao' => $parametroInfraestrutura->titulo,
                    'valor' => $valor,
                ];
            }
        }
        foreach ($parametrosQuantitativos as $parametroQuantitativo) {
            if (($valor = $montarDropdownPeso($parametroQuantitativo, 'quantitativo')) !== false) {
                $data['quantitativo'][] = [
                    'descricao' => $parametroQuantitativo->titulo,
                    'valor' => $valor,
                ];
            }
        }

        $this->load->library('m_pdf');

        $stylesheet = '#avaliacao_performance thead tr th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= '#avaliacao_performance thead tr, #avaliacao_performance tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= '#avaliacao_performance tbody td { font-size: 11px; padding: 5px; } ';
        $stylesheet .= '.form_avaliado_3 table { margin-top: 10px; margin-bottom: 30px; } ';
        $stylesheet .= '.form_avaliado_3 table tr th, .form_avaliado_3 table tr td { font-size: 12px; padding: 5px; } ';
        $stylesheet .= 'p { font-size: 12px; padding: 5px; vertical-align: top; } ';

        $this->m_pdf->pdf->AddPage('P');
        $this->m_pdf->autoPageBreak = false;
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->load->view('icom/pdf_apontamento_desempenho', $data, true));

        $this->m_pdf->pdf->Output($data['data_nome_usuario_orientador'] . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function pdf_avaliacao_performance_feedback()
    {
        $id = $this->input->get('id');
        $campo = $this->input->get('campo');
        $idFeedback = $this->input->get('id_feedback');
        $nomeCampo = '';
        switch ($campo) {
            case 'descricao':
            case 'descricao_2':
                $nomeCampo = 'Parecer da Avaliação de Desempenho';
                $campo = 'c.descricao';
                break;
            case 'feedback':
                $nomeCampo = 'Feedback da Monitoria';
                $campo = 'a.feedback';
                break;
            case 'avaliacao_desempenho':
                $nomeCampo = 'Feedback de Avaliação de Desempenho';
                $campo = 'c.avaliacao_desempenho';
                break;
            case 'plano_desenvolvimento_melhorias':
                $nomeCampo = 'Plano de Desenvovimento e Melhorias';
                $campo = 'c.plano_desenvolvimento_melhorias';
                break;
            default:
                show_404();
        }

        $data = $this->db
            ->select("c.*, b.mes, b.ano, $campo AS valor_campo", false)
//            ->select("a.*, b.mes, b.ano, $campo AS valor_campo, c.nome_usuario_orientador", false)
            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
            ->join('icom_alocados_feedbacks c', "c.id_alocado = a.id AND c.id_alocacao = b.id AND c.id = '$idFeedback'", 'left')
            ->where('a.id', $id)
            ->get('icom_alocados a')
            ->row_array();

        if (!empty($data) == false) {
            exit(json_encode(['erro' => 'Nenhum colaborador alocado encontrado.']));
        }

        $empresa = $this->db
            ->select('id AS id_empresa, foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $data['nome_campo'] = $nomeCampo;
        $data['foto'] = $empresa->foto;
        $data['foto_descricao'] = $empresa->foto_descricao;

        $this->load->library('Calendar');
        $mesAno = ucfirst($this->calendar->get_month_name($data['mes'])) . '/' . $data['ano'];
        $data['mes_ano'] = $mesAno;

        $this->load->library('m_pdf');

        $stylesheet = '#avaliacao_performance thead tr th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= '#avaliacao_performance thead tr, #avaliacao_performance tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= '#avaliacao_performance tbody td { font-size: 11px; padding: 5px; } ';
        $stylesheet .= '#table thead th { font-size: 12px; padding: 5px; background-color: #f5f5f5;} ';
        $stylesheet .= 'p { font-size: 12px; padding: 5px; vertical-align: top; } ';

        $this->m_pdf->pdf->AddPage('P');
        $this->m_pdf->autoPageBreak = false;
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->load->view('icom/pdf_avaliacao_performance2_feedback', $data, true));

        $this->m_pdf->pdf->Output($data['nome_usuario'] . ' - ' . $nomeCampo . ' - ' . $mesAno . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $data = $this->input->post();

        $idAlocado = $data['id'];
        $id = $data['id_feedback'] ?? null;

        $data['id'] = $id;
        $data['id_alocado'] = $idAlocado;
        $data['data'] = $data['data_feedback'];
        $nomeUsuarioOrientador = $data['nome_usuario_orientador'] ?? null;
        $dataFeedback = $data['data_feedback'] ?? null;
        $descricao = $data['descricao'];
        $avaliacaoDesempenho = $data['avaliacao_desempenho'];
        $planoDesenvolimentoMelhorias = $data['plano_desenvolvimento_melhorias'];
        $eventoCriticoComportamental = $data['evento_critico_comportamental'] ?? null;
        $eventoCriticoQualidade = $data['evento_critico_qualidade'] ?? null;
        unset($data['tipo_feedback']);
        unset($data['id_feedback']);
//        unset($data['nome_usuario_orientador']);
        unset($data['data_feedback']);
//        unset($data['descricao']);
        unset($data['descricao_2']);
//        unset($data['avaliacao_desempenho']);
//        unset($data['plano_desenvolvimento_melhorias']);
        unset($data['desempenho_cp_percentual']);
        unset($data['desempenho_dq_percentual']);
        unset($data['desempenho_mq_percentual']);
        unset($data['evento_critico_comportamental']);
        unset($data['evento_critico_qualidade']);
        $data['desempenho_cp'] = str_replace(',', '.', strval($data['desempenho_cp']));
        $data['desempenho_mq'] = str_replace(',', '.', strval($data['desempenho_mq']));
        $data['desempenho_dq'] = str_replace(',', '.', strval($data['desempenho_dq']));
        $data['desempenho_global'] = str_replace(',', '.', strval($data['desempenho_global']));

        $this->load->model('icom_alocado_model', 'IcomAlocadoModel');

        $dataAlocado = (array)$this->IcomAlocadoModel->find($idAlocado);
        $dataAlocado['evento_critico_comportamental'] = $eventoCriticoComportamental;
        $dataAlocado['evento_critico_qualidade'] = $eventoCriticoQualidade;
        foreach ($data as $k => $row) {
            if (strpos($k, 'peso_') === 0 and array_key_exists($k, $dataAlocado)) {
                $dataAlocado[$k] = $row;
                unset($data[$k]);
            }
        }

        $this->load->library('entities');

        $this->load->model('icom_alocado_feedback_model', 'IcomAlocadoFeedbackModel');

        $data = $this->entities->create('IcomAlocadoFeedback', $data);
        $this->IcomAlocadoFeedbackModel->setValidationLabel('nome_usuario_orientador', 'Avaliação');
        $this->IcomAlocadoFeedbackModel->setValidationLabel('data', 'Data');

        $this->db->trans_start();
        $this->IcomAlocadoFeedbackModel->save($data) or exit(json_encode(['erro' => $this->IcomAlocadoFeedbackModel->errors()]));
        $this->IcomAlocadoModel->update($idAlocado, $dataAlocado) or exit(json_encode(['erro' => $this->IcomAlocadoModel->errors()]));
        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => 'Não foi possível salvar a Avaliação de Performance.']));
        }

        $retorno = ['status' => true];

        if (!$id) {
            $feedbacks = $this->IcomAlocadoFeedbackModel
                ->select(["id, CONCAT(DATE_FORMAT(data, '%d/%m/%Y'), ' - ', nome_usuario_orientador) AS data_nome"], false)
                ->where('id_usuario', $data->id_usuario)
                ->order_by('nome_usuario_orientador', 'asc')
                ->order_by('data', 'asc')
                ->findAll();

            $data->tipo_feedback = 0;
            $idsFeedback = ['' => 'selecione...'] + array_column($feedbacks, 'data_nome', 'id');
            $retorno['feedbacks'] = form_dropdown('', $idsFeedback, $this->IcomAlocadoFeedbackModel->getInsertID());
        }

        echo json_encode($retorno);
    }

    //--------------------------------------------------------------------

    public function ajax_save_media_mensal()
    {
        $this->load->model('icom_alocacao_model', 'IcomAlocacaoModel');

        $alocacao = $this->IcomAlocacaoModel
            ->where($this->input->post())
            ->first();

        $idAlocacao = $alocacao->id ?? null;

        $rows = $this->db
            ->select('b.comportamental_1, b.comportamental_2, b.comportamental_3')
            ->select('b.comportamental_4, b.comportamental_5, b.comportamental_6')
            ->select('b.qualidade_1, b.qualidade_2, b.qualidade_3, b.qualidade_4, b.qualidade_5')
            ->select('b.qualidade_6, b.qualidade_7, b.qualidade_8, b.qualidade_9, b.qualidade_10')
            ->select('b.qualidade_11, b.qualidade_12, b.qualidade_13, b.qualidade_14, b.qualidade_15')
            ->select('b.infraestrutura_1, b.infraestrutura_2, b.infraestrutura_3')
            ->select('b.infraestrutura_4, b.infraestrutura_5, b.infraestrutura_6, b.infraestrutura_7')
            ->join('icom_alocados_feedbacks b', 'b.id_alocacao = a.id')
            ->where('a.id', $idAlocacao)
            ->get('icom_alocacoes a')
            ->result();

        $mediaPerformance = [];
        $this->load->helper('time');

        foreach ($rows as $row) {
            $mediaCp = ($row->comportamental_1 + $row->comportamental_2 + $row->comportamental_3 +
                    $row->comportamental_4 + $row->comportamental_5 + $row->comportamental_6) / 6;
            $mediaMq = ($row->qualidade_1 + $row->qualidade_2 + $row->qualidade_3 + $row->qualidade_4 +
                    $row->qualidade_5 + $row->qualidade_6 + $row->qualidade_7 + $row->qualidade_8 +
                    $row->qualidade_9 + $row->qualidade_10 + $row->qualidade_11 + $row->qualidade_12 +
                    $row->qualidade_13 + $row->qualidade_14 + $row->qualidade_15) / 15;
            $mediaDq = ($row->infraestrutura_1 + $row->infraestrutura_2 + $row->infraestrutura_3 +
                    $row->infraestrutura_4 + $row->infraestrutura_5 + $row->infraestrutura_6 + $row->infraestrutura_7) / 7;

            $mediaPerformance['total'][] = ($mediaCp + $mediaMq + $mediaDq) / 3;
            $mediaPerformance['total_comportamento_performance'][] = $mediaCp;
            $mediaPerformance['comportamental_1'][] = $row->comportamental_1;
            $mediaPerformance['comportamental_2'][] = $row->comportamental_2;
            $mediaPerformance['comportamental_3'][] = $row->comportamental_3;
            $mediaPerformance['comportamental_4'][] = $row->comportamental_4;
            $mediaPerformance['comportamental_5'][] = $row->comportamental_5;
            $mediaPerformance['comportamental_6'][] = $row->comportamental_6;

            $mediaPerformance['total_monitoria_qualidade'][] = $mediaMq;
            $mediaPerformance['qualidade_1'][] = $row->qualidade_1;
            $mediaPerformance['qualidade_2'][] = $row->qualidade_2;
            $mediaPerformance['qualidade_3'][] = $row->qualidade_3;
            $mediaPerformance['qualidade_4'][] = $row->qualidade_4;
            $mediaPerformance['qualidade_5'][] = $row->qualidade_5;
            $mediaPerformance['qualidade_6'][] = $row->qualidade_6;
            $mediaPerformance['qualidade_7'][] = $row->qualidade_7;
            $mediaPerformance['qualidade_8'][] = $row->qualidade_8;
            $mediaPerformance['qualidade_9'][] = $row->qualidade_9;
            $mediaPerformance['qualidade_10'][] = $row->qualidade_10;
            $mediaPerformance['qualidade_11'][] = $row->qualidade_11;
            $mediaPerformance['qualidade_12'][] = $row->qualidade_12;
            $mediaPerformance['qualidade_13'][] = $row->qualidade_13;
            $mediaPerformance['qualidade_14'][] = $row->qualidade_14;
            $mediaPerformance['qualidade_15'][] = $row->qualidade_15;
            $mediaPerformance['total_desempenho_quantitativo'][] = $mediaDq;
//            $mediaPerformance['tempo_medio'][] = timeToSec($row->tempo_medio);
//            $mediaPerformance['qtde_atendidas'][] = $row->qtde_atendidas;
//            $mediaPerformance['qtde_recusadas'][] = $row->qtde_recusadas;
//            $mediaPerformance['taxa_ocupacao'][] = $row->taxa_ocupacao;
//            $mediaPerformance['taxa_absenteismo'][] = $row->taxa_absenteismo;
//            $mediaPerformance['qtde_reclamacoes'][] = $row->qtde_reclamacoes;
            $mediaPerformance['infraestrutura_1'][] = $row->infraestrutura_1;
            $mediaPerformance['infraestrutura_2'][] = $row->infraestrutura_2;
            $mediaPerformance['infraestrutura_3'][] = $row->infraestrutura_3;
            $mediaPerformance['infraestrutura_4'][] = $row->infraestrutura_4;
            $mediaPerformance['infraestrutura_5'][] = $row->infraestrutura_5;
            $mediaPerformance['infraestrutura_6'][] = $row->infraestrutura_6;
            $mediaPerformance['infraestrutura_7'][] = $row->infraestrutura_7;
        }

        $tempData = array_map(function ($value, $k) {
            $retorno = round(array_sum($value) / max(count(array_filter($value)), 1), 2);
//            if ($k == 'tempo_medio') {
//                return secToTime($retorno);
//            }
            return $retorno;
        }, $mediaPerformance, array_keys($mediaPerformance));

        $data = array_combine(array_keys($mediaPerformance), $tempData);
        $data['id_alocacao'] = $idAlocacao;

        $count = $this->db
            ->where('id_alocacao', $idAlocacao)
            ->get('icom_alocacoes_medias_desempenho')
            ->num_rows();

        $status = false;
        if ($count) {
            $status = $this->db->update('icom_alocacoes_medias_desempenho', $data, ['id_alocacao' => $idAlocacao]);
        } elseif ($idAlocacao) {
            $status = $this->db->insert('icom_alocacoes_medias_desempenho', $data);
        }

        if (!$status) {
            die(json_encode(['erro' => 'Não foi possível salvar a média mensal.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_save_media_mensal2()
    {
        $this->load->model('icom_alocacao_model', 'IcomAlocacaoModel');

        $alocacao = $this->IcomAlocacaoModel
            ->where($this->input->post())
            ->first();

        $idAlocacao = $alocacao->id ?? null;

        $query = $this->db
            ->select('b.comportamental_1, b.comportamental_2, b.comportamental_3')
            ->select('b.comportamental_4, b.comportamental_5, b.comportamental_6')
            ->select('b.qualidade_1, b.qualidade_2, b.qualidade_3, b.qualidade_4, b.qualidade_5')
            ->select('b.qualidade_6, b.qualidade_7, b.qualidade_8, b.qualidade_9, b.qualidade_10')
            ->select('b.qualidade_11, b.qualidade_12, b.qualidade_13, b.qualidade_14, b.qualidade_15')
            ->select('b.infraestrutura_1, b.infraestrutura_2, b.infraestrutura_3')
            ->select('b.infraestrutura_4, b.infraestrutura_5, b.infraestrutura_6, b.infraestrutura_7')
            ->join('icom_alocados_feedbacks b', 'b.id_alocacao = a.id')
            ->where('a.id', $idAlocacao)
            ->get('icom_alocacoes a');

        $fields = $query->list_fields();
        $data = array_combine($fields, array_pad([], count($fields), []));

        $numRows = $query->num_rows();
        $result = $query->result_array();
        foreach ($data as $key => &$row) {
            $row = array_sum(array_column($result, $key)) / $numRows;
        }

        $totalCP = [
//            $data['comprometimento'], $data['pontualidade'],
            $data['comportamental_1'], $data['comportamental_2'], $data['comportamental_3'],
            $data['comportamental_4'], $data['comportamental_5'], $data['comportamental_6']];

        $totalMQ = [$data['qualidade_1'], $data['qualidade_2'], $data['qualidade_3'], $data['qualidade_4'],
            $data['qualidade_5'], $data['qualidade_6'], $data['qualidade_7'], $data['qualidade_8'],
            $data['qualidade_9'], $data['qualidade_10'], $data['qualidade_11'], $data['qualidade_12'],
            $data['qualidade_13'], $data['qualidade_14'], $data['qualidade_15']];

        $totalDQ = [$data['infraestrutura_1'], $data['infraestrutura_2'], $data['infraestrutura_3'],
            $data['infraestrutura_4'], $data['infraestrutura_5'], $data['infraestrutura_6'], $data['infraestrutura_7']];

        $data['total_comportamento_performance'] = array_sum($totalCP) / count($totalCP);
        $data['total_monitoria_qualidade'] = array_sum($totalMQ) / count($totalMQ);
        $data['total_desempenho_quantitativo'] = array_sum($totalDQ) / count($totalDQ);


        $total = [$data['total_comportamento_performance'], $data['total_monitoria_qualidade'], $data['total_desempenho_quantitativo']];
        $data['total'] = array_sum($total) / count($total);

        $this->load->helper('time');
//        $tempoMedio = secToTime($data['tempo_medio']);
        foreach ($data as &$row) {
            $row = round($row, 2);
        }
//        $data['tempo_medio'] = $tempoMedio;
        $data['id_alocacao'] = $idAlocacao;

        $count = $this->db
            ->where('id_alocacao', $idAlocacao)
            ->get('icom_alocacoes_medias_desempenho')
            ->num_rows();

        if ($count) {
            $status = $this->db->update('icom_alocacoes_medias_desempenho', $data, ['id_alocacao' => $idAlocacao]);
        } else {
            $status = $this->db->insert('icom_alocacoes_medias_desempenho', $data);
        }

        if ($status == false) {
            die(json_encode(['erro' => 'Não foi possível salvar a média mensal.']));
        }

        echo json_encode(['status' => true]);
    }
}
