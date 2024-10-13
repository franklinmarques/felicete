<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Avaliacao extends MY_Controller
{
    public function index()
    {
        $data['id_usuario'] = $this->session->userdata('id');

        $sql = "SELECT id, CONCAT_WS('/', cargo, funcao) AS cargo_funcao 
                FROM cargos 
                WHERE id_empresa = {$this->session->userdata('empresa')}";
        $cargos = $this->db->query($sql)->result();

        $data['id_cargo'] = ['' => 'selecione...'];
        foreach ($cargos as $cargo) {
            $data['id_cargo'][$cargo->id] = $cargo->cargo_funcao;
        }

        $this->load->view('competencias/avaliacao', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $id = null)
    {
        $sql = "SELECT a.nome,
                       a.data_inicio, 
                       a.data_termino,
                       a.id,
                       DATE_FORMAT(data_inicio, '%d/%m/%Y') AS data_inicio_de,
                       DATE_FORMAT(data_termino, '%d/%m/%Y') AS data_termino_de
                FROM competencias a 
                WHERE a.id_empresa = '$id'";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->data_inicio_de,
                $row->data_termino_de,
                '<button class="btn btn-sm btn-info" title="Editar" onclick="editAvaliacao(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteAvaliacao(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                 <a class="btn btn-sm btn-primary" href="' . site_url('competencias/avaliados/index/' . $row->id) . '" title="Gerenciar Avaliacao" ><i class="glyphicon glyphicon-plus"></i> Avaliador X Avaliados</a>
                 <a class="btn btn-sm btn-primary" href="' . site_url('competencias/relatorios/index/' . $row->id) . '" title="Relatórios"><i class="glyphicon glyphicon-list-alt"></i> Relatórios</a>
                 <a class="btn btn-sm btn-primary" href="' . site_url('competencias/relatorios/analise_comparativa/' . $row->id) . '" title="Análise Comparativa"><i class="glyphicon glyphicon-list-alt"> </i> Análise Comparativa</a>
                 <a class="btn btn-sm btn-primary" href="' . site_url('competencias/relatorios/andamento/' . $row->id) . '" title="Status"><i class="glyphicon glyphicon-info-sign"></i> Andamento</a>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $id = $this->input->post('id');
        $data = $this->db->get_where('competencias', ['id' => $id])->row();
        if ($data->data_inicio) {
            $data->data_inicio = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_inicio)));
        }
        if ($data->data_termino) {
            $data->data_termino = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_termino)));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();
        if ($data['data_inicio']) {
            $data['data_inicio'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_inicio'])));
        }
        if ($data['data_termino']) {
            $data['data_termino'] = date('Y-m-d 23:59:59', strtotime(str_replace('/', '-', $data['data_termino'])));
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
            $data['data_termino'] = date('Y-m-d 23:59:59', strtotime(str_replace('/', '-', $data['data_termino'])));
        }
        $this->db->update('competencias', $data, ['id' => $data['id']]);

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->db->delete('competencias', ['id' => $this->input->post('id')]);

        echo json_encode(['status' => true]);
    }
}
