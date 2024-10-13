<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Avaliados extends MY_Controller
{
    public function index()
    {
        $data['id_competencia'] = $this->uri->rsegment(3);
        $data['id_empresa'] = $this->session->userdata('id');

        $this->load->view('competencias/avaliados', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_avaliadores()
    {
        $where = array_filter($this->input->post());
        $rows = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'ASC')
            ->get_where('usuarios', $where)
            ->result();
        $options = [];
        foreach ($rows as $row) {
            $options[$row->id] = $row->nome;
        }

        $data['avaliado'] = form_dropdown('avaliado', ['' => 'selecione...'] + $options, '', 'class="form-control filtro input-sm"');
        $data['avaliadores'] = form_multiselect('id_usuario_avaliadores[]', $options, [], 'size="10" id="id_usuario_avaliadores" class="avaliadores"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_avaliados(string $id = null)
    {
        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('competencias_avaliados b', 'b.id_usuario = a.id')
            ->where('b.id_competencia', $id);
        $where = array_filter($this->input->post());
        foreach ($where as $key => $value) {
            $qb->where($key, $value);
        }
        $rows = $qb->get_where('usuarios a', $where)->result();
        $options = [];
        foreach ($rows as $row) {
            $options[$row->id] = $row->nome;
        }

        $data = form_multiselect('avaliados[]', $options, [], 'size="10" id="avaliados" class="demo2"');
        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function novo()
    {
        $competencia = $this->db
            ->select('id')
            ->where('id', $this->uri->rsegment(3, 0))
            ->where('id_empresa', $this->session->userdata('id'))
            ->get('competencias')
            ->row();

        if (empty($competencia)) {
            die();
        }
        $data['id_competencia'] = $competencia->id;

        $sql = "SELECT a.id, 
                       a.nome, 
                       a.cargo, 
                       a.funcao, 
                       a.depto, 
                       a.area, 
                       a.setor 
                FROM usuarios a 
                INNER JOIN cargos b ON 
                           b.cargo = a.cargo AND 
                           b.funcao = a.funcao 
                INNER JOIN competencias c ON 
                           c.id_cargo = b.id 
                WHERE c.id = '$competencia->id' AND 
                      a.id NOT IN (SELECT d.id_usuario 
                                   FROM competencias_avaliados d 
                                   WHERE d.id_usuario = a.id AND 
                                         d.id_competencia = c.id) 
                ORDER BY a.nome ASC";
        $avaliados = $this->db->query($sql)->result();

        foreach ($avaliados as $avaliado) {
            $data['comboAvaliado'][] = $avaliado;
        }

        $data['id'] = '';
        $data['avaliado'] = '';

        $arrDepto = $this->db
            ->select('distinct(depto)')
            ->where('CHAR_LENGTH(depto) >', 0)
            ->order_by('depto', 'asc')
            ->get('usuarios')
            ->result();

        $depto = [];
        foreach ($arrDepto as $row) {
            $depto[$row->depto] = $row->depto;
        }

        $data['depto'] = ['' => 'Todos'] + $depto;
        $data['area'] = ['' => 'Todos'];
        $data['setor'] = ['' => 'Todos'];

        $avaliadores = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('id'))
            ->where_in('depto', $depto + [''])
            ->get('usuarios')
            ->result();

        $data['duallistAvaliadores'] = [];
        foreach ($avaliadores as $avaliador) {
            $data['duallistAvaliadores'][$avaliador->id] = $avaliador->nome;
        }
        $data['avaliadores'] = [];

        $this->load->view('competencias/avaliadores', $data);
    }

    //--------------------------------------------------------------------

    public function gerenciar_avaliadores()
    {
        $avaliado = $this->db
            ->select('a.id, a.id_competencia, a.id_usuario')
            ->join('competencias b', 'b.id = a.id_competencia')
            ->where('a.id', $this->uri->rsegment(3, 0))
            ->where('b.id_empresa', $this->session->userdata('id'))
            ->get('competencias_avaliados a')
            ->row();

        if (empty($avaliado)) {
            die();
        }

        $data['id'] = $avaliado->id;
        $data['id_competencia'] = $avaliado->id_competencia;
        $data['avaliado'] = $avaliado->id_usuario;

        $sql = "SELECT a.id, 
                       a.nome, 
                       a.cargo, 
                       a.funcao, 
                       a.depto, 
                       a.area, 
                       a.setor 
                FROM usuarios a 
                INNER JOIN cargos b ON 
                           b.cargo = a.cargo AND 
                           b.funcao = a.funcao 
                INNER JOIN competencias c ON 
                           c.id_cargo = b.id 
                WHERE c.id = '$avaliado->id_competencia' AND 
                      a.id NOT IN (SELECT d.id_usuario 
                                   FROM competencias_avaliados d 
                                   WHERE d.id != '$avaliado->id' AND 
                                         d.id_usuario = a.id AND 
                                         d.id_competencia = c.id) 
                ORDER BY a.nome ASC";
        $avaliados = $this->db->query($sql)->result();

        foreach ($avaliados as $row) {
            $data['comboAvaliado'][] = $row;
        }

        $arrDepto = $this->db
            ->select('distinct(depto)')
            ->where('CHAR_LENGTH(depto) >', 0)
            ->order_by('depto', 'asc')
            ->get('usuarios')
            ->result();

        $depto = [];
        foreach ($arrDepto as $row) {
            $depto[$row->depto] = $row->depto;
        }

        $data['depto'] = ['' => 'Todos'] + $depto;
        $data['area'] = ['' => 'Todos'];
        $data['setor'] = ['' => 'Todos'];

        $avaliadores = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('id'))
            ->where_in('depto', $depto + [''])
            ->get('usuarios')
            ->result();

        $data['duallistAvaliadores'] = [];
        foreach ($avaliadores as $avaliador) {
            $data['duallistAvaliadores'][$avaliador->id] = $avaliador->nome;
        }

        $selecionados = $this->db
            ->select('a.id_usuario')
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->where('b.id_empresa', $this->session->userdata('id'))
            ->where('a.id_avaliado', $avaliado->id)
            ->get('competencias_avaliadores a')
            ->result();

        $data['avaliadores'] = [];
        foreach ($selecionados as $selecionado) {
            $data['avaliadores'][] = $selecionado->id_usuario;
        }

        $this->load->view('competencias/avaliadores', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $id = null, string $empresa = null)
    {
        $sql = "SELECT b.nome, 
                       CONCAT_WS('/', b.cargo, b.funcao) as cargo_funcao,
                       a.id
                FROM competencias_avaliados a 
                INNER JOIN usuarios b ON 
                           a.id_usuario = b.id
                INNER JOIN competencias c ON 
                           c.id = a.id_competencia 
                WHERE c.id = '$id' AND 
                      c.id_empresa = '$empresa'";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->cargo_funcao,
                '<a class="btn btn-sm btn-primary" href="' . site_url('competencias/avaliados/gerenciar_avaliadores/' . $row->id) . '" title="Gerenciar Avaliadores" ><i class="glyphicon glyphicon-plus"></i> Gerenciar Avaliadores</a>
                 <button class="btn btn-sm btn-danger" title="Excluir Avaliado" onclick="deleteAvaliado(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $selecionados = $this->input->post('selecionados');
        $depto = $this->input->post('depto');
        $area = $this->input->post('area');
        $setor = $this->input->post('setor');

        $qb = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'));
        if ($depto) {
            $qb->where('depto', $depto);
        }
        if ($area) {
            $qb->where('area', $area);
        }
        if ($setor) {
            $qb->where('setor', $setor);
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

        $optionsArea = ['' => 'Todos'];

        if ($depto) {
            $areas = $this->db
                ->distinct('area')
                ->where('depto', $depto)
                ->where('CHAR_LENGTH(area) >', 0)
                ->get('usuarios')
                ->result();

            foreach ($areas as $row) {
                $optionsArea[$row->area] = $row->area;
            }
        } else {
            $area = '';
            $setor = '';
        }

        $optionsSetor = ['' => 'Todos'];

        if ($area) {
            $setores = $this->db
                ->distinct('setor')
                ->where('depto', $depto)
                ->where('area', $area)
                ->where('CHAR_LENGTH(setor) >', 0)
                ->get('usuarios')
                ->result();

            foreach ($setores as $row) {
                $optionsSetor[$row->setor] = $row->setor;
            }
        } else {
            $setor = '';
        }

        $data['area'] = form_dropdown('area', $optionsArea, "$area", 'class="form-control filtro input-sm"');
        $data['setor'] = form_dropdown('setor', $optionsSetor, "$setor", 'class="form-control filtro input-sm"');
        $data['avaliadores'] = form_multiselect('id_usuario_avaliadores[]', $options, [], 'size="10" id="id_usuario_avaliadores" class="avaliadores"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $avaliadores = $this->input->post('id_usuario_avaliadores');
        if (count(array_filter($avaliadores)) == 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'A avaliação necessita ao menos de um avaliador']));
        }

        $data['id'] = $this->input->post('id');
        $avaliado = $data['id'];
        $data['id_usuario'] = $this->input->post('avaliado');
        $data['id_competencia'] = $this->input->post('id_competencia');
        $numRows = $this->db
            ->get_where('competencias_avaliados', ['id' => $data['id']])
            ->num_rows();
        if ($numRows) {
            $this->db->update('competencias_avaliados', $data, ['id' => $data['id']]);
        } else {
            $this->db->insert('competencias_avaliados', $data);
            $avaliado = $this->db->insert_id();
        }

        $this->db
            ->where('id_avaliado', $avaliado)
            ->where_not_in('id_usuario', $avaliadores)
            ->delete('competencias_avaliadores');

        foreach ($avaliadores as $avaliador) {
            $row = $this->db
                ->where('id_avaliado', $avaliado)
                ->where('id_usuario', $avaliador)
                ->get('competencias_avaliadores')
                ->row();

            $data = [
                'id_usuario' => $avaliador,
                'id_avaliado' => $avaliado,
            ];
            if ($row) {
                $data['id'] = $row->id;
                $this->db->update('competencias_avaliadores', $data, ['id' => $row->id]);
            } else {
                $this->db->insert('competencias_avaliadores', $data);
            }
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();
        if ($data['data_inicio']) {
            $data['data_inicio'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_inicio'])));
        }
        if ($data['data_termino']) {
            $data['data_termino'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_termino'])));
        }
        $this->db->insert('competencias', $data);

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->input->post();
        if ($data['data_inicio']) {
            $data['data_inicio'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_inicio'])));
        }
        if ($data['data_termino']) {
            $data['data_termino'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_termino'])));
        }
        $this->db->update('competencias', $data, ['id' => $data['id']]);

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $data = $this->input->post();
        $this->db->delete('competencias_avaliados', ['id' => $data['id']]);

        echo json_encode(['status' => true]);
    }
}
