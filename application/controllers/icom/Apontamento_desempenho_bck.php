<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Apontamento_desempenho_bck extends MY_Controller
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
        $rows = $this->montarAvaliacaoPerformance2($busca);
        foreach ($rows as $row) {
            unset($row[1]);
        }
        $data['rows'] = $rows;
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

        $alocacao = $this->IcomAlocacaoModel->where($busca)->first();
        $idAlocacao = $alocacao->id ?? null;

        $query = $this->db
            ->select('b.nome AS nome_usuario, d.id, d.comprometimento, d.pontualidade')
            ->select('d.comportamental_1, d.comportamental_2, d.comportamental_3')
            ->select('d.script, d.simpatia, d.empatia, d.postura, d.ferramenta')
            ->select('d.tradutorio, d.linguistico, d.neutralidade, d.discricao, d.fidelidade, d.linguistico_portugues')
//            ->select('d.tempo_medio, d.qtde_atendidas, d.qtde_recusadas')
//            ->select('d.taxa_ocupacao, d.taxa_absenteismo, d.qtde_reclamacoes')
            ->select('d.quantitativo_1, d.quantitativo_2, d.quantitativo_3')
            ->select('d.quantitativo_4, d.quantitativo_5, d.quantitativo_6')
            ->select('d.desempenho_cp, d.desempenho_mq, d.desempenho_dq, d.desempenho_global')
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->join('icom_alocacoes c', "c.id_setor = a.id_setor AND c.id = '$idAlocacao'", 'left')
            ->join('icom_alocados d', 'd.id_alocacao = c.id AND d.id_usuario = b.id', 'left')
            ->join('icom_alocados_feedbacks e', 'e.id_alocacao = c.id AND e.id_alocado = d.id', 'left')
            ->group_start()
            ->where('a.id_supervisor', $supervisor)
            ->or_where("CHAR_LENGTH('$supervisor')", 0)
            ->group_end()
            ->group_start()
            ->where_in('b.status', explode(',', $status) + [0])
            ->or_where("CHAR_LENGTH('$status')", 0)
            ->group_end()
            ->group_by('b.id')
            ->order_by('b.nome', 'asc')
            ->order_by('e.data', 'desc')
            ->get('icom_postos a');

        $this->load->library('dataTables');
        $output = $this->datatables->generate($query);

        $data = [];
        $mediaPerformance = [];
        $this->load->helper('time');

        foreach ($output->data as $row) {
            $mediaCp = ($row->comprometimento + $row->pontualidade +
                    $row->comportamental_1 + $row->comportamental_2 + $row->comportamental_3) / 5;
            $mediaMq = ($row->script + $row->simpatia + $row->empatia + $row->postura +
                    $row->ferramenta + $row->tradutorio + $row->linguistico +
                    $row->neutralidade + $row->discricao + $row->fidelidade + $row->linguistico_portugues) / 11;

            $avaliacoesPerformance = [
//                null,
                $row->desempenho_global,
                $row->desempenho_cp,
                $mediaCp,
                $row->comprometimento !== null ? (int)$row->comprometimento : null,
                $row->desempenho_mq,
                $row->pontualidade !== null ? (int)$row->pontualidade : null,
                $row->comportamental_1 !== null ? (int)$row->comportamental_1 : null,
                $row->comportamental_2 !== null ? (int)$row->comportamental_2 : null,
                $row->comportamental_3 !== null ? (int)$row->comportamental_3 : null,
                $mediaMq,
                $row->script !== null ? (int)$row->script : null,
                $row->simpatia !== null ? (int)$row->simpatia : null,
                $row->empatia !== null ? (int)$row->empatia : null,
                $row->postura !== null ? (int)$row->postura : null,
                $row->ferramenta !== null ? (int)$row->ferramenta : null,
                $row->desempenho_dq,
                $row->tradutorio !== null ? (int)$row->tradutorio : null,
                $row->linguistico !== null ? (int)$row->linguistico : null,
                $row->neutralidade !== null ? (int)$row->neutralidade : null,
                $row->discricao !== null ? (int)$row->discricao : null,
                $row->fidelidade !== null ? (int)$row->fidelidade : null,
                $row->linguistico_portugues !== null ? (int)$row->linguistico_portugues : null,
                null,
//                $row->tempo_medio !== null ? $row->tempo_medio : null,
//                $row->qtde_atendidas !== null ? (int)$row->qtde_atendidas : null,
//                $row->qtde_recusadas !== null ? (int)$row->qtde_recusadas : null,
//                $row->taxa_ocupacao !== null ? (float)$row->taxa_ocupacao : null,
//                $row->taxa_absenteismo !== null ? (float)$row->taxa_absenteismo : null,
//                $row->qtde_reclamacoes !== null ? (int)$row->qtde_reclamacoes : null,
                $row->quantitativo_1 !== null ? (int)$row->quantitativo_1 : null,
                $row->quantitativo_2 !== null ? (int)$row->quantitativo_2 : null,
                $row->quantitativo_3 !== null ? (int)$row->quantitativo_3 : null,
                $row->quantitativo_4 !== null ? (int)$row->quantitativo_4 : null,
//                $row->quantitativo_5 !== null ? (int)$row->quantitativo_5 : null,
//                $row->quantitativo_6 !== null ? (int)$row->quantitativo_6 : null,
            ];

//            $mediaPerformance[26][] = null;
//            $mediaPerformance[1][] = $mediaCp;
            $mediaPerformance[0][] = $row->desempenho_global;
            $mediaPerformance[1][] = $row->desempenho_cp;
            $mediaPerformance[2][] = $row->comprometimento;
            $mediaPerformance[3][] = $row->pontualidade;
            $mediaPerformance[4][] = $row->desempenho_mq;
//            $mediaPerformance[4][] = $row->comportamental_1;
            $mediaPerformance[5][] = $row->comportamental_2;
            $mediaPerformance[6][] = $row->comportamental_3;

//            $mediaPerformance[7][] = $mediaMq;
            $mediaPerformance[7][] = $row->desempenho_mq;
            $mediaPerformance[8][] = $row->script;
            $mediaPerformance[9][] = $row->simpatia;
            $mediaPerformance[10][] = $row->empatia;
            $mediaPerformance[11][] = $row->postura;
            $mediaPerformance[12][] = $row->ferramenta;
            $mediaPerformance[13][] = $row->tradutorio;
            $mediaPerformance[14][] = $row->linguistico;
            $mediaPerformance[15][] = $row->desempenho_dq;
//            $mediaPerformance[15][] = $row->neutralidade;
            $mediaPerformance[16][] = $row->discricao;
            $mediaPerformance[17][] = $row->fidelidade;
            $mediaPerformance[18][] = $row->linguistico_portugues;
            $mediaPerformance[19][] = null;

//            $mediaPerformance[19][] = timeToSec($row->tempo_medio);
//            $mediaPerformance[20][] = $row->qtde_atendidas;
//            $mediaPerformance[21][] = $row->qtde_recusadas;
//            $mediaPerformance[22][] = $row->taxa_ocupacao;
//            $mediaPerformance[23][] = $row->taxa_absenteismo;
//            $mediaPerformance[24][] = $row->qtde_reclamacoes;

            $mediaPerformance[20][] = $row->quantitativo_1;
            $mediaPerformance[21][] = $row->quantitativo_2;
            $mediaPerformance[22][] = $row->quantitativo_3;
            $mediaPerformance[23][] = $row->quantitativo_4;
            $mediaPerformance[24][] = $row->quantitativo_5;
            $mediaPerformance[25][] = $row->quantitativo_6;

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
                ['<button type="button" class="btn btn-info btn-xs" onclick="editAvaliacaoPerformance2(\'' . intval($row->id) . '\', \'cp\')" title="Avaliação de desempenho">Avaliação de desempenho</button>'],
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
            ->select('id, nome_usuario_orientador')
            ->select(["DATE_FORMAT(data, '%d/%m/%Y') AS data"], false)
            ->where('id_usuario', $data->id_usuario)
            ->order_by('nome_usuario_orientador', 'asc')
            ->order_by('data', 'asc')
            ->findAll();

        $data->tipo_feedback = 0;
        if ($feedbacks) {
//            $data->tipo_feedback = $data->id_feedback ? 1 : 0;
            $idsFeedback = [];
            foreach ($feedbacks as $feedback) {
                $idsFeedback[$feedback->id] = $feedback->data . ' - ' . $feedback->nome_usuario_orientador;
            }
        } else {
            $idsFeedback = ['' => 'selecione...'];
        }

        $data->feedbacks = form_dropdown('', $idsFeedback, $data->id_feedback);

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

        $parametros = $this->db->get('icom_parametros_quantitativos')->result();
        $data->titulo = new stdClass;
        $data->titulo->quantitativo_1 = 'Parâmetro 1';
        $data->titulo->quantitativo_2 = 'Parâmetro 2';
        $data->titulo->quantitativo_3 = 'Parâmetro 3';
        $data->titulo->quantitativo_4 = 'Parâmetro 4';
        $data->titulo->quantitativo_5 = 'Parâmetro 5';
        $data->titulo->quantitativo_6 = 'Parâmetro 6';
        $data->dropdown = new stdClass;
        $data->dropdown->quantitativo_1 = form_dropdown('', ['' => 'selecione...']);
        $data->dropdown->quantitativo_2 = form_dropdown('', ['' => 'selecione...']);
        $data->dropdown->quantitativo_3 = form_dropdown('', ['' => 'selecione...']);
        $data->dropdown->quantitativo_4 = form_dropdown('', ['' => 'selecione...']);
        $data->dropdown->quantitativo_5 = form_dropdown('', ['' => 'selecione...']);
        $data->dropdown->quantitativo_6 = form_dropdown('', ['' => 'selecione...']);
        foreach ($parametros as $parametro) {
            $data->titulo->{'quantitativo_' . $parametro->posicao} = $parametro->titulo;
            $dropdown = ['' => 'selecione...'];
            if ($parametro->range_0) {
                $dropdown[$parametro->fator_0] = $parametro->range_0;
            }
            if ($parametro->range_1) {
                $dropdown[$parametro->fator_1] = $parametro->range_1;
            }
            if ($parametro->range_2) {
                $dropdown[$parametro->fator_2] = $parametro->range_2;
            }
            if ($parametro->range_3) {
                $dropdown[$parametro->fator_3] = $parametro->range_3;
            }
            if ($parametro->range_4) {
                $dropdown[$parametro->fator_4] = $parametro->range_4;
            }
            $data->dropdown->{'quantitativo_' . $parametro->posicao} = form_dropdown('', $dropdown);
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    private function getEvolucaoColaborador($idAlocado): array
    {
        $alocado = $this->db
            ->where('id', $idAlocado)
            ->get('icom_alocados')
            ->row();

        $this->load->model('icom_alocado_feedback_model', 'IcomAlocadoFeedbackModel');

        $feedbacks = $this->IcomAlocadoFeedbackModel
            ->select('id_alocado')
            ->where('id_usuario', $alocado->id_usuario)
            ->order_by('nome_usuario_orientador', 'asc')
            ->order_by('data', 'asc')
            ->findAll();

        $alocadoMeses = $this->db
            ->select('a.*, b.mes, b.ano', false)
            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
            ->where_in('a.id', array_column($feedbacks, 'id_alocado') + [0])
            ->group_by(['b.ano', 'b.mes'])
            ->order_by('b.ano')
            ->order_by('b.mes')
            ->get('icom_alocados a')
            ->result();

        $chart = [
            'cp' => [],
            'mq' => [],
            'dq1' => [],
            'dq2' => [],
            'dq3' => [],
        ];
        foreach ($alocadoMeses as $row) {
            $chart['cp'][] = [
                $row->mes . '/' . $row->ano,
                intval($row->comprometimento),
                intval($row->pontualidade),
                intval($row->comportamental_1),
                intval($row->comportamental_2),
                intval($row->comportamental_3),
            ];
            $chart['mq'][] = [
                $row->mes . '/' . $row->ano,
                intval($row->simpatia),
                intval($row->script),
                intval($row->empatia),
                intval($row->postura),
                intval($row->ferramenta),
                intval($row->tradutorio),
                intval($row->linguistico),
                intval($row->neutralidade),
                intval($row->discricao),
                intval($row->fidelidade),
                intval($row->linguistico_portugues),
            ];
            $chart['dq1'][] = [
                $row->mes . '/' . $row->ano,
                intval($row->quantitativo_1),
//                intval(timeToSec($row->tempo_medio)),
            ];
            $chart['dq2'][] = [
                $row->mes . '/' . $row->ano,
                intval($row->quantitativo_2),
                intval($row->quantitativo_3),
                intval($row->quantitativo_4),
//                intval($row->qtde_atendidas),
//                intval($row->qtde_recusadas),
//                intval($row->qtde_reclamacoes),
            ];
            $chart['dq3'][] = [
                $row->mes . '/' . $row->ano,
                intval($row->quantitativo_5),
                intval($row->quantitativo_6),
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

        $this->load->model('icom_alocado_feedback_model', 'IcomAlocadoFeedbackModel');

        $feedbacks = $this->IcomAlocadoFeedbackModel
            ->select('id_alocado')
            ->where('id_usuario', $alocado->id_usuario)
            ->order_by('nome_usuario_orientador', 'asc')
            ->order_by('data', 'asc')
            ->findAll();

        $alocadoMeses = $this->db
            ->select('c.*, b.mes, b.ano', false)
            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
            ->join('icom_alocacoes_medias_desempenho c', 'c.id_alocacao = b.id', 'left')
            ->where_in('a.id', array_column($feedbacks, 'id_alocado') + [0])
            ->group_by(['b.ano', 'b.mes'])
            ->order_by('b.ano')
            ->order_by('b.mes')
            ->get('icom_alocados a')
            ->result();

        $chart = [
            'cp' => [],
            'mq' => [],
            'dq1' => [],
            'dq2' => [],
            'dq3' => [],
        ];
        foreach ($alocadoMeses as $row) {
            $chart['cp'][] = [
                $row->mes . '/' . $row->ano,
                intval($row->comprometimento),
                intval($row->pontualidade),
                intval($row->comportamental_1),
                intval($row->comportamental_2),
                intval($row->comportamental_3),
            ];
            $chart['mq'][] = [
                $row->mes . '/' . $row->ano,
                floatval($row->simpatia),
                floatval($row->script),
                floatval($row->empatia),
                floatval($row->postura),
                floatval($row->ferramenta),
                floatval($row->tradutorio),
                floatval($row->linguistico),
                floatval($row->neutralidade),
                floatval($row->discricao),
                floatval($row->fidelidade),
                floatval($row->linguistico_portugues),
            ];
            $chart['dq1'][] = [
                $row->mes . '/' . $row->ano,
                intval($row->quantitativo_1),
//                intval(timeToSec($row->tempo_medio)),
            ];
            $chart['dq2'][] = [
                $row->mes . '/' . $row->ano,
                intval($row->quantitativo_2),
                intval($row->quantitativo_3),
                intval($row->quantitativo_4),
//                intval($row->qtde_atendidas),
//                intval($row->qtde_recusadas),
//                intval($row->qtde_reclamacoes),
            ];
            $chart['dq3'][] = [
                $row->mes . '/' . $row->ano,
                intval($row->quantitativo_5),
                intval($row->quantitativo_6),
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

        $this->load->model('icom_alocado_feedback_model', 'IcomAlocadoFeedbackModel');

        $feedbacks = $this->IcomAlocadoFeedbackModel
            ->select('id_alocado')
            ->where('id_usuario', $alocado->id_usuario)
            ->order_by('nome_usuario_orientador', 'asc')
            ->order_by('data', 'asc')
            ->findAll();

        $alocadoMeses = $this->db
            ->select('a.*, b.mes, b.ano, a.desempenho_global', false)
            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
            ->where_in('a.id', array_column($feedbacks, 'id_alocado') + [0])
            ->group_by(['b.ano', 'b.mes'])
            ->order_by('b.ano')
            ->order_by('b.mes')
            ->get('icom_alocados a')
            ->result();

        $chart = [];
        foreach ($alocadoMeses as $row) {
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

        $this->load->model('icom_alocado_feedback_model', 'IcomAlocadoFeedbackModel');

        $feedbacks = $this->IcomAlocadoFeedbackModel
            ->select('id_alocado')
            ->where('id_usuario', $alocado->id_usuario)
            ->order_by('nome_usuario_orientador', 'asc')
            ->order_by('data', 'asc')
            ->findAll();

        $alocadoMeses = $this->db
            ->select('c.*, b.mes, b.ano, a.desempenho_global', false)
            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
            ->join('icom_alocacoes_medias_desempenho c', 'c.id_alocacao = b.id', 'left')
            ->where_in('a.id', array_column($feedbacks, 'id_alocado') + [0])
            ->group_by(['b.ano', 'b.mes'])
            ->order_by('b.ano')
            ->order_by('b.mes')
            ->get('icom_alocados a')
            ->result();

        $chart = [];
        foreach ($alocadoMeses as $row) {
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
            ->select('id_alocado, id_usuario, data')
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
            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
            ->where('a.id', $data->id_alocado);
        if (!empty($data->id_alocado)) {
            $qb->where('a.id', $data->id_alocado);
        } else {
            $qb->where('a.id_usuario', $data->id_usuario)
                ->where('b.ano', date('Y', strtotime($data->data)))
                ->where('b.mes', date('m', strtotime($data->data)));
        }
        $alocado = $qb
            ->get('icom_alocados a')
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

        unset($alocado->id_usuario);
        $data->dados = $usuario->nome;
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
            $data->tipo_feedback = 0;
            $idsFeedback = ['' => 'selecione...'];
        }

        $data->id_feedback = array_keys($idsFeedback)[0] ?? '';
        $data->feedbacks = form_dropdown('', $idsFeedback, $data->id_feedback);

        echo json_encode($data);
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
            ->select("a.*, b.mes, b.ano, $campo AS valor_campo, c.nome_usuario_orientador", false)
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

        $id = $data['id'];
        $idFeedback = $data['id_feedback'] ?? null;
        $nomeUsuarioOrientador = $data['nome_usuario_orientador'] ?? null;
        $dataFeedback = $data['data_feedback'] ?? null;
        $descricao = $data['descricao'];
        $avaliacaoDesempenho = $data['avaliacao_desempenho'];
        $planoDesenvolimentoMelhorias = $data['plano_desenvolvimento_melhorias'];
        unset($data['id']);
        unset($data['tipo_feedback']);
        unset($data['id_feedback']);
        unset($data['nome_usuario_orientador']);
        unset($data['data_feedback']);
        unset($data['descricao']);
        unset($data['descricao_2']);
        unset($data['avaliacao_desempenho']);
        unset($data['plano_desenvolvimento_melhorias']);

        if (!array_key_exists('evento_critico_comportamental', $data)) {
            $data['evento_critico_comportamental'] = null;
        }
        if (!array_key_exists('evento_critico_qualidade', $data)) {
            $data['evento_critico_qualidade'] = null;
        }

        $this->load->library('entities');

        $this->load->model('icom_alocado_feedback_model', 'IcomAlocadoFeedbackModel');

        $data = $this->entities->create('IcomAlocado', $data);

        if ($idFeedback) {
            $data2 = $this->IcomAlocadoFeedbackModel->findOne($idFeedback);
            if (!empty($data2->alocacao) == false) {
                $alocado = $this->db
                    ->select('id_alocacao')
                    ->where('id', $id)
                    ->get('icom_alocados')
                    ->row();

                $data2->id_alocacao = $alocado->id_alocacao;
            }
            if (!empty($data2->alocado) == false) {
                $data2->id_alocado = $id;
            }
            $data2->descricao = $descricao;
            $data2->avaliacao_desempenho = $avaliacaoDesempenho;
            $data2->plano_desenvolvimento_melhorias = $planoDesenvolimentoMelhorias;
        } else {
            $feedback = [
                'id' => $idFeedback,
                'id_alocacao' => $data->id_alocacao,
                'id_alocado' => $id,
                'id_usuario' => $data->id_usuario,
                'nome_usuario_orientador' => $nomeUsuarioOrientador,
                'data' => $dataFeedback,
                'descricao' => $descricao,
                'avaliacao_desempenho' => $avaliacaoDesempenho,
                'plano_desenvolvimento_melhorias' => $planoDesenvolimentoMelhorias,
            ];
            $data2 = $this->entities->create('IcomAlocadoFeedback', $feedback);
        }

        $this->load->model('icom_alocado_model', 'IcomAlocadoModel');

        $this->db->trans_start();
        $this->IcomAlocadoModel->update($id, $data) or exit(json_encode(['erro' => $this->IcomAlocadoModel->errors()]));
        $this->IcomAlocadoFeedbackModel->save($data2) or exit(json_encode(['erro' => $this->IcomAlocadoFeedbackModel->errors()]));
        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => 'Não foi possível salvar a Avaliação de Performance.']));
        }

        echo json_encode(['status' => true]);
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
            ->select('b.comprometimento, b.pontualidade')
            ->select('b.comportamental_1, b.comportamental_2, b.comportamental_3')
            ->select('b.script, b.simpatia, b.empatia, b.postura, b.ferramenta')
            ->select('b.tradutorio, b.linguistico, b.neutralidade, b.discricao, b.fidelidade, b.linguistico_portugues')
//            ->select('b.tempo_medio, b.qtde_atendidas, b.qtde_recusadas')
//            ->select('b.taxa_ocupacao, b.taxa_absenteismo, b.qtde_reclamacoes')
            ->select('b.quantitativo_1, b.quantitativo_2, b.quantitativo_3')
            ->select('b.quantitativo_4, b.quantitativo_5, b.quantitativo_6')
            ->join('icom_alocados b', 'b.id_alocacao = a.id')
            ->where('a.id', $idAlocacao)
            ->get('icom_alocacoes a')
            ->result();

        $mediaPerformance = [];
        $this->load->helper('time');

        foreach ($rows as $row) {
            $mediaCp = ($row->comprometimento + $row->pontualidade + $row->comportamental_1 +
                    $row->comportamental_2 + $row->comportamental_3) / 5;
            $mediaMq = ($row->script + $row->simpatia + $row->empatia + $row->postura +
                    $row->ferramenta + $row->tradutorio + $row->linguistico +
                    $row->neutralidade + $row->discricao + $row->fidelidade + $row->linguistico_portugues) / 11;
//            $mediaDq = (timeToSec($row->tempo_medio) + $row->qtde_atendidas + $row->qtde_recusadas +
//                    $row->taxa_ocupacao + $row->taxa_absenteismo + $row->qtde_reclamacoes) / 6;
            $mediaDq = ($row->quantitativo_1 + $row->quantitativo_2 + $row->quantitativo_3 +
                    $row->quantitativo_4 + $row->quantitativo_5 + $row->quantitativo_6) / 6;

            $mediaPerformance['total'][] = ($mediaCp + $mediaMq + $mediaDq) / 3;
            $mediaPerformance['total_comportamento_performance'][] = $mediaCp;
            $mediaPerformance['comprometimento'][] = $row->comprometimento;
            $mediaPerformance['pontualidade'][] = $row->pontualidade;
            $mediaPerformance['comportamental_1'][] = $row->comportamental_1;
            $mediaPerformance['comportamental_2'][] = $row->comportamental_2;
            $mediaPerformance['comportamental_3'][] = $row->comportamental_3;

            $mediaPerformance['total_monitoria_qualidade'][] = $mediaMq;
            $mediaPerformance['script'][] = $row->script;
            $mediaPerformance['simpatia'][] = $row->simpatia;
            $mediaPerformance['empatia'][] = $row->empatia;
            $mediaPerformance['postura'][] = $row->postura;
            $mediaPerformance['ferramenta'][] = $row->ferramenta;
            $mediaPerformance['tradutorio'][] = $row->tradutorio;
            $mediaPerformance['linguistico'][] = $row->linguistico;
            $mediaPerformance['neutralidade'][] = $row->neutralidade;
            $mediaPerformance['discricao'][] = $row->discricao;
            $mediaPerformance['fidelidade'][] = $row->fidelidade;
            $mediaPerformance['linguistico_portugues'][] = $row->linguistico_portugues;
            $mediaPerformance['total_desempenho_quantitativo'][] = $mediaDq;
//            $mediaPerformance['tempo_medio'][] = timeToSec($row->tempo_medio);
//            $mediaPerformance['qtde_atendidas'][] = $row->qtde_atendidas;
//            $mediaPerformance['qtde_recusadas'][] = $row->qtde_recusadas;
//            $mediaPerformance['taxa_ocupacao'][] = $row->taxa_ocupacao;
//            $mediaPerformance['taxa_absenteismo'][] = $row->taxa_absenteismo;
//            $mediaPerformance['qtde_reclamacoes'][] = $row->qtde_reclamacoes;
            $mediaPerformance['quantitativo_1'][] = $row->quantitativo_1;
            $mediaPerformance['quantitativo_2'][] = $row->quantitativo_2;
            $mediaPerformance['quantitativo_3'][] = $row->quantitativo_3;
            $mediaPerformance['quantitativo_4'][] = $row->quantitativo_4;
            $mediaPerformance['quantitativo_5'][] = $row->quantitativo_5;
            $mediaPerformance['quantitativo_6'][] = $row->quantitativo_6;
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
            ->select('b.comprometimento, b.pontualidade')
            ->select('b.comportamental_1, b.comportamental_2, b.comportamental_3')
            ->select('b.script, b.simpatia, b.empatia, b.postura, b.ferramenta')
            ->select('b.tradutorio, b.linguistico, b.neutralidade, b.discricao, b.fidelidade, b.linguistico_portugues')
//            ->select('TIME_TO_SEC(b.tempo_medio) AS tempo_medio', false)
//            ->select('b.qtde_atendidas, b.qtde_recusadas')
//            ->select('b.taxa_ocupacao, b.taxa_absenteismo, b.qtde_reclamacoes')
            ->select('b.quantitativo_1, b.quantitativo_2, b.quantitativo_3')
            ->select('b.quantitativo_4, b.quantitativo_5, b.quantitativo_6')
            ->join('icom_alocados b', 'b.id_alocacao = a.id')
            ->where('a.id', $idAlocacao)
            ->get('icom_alocacoes a');

        $fields = $query->list_fields();
        $data = array_combine($fields, array_pad([], count($fields), []));

        $numRows = $query->num_rows();
        $result = $query->result_array();
        foreach ($data as $key => &$row) {
            $row = array_sum(array_column($result, $key)) / $numRows;
        }

        $totalCP = [$data['comprometimento'], $data['pontualidade'],
            $data['comportamental_1'], $data['comportamental_2'], $data['comportamental_3']];

        $totalMQ = [$data['script'], $data['simpatia'], $data['empatia'], $data['postura'],
            $data['ferramenta'], $data['tradutorio'], $data['linguistico'], $data['neutralidade'],
            $data['discricao'], $data['fidelidade'], $data['linguistico_portugues']];

//        $totalDQ = [$data['tempo_medio'], $data['qtde_atendidas'], $data['qtde_recusadas'],
//            $data['taxa_ocupacao'], $data['taxa_absenteismo'], $data['qtde_reclamacoes']];
        $totalDQ = [$data['quantitativo_1'], $data['quantitativo_2'], $data['quantitativo_3'],
            $data['quantitativo_4'], $data['quantitativo_5'], $data['quantitativo_6']];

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
