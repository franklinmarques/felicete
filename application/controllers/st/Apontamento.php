<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Apontamento extends MY_Controller
{
    public function index()
    {
        $modoPrivilegiado = true;

        $empresa = $this->session->userdata('empresa');
        if ($this->session->userdata('tipo') == 'funcionario' and in_array($this->session->userdata('nivel'), [9, 10, 11])) {
            if (in_array($this->session->userdata('nivel'), [10, 11])) {
                $modoPrivilegiado = false;
            }

            $filtro = $this->db
                ->select('depto, area, setor')
                ->where('id', $this->session->userdata('id'))
                ->like('depto', 'servicos terceirizados')
                ->get('usuarios')
                ->row();

            if (in_array($this->session->userdata('nivel'), [NIVEL_ACESSO_COORDENADOR, NIVEL_ACESSO_SUPERVISOR])) {
                $data = $this->get_filtros_usuarios($filtro->depto);
                $data['depto'] = [$filtro->depto => $filtro->depto];
            } elseif ($filtro->area == 'Exército') {
                $data = $this->get_filtros_usuarios($filtro->depto, $filtro->area);
                $data['depto'] = [$filtro->depto => $filtro->depto];
                $data['area'] = [$filtro->area => $filtro->area];
            } else {
                $data = $this->get_filtros_usuarios($filtro->depto, $filtro->area, $filtro->setor);
                $data['depto'] = [$filtro->depto => $filtro->depto];
                $data['area'] = [$filtro->area => $filtro->area];
                $data['setor'] = [$filtro->setor => $filtro->setor];
            }
        } else {
            $filtro = $this->db
                ->select('depto')
                ->where('id_empresa', $empresa)
                ->like('depto', 'servicos terceirizados')
                ->get('usuarios')
                ->row();
            $data = $this->get_filtros_usuarios($filtro->depto ?? 'servicos terceirizados');
        }

        $data['modo_privilegiado'] = $modoPrivilegiado;
        $data['area_colaborador'] = $data['area'];
        $data['area_colaborador'][''] = 'selecione...';
        $data['setor_colaborador'] = $data['setor'];
        $data['setor_colaborador'][''] = 'selecione...';

        $contratos = $this->db
            ->select('DISTINCT(contrato) AS nome', false)
            ->where('id_empresa', $empresa)
            ->where('CHAR_LENGTH(contrato) >', 0)
            ->get('usuarios')
            ->result();
        $data['contrato'] = ['' => 'selecione...'];
        foreach ($contratos as $contrato) {
            $data['contrato'][$contrato->nome] = $contrato->nome;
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

        $qb = $this->db;
        if ($this->session->userdata('tipo') == 'funcionario' and in_array($this->session->userdata('nivel'), [9, 10, 11])) {
            if (in_array($this->session->userdata('nivel'), [9, 10])) {
                $qb->select("depto, '' AS area, '' AS setor", false);
            } else {
                $qb->select('depto, area, setor');
            }
            $qb->where('id', $this->session->userdata('id'));
        } else {
            $qb->select("depto, '' AS area, '' AS setor", false)
                ->like('depto', 'serviços terceirizados');
        }
        $status = $qb
            ->get('usuarios')
            ->row();

        $data['depto_atual'] = $status->depto;
        $data['area_atual'] = $status->area;
        $data['setor_atual'] = $status->setor;

        $alocacao = $this->db
            ->select('id')
            ->where('id_empresa', $empresa)
            ->where("DATE_FORMAT(data, '%m/%Y') =", date('m/Y'))
            ->where('setor !=', 'EMTU- São Jose dos Campos')
            ->get('st_alocacoes')
            ->row();
        $data['id_alocacao'] = $alocacao->id ?? '';

        $data['usuarios'] = ['' => 'selecione...'];

        $detalhes = $this->db
            ->select('id, codigo, nome')
            ->where('id_empresa', $empresa)
            ->order_by('codigo', 'asc')
            ->get('st_detalhes_eventos')
            ->result();
        $data['detalhes'] = ['' => 'selecione...'];
        foreach ($detalhes as $detalhe) {
            $data['detalhes'][$detalhe->id] = $detalhe->codigo . ' - ' . $detalhe->nome;
        }

        $this->load->view('st/apontamento', $data);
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
            if (in_array($this->session->userdata('nivel'), [9, 10])) {
                $filtro['depto'] = [$depto => $depto];
            } elseif ($area == 'Exército') {
                $filtro['depto'] = [$depto => $depto];
                $filtro['area'] = [$area => $area];
            } else {
                $filtro['depto'] = [$depto => $depto];
                $filtro['area'] = [$area => $area];
                $filtro['setor'] = [$setor => $setor];
            }
        }

        $data['area'] = form_dropdown('area', $filtro['area'], $area, 'onchange="atualizarFiltro()" class="form-control input-sm"');
        $data['setor'] = form_dropdown('setor', $filtro['setor'], $setor, 'onchange="atualizarFiltro()" class="form-control input-sm"');
        $data['cargo'] = form_dropdown('cargo', $filtro['cargo'], $cargo, 'onchange="atualizarFiltro()" class="form-control input-sm"');
        $data['funcao'] = form_dropdown('funcao', $filtro['funcao'], $funcao, 'class="form-control input-sm"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function novo()
    {
        $empresa = $this->session->userdata('empresa');
        $post = $this->input->post();
        $dia = !empty($post['dia']) ? $post['dia'] : 1;
        $mes = empty($post['mes']) ? date('m') : $post['mes'];
        $ano = empty($post['ano']) ? date('Y') : $post['ano'];

        $subquery = "(SELECT id, id_empresa, data, depto, area, setor
                      FROM st_alocacoes
                      WHERE DATE_FORMAT(data, '%Y-%m') = '$ano-$mes' AND setor != 'EMTU- São Jose dos Campos') b";
        $subquery2 = "(SELECT depto, area, setor, contrato, descricao_servico, valor_servico, dia_fechamento, 
                              qtde_alocados_potenciais, turnover_reposicao, turnover_aumento_quadro, 
                              turnover_desligamento_empresa, turnover_desligamento_colaborador, observacoes
                       FROM st_alocacoes
                       WHERE DATE_FORMAT(data, '%Y-%m') <= '$ano-$mes' AND 
                             (depto = '{$post['depto']}' OR CHAR_LENGTH('{$post['depto']}') = 0) AND
                             (area = '{$post['area']}' OR CHAR_LENGTH('{$post['area']}') = 0) AND
                             (setor = '{$post['setor']}' OR CHAR_LENGTH('{$post['setor']}') = 0) AND
                             setor != 'EMTU- São Jose dos Campos'
                       ORDER BY data DESC LIMIT 1) c";

        $qb = $this->db
            ->select('a.depto, a.area, a.setor, c.contrato, c.descricao_servico, c.valor_servico, c.dia_fechamento, c.qtde_alocados_potenciais, c.observacoes')
            ->select('c.turnover_reposicao, c.turnover_aumento_quadro, c.turnover_desligamento_empresa, c.turnover_desligamento_colaborador')
            ->join($subquery, 'b.depto = a.depto AND b.area = a.area AND b.setor = a.setor', 'left')
            ->join($subquery2, 'c.depto = a.depto AND c.area = a.area AND c.setor = a.setor', 'left')
            ->where('a.id_empresa', $empresa)
            ->where_in('a.status', [1, 3])
            ->where('b.id', null);
        if ($post['depto']) {
            $qb->where('a.depto', $post['depto']);
        } else {
            $qb->where('CHAR_LENGTH(a.depto) >', 0);
        }
        if ($post['area']) {
            $qb->where('a.area', $post['area']);
        } else {
            $qb->where('CHAR_LENGTH(a.area) >', 0);
        }
        if ($post['setor']) {
            $qb->where('a.setor', $post['setor']);
        } else {
            $qb->where('CHAR_LENGTH(a.setor) >', 0);
        }
        $rows = $qb
            ->group_by(['a.depto', 'a.area', 'a.setor'])
            ->order_by('a.depto', 'asc')
            ->order_by('a.area', 'asc')
            ->order_by('a.setor', 'asc')
            ->get('usuarios a')
            ->result_array();

        if (empty($rows)) {
            exit;
        }

        $data = [];
        foreach ($rows as $row) {
            $data[] = [
                'id_empresa' => $empresa,
                'data' => date('Y-m-d', mktime(0, 0, 0, $mes, $dia, $ano)),
                'depto' => $row['depto'],
                'area' => $row['area'],
                'setor' => $row['setor'],
                'contrato' => $row['contrato'],
                'descricao_servico' => $row['descricao_servico'],
                'valor_servico' => $row['valor_servico'],
                'dia_fechamento' => $row['dia_fechamento'],
                'qtde_alocados_potenciais' => $row['qtde_alocados_potenciais'],
                'turnover_reposicao' => $row['turnover_reposicao'],
                'turnover_aumento_quadro' => $row['turnover_aumento_quadro'],
                'turnover_desligamento_empresa' => $row['turnover_desligamento_empresa'],
                'turnover_desligamento_colaborador' => $row['turnover_desligamento_colaborador'],
                'observacoes' => $row['observacoes'],
            ];
        }

        $this->db->trans_start();

        $this->db->insert_batch('st_alocacoes', $data);

        $data2 = [];

        foreach ($rows as $row) {
            $rows2 = $this->db
                ->select('b.id AS id_alocacao, a.id AS id_usuario')
                ->select("'I' AS tipo_horario, 'P' AS nivel", false)
                ->join($subquery, 'b.id_empresa = a.id_empresa AND b.depto = a.depto AND b.area = a.area AND b.setor = a.setor')
                ->where('b.id_empresa', $empresa)
                ->where('b.data', date('Y-m-d', mktime(0, 0, 0, $mes, $dia, $ano)))
                ->where('b.depto', $row['depto'])
                ->where('b.area', $row['area'])
                ->where('b.setor', $row['setor'])
                ->where_in('a.status', [1, 3])
                ->get('usuarios a')
                ->result_array();

            foreach ($rows2 as $row2) {
                $data2[] = $row2;
            }
        }

        if ($data2) {
            $this->db->insert_batch('st_alocados', $data2);
        }

        $this->db->trans_complete();
        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_limpar()
    {
        $post = $this->input->post();
        $where = [
            'id_empresa' => $this->session->userdata('empresa'),
            'data' => date('Y-m-d', mktime(0, 0, 0, $post['mes'], 1, $post['ano']))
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

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $post = $this->input->post();

        $usuario = $this->db
            ->select('id, id_empresa, depto, area, setor')
            ->where('id', $post['id_usuario'])
            ->get('usuarios')
            ->row();

        if (empty($usuario)) {
            exit('Nenhum(a) colaborador(a) selecionado(a).');
        }

        $sql = "SELECT a.id, b.id_usuario
                FROM st_alocacoes a
                LEFT JOIN st_alocados b ON 
                          b.id_alocacao = a.id AND 
                          b.id_usuario = '$usuario->id'
                WHERE a.id_empresa =  '$usuario->id_empresa' AND
                      a.depto =  '$usuario->depto' AND
                      a.area =  '$usuario->area' AND
                      a.setor =  '$usuario->setor' AND
                      DATE_FORMAT(a.data, '%Y-%m') = '{$post['ano']}-{$post['mes']}'";
        $row = $this->db->query($sql)->row();
        if (!empty($row->id_usuario)) {
            exit(json_encode(['status' => 'O(A) colaborador(a) já está alocado(a) no mês selecionado.']));
        }

        $data = [
            'id_alocacao' => $row->id,
            'id_usuario' => $usuario->id,
            'tipo_horario' => 'I',
            'nivel' => 'P',
        ];

        $this->db->trans_start();
        $this->db->query($this->db->insert_string('st_alocados', $data));
        $this->db->trans_complete();

        $status = $this->db->trans_status();
        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $id = $this->input->post('id');
        $status = $this->db->delete('st_alocados', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function alocar_colaborador()
    {
        $post = $this->input->post();

        $usuario = $this->db
            ->select('id, id_empresa, depto, area, setor')
            ->where('id', $post['id_usuario'])
            ->get('usuarios')
            ->row();

        if (empty($usuario)) {
            exit('Nenhum(a) colaborador(a) selecionado(a).');
        }

        $sql = "SELECT a.id, b.id_usuario
                FROM st_alocacoes a
                LEFT JOIN st_alocados b ON 
                          b.id_alocacao = a.id AND 
                          b.id_usuario = '$usuario->id'
                WHERE a.id_empresa =  '$usuario->id_empresa' AND
                      a.depto =  '$usuario->depto' AND
                      a.area =  '$usuario->area' AND
                      a.setor =  '$usuario->setor' AND
                      DATE_FORMAT(a.data, '%Y-%m') = '{$post['ano']}-{$post['mes']}'";
        $row = $this->db->query($sql)->row();
        if (!empty($row->id_usuario)) {
            exit(json_encode(['status' => 'O(A) colaborador(a) já está alocado(a) no mês selecionado.']));
        }

        $data = [
            'id_alocacao' => $row->id,
            'id_usuario' => $usuario->id,
            'tipo_horario' => 'I',
            'nivel' => 'P',
        ];

        $this->db->trans_start();
        $this->db->query($this->db->insert_string('st_alocados', $data));
        $this->db->trans_complete();

        $status = $this->db->trans_status();
        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function desalocar_colaborador()
    {
        $id = $this->input->post('id');
        $status = $this->db->delete('st_alocados', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_config()
    {
        $busca = $this->input->post();

        $qb = $this->db
            ->select("id, DATE_FORMAT(data, '%m') AS mes, DATE_FORMAT(data, '%Y') AS ano", false)
            ->select('contrato, descricao_servico, valor_servico, dia_fechamento, qtde_alocados_potenciais, qtde_alocados_ativos, observacoes, valor_projetado, valor_realizado')
            ->select('turnover_reposicao, turnover_aumento_quadro, turnover_desligamento_empresa, turnover_desligamento_colaborador')
            ->select('total_faltas, total_dias_cobertos, total_dias_descobertos, mes_bloqueado');
        if (!empty($busca['depto'])) {
            $qb->where('depto', $busca['depto']);
        }
        if (!empty($busca['area'])) {
            $qb->where('area', $busca['area']);
        }
        if (!empty($busca['setor'])) {
            $qb->where('setor', $busca['setor']);
        }
        $data = $qb
            ->where('setor !=', 'EMTU- São Jose dos Campos')
            ->where("DATE_FORMAT(data, '%Y-%m') =", $busca['ano'] . '-' . $busca['mes'])
            ->get('st_alocacoes')
            ->row();

        if (!empty($data->valor_servico)) {
            $data->valor_servico = number_format($data->valor_servico, 2, ',', '.');
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_config_ipesp()
    {
        $busca = $this->input->post();

        $qb = $this->db
            ->select("a.*, DATE_FORMAT(b.data, '%m') AS mes, DATE_FORMAT(b.data, '%Y') AS ano", false)
            ->join('st_alocacoes b', 'b.id = a.id_alocacao');
        if (!empty($busca['depto'])) {
            $qb->where('b.depto', $busca['depto']);
        }
        if (!empty($busca['area'])) {
            $qb->where('b.area', 'ipesp');
        }
        if (!empty($busca['setor'])) {
            $qb->where_in('b.setor', ['presencial', 'teleatendimento']);
        }
        $data = $qb
            ->where('b.setor !=', 'EMTU- São Jose dos Campos')
            ->where("DATE_FORMAT(b.data, '%Y-%m') =", $busca['ano'] . '-' . $busca['mes'])
            ->get('st_alocacoes_observacoes a')
            ->row();

        if (empty($data)) {
            $data = $busca;
        } else {
            $data->balanco_valor_projetado = number_format($data->balanco_valor_projetado, 2, ',', '.');
            $data->balanco_valor_glosa = number_format($data->balanco_valor_glosa, 2, ',', '.');
            $data->balanco_glosas = number_format($data->balanco_glosas, 2, ',', '.');
            $data->balanco_porcentagem = number_format($data->balanco_porcentagem, 1, ',', '');
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save_config()
    {
        $busca = $this->input->post();

        if (strlen($busca['contrato']) == 0) {
            $busca['contrato'] = null;
        }
        if (strlen($busca['descricao_servico']) == 0) {
            $busca['descricao_servico'] = null;
        }
        if (strlen($busca['valor_servico']) == 0) {
            $busca['valor_servico'] = null;
        } else {
            $busca['valor_servico'] = str_replace(['.', ','], ['', '.'], $busca['valor_servico']);
        }
        if (strlen($busca['dia_fechamento']) == 0) {
            $busca['dia_fechamento'] = 0;
        }
        if (strlen($busca['qtde_alocados_potenciais']) == 0) {
            $busca['qtde_alocados_potenciais'] = null;
        }
        if (strlen($busca['qtde_alocados_ativos']) == 0) {
            $busca['qtde_alocados_ativos'] = null;
        }
        if (strlen($busca['turnover_reposicao']) == 0) {
            $busca['turnover_reposicao'] = null;
        }
        if (strlen($busca['turnover_aumento_quadro']) == 0) {
            $busca['turnover_aumento_quadro'] = null;
        }
        if (strlen($busca['turnover_desligamento_empresa']) == 0) {
            $busca['turnover_desligamento_empresa'] = null;
        }
        if (strlen($busca['turnover_desligamento_colaborador']) == 0) {
            $busca['turnover_desligamento_colaborador'] = null;
        }
        if (strlen($busca['observacoes']) == 0) {
            $busca['observacoes'] = null;
        }
        if (strlen($busca['valor_projetado']) == 0) {
            $busca['valor_projetado'] = null;
        }
        if (strlen($busca['valor_realizado']) == 0) {
            $busca['valor_realizado'] = null;
        }
        if (strlen($busca['total_faltas']) == 0) {
            $busca['total_faltas'] = 0;
        }
        if (strlen($busca['total_dias_cobertos']) == 0) {
            $busca['total_dias_cobertos'] = 0;
        }
        if (strlen($busca['total_dias_descobertos']) == 0) {
            $busca['total_dias_descobertos'] = 0;
        }
        $data = [
            'contrato' => $busca['contrato'],
            'descricao_servico' => $busca['descricao_servico'],
            'valor_servico' => $busca['valor_servico'],
            'dia_fechamento' => $busca['dia_fechamento'],
            'qtde_alocados_potenciais' => $busca['qtde_alocados_potenciais'],
            'qtde_alocados_ativos' => $busca['qtde_alocados_ativos'],
            'turnover_reposicao' => $busca['turnover_reposicao'],
            'turnover_aumento_quadro' => $busca['turnover_aumento_quadro'],
            'turnover_desligamento_empresa' => $busca['turnover_desligamento_empresa'],
            'turnover_desligamento_colaborador' => $busca['turnover_desligamento_colaborador'],
            'observacoes' => $busca['observacoes'],
            'valor_projetado' => $busca['valor_projetado'],
            'valor_realizado' => $busca['valor_realizado'],
            'total_faltas' => $busca['total_faltas'],
            'total_dias_cobertos' => $busca['total_dias_cobertos'],
            'total_dias_descobertos' => $busca['total_dias_descobertos'],
        ];

        $qb = $this->db
            ->where("DATE_FORMAT(data, '%Y-%m') =", $busca['ano'] . '-' . $busca['mes']);
        if (!empty($busca['depto'])) {
            $qb->where('depto', $busca['depto']);
        }
        if (!empty($busca['area'])) {
            $qb->where('area', $busca['area']);
        }
        if (!empty($busca['setor'])) {
            $qb->where('setor', $busca['setor']);
        }
        $status = $qb
            ->where('setor !=', 'EMTU- São Jose dos Campos')
            ->update('st_alocacoes', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_save_config_ipesp()
    {
        $data = $this->input->post();
        $id = $data['id'];
        $idAlocacao = $data['id_alocacao'];
        unset($data['id'], $data['id_alocacao']);

        foreach ($data as $k => $row) {
            if (strlen($row) == 0) {
                $data[$k] = null;
            }
        }

        if ($data['balanco_glosas']) {
            $data['balanco_glosas'] = str_replace(['.', ','], ['', '.'], $data['balanco_glosas']);
        }
        if ($data['balanco_porcentagem']) {
            $data['balanco_porcentagem'] = str_replace(['.', ','], ['', '.'], $data['balanco_porcentagem']);
        }
        if ($data['balanco_valor_glosa']) {
            $data['balanco_valor_glosa'] = str_replace(['.', ','], ['', '.'], $data['balanco_valor_glosa']);
        }
        if ($data['balanco_valor_projetado']) {
            $data['balanco_valor_projetado'] = str_replace(['.', ','], ['', '.'], $data['balanco_valor_projetado']);
        }

        $where = [
            'depto' => $data['depto'],
            'area' => $data['area'],
            'setor' => $data['setor'],
            "DATE_FORMAT(data, '%Y-%m') =" => $data['ano'] . '-' . $data['mes'],
        ];

        unset($data['depto'], $data['area'], $data['setor'], $data['cargo'], $data['funcao'], $data['mes'], $data['ano']);

        if ($id and $idAlocacao) {
            $status = $this->db->update('st_alocacoes_observacoes', $data, ['id' => $id]);
        } else {
            $alocacao = $this->db
                ->select('id')
                ->where('setor !=', 'EMTU- São Jose dos Campos')
                ->get_where('st_alocacoes', $where)
                ->row();

            $data['id_alocacao'] = $alocacao->id;

            $status = $this->db->insert('st_alocacoes_observacoes', $data);
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function bloquear_mes()
    {
        $post = $this->input->post();

        $status = $this->db
            ->set('mes_bloqueado', $post['mes_bloqueado'] ? 1 : null)
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('depto', $post['depto'])
            ->where('area', $post['area'])
            ->where('setor', $post['setor'])
            ->where('setor !=', 'EMTU- São Jose dos Campos')
            ->where("DATE_FORMAT(data, '%Y-%m') =", $post['ano'] . '-' . $post['mes'])
            ->update('st_alocacoes');

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_colaboradores()
    {
        $empresa = $this->session->userdata('empresa');
        parse_str($this->input->post('busca'), $busca);

        $qb = $this->db
            ->select("id, dia_fechamento, CASE area WHEN 'Ipesp' THEN area END AS ipesp", false)
            ->select("(CASE WHEN area = 'EMTU' AND setor LIKE '%Passe Escolar%' THEN area END) AS emtu", false)
            ->select("CASE setor WHEN 'Presencial' THEN setor END AS presencial", false)
            ->select("CASE setor WHEN 'Teleatendimento' THEN setor END AS teleatendimento", false)
            ->where('id_empresa', $this->session->userdata('empresa'));
        if ($busca['depto']) {
            $qb->where('depto', $busca['depto']);
        }
        if ($busca['area']) {
            $qb->where('area', $busca['area']);
        }
        if ($busca['setor']) {
            $qb->where('setor', $busca['setor']);
        }
        $alocacao = $qb
            ->where('setor !=', 'EMTU- São Jose dos Campos')
            ->where("DATE_FORMAT(data, '%m/%Y') =", date('m/Y', mktime(0, 0, 0, $busca['mes'], 1, $busca['ano'])))
            ->get('st_alocacoes')
            ->row();

        $data['id'] = $alocacao->id ?? '';
        $data['ipesp'] = $alocacao->ipesp ?? null;
        $data['emtu'] = $alocacao->emtu ?? null;
        $data['dia_fechamento'] = '';
        if (in_array($this->session->userdata('nivel'), [0, 1, 3, 7, 8, 9, 10])) {
            $data['dia_fechamento'] = $alocacao->dia_fechamento ?? '';
        }

        $mesAno = date('Y-m-d', mktime(0, 0, 0, $busca['mes'], 1, $busca['ano']));
        $sql = "SELECT a.id, a.nome
                FROM usuarios a
                LEFT JOIN st_alocacoes c ON 
                          c.data = '$mesAno'
                LEFT JOIN st_alocados b ON 
                          b.id_usuario = a.id AND 
                          c.id = b.id_alocacao
                WHERE a.id_empresa = '$empresa' AND 
                      c.setor != 'EMTU- São Jose dos Campos' AND
                      a.tipo =  'funcionario' AND 
                      a.status IN ('1', '3') AND 
                      b.id_usuario IS NULL";
        if ($busca['depto']) {
            $sql .= " AND a.depto = '{$busca['depto']}'";
        }
        if ($busca['area']) {
            $sql .= " AND a.area = '{$busca['area']}'";
        }
        if ($busca['setor']) {
            $sql .= " AND a.setor = '{$busca['setor']}'";
        } else {
            $sql .= " AND a.setor != 'backup'";
        }
        $sql .= ' ORDER BY a.nome asc';
        $rowsNovos = $this->db->query($sql)->result();
        $usuariosNovos = ['' => 'selecione...'];
        $usuariosSub = ['' => null];
        if (count($rowsNovos) > 0) {
            foreach ($rowsNovos as $rowNovo) {
                $usuariosNovos[$rowNovo->id] = $rowNovo->nome;
                $usuariosSub[$rowNovo->id] = $rowNovo->nome;
            }
        }

        $data['id_usuario'] = form_dropdown('id_usuario', $usuariosNovos, '', 'class="form-control"');

        $sql2 = "SELECT s.id, s.nome 
                 FROM (SELECT a.id, a.nome 
                 FROM usuarios a
                 WHERE a.id_empresa =  '$empresa' AND
                       a.tipo =  'funcionario' AND 
                       a.status IN ('1', '3')";
        if ($busca['depto']) {
            $sql2 .= " AND a.depto = '{$busca['depto']}'";
        }

        $sql2 .= "AND a.setor =  'backup'
                  UNION
                  SELECT d.id, d.nome
                  FROM st_alocados b
                  INNER JOIN st_alocacoes c ON c.id = b.id_alocacao
                  INNER JOIN usuarios d ON d.id = b.id_usuario_bck
                  WHERE c.id_empresa =  '$empresa' AND
                        c.setor != 'EMTU- São Jose dos Campos' AND
                        DATE_FORMAT(c.data, '%Y-%m') = '{$busca['ano']}-{$busca['mes']}'";
        if ($busca['depto']) {
            $sql2 .= " AND c.depto = '{$busca['depto']}'";
        }
        if ($busca['setor']) {
            $sql2 .= " AND c.setor = '{$busca['setor']}'";
        }
        $sql2 .= ') s 
                ORDER BY s.nome asc';
        $rowsBck = $this->db->query($sql2)->result();
        $usuariosBck = ['' => 'selecione...'];
        if (count($rowsBck) > 0) {
            foreach ($rowsBck as $rowBck) {
                $usuariosBck[$rowBck->id] = $rowBck->nome;
                $usuariosSub[$rowBck->id] = $rowBck->nome;
            }
        }

        $data['id_usuario_bck'] = form_dropdown('id_usuario_bck', $usuariosBck, '', 'class="form-control"');
        asort($usuariosSub);
        $usuariosSub[''] = 'selecione...';
        $data['id_usuario_sub'] = form_dropdown('id_usuario_sub', $usuariosSub, '', 'class="form-control"');
        $data['id_usuario_alocado_bck'] = form_dropdown('id_usuario_alocado_bck', $usuariosBck, '', 'class="form-control"');

        $qb = $this->db
            ->select('b.id, c.nome')
            ->join('st_alocados b', 'b.id_alocacao = a.id')
            ->join('usuarios c', 'c.id = b.id_usuario')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('c.tipo', 'funcionario')
            ->where_in('c.status', ['1', '3'])
            ->where("DATE_FORMAT(a.data, '%m/%Y') =", date('m/Y', mktime(0, 0, 0, $busca['mes'], 1, $busca['ano'])));
        if ($busca['depto']) {
            $qb->where('a.depto', $busca['depto']);
        }
        if ($busca['area']) {
            $qb->where('a.area', $busca['area']);
        }
        if ($busca['setor']) {
            $qb->where('a.setor', $busca['setor']);
        }
        $rowsAlocados = $qb
            ->where('a.setor !=', 'EMTU- São Jose dos Campos')
            ->order_by('c.nome', 'asc')
            ->get('st_alocacoes a')
            ->result();

        $usuariosAlocados = ['' => 'selecione...'];
        if (count($rowsAlocados) > 0) {
            foreach ($rowsAlocados as $rowAlocado) {
                $usuariosAlocados[$rowAlocado->id] = $rowAlocado->nome;
            }
        }

        $data['id_usuario_alocado'] = form_dropdown('id', $usuariosAlocados, '', 'class="form-control"');

        echo json_encode($data);
    }
}
