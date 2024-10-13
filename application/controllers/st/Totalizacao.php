<?php

defined('BASEPATH') or exit('No direct script access allowed');

require_once 'Views_st.php';

class Totalizacao extends MY_Controller
{
    public function index()
    {
        if ($this->session->userdata('tipo') == 'funcionario' and in_array($this->session->userdata('nivel'), [9, 10, 11])) {

            $filtro = $this->db
                ->select('depto, area, setor')
                ->where('id', $this->session->userdata('id'))
                ->get('usuarios')
                ->row();

            if (in_array($this->session->userdata('nivel'), [9, 10])) {
                $data = $this->get_filtros_usuarios($filtro->depto);
            } else {
                $data = $this->get_filtros_usuarios($filtro->depto, $filtro->area, $filtro->setor);
                unset($data['area'][''], $data['setor']['']);
            }
            unset($data['depto']['']);
        } else {

            $data = $this->get_filtros_usuarios();
        }

        $data['meses'] = [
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
        ];
        $data['mes'] = $data['meses'][date('m')];

        if ($this->session->userdata('tipo') == 'funcionario' and in_array($this->session->userdata('nivel'), [9, 10, 11])) {
            $qb = $this->db;
            if (in_array($this->session->userdata('nivel'), [9, 10])) {
                $qb->select("depto, '' AS area, '' AS setor", false);
            } else {
                $qb->select('depto, area, setor');
            }
            $status = $qb
                ->where('id', $this->session->userdata('id'))
                ->get('usuarios')
                ->row();

            $data['depto_atual'] = $status->depto;
            $data['area_atual'] = $status->area;
            $data['setor_atual'] = $status->setor;
        } else {
            $data['depto_atual'] = '';
            $data['area_atual'] = '';
            $data['setor_atual'] = '';
        }

        $rows = $this->db
            ->select('a.id, b.nome')
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->join('st_alocacoes c', 'c.id = a.id_alocacao')
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->where('c.data', date('Y-m-d'))
            ->where('c.setor !=', 'EMTU- São Jose dos Campos')
            ->order_by('b.nome', 'asc')
            ->get('st_alocados a')
            ->result();

        $data['backup'] = ['' => 'selecione...'];
        foreach ($rows as $row) {
            $data['backup'][$row->id] = $row->nome;
        }

        $data['detalhes'] = $this->db
            ->select('DISTINCT(a.id_detalhe_evento) AS detalhe', false)
            ->join('st_alocados b', 'b.id = a.id_alocado')
            ->join('st_alocacoes c', 'c.id = b.id_alocacao')
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->where('CHAR_LENGTH(a.id_detalhe_evento) >', 0)
            ->where('c.setor !=', 'EMTU- São Jose dos Campos')
            ->order_by('a.id_detalhe_evento', 'asc')
            ->get('st_apontamentos a')
            ->result();

        $this->load->view('st/totalizacao', $data);
    }

    //--------------------------------------------------------------------

    public function atualizar_filtro()
    {
        $depto = $this->input->post('depto');
        $area = $this->input->post('area');
        $setor = $this->input->post('setor');
        $cargo = $this->input->post('cargo');
        $funcao = $this->input->post('funcao');

        $filtro = $this->get_filtros_usuarios($depto, $area, $setor, $cargo, $funcao);
        if ($this->session->userdata('tipo') == 'funcionario' and in_array($this->session->userdata('nivel'), [9, 10, 11])) {
            if (!in_array($this->session->userdata('nivel'), [9, 10])) {
                unset($filtro['area'][''], $filtro['setor']['']);
            }
            unset($filtro['depto']['']);
        }

        $data = [
            'area' => form_dropdown('area', $filtro['area'], $area, 'onchange="atualizarFiltro()" class="form-control input-sm"'),
            'setor' => form_dropdown('setor', $filtro['setor'], $setor, 'onchange="atualizarFiltro()" class="form-control input-sm"'),
            'cargo' => form_dropdown('cargo', $filtro['cargo'], $cargo, 'onchange="atualizarFiltro()" class="form-control input-sm"'),
            'funcao' => form_dropdown('funcao', $filtro['funcao'], $funcao, 'onchange="atualizarFiltro()" class="form-control input-sm"'),
        ];

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function novo()
    {
        $empresa = $this->session->userdata('empresa');
        $post = $this->input->post();
        $mes = empty($post['mes']) ? date('m') : $post['mes'];
        $ano = empty($post['ano']) ? date('Y') : $post['ano'];

        $numRows = $this->db
            ->where('id_empresa', $empresa)
            ->where('data', date('Y-m-t', mktime(0, 0, 0, $mes, 1, $ano)))
            ->where('depto', $post['depto'])
            ->where('area', $post['area'])
            ->where('setor', $post['setor'])
            ->where('setor !=', 'EMTU- São Jose dos Campos')
            ->get('st_alocacoes')
            ->num_rows();

        if ($numRows) {
            exit;
        }

        $data = [
            'id_empresa' => $empresa,
            'data' => date('Y-m-t', mktime(0, 0, 0, $mes, 1, $ano)),
            'depto' => $post['depto'],
            'area' => $post['area'],
            'setor' => $post['setor'],
        ];
        $this->db->trans_start();

        $this->db->insert('st_alocacoes', $data);
        $idAlocacao = $this->db->insert_id();

        $data2 = $this->db
            ->select("'$idAlocacao' AS id_alocacao, a.id AS id_usuario", false)
            ->select("'I' AS tipo_horario, 'P' AS nivel", false)
            ->where('a.depto', $post['depto'])
            ->where('a.area', $post['area'])
            ->where('a.setor', $post['setor'])
            ->get('usuarios a, (SELECT @rownum:=0) b')
            ->result_array();

        $this->db->insert_batch('st_alocados', $data2);

        $this->db->trans_complete();
        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $post = $this->input->post();
        parse_str($this->input->post('busca'), $busca);

        $alocacao = $this->db
            ->select('CASE WHEN dia_fechamento > 0 THEN dia_fechamento END AS dia_fechamento, mes_bloqueado', false)
            ->where("DATE_FORMAT(data, '%Y-%m') =", "{$busca['ano']}-{$busca['mes']}")
            ->where('depto', $busca['depto'] ?? null)
            ->where('area', $busca['area'] ?? null)
            ->where('setor', $busca['setor'] ?? null)
            ->where('setor !=', 'EMTU- São Jose dos Campos')
            ->get('st_alocacoes')
            ->row();

        if (isset($post['dia_fechamento']) and empty(intval($post['dia_fechamento']))) {
            $post['dia_fechamento'] = $alocacao->dia_fechamento ?? '';
        }

        $viewsSt = new Views_st();

        if (!empty($post['dia_fechamento'])) {
            $sqlMesAno = "SELECT DATE_ADD(DATE_SUB(STR_TO_DATE('{$post['dia_fechamento']}/{$busca['mes']}/{$busca['ano']}', '%d/%m/%Y'), INTERVAL 1 MONTH), INTERVAL 1 DAY) AS mes_ano";
            $mesAno = $this->db->query($sqlMesAno)->row()->mes_ano;

            $dataAbertura = date('Y-m-d', strtotime(str_replace('/', '-', $mesAno)));
            $dataFechamento = date('Y-m-d', strtotime("{$busca['ano']}-{$busca['mes']}-{$post['dia_fechamento']}"));
            $viewAlocacao = $viewsSt->alocacaoConsolidada;
        } else {
            $mesAno = $busca['ano'] . '-' . $busca['mes'] . '-01';

            $dataAbertura = $mesAno;
            $dataFechamento = date('Y-m-t', strtotime($mesAno));
            $viewAlocacao = $viewsSt->alocacao;
        }

        $sql = "SELECT s.nome,
                       s.dias_faltas,
                       (s.dias_faltas * 100 / s.total_dias_mensais + IFNULL(s.dias_acrescidos, 0)) AS perc_dias_faltas,
                       s.horas_atraso,
                       (s.minutos_atraso * 100 / s.total_horas_diarias + IFNULL(s.horas_acrescidas, 0)) AS perc_horas_atraso,
                       FORMAT(s.valor_posto, 2, 'de_DE') AS valor_posto,
                       FORMAT(s.valor_dia, 2, 'de_DE') AS valor_dia,
                       FORMAT(s.valor_dia * NULLIF(s.dias_faltas, 0), 2, 'de_DE') AS glosa_dia,
                       FORMAT(s.valor_posto * (s.dias_faltas * 100 / s.total_dias_mensais + IFNULL(s.dias_acrescidos, 0)) / 100, 2, 'de_DE') AS perc_glosa_dia,
                       FORMAT(s.valor_hora, 2, 'de_DE') AS valor_hora,
                       FORMAT(s.valor_hora * NULLIF(s.minutos_atraso, 0), 2, 'de_DE') AS glosa_hora,
                       FORMAT(s.valor_posto * (s.minutos_atraso * 100 / s.total_horas_diarias + IFNULL(s.horas_acrescidas, 0)) / 100, 2, 'de_DE') AS perc_glosa_hora,
                       CASE {$post['calculo_totalizacao']} WHEN 2 THEN
                            FORMAT(s.valor_posto * (1 - (IFNULL(s.dias_faltas * 100.0 / s.total_dias_mensais + IFNULL(s.dias_acrescidos, 0), 0) + IFNULL(s.minutos_atraso * 100.0 / s.total_horas_diarias + IFNULL(s.horas_acrescidas, 0), 0)) / 100.0) + IFNULL(s.total_acrescido, 0), 2, 'de_DE')
                            ELSE 
                            FORMAT(s.valor_posto - (IFNULL(s.dias_faltas, 0) * s.valor_dia + IFNULL(s.minutos_atraso, 0) * s.valor_hora) + IFNULL(s.total_acrescido, 0), 2, 'de_DE') END AS valor_total,
                       s.dias_acrescidos,
                       s.horas_acrescidas,
                       s.total_acrescido,
                       s.id
                FROM (SELECT a.id,
                             d.nome,
                             b.dias_faltas,
                             TIME_FORMAT(SEC_TO_TIME(b.segundos_atraso), '%k:%i') AS horas_atraso,
                             b.segundos_atraso / 3600 AS minutos_atraso,
                             e.valor_posto, 
                             e.valor_dia, 
                             e.total_dias_mensais,
                             e.valor_hora,
                             e.total_horas_diarias,
                             SUM(a.dias_acrescidos) AS dias_acrescidos,
                             SUM(a.horas_acrescidas) AS horas_acrescidas,
                             SUM(a.total_acrescido) AS total_acrescido
                      FROM st_alocados a
                      INNER JOIN st_alocacoes c ON 
                                c.id = a.id_alocacao AND c.setor != 'EMTU- São Jose dos Campos'
                      INNER JOIN usuarios d ON 
                                d.id = a.id_usuario 
                      LEFT JOIN ($viewAlocacao) b ON 
                                b.id = a.id AND 
                                b.data <= '$dataFechamento'
                      LEFT JOIN st_postos e ON 
                                e.id = b.id_posto
                      WHERE c.id_empresa = {$this->session->userdata('empresa')} AND 
                            c.depto = '{$busca['depto']}' AND
                            c.area = '{$busca['area']}' AND
                            c.setor = '{$busca['setor']}' AND
                            (d.cargo = '{$busca['cargo']}' OR CHAR_LENGTH('{$busca['cargo']}') = 0) AND
                            (d.funcao = '{$busca['funcao']}' OR CHAR_LENGTH('{$busca['funcao']}') = 0) AND
                            c.data BETWEEN '$dataAbertura' AND '$dataFechamento'
                      GROUP BY a.id_usuario ORDER BY d.nome ASC) s";

        $query = $this->db->query($sql)->result();
        $posto = 0;
        $total = 0;
        foreach ($query as $row) {
            $posto += str_replace(['.', ','], ['', '.'], $row->valor_posto);
            $total += str_replace(['.', ','], ['', '.'], $row->valor_total);
        }

        $this->load->library('dataTables');
        $output = $this->datatables->generate($query);

        $this->load->library('Calendar');
        $diasSemana = $this->calendar->get_day_names('long');
        $semana = [];
        for ($i = 1; $i <= 7; $i++) {
            $semana[$i] = $diasSemana[date('w', mktime(0, 0, 0, $busca['mes'], $i, $busca['ano']))];
        }
        $calendario = [
            'mes' => $busca['mes'],
            'ano' => $busca['ano'],
            'mes_ano' => $this->calendar->get_month_name($busca['mes']) . ' ' . $busca['ano'],
            'qtde_dias' => date('t', mktime(0, 0, 0, $busca['mes'], 1, $busca['ano'])),
            'semana' => $semana,
            'mes_bloqueado' => boolval($alocacao->mes_bloqueado ?? 0),
        ];

        $output->calendar = $calendario;

        $output->total_posto = number_format($posto, 2, ',', '.');
        $output->total = number_format($total, 2, ',', '.');
        $output->total_percentual = str_replace('.', ',', round($total * 100 / max($posto, 1), 2));

        $data = [];

        foreach ($output->data as $row) {
            $percDiasFaltas = str_replace('.', ',', $row->perc_dias_faltas ? round($row->perc_dias_faltas, 2) : $row->perc_dias_faltas);

            $percHorasAtraso = str_replace('.', ',', $row->perc_horas_atraso ? round($row->perc_horas_atraso, 2) : $row->perc_horas_atraso);

            $data[] = [
                $row->nome,
                $row->dias_faltas,
                $percDiasFaltas,
                $row->horas_atraso,
                $percHorasAtraso,
                $row->valor_posto,
                $row->valor_dia,
                str_replace('.', ',', $post['calculo_totalizacao'] === '2' ? $row->perc_glosa_dia : $row->glosa_dia),
                $row->valor_hora,
                str_replace('.', ',', $post['calculo_totalizacao'] === '2' ? $row->perc_glosa_hora : $row->glosa_hora),
                $row->valor_posto ? $row->valor_total : '',
                $row->dias_acrescidos,
                $row->horas_acrescidas,
                $row->total_acrescido,
                $row->id,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_colaboradores()
    {
        parse_str($this->input->post('busca'), $busca);

        $qb = $this->db->select('a.id, b.nome')
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->join('st_alocacoes c', 'c.id = a.id_alocacao')
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->where('c.setor !=', 'EMTU- São Jose dos Campos')
            ->where("DATE_FORMAT(c.data, '%Y-%m') =", "{$busca['ano']}-{$busca['mes']}");
        if ($this->session->userdata('tipo') == 'funcionario' and in_array($this->session->userdata('nivel'), [9, 10, 11])) {
            $qb->where('c.depto', $busca['depto']);
        }
        $rows = $qb
            ->order_by('b.nome', 'asc')
            ->get('st_alocados a')
            ->result();

        $options = ['' => 'selecione...'];
        foreach ($rows as $row) {
            $options[$row->id] = $row->nome;
        }

        $data['id_bck'] = form_dropdown('id_bck', $options, '', 'class="form-control"');
        $data['id_usuario_alocado_bck'] = form_dropdown('id_usuario_alocado_bck', $options, '', 'class="form-control"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_avaliado(string $id = null)
    {
        if (empty($id)) {
            $id = $this->uri->rsegment(3);
        }
        $empresa = $this->session->userdata('empresa');

        $sql = "SELECT c.nome, 
                       DATE_FORMAT(a.data_avaliacao,'%d/%m/%Y') AS data_programada,
                       d.nome AS avaliador,
                       (SELECT MAX(x.data_avaliacao)
                        FROM avaliacao_exp_resultados x
                        WHERE x.id_avaliador = a.id) AS data_realizada,
                       b.id
                FROM avaliacao_exp_avaliadores a
                INNER JOIN avaliacao_exp_avaliados b ON
                           b.id = a.id_avaliado
                LEFT JOIN avaliacao_exp_modelos c ON
                          c.id = b.id_modelo and
                          c.id_empresa = '$empresa'
                LEFT JOIN usuarios d ON
                          d.id = a.id_avaliador
                WHERE b.id_avaliado = '$id' AND 
                      c.tipo = 'P'";

        $config = ['search' => ['nome']];
        $this->load->library('dataTables', $config);
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->data_programada,
                $row->avaliador,
                $row->data_realizada ? date('d/m/Y', strtotime(str_replace('-', '/', $row->data_realizada))) : '',
                '<button class="btn btn-sm btn-info" title="Gerenciar avaliadores" onclick="editAvaliado(\'' . $row->id . '\')"><i class="glyphicon glyphicon-plus"></i> Gerenciar avaliadores</button>
                 <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteAvaliado(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                 <a class="btn btn-sm btn-primary" href="' . site_url('avaliacaoexp_avaliados/relatorio/' . $row->id) . '" title="Relatório de avaliação"><i class="glyphicon glyphicon-list-alt"></i> Relatório</a>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function fechar_mes()
    {
        $this->load->library('form_validation');

        $lang = [
            'required' => 'O valor para %s é obrigatório.',
            'max_length' => 'O valor para %s nao deve exceder %s caracteres.',
            'is_natural_no_zero' => 'O valor para %s deve ser um número inteiro maior do sque zero.',
            'less_than' => 'O valor para %s deve ser um número menor do que %s.',
        ];
        $this->form_validation->set_message($lang);

        $config = [
            [
                'field' => 'depto',
                'label' => 'Departamento',
                'rules' => 'required|max_length[255]',
            ],
            [
                'field' => 'area',
                'label' => 'Área',
                'rules' => 'required|max_length[255]',
            ],
            [
                'field' => 'setor',
                'label' => 'Setor',
                'rules' => 'required|max_length[255]',
            ],
            [
                'field' => 'mes',
                'label' => 'Mês',
                'rules' => 'required|is_natural_no_zero|less_than[13]',
            ],
            [
                'field' => 'ano',
                'label' => 'Ano',
                'rules' => 'required|is_natural_no_zero|max_length[4]',
            ],
        ];

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            exit(json_encode(['status' => $this->form_validation->error_string(' ', ' ')]));
        }

        $post = $this->input->post();

        $alocacao = $this->db
            ->where("DATE_FORMAT(data, '%Y-%m') =", $post['ano'] . '-' . $post['mes'])
            ->where('depto', $post['depto'])
            ->where('area', $post['area'])
            ->where('setor', $post['setor'])
            ->where('setor !=', 'EMTU- São Jose dos Campos')
            ->get('st_alocacoes')
            ->row_array();

        if (!$alocacao) {
            exit(json_encode(['status' => 'Não foi possível encontrar a alocação do mês.']));
        }

        if (intval($alocacao['dia_fechamento']) > 0) {
            $sqlMesAno = "SELECT DATE_ADD(DATE_SUB(STR_TO_DATE('{$alocacao['dia_fechamento']}/{$post['mes']}/{$post['ano']}', '%d/%m/%Y'), INTERVAL 1 MONTH), INTERVAL 1 DAY) AS mes_ano";
            $mesAno = $this->db->query($sqlMesAno)->row()->mes_ano;

            $dataAbertura = date('Y-m-d', strtotime(str_replace('/', '-', $mesAno)));
            $dataFechamento = date('Y-m-d', strtotime("{$post['ano']}-{$post['mes']}-{$alocacao['dia_fechamento']}"));
        } else {
            $mesAno = $post['ano'] . '-' . $post['mes'] . '-01';

            $dataAbertura = $mesAno;
            $dataFechamento = date('Y-m-t', strtotime($mesAno));
        }

        $rowContrato = $this->db
            ->select('id')
            ->where('contrato', $alocacao['contrato'])
            ->get('st_contratos')
            ->row();

        $idContrato = $rowContrato->id ?? NULL;

        $viewsSt = new Views_st();

        $sql = "SELECT t.data,
        			   t.qtde_alocados_ativos,
                       t.valor_projetado,
                       IF (t.setor = 'Itaquaquecetuba', t.valor_realizado_2, t.valor_realizado) AS valor_realizado,
                       (t.total_dias + t.qtde_dias_cobertos) AS total_faltas,
                       t.qtde_dias_cobertos AS total_dias_cobertos,
                       t.total_dias AS total_dias_descobertos
                FROM (SELECT x.data,
                             s.setor,
                			 SUM(IF(s.status > 0, 1, 0)) AS qtde_alocados_ativos,
                			 (CASE s.area WHEN 'Ipesp' 
                             	   THEN (SELECT IFNULL(SUM(t.valor), 0) 
                                   		 FROM st_contratos_servicos t 
                                   		 WHERE t.id_contrato = '$idContrato' AND 
                                         	   t.data_reajuste = (SELECT MAX(t2.data_reajuste) 
                                                            	  FROM st_contratos_servicos t2
                                                            	  WHERE t2.id_contrato = '$idContrato' AND 
                                                                  	    DATE_FORMAT(t2.data_reajuste, '%Y-%m') <= '{$post['ano']}-{$post['mes']}') AND
                                         								t.tipo = 1)
                             	   ELSE 0 END) + SUM(s.valor_posto) AS valor_projetado,
                             IFNULL(SUM(s.valor_posto), 0) AS valor_projetado2,
                             (CASE s.area WHEN 'Ipesp' 
                             	   THEN (SELECT IFNULL(SUM(t.valor), 0) 
                                   	     FROM st_contratos_servicos t 
                                   	     WHERE t.id_contrato = '$idContrato' AND 
                                         	   t.data_reajuste = (SELECT MAX(t2.data_reajuste) 
                                                            	  FROM st_contratos_servicos t2
                                                            	  WHERE t2.id_contrato = '$idContrato' AND 
                                                                  	    DATE_FORMAT(t2.data_reajuste, '%Y-%m') <= '{$post['ano']}-{$post['mes']}') AND
                                         							    t.tipo = 1)
                             	   ELSE 0 END) + IFNULL(SUM(s.valor_posto - (IFNULL(s.qtde_dias, 0) * s.valor_dia + IFNULL(s.segundos_atraso / 3600, 0) * s.valor_hora) + IFNULL(s.total_acrescido, 0)), 0) AS valor_realizado,
                             SUM(s.valor_posto * (1 - (IFNULL(s.qtde_faltas * 100 / s.total_dias_mensais + IFNULL(s.dias_acrescidos, 0), 0) + IFNULL((s.segundos_atraso / 3600) * 100 / s.total_horas_diarias + IFNULL(s.horas_acrescidas, 0), 0)) / 100) + IFNULL(s.total_acrescido, 0)) AS valor_realizado_2, 
                             SUM(s.valor_posto * (1 - (IFNULL(FLOOR(s.qtde_faltas * 100 / s.total_dias_mensais + IFNULL(s.dias_acrescidos, 0)), 0) + IFNULL(FLOOR((s.segundos_atraso / 3600) * 100 / s.total_horas_diarias + IFNULL(s.horas_acrescidas, 0)), 0)) / 100) + IFNULL(s.total_acrescido, 0)) AS valor_realizado_2_bck,
                             CASE s.setor WHEN 'São José dos Campos' 
                                  THEN (SELECT SUM(IFNULL(s2.dias_faltas, 0) + IFNULL(s2.segundos_atraso / 28800, 0))
                                        FROM ($viewsSt->alocacaoConsolidada) s2
                                        INNER JOIN st_alocados s3 ON s3.id = s2.id
                                        INNER JOIN st_alocacoes s4 ON s4.id = s3.id_alocacao AND s4.setor != 'EMTU- São Jose dos Campos'
                                        WHERE s4.id = s.id_alocacao AND s2.data <= '$dataFechamento')
                                  ELSE SUM(IFNULL(s.qtde_faltas, 0)) + (SUM((IFNULL(s.horas_atraso, 0) * 60) + IFNULL(s.minutos_atraso, 0)) / 480) 
                                  END AS total_dias,
                             SUM(s.qtde_dias_cobertos) AS qtde_dias_cobertos
                      FROM (
                            SELECT STR_TO_DATE(CONCAT_WS('/', '01', meses.mes, anos.ano), '%d/%m/%Y') AS data, 
                                   DATE_FORMAT(STR_TO_DATE(CONCAT_WS('/', '01', meses.mes, anos.ano), '%d/%m/%Y'), '%b/%Y') AS mes_ano,
                                   DATE_FORMAT(STR_TO_DATE(CONCAT_WS('/', '01', meses.mes, anos.ano), '%d/%m/%Y'), '%M/%Y') AS mes_ano_completo
                            FROM (SELECT a.n + b.n + c.n + d.n AS ano
                                  FROM (SELECT 0 AS n UNION SELECT 1 AS n UNION SELECT 2 AS n UNION SELECT 3 AS n UNION SELECT 4 AS n UNION SELECT 5 AS n UNION SELECT 6 AS n UNION SELECT 7 AS n UNION SELECT 8 AS n UNION SELECT 9) d
                                  CROSS JOIN 
                                  (SELECT 0 AS n UNION SELECT 10 AS n UNION SELECT 20 AS n UNION SELECT 30 AS n UNION SELECT 40 AS n UNION SELECT 50 AS n UNION SELECT 60 AS n UNION SELECT 70 AS n UNION SELECT 80 AS n UNION SELECT 90) c
                                  CROSS JOIN 
                                  (SELECT 0 AS n UNION SELECT 100 AS n UNION SELECT 200 AS n UNION SELECT 300 AS n UNION SELECT 400 AS n UNION SELECT 500 AS n UNION SELECT 600 AS n UNION SELECT 700 AS n UNION SELECT 800 AS n UNION SELECT 900) b
                                  CROSS JOIN 
                                  (SELECT 1000 AS n UNION SELECT 2000 AS n UNION SELECT 3000 AS n UNION SELECT 4000 AS n UNION SELECT 5000 AS n UNION SELECT 6000 AS n UNION SELECT 7000 AS n UNION SELECT 8000 AS n UNION SELECT 9000 AS n) a
                                  ) anos 
                            CROSS JOIN (SELECT m.n AS mes
                                  FROM (SELECT '01' AS n UNION SELECT '02' AS n UNION SELECT '03' AS n UNION SELECT '04' AS n UNION SELECT '05' AS n UNION SELECT '06' AS n UNION SELECT '07' AS n UNION SELECT '08' AS n UNION SELECT '09' UNION SELECT '10' AS n UNION SELECT '11' AS n UNION SELECT '12' AS n) m) meses 
                            ORDER BY ano ASC, mes ASC) x 
                      LEFT JOIN ($viewsSt->alocacao2) s ON 
                                s.id_empresa = {$this->session->userdata('empresa')} AND 
                                DATE_FORMAT(s.data, '%Y-%m') = DATE_FORMAT(x.data, '%Y-%m') AND
                                s.depto = '{$post['depto']}' AND
                                s.area = '{$post['area']}' AND
                                s.setor = '{$post['setor']}'
                      LEFT JOIN (SELECT data, IF(SUM(status = 'FR') > 0, 1, 0) AS feriado 
                                 FROM st_apontamentos 
                                 GROUP BY YEAR(data), MONTH(data)) v
                                ON DATE_FORMAT(v.data, '%Y-%m') = DATE_FORMAT(s.data, '%Y-%m')
                      WHERE (x.data BETWEEN '$dataAbertura' and '$dataFechamento')
                      GROUP BY x.data, s.data
                      ORDER BY x.data) t";

        $data = $this->db->query($sql)->row();

        $sqlReajuste = "SELECT a.data_reajuste AS data, a.id_contrato, a.valor_indice
                        FROM st_contratos_reajustes a
                        INNER JOIN st_contratos b ON b.id = a.id_contrato
                        INNER JOIN st_contratos_unidades c ON c.id_contrato = b.id
                        WHERE b.contrato = '{$alocacao['contrato']}' AND 
                              b.depto = '{$post['depto']}' AND 
                              (b.area = '{$post['area']}' AND b.area != 'Ipesp') AND
                              c.setor = '{$post['setor']}'
                        ORDER BY a.data_reajuste";
        $reajustes = $this->db->query($sqlReajuste)->result();

        if ($post['setor'] == 'São José dos Campos') {
            $reajusteProjetado = round(str_replace(',', '.', $post['valor_projetado']), 2);
            $reajusteRealizado = round(str_replace(',', '.', $post['valor_realizado']), 2);
        } else {
            // $reajusteProjetado = round(str_replace(',', '.', $post['valor_projetado']), 2);
            $reajusteRealizado = round(str_replace(',', '.', $post['valor_realizado']), 2);
            $reajusteProjetado = $data->valor_projetado;
            // $reajusteRealizado = $data->valor_realizado;
        }

        foreach ($reajustes as $reajuste) {
            if (strtotime($reajuste->data) <= strtotime($data->data)) {
                $reajusteProjetado += round($reajuste->valor_indice / 100 * $reajusteProjetado, 2);
                $reajusteRealizado += round($reajuste->valor_indice / 100 * $reajusteRealizado, 2);
            }
        }

        $data->valor_projetado = $reajusteProjetado;
        $data->valor_realizado = $reajusteRealizado;
        $data->valor_realizado = $post['valor_realizado'];

        if ($this->db->update('st_alocacoes', $data, $alocacao) == false) {
            exit(json_encode(['status' => 'Não foi possível fechar o mês de acordo com o Registro de Ocorrências especificado.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $detalhes = $this->db
            ->select('DISTINCT(a.id_detalhe_evento) AS detalhes', false)
            ->join('st_alocados b', 'b.id = a.id_alocado')
            ->join('st_alocacoes c', 'c.id = b.id_alocacao')
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->where('CHAR_LENGTH(a.id_detalhe_evento) >', 0)
            ->where('c.setor !=', 'EMTU- São Jose dos Campos')
            ->order_by('a.id_detalhe_evento', 'asc')
            ->get('st_apontamentos a')
            ->result();

        $data = '<ul id="detalhes" class="list-group">';
        if ($detalhes) {
            foreach ($detalhes as $detalhe) {
                $data .= '<li class="list-group-item" style="cursor:pointer;" onclick="sugestaoDetalhe(this)">' . $detalhe->detalhes . '</li>';
            }
        } else {
            $data .= '<li class="list-group-item" style="color:#777; cursor:not-allowed; background-color:#eee;">Nenhum detalhe encontrado</li>';
        }
        $data .= '</ul>';

        echo $data;
    }

    //--------------------------------------------------------------------

    public function ajax_ferias()
    {
        $data = $this->input->post();
        if ($data['data_ferias'] xor $data['data_retorno']) {
            exit('O período de férias está incompleto');
        }

        if ($data['data_ferias']) {
            $data['data_ferias'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_ferias'])));

            $row = $this->db
                ->select("DATE_FORMAT(b.data, '%Y%m') as data", false)
                ->join('st_alocacoes b', 'b.id = a.id_alocacao')
                ->where('b.setor !=', 'EMTU- São Jose dos Campos')
                ->get_where('st_alocados a', ['a.id' => $data['id']])
                ->row();

            if ($row->data != date('Ym', strtotime(str_replace('/', '-', $data['data_ferias'])))) {
                exit('A data de início de férias deve pertencer ao mês e ano correspondentes');
            }
        } else {
            $data['data_ferias'] = null;
        }
        if ($data['data_retorno']) {
            $data['data_retorno'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_retorno'])));

            $dataInicio = date_create($data['data_ferias']);
            $dataRetorno = date_create($data['data_retorno']);
            $tempoFerias = date_diff($dataInicio, $dataRetorno);

            if ($dataInicio > $dataRetorno) {
                exit('A data de retorno de férias deve ser maior que a data de início de férias');
            } elseif ($tempoFerias->format('a') > 30) {
                exit('A tempo máximo de férias deve ser de 30 dias');
            }
        } else {
            $data['data_retorno'] = null;
        }
        if (empty($data['id_bck'])) {
            $data['id_bck'] = null;
        }

        $this->db->update('st_alocados', $data, ['id' => $data['id']]);

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $status = $this->db->delete('st_apontamentos', ['id' => $this->input->post('id')]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_limpar()
    {
        $post = $this->input->post();
        $where = [
            'id_empresa' => $this->session->userdata('empresa'),
            'data' => date('Y-m-t', mktime(0, 0, 0, $post['mes'], 1, $post['ano'])),
        ];
        if ($post['depto']) {
            $where['depto'] = $post['depto'];
        }
        if ($post['area']) {
            $where['area'] = $post['area'];
        }
        if ($post['setor']) {
            $where['setor'] = $post['setor'];
        }
        $this->db->trans_start();

        $this->db->delete('st_alocacoes', $where);

        $this->db->trans_complete();
        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }
}
