<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Apontamento_eventos extends MY_Controller
{
    public function ajax_list()
    {
        parse_str($this->input->post('busca'), $busca);

        $alocados = $this->db
            ->select('b.municipio, a.escola, a.turno')
            ->select("CASE a.remanejado WHEN 0 THEN 'A contratar' WHEN 1 THEN 'Remanejado' WHEN 2 THEN 'Alocar cuidador' ELSE a.cuidador END AS cuidador", false)
            ->select('a.id, a.id_vinculado AS id_cuidador, a.remanejado', false)
            ->join('cd_alocacoes b', 'b.id = a.id_alocacao')
            ->join('cd_diretorias c', 'c.nome = b.diretoria')
            ->join('usuarios d', 'd.nome = b.supervisor')
            ->join('usuarios e', 'e.nome = a.cuidador', 'left')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('b.depto', $busca['depto'])
            ->where('c.id', $busca['diretoria'])
            ->where('d.id', $busca['supervisor'])
            ->where('YEAR(b.data)', $busca['ano'])
            ->where('MONTH(b.data)', $busca['mes'])
            ->group_by(['a.escola', 'a.turno', 'a.id'])
            ->order_by('a.cuidador', 'asc')
            ->get('cd_alocados a');

        $this->load->library('dataTables');
        $rows = $this->datatables->generate($alocados);

        $this->load->library('Calendar');
        $diasSemana = $this->calendar->get_day_names('long');
        $semana = [];
        for ($i = 1; $i <= 7; $i++) {
            $semana[$i] = $diasSemana[date('w', mktime(0, 0, 0, $busca['mes'], $i, $busca['ano']))];
        }

        $rows->calendar = [
            'mes' => $busca['mes'],
            'ano' => $busca['ano'],
            'mes_ano' => $this->calendar->get_month_name($busca['mes']) . ' ' . $busca['ano'],
            'qtde_dias' => date('t', mktime(0, 0, 0, $busca['mes'], 1, $busca['ano'])),
            'semana' => $semana,
        ];

        $eventos = $this->db
            ->select(['a.id, a.id_cuidador_sub, a.qtde_dias'], false)
            ->select(["DATE_FORMAT(a.apontamento_asc, '%H:%i') AS apontamento_asc"], false)
            ->select(["DATE_FORMAT(a.apontamento_desc, '%H:%i') AS apontamento_desc"], false)
            ->select('a.saldo, a.observacoes, a.status, b.nome')
            ->select(["a.id_alocado, DATE_FORMAT(a.data, '%d') AS dia"], false)
            ->join('usuarios b', 'b.id = a.id_cuidador_sub', 'left')
            ->where("(a.status = 'FE' OR a.data <= NOW())", null, false)
            ->where_in('a.id_alocado', $alocados->result() ? array_column($alocados->result(), 'id') : [0])
            ->get('cd_apontamentos a')
            ->result();

        $apontamento = [];

        foreach ($eventos as $evento) {
            $apontamento[$evento->id_alocado][intval($evento->dia)] = [
                $evento->id . '',
                $evento->id_cuidador_sub . '',
                $evento->qtde_dias . '',
                $evento->apontamento_asc . '',
                $evento->apontamento_desc . '',
                $evento->saldo . '',
                $evento->observacoes . '',
                $evento->status . '',
                $evento->nome . '',
            ];
        }

        $data = [];

        $diaSolicitado = strtotime($busca['ano'] . '-' . $busca['mes'] . '-' . date('t'));

        $diaLimite = $diaSolicitado < strtotime(date('Y-m-t')) ? date('t', strtotime($diaSolicitado)) : date('t');

        foreach ($rows->data as $row) {
            $rowData = [
                $row->id,
                $row->municipio,
                $row->escola,
                $row->turno,
                [$row->cuidador, $row->id_cuidador, $row->remanejado],
            ];

            for ($i = 1; $i <= 31; $i++) {
                if ($i > $diaLimite) {
                    $rowData[] = null;
                    continue;
                }
                $rowData[] = $apontamento[$row->id][$i] ?? [''];
            }

            $data[] = $rowData;
        }

        $rows->data = $data;

        echo json_encode($rows);
    }

    //--------------------------------------------------------------------

    public function replicar_por_status()
    {
        parse_str($this->input->post('eventos'), $eventos);
        parse_str($this->input->post('busca'), $busca);

        $data = $this->db
            ->select("a.id AS id_alocado, '{$eventos['data']}' AS data, '{$eventos['status']}' AS status", false)
            ->join('cd_alocacoes b', 'b.id = a.id_alocacao')
            ->join('cd_diretorias c', 'c.nome = b.diretoria')
            ->join('usuarios d', 'd.nome = b.supervisor')
            ->join('cd_supervisores e', 'e.id_supervisor = d.id')
            ->join('cd_apontamentos f', "f.id_alocado = a.id AND f.data = '{$eventos['data']}'", 'left')
            ->where('b.depto', $busca['depto'])
            ->where('c.id', $busca['diretoria'])
            ->where('e.id_supervisor', $busca['supervisor'])
            ->where("DATE_FORMAT(b.data, '%Y-%m') =", "{$busca['ano']}-{$busca['mes']}")
            ->where('f.data', null)
            ->group_by('a.id')
            ->get('cd_alocados a')
            ->result_array();

        $status = true;
        if ($data) {
            $status = $this->db->insert_batch('cd_apontamentos', $data);
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function limpar_por_status()
    {
        parse_str($this->input->post('eventos'), $eventos);
        parse_str($this->input->post('busca'), $busca);

        $where = $this->db
            ->select('a.id')
            ->join('cd_alocados b', 'b.id = a.id_alocado')
            ->join('cd_alocacoes c', 'c.id = b.id_alocacao')
            ->join('cd_diretorias d', 'd.nome = c.diretoria')
            ->join('usuarios e', 'e.nome = c.supervisor')
            ->join('cd_supervisores f', 'f.id_supervisor = e.id')
            ->where('c.depto', $busca['depto'])
            ->where('d.id', $busca['diretoria'])
            ->where('f.id_supervisor', $busca['supervisor'])
            ->where("DATE_FORMAT(c.data, '%Y-%m') =", $busca['ano'] . '-' . $busca['mes'])
            ->where('a.data', $eventos['data'])
            ->where('a.status', $eventos['status'])
            ->get('cd_apontamentos a')
            ->result();

        $status = true;
        if ($where) {
            $status = $this->db
                ->where_in('id', array_column($where, 'id'))
                ->delete('cd_apontamentos');
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function salvar_cuidador_remanejado()
    {
        $id = $this->input->post('id');
        $remanejado = $this->input->post('remanejado');
        if (!$id) {
            exit('Escola e turno não encontrado');
        }
        $data = ['remanejado' => $remanejado === '' ? null : $remanejado];
        if ($remanejado === '0') {
            $data['cuidador'] = 'A contratar';
        } elseif ($remanejado === '1') {
            $data['cuidador'] = 'Remanejado';
        } elseif ($remanejado === '2') {
            $data['cuidador'] = 'Alocar cuidador';
        } elseif ($remanejado === '') {
            $data['cuidador'] = 'A contratar/Remanejado';
        }

        $status = $this->db->update('cd_alocados', $data, ['id' => $id]);
        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function editar_cuidador_alocado()
    {
        $id = $this->input->post('id');

        $alocado = $this->db
            ->select('a.id, a.id_alocacao, a.escola, a.turno')
            ->select('b.municipio, d.id AS id_escola', false)
            ->select("CASE a.turno WHEN 'M' THEN 'Manhã' WHEN 'T' THEN 'Tarde' WHEN 'N' THEN 'Noite' END AS periodo", false)
            ->join('cd_alocacoes b', 'b.id = a.id_alocacao')
            ->join('cd_diretorias c', 'c.id_empresa = b.id_empresa AND c.depto = b.depto AND c.nome = b.diretoria AND c.municipio = b.municipio', 'left')
            ->join('cd_escolas d', 'd.id_diretoria = c.id AND d.nome = a.escola', 'left')
            ->where('a.id', $id)
            ->get('cd_alocados a')
            ->row();

        if (!$alocado) {
            exit('Alocação não encontrada!');
        }

        $data = [
            'id' => $alocado->id,
            'municipio' => $alocado->municipio,
            'escola' => $alocado->escola,
            'turno' => $alocado->periodo,
        ];

        $rows = $this->db
            ->select('a.id, b.nome')
            ->join('usuarios b', 'b.id = a.id_cuidador')
            ->join('cd_escolas c', 'c.id = a.id_escola')
            ->join('cd_alocados d', "d.escola = c.nome AND d.turno = a.turno AND d.id_alocacao = '$alocado->id_alocacao'", 'left')
            ->where('c.id', $alocado->id_escola)
            ->where('a.turno', $alocado->turno)
            ->where('d.id_vinculado', null)
            ->get('cd_cuidadores a')
            ->result();

        $cuidadores = ['' => 'selecione...'];
        foreach ($rows as $row) {
            $cuidadores[$row->id] = $row->nome;
        }

        $data['id_vinculado'] = form_dropdown('id_vinculado', $cuidadores, '', 'class="form-control" autocomplete="off"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function salvar_cuidador_alocado()
    {
        $id = $this->input->post('id');
        $idVinculado = $this->input->post('id_vinculado');
        if (!$id) {
            exit(json_encode(['erro' => 'Escola e turno não encontrado']));
        } elseif (!$idVinculado) {
            exit(json_encode(['erro' => 'Nenhum cuidador selecionado']));
        }

        $cuidador = $this->db
            ->select('a.id, b.nome')
            ->join('usuarios b', 'b.id = a.id_cuidador')
            ->where('a.id', $idVinculado)
            ->get('cd_cuidadores a')
            ->row();

        if (!$cuidador) {
            exit(json_encode(['erro' => 'Cuidador não encontrado']));
        }

        $data = [
            'id_vinculado' => $cuidador->id,
            'cuidador' => $cuidador->nome,
            'remanejado' => null,
        ];

        $status = $this->db->update('cd_alocados', $data, ['id' => $id]);
        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $empresa = $this->session->userdata('empresa');
        parse_str($this->input->post('busca'), $busca);
        $idAlocado = $this->input->post('id_alocado');
        $value = $this->input->post('value');

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('cd_escolas b', 'b.id_diretoria = a.id')
            ->join('cd_supervisores c', 'c.id_escola = b.id')
            ->where('a.id_empresa', $empresa);
        if (!empty($busca['depto'])) {
            $qb->where('a.depto', $busca['depto']);
        }
        if (!empty($busca['diretoria'])) {
            $qb->where('a.id', $busca['diretoria']);
            $diretorias = [];
        } else {
            $diretorias = ['' => 'selecione...'];
        }
        if (!empty($busca['supervisor'])) {
            $qb->where('c.id_supervisor', $busca['supervisor']);
        }
        $rowsDiretorias = $qb
            ->get('cd_diretorias a')
            ->result();

        foreach ($rowsDiretorias as $rowDiretoria) {
            $diretorias[$rowDiretoria->id] = $rowDiretoria->nome;
        }

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('cd_diretorias b', 'b.id = a.id_diretoria')
            ->join('cd_supervisores c', 'c.id_escola = a.id')
            ->where('b.id_empresa', $empresa);
        if (!empty($busca['depto'])) {
            $qb->where('b.depto', $busca['depto']);
        }
        if (!empty($busca['diretoria'])) {
            $qb->where('b.id', $busca['diretoria']);
        }
        if (!empty($busca['supervisor'])) {
            $qb->where('c.id_supervisor', $busca['supervisor']);
        }
        $rowsEscolas = $qb
            ->get('cd_escolas a')
            ->result();

        $escolas = ['' => 'selecione...'];
        foreach ($rowsEscolas as $rowEscolas) {
            $escolas[$rowEscolas->id] = $rowEscolas->nome;
        }

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('cd_cuidadores b', 'b.id_cuidador = a.id')
            ->join('cd_escolas c', 'c.id = b.id_escola')
            ->join('cd_diretorias d', 'd.id = c.id_diretoria')
            ->join('cd_supervisores g', 'g.id_escola = c.id', 'left')
            ->join('cd_alocados e', 'e.id_vinculado = b.id', 'left')
            ->join('cd_alocacoes f', "f.id = e.id_alocacao AND DATE_FORMAT(f.data, '%Y-%m') = {$busca['ano']}-{$busca['mes']}", 'left');
        if (!empty($busca['depto'])) {
            $qb->where('d.depto', $busca['depto']);
        }
        if (!empty($busca['diretoria'])) {
            $qb->where('d.id', $busca['diretoria']);
        }
        if (!empty($busca['supervisor'])) {
            $qb->where('g.id_supervisor', $busca['supervisor']);
        }
        $rowsAlocados = $qb
            ->where('e.id', null)
            ->get('usuarios a')
            ->result();

        $usuarios = ['' => 'selecione...'];
        foreach ($rowsAlocados as $rowAlocado) {
            $usuarios[$rowAlocado->id] = $rowAlocado->nome;
        }

        $qb = $this->db
            ->select('d.id, d.nome')
            ->join('cd_alocacoes b', 'b.id = a.id_alocacao')
            ->join('cd_cuidadores c', 'c.id = a.id_vinculado')
            ->join('usuarios d', 'd.id = c.id_cuidador')
            ->join('cd_escolas e', 'e.id = c.id_escola')
            ->join('cd_diretorias f', 'f.id = e.id_diretoria')
            ->join('cd_supervisores g', 'g.id_escola = e.id', 'left')
            ->where('b.id_empresa', $empresa);
        if (!empty($busca['depto'])) {
            $qb->where('f.depto', $busca['depto']);
        }
        if (!empty($busca['diretoria'])) {
            $qb->where('f.id', $busca['diretoria']);
        }
        if (!empty($busca['supervisor'])) {
            $qb->where('g.id_supervisor', $busca['supervisor']);
        }
        $cuidadores = $qb
            ->where("DATE_FORMAT(b.data, '%Y-%m') =", $busca['ano'] . '-' . $busca['mes'])
            ->group_by('d.id')
            ->order_by('d.nome', 'asc')
            ->get('cd_alocados a')
            ->result();

        $alocados = ['' => 'selecione...'];
        foreach ($cuidadores as $cuidador) {
            $alocados[$cuidador->id] = $cuidador->nome;
        }

        $sql = "SELECT a.id, 
                       a.nome
                FROM usuarios a
                INNER JOIN cd_cuidadores b 
                           ON b.id_cuidador = a.id
                INNER JOIN cd_escolas c
                           ON c.id = b.id_escola
                INNER JOIN cd_diretorias d 
                           ON d.id = c.id_diretoria
                WHERE a.id_empresa = '$empresa' AND
                      (d.id = (SELECT i.id_diretoria 
                              FROM cd_alocados h 
                              INNER JOIN cd_escolas i ON i.nome = h.escola
                              WHERE h.id = '$idAlocado') 
                       OR CHAR_LENGTH('$idAlocado') = 0) AND
                      a.tipo =  'funcionario' AND
                      a.depto = 'Cuidadores' AND
                      a.status IN ('1', '3')";

        $sql .= ' ORDER BY a.nome asc';
        $cuidadoresSub = $this->db->query($sql)->result();
        $options = ['' => 'selecione...'];
        foreach ($cuidadoresSub as $cuidadorSub) {
            $options[$cuidadorSub->id] = $cuidadorSub->nome;
        }

        $data['id_diretoria'] = form_dropdown('', $diretorias, $busca['diretoria'], 'id="id_diretoria" class="form-control" autocomplete="off"');
        $data['id_escola'] = form_dropdown('', $escolas, '', 'id="id_escola" class="form-control" autocomplete="off"');
        $data['id_usuario'] = form_dropdown('id_vinculado', $usuarios, '', 'class="form-control" autocomplete="off"');
        $data['id_usuario_alocado'] = form_dropdown('id_vinculado', $alocados, '', 'class="form-control" autocomplete="off"');
        $data['id_cuidador_sub'] = form_dropdown('id_cuidador_sub', $options, $value, 'class="form-control"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $data = $this->input->post();
        if (empty($data['id_alocado'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Colaborador não encontrado']));
        }

        $data['data'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data'])));
        if (!empty($data['data_afastamento'])) {
            $data['data_afastamento'] = date('H:i', strtotime($data['data_afastamento']));
        } else {
            $data['data_afastamento'] = null;
        }
        if (!empty($data['apontamento_asc'])) {
            $data['apontamento_asc'] = date('H:i', strtotime($data['apontamento_asc']));
        } else {
            $data['apontamento_asc'] = null;
        }
        if (!empty($data['apontamento_desc'])) {
            $data['apontamento_desc'] = date('H:i', strtotime($data['apontamento_desc']));
        } else {
            $data['apontamento_desc'] = null;
        }
        if (!empty($data['qtde_dias'])) {
            $data['qtde_dias'] = in_array($data['status'], ['FA', 'FS', 'PD']) ? max($data['qtde_dias'], 0) : null;
        } else {
            $data['qtde_dias'] = null;
        }
        if (empty($data['id_cuidador_sub'])) {
            $data['id_cuidador_sub'] = null;
        }
        if (empty($data['observacoes'])) {
            $data['observacoes'] = null;
        } else {
            $data['observacoes'] = str_replace([chr(9), chr(10), chr(13)], ['\t', '\n', '\r'], $data['observacoes']);
        }

        if ($data['id']) {
            $status = $this->db->update('cd_apontamentos', $data, ['id' => $data['id']]);
        } else {
            unset($data['id']);
            $status = $this->db->insert('cd_apontamentos', $data);
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $status = $this->db->delete('cd_apontamentos', ['id' => $this->input->post('id')]);

        echo json_encode(['status' => $status !== false]);
    }
}
