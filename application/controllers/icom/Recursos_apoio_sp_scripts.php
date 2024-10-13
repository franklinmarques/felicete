<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recursos_apoio_sp_scripts extends MY_Controller
{
    public function ajax_list()
    {
        $idCliente = $this->input->post('id_cliente');
        $idTipo = $this->input->post('id_tipo');
        $titulo = $this->input->post('titulo');
        $palavraChave = $this->input->post('palavra_chave');

        $qb = $this->db
            ->select('a.nome AS cliente, a.id AS id_cliente')
            ->select('b.nome AS tipo, b.id AS id_tipo')
            ->select('c.data, c.titulo, c.conteudo, c.id, c.ativo')
            ->join('icom_sp_scripts_tipos b', 'b.id_cliente = a.id', 'left')
            ->join('icom_sp_scripts c', 'c.id_tipo = b.id', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if (!empty($idCliente)) {
            $qb->where('a.id', $idCliente);
        }
        if (!empty($idTipo)) {
            $qb->where('b.id', $idTipo);
        }
        if (!empty($titulo)) {
            $qb->where('c.titulo', $titulo);
        }
        if (!empty($palavraChave)) {
            $qb->like('c.palavras_chave', $palavraChave, 'both');
        }
        $sql = $qb->get_compiled_select('icom_sp_scripts_clientes a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            if ($row->id_tipo) {
                $acoesTipo = '<button type="button" class="btn btn-info btn-sm" onclick="editScriptTipo(\'' . $row->id_tipo . '\')" title="Editar tipo"><i class="glyphicon glyphicon-pencil"></i></button>
				              <button type="button" class="btn btn-danger btn-sm" onclick="deleteScriptTipo(\'' . $row->id_tipo . '\')" title="Excluir tipo"><i class="glyphicon glyphicon-trash"></i></button>
				              <button type="button" class="btn btn-info btn-sm" onclick="addScript(\'' . $row->id_tipo . '\')" title="Adicionar script"><i class="glyphicon glyphicon-plus"></i> Script</button>';
            } else {
                $acoesTipo = '<button type="button" class="btn btn-info btn-sm" disabled title="Editar tipo"><i class="glyphicon glyphicon-pencil"></i></button>
				              <button type="button" class="btn btn-danger btn-sm" disabled title="Excluir tipo"><i class="glyphicon glyphicon-trash"></i></button>
				              <button type="button" class="btn btn-info btn-sm" disabled title="Adicionar script"><i class="glyphicon glyphicon-plus"></i> Script</button>';
            }

            if (empty($row->id)) {
                $acoesScript = '<button type="button" class="btn btn-info btn-sm" disabled title="Editar script"><i class="glyphicon glyphicon-pencil"></i></button>
				 			    <button type="button" class="btn btn-danger btn-sm" disabled title="Excluir script"><i class="glyphicon glyphicon-trash"></i></button>
				 			    <button type="button" class="btn btn-warning btn-sm" disabled title="Ocultar script">Ocultar</button>';
            } elseif ($row->ativo) {
                $acoesScript = '<button type="button" class="btn btn-info btn-sm" onclick="editScript(\'' . $row->id . '\')" title="Editar script"><i class="glyphicon glyphicon-pencil"></i></button>
				 			    <button type="button" class="btn btn-danger btn-sm" onclick="deleteScript(\'' . $row->id . '\')" title="Excluir script"><i class="glyphicon glyphicon-trash"></i></button>
				 			    <button type="button" class="btn btn-warning btn-sm" onclick="ocultarScript(\'' . $row->id . '\')" title="Ocultar script">Ocultar</button>';
            } else {
                $acoesScript = '<button type="button" class="btn btn-info btn-sm" onclick="editScript(\'' . $row->id . '\')" title="Editar script"><i class="glyphicon glyphicon-pencil"></i></button>
				 			    <button type="button" class="btn btn-danger btn-sm" onclick="deleteScript(\'' . $row->id . '\')" title="Excluir script"><i class="glyphicon glyphicon-trash"></i></button>
				 			    <button type="button" class="btn btn-success btn-sm" onclick="mostrarScript(\'' . $row->id . '\')" title="Mostrar script">Mostrar</button>';
            }

            $data[] = [
                $row->cliente,
                '<button type="button" class="btn btn-info btn-sm" onclick="editScriptCliente(\'' . $row->id_cliente . '\')" title="Editar cliente"><i class="glyphicon glyphicon-pencil"></i></button>
				 <button type="button" class="btn btn-danger btn-sm" onclick="deleteScriptCliente(\'' . $row->id_cliente . '\')" title="Excluir cliente"><i class="glyphicon glyphicon-trash"></i></button>
				 <button type="button" class="btn btn-info btn-sm" onclick="addScriptTipo(\'' . $row->id_cliente . '\')" title="Adicionar tipo"><i class="glyphicon glyphicon-plus"></i> Tipo</button>',
                $row->tipo,
                $acoesTipo,
                dateFormat($row->data),
                $row->titulo,
                $row->conteudo,
                $acoesScript,
            ];
        }

        $output->data = $data;

        $rows = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->get('icom_sp_scripts_clientes')
            ->result_array();

        $clientes = ['' => 'Todos'] + array_column($rows, 'nome', 'id');
        $output->clientes = form_dropdown('', $clientes, $idCliente);

        $rows = $this->db
            ->where('id_cliente', $idCliente)
            ->order_by('nome', 'asc')
            ->get('icom_sp_scripts_tipos')
            ->result_array();

        $tipos = ['' => 'Todos'] + array_column($rows, 'nome', 'id');
        $output->tipos = form_dropdown('', $tipos, $idTipo);

        $rows = $this->db
            ->where('id_tipo', $idTipo)
            ->order_by('titulo', 'asc')
            ->get('icom_sp_scripts')
            ->result_array();

        $titulos = ['' => 'Todos'] + array_column($rows, 'titulo', 'titulo');
        $output->titulos = form_dropdown('', $titulos, $titulo);

        $rows = $this->db
            ->select('a.palavras_chave')
            ->join('icom_sp_scripts_tipos b', 'b.id = a.id_tipo')
            ->join('icom_sp_scripts_clientes c', 'c.id = b.id_cliente')
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->where('a.palavras_chave IS NOT NULL')
            ->order_by('a.palavras_chave', 'asc')
            ->get('icom_sp_scripts a')
            ->result();

        $palavrasChave = [];
        foreach ($rows as $row) {
            $palavrasChave += explode(',', $row->palavras_chave);
        }
        sort($palavrasChave);
        $output->palavras_chave = form_dropdown('', ['' => 'Todas'] + array_combine($palavrasChave, $palavrasChave), $palavraChave);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_cliente()
    {
        $this->load->model('icom_sp_script_cliente_model', 'IcomSpScriptClienteModel');

        $data = $this->IcomSpScriptClienteModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpScriptClienteModel->errors()]));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_tipo()
    {
        $this->load->model('icom_sp_script_tipo_model', 'IcomSpScriptTipoModel');

        $data = $this->IcomSpScriptTipoModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpScriptTipoModel->errors()]));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $this->load->model('icom_sp_script_model', 'IcomSpScriptModel');

        $data = $this->IcomSpScriptModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpScriptModel->errors()]));
        }

        if ($data->data) {
            $data->data = date('d/m/Y', strtotime($data->data));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save_cliente()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomSpScriptCliente', $this->input->post());

        $this->load->model('icom_sp_script_cliente_model', 'IcomSpScriptClienteModel');

        $this->IcomSpScriptClienteModel->setValidationLabel('nome', 'Nome');

        $this->IcomSpScriptClienteModel->save($data) or exit(json_encode(['erro' => $this->IcomSpScriptClienteModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_save_tipo()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomSpScriptTipo', $this->input->post());

        $this->load->model('icom_sp_script_tipo_model', 'IcomSpScriptTipoModel');

        $this->IcomSpScriptTipoModel->setValidationLabel('nome', 'Nome');

        $this->IcomSpScriptTipoModel->save($data) or exit(json_encode(['erro' => $this->IcomSpScriptTipoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomSpScript', $this->input->post());

        $this->load->model('icom_sp_script_model', 'IcomSpScriptModel');

        $this->IcomSpScriptModel->setValidationLabel('data', 'Data');
        $this->IcomSpScriptModel->setValidationLabel('titulo', 'Título');
        $this->IcomSpScriptModel->setValidationLabel('conteudo', 'Conteúdo');
        $this->IcomSpScriptModel->setValidationLabel('arquivo_video', 'Arquivo/Vídeo)');
        $this->IcomSpScriptModel->setValidationLabel('arquivo_pdf', 'Arquivo/Pdf');
        $this->IcomSpScriptModel->setValidationLabel('palavras_chave', 'Palavras-Chave');

        $this->IcomSpScriptModel->save($data) or exit(json_encode(['erro' => $this->IcomSpScriptModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_cliente()
    {
        $this->load->model('icom_sp_script_cliente_model', 'IcomSpScriptClienteModel');

        $this->IcomSpScriptClienteModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomSpScriptClienteModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_tipo()
    {
        $this->load->model('icom_sp_script_tipo_model', 'IcomSpScriptTipoModel');

        $this->IcomSpScriptTipoModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomSpScriptTipoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('icom_sp_script_model', 'IcomSpScriptModel');

        $this->IcomSpScriptModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomSpScriptModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function habilitar()
    {
        $this->load->model('icom_sp_script_model', 'IcomSpScriptModel');

        $this->IcomSpScriptModel->update($this->input->post('id'), ['ativo' => 1]) or exit(json_encode(['erro' => $this->IcomSpScriptModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function desabilitar()
    {
        $this->load->model('icom_sp_script_model', 'IcomSpScriptModel');

        $this->IcomSpScriptModel->update($this->input->post('id'), ['ativo' => null]) or exit(json_encode(['erro' => $this->IcomSpScriptModel->errors()]));

        echo json_encode(['status' => true]);
    }
}
