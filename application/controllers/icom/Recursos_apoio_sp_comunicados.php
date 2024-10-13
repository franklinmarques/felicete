<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recursos_apoio_sp_comunicados extends MY_Controller
{
    public function ajax_list()
    {
        $idCategoria = $this->input->post('id_categoria');
        $idSubcategoria = $this->input->post('id_subcategoria');
        $titulo = $this->input->post('titulo');
        $palavraChave = $this->input->post('palavra_chave');

        $qb = $this->db
            ->select('a.nome AS categoria, a.id AS id_categoria')
            ->select('b.nome AS subcategoria, b.id AS id_subcategoria')
            ->select('c.numero, c.data, c.titulo, c.conteudo, c.id, c.ativo')
            ->join('icom_sp_comunicados_subcategorias b', 'b.id_categoria = a.id', 'left')
            ->join('icom_sp_comunicados c', 'c.id_subcategoria = b.id', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if (!empty($idCategoria)) {
            $qb->where('a.id', $idCategoria);
        }
        if (!empty($idSubcategoria)) {
            $qb->where('b.id', $idSubcategoria);
        }
        if (!empty($titulo)) {
            $qb->where('c.titulo', $titulo);
        }
        if (!empty($palavraChave)) {
            $qb->like('c.palavras_chave', $palavraChave, 'both');
        }
        $sql = $qb->get_compiled_select('icom_sp_comunicados_categorias a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            if ($row->id_subcategoria) {
                $acoesSubcategoria = '<button type="button" class="btn btn-info btn-sm" onclick="editComunicadoSubcategoria(\'' . $row->id_subcategoria . '\')" title="Editar subcategoria"><i class="glyphicon glyphicon-pencil"></i></button>
				                      <button type="button" class="btn btn-danger btn-sm" onclick="deleteComunicadoSubcategoria(\'' . $row->id_subcategoria . '\')" title="Excluir subcategoria"><i class="glyphicon glyphicon-trash"></i></button>
				                      <button type="button" class="btn btn-info btn-sm" onclick="addComunicado(\'' . $row->id_subcategoria . '\')" title="Adicionar comunicado"><i class="glyphicon glyphicon-plus"></i> Com.</button>';
            } else {
                $acoesSubcategoria = '<button type="button" class="btn btn-info btn-sm" disabled title="Editar subcategoria"><i class="glyphicon glyphicon-pencil"></i></button>
				                      <button type="button" class="btn btn-danger btn-sm" disabled title="Excluir subcategoria"><i class="glyphicon glyphicon-trash"></i></button>
				                      <button type="button" class="btn btn-info btn-sm" disabled title="Adicionar comunicado"><i class="glyphicon glyphicon-plus"></i> Com.</button>';
            }

            if (empty($row->id)) {
                $acoesComunicado = '<button type="button" class="btn btn-info btn-sm" disabled title="Editar comunicado"><i class="glyphicon glyphicon-pencil"></i></button>
				 			  	    <button type="button" class="btn btn-danger btn-sm" disabled title="Excluir comunicado"><i class="glyphicon glyphicon-trash"></i></button>
				 			  	    <button type="button" class="btn btn-warning btn-sm" disabled title="Ocultar comunicado">Ocultar</button>';
            } elseif ($row->ativo) {
                $acoesComunicado = '<button type="button" class="btn btn-info btn-sm" onclick="editComunicado(\'' . $row->id . '\')" title="Editar comunicado"><i class="glyphicon glyphicon-pencil"></i></button>
				 				    <button type="button" class="btn btn-danger btn-sm" onclick="deleteComunicado(\'' . $row->id . '\')" title="Excluir comunicado"><i class="glyphicon glyphicon-trash"></i></button>
				 				    <button type="button" class="btn btn-warning btn-sm" onclick="ocultarComunicado(\'' . $row->id . '\')" title="Ocultar comunicado">Ocultar</button>';
            } else {
                $acoesComunicado = '<button type="button" class="btn btn-info btn-sm" onclick="editComunicado(\'' . $row->id . '\')" title="Editar comunicado"><i class="glyphicon glyphicon-pencil"></i></button>
				 				    <button type="button" class="btn btn-danger btn-sm" onclick="deleteComunicado(\'' . $row->id . '\')" title="Excluir comunicado"><i class="glyphicon glyphicon-trash"></i></button>
				 				    <button type="button" class="btn btn-success btn-sm" onclick="mostrarComunicado(\'' . $row->id . '\')" title="Mostrar comunicado">Mostrar</button>';
            }

            $data[] = [
                $row->categoria,
                '<button type="button" class="btn btn-info btn-sm" onclick="editComunicadoCategoria(\'' . $row->id_categoria . '\')" title="Editar categoria"><i class="glyphicon glyphicon-pencil"></i></button>
				 <button type="button" class="btn btn-danger btn-sm" onclick="deleteComunicadoCategoria(\'' . $row->id_categoria . '\')" title="Excluir categoria"><i class="glyphicon glyphicon-trash"></i></button>
				 <button type="button" class="btn btn-info btn-sm" onclick="addComunicadoSubcategoria(\'' . $row->id_categoria . '\')" title="Adicionar subcategoria"><i class="glyphicon glyphicon-plus"></i> Sub</button>',
                $row->subcategoria,
                $acoesSubcategoria,
                $row->numero,
                dateFormat($row->data),
                $row->titulo,
                $row->conteudo,
                $acoesComunicado,
            ];
        }

        $output->data = $data;

        $rows = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->get('icom_sp_comunicados_categorias')
            ->result_array();

        $categorias = ['' => 'Todas'] + array_column($rows, 'nome', 'id');
        $output->categorias = form_dropdown('', $categorias, $idCategoria);

        $rows = $this->db
            ->where('id_categoria', $idCategoria)
            ->order_by('nome', 'asc')
            ->get('icom_sp_comunicados_subcategorias')
            ->result_array();

        $subcategorias = ['' => 'Todas'] + array_column($rows, 'nome', 'id');
        $output->subcategorias = form_dropdown('', $subcategorias, $idSubcategoria);

        $rows = $this->db
            ->where('id_subcategoria', $idSubcategoria)
            ->order_by('titulo', 'asc')
            ->get('icom_sp_comunicados')
            ->result_array();

        $titulos = ['' => 'Todos'] + array_column($rows, 'titulo', 'titulo');
        $output->titulos = form_dropdown('', $titulos, $titulo);

        $rows = $this->db
            ->select('a.palavras_chave')
            ->join('icom_sp_comunicados_subcategorias b', 'b.id = a.id_subcategoria')
            ->join('icom_sp_comunicados_categorias c', 'c.id = b.id_categoria')
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->where('a.palavras_chave IS NOT NULL')
            ->order_by('a.palavras_chave', 'asc')
            ->get('icom_sp_comunicados a')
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

    public function ajax_list_op()
    {
        $idCategoria = $this->input->post('id_categoria');
        $idSubcategoria = $this->input->post('id_subcategoria');
        $titulo = $this->input->post('titulo');
        $palavraChave = $this->input->post('palavra_chave');

        $qb = $this->db
            ->select('a.nome AS categoria, b.nome AS subcategoria')
            ->select('c.numero, c.data, c.titulo, c.conteudo')
            ->select('a.id AS id_categoria, b.id AS id_subcategoria, c.id, c.arquivo')
            ->join('icom_sp_comunicados_subcategorias b', 'b.id_categoria = a.id', 'left')
            ->join('icom_sp_comunicados c', 'c.id_subcategoria = b.id', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if (!empty($idCategoria)) {
            $qb->where('a.id', $idCategoria);
        }
        if (!empty($idSubcategoria)) {
            $qb->where('b.id', $idSubcategoria);
        }
        if (!empty($titulo)) {
            $qb->where('c.titulo', $titulo);
        }
        if (!empty($palavraChave)) {
            $qb->like('c.palavras_chave', $palavraChave, 'both');
        }
        $sql = $qb->get_compiled_select('icom_sp_comunicados_categorias a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            if ($row->arquivo) {
                $acao = '<button class="btn btn-sm btn-info" onclick="visualizarComunicadoVideo(\'' . $row->id . '\')"><i class="fa fa-play"></i> Ver vídeo</button>';
            } else {
                $acao = '<button class="btn btn-sm btn-info" disabled><i class="fa fa-play"></i> Ver vídeo</button>';
            }

            $data[] = [
                dateFormat($row->data),
                $row->titulo,
                $row->conteudo,
                $acao,
            ];
        }

        $output->data = $data;

        $rows = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->get('icom_sp_comunicados_categorias')
            ->result_array();

        $categorias = ['' => 'Todas'] + array_column($rows, 'nome', 'id');
        $output->categorias = form_dropdown('', $categorias, $idCategoria);

        $rows = $this->db
            ->where('id_categoria', $idCategoria)
            ->order_by('nome', 'asc')
            ->get('icom_sp_comunicados_subcategorias')
            ->result_array();

        $subcategorias = ['' => 'Todas'] + array_column($rows, 'nome', 'id');
        $output->subcategorias = form_dropdown('', $subcategorias, $idSubcategoria);

        $rows = $this->db
            ->where('id_subcategoria', $idSubcategoria)
            ->order_by('titulo', 'asc')
            ->get('icom_sp_comunicados')
            ->result_array();

        $titulos = ['' => 'Todos'] + array_column($rows, 'titulo', 'titulo');
        $output->titulos = form_dropdown('', $titulos, $titulo);

        $rows = $this->db
            ->select('a.palavras_chave')
            ->join('icom_sp_comunicados_subcategorias b', 'b.id = a.id_subcategoria')
            ->join('icom_sp_comunicados_categorias c', 'c.id = b.id_categoria')
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->where('a.palavras_chave IS NOT NULL')
            ->order_by('a.palavras_chave', 'asc')
            ->get('icom_sp_comunicados a')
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

    public function ajax_edit_categoria()
    {
        $this->load->model('icom_sp_comunicado_categoria_model', 'IcomSpComunicadoCategoriaModel');

        $data = $this->IcomSpComunicadoCategoriaModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpComunicadoCategoriaModel->errors()]));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_subcategoria()
    {
        $this->load->model('icom_sp_comunicado_subcategoria_model', 'IcomSpComunicadoSubcategoriaModel');

        $data = $this->IcomSpComunicadoSubcategoriaModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpComunicadoSubcategoriaModel->errors()]));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $this->load->model('icom_sp_comunicado_model', 'IcomSpComunicadoModel');

        $data = $this->IcomSpComunicadoModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpComunicadoModel->errors()]));
        }

        if ($data->data) {
            $data->data = date('d/m/Y', strtotime($data->data));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save_categoria()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomSpComunicadoCategoria', $this->input->post());

        $this->load->model('icom_sp_comunicado_categoria_model', 'IcomSpComunicadoCategoriaModel');

        $this->IcomSpComunicadoCategoriaModel->setValidationLabel('nome', 'Nome');
        $this->IcomSpComunicadoCategoriaModel->save($data) or exit(json_encode(['erro' => $this->IcomSpComunicadoCategoriaModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_save_subcategoria()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomSpComunicadoSubcategoria', $this->input->post());

        $this->load->model('icom_sp_comunicado_subcategoria_model', 'IcomSpComunicadoSubcategoriaModel');

        $this->IcomSpComunicadoSubcategoriaModel->setValidationLabel('nome', 'Nome');
        $this->IcomSpComunicadoSubcategoriaModel->save($data) or exit(json_encode(['erro' => $this->IcomSpComunicadoSubcategoriaModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomSpComunicado', $this->input->post());

        $this->load->model('icom_sp_comunicado_model', 'IcomSpComunicadoModel');

        $this->IcomSpComunicadoModel->setValidationLabel('numero', 'Número');
        $this->IcomSpComunicadoModel->setValidationLabel('data', 'Data');
        $this->IcomSpComunicadoModel->setValidationLabel('titulo', 'Título');
        $this->IcomSpComunicadoModel->setValidationLabel('conteudo', 'Conteúdo');
        $this->IcomSpComunicadoModel->setValidationLabel('arquivo', 'Arquivo');
        $this->IcomSpComunicadoModel->setValidationLabel('palavras_chave', 'Palavras-Chave');

        $this->IcomSpComunicadoModel->save($data) or exit(json_encode(['erro' => $this->IcomSpComunicadoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_categoria()
    {
        $this->load->model('icom_sp_comunicado_categoria_model', 'IcomSpComunicadoCategoriaModel');

        $this->IcomSpComunicadoCategoriaModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomSpComunicadoCategoriaModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_subcategoria()
    {
        $this->load->model('icom_sp_comunicado_subcategoria_model', 'IcomSpComunicadoSubcategoriaModel');

        $this->IcomSpComunicadoSubcategoriaModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomSpComunicadoSubcategoriaModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('icom_sp_comunicado_model', 'IcomSpComunicadoModel');

        $this->IcomSpComunicadoModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomSpComunicadoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function habilitar()
    {
        $this->load->model('icom_sp_comunicado_model', 'IcomSpComunicadoModel');

        $this->IcomSpComunicadoModel->update($this->input->post('id'), ['ativo' => 1]) or exit(json_encode(['erro' => $this->IcomSpComunicadoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function desabilitar()
    {
        $this->load->model('icom_sp_comunicado_model', 'IcomSpComunicadoModel');

        $this->IcomSpComunicadoModel->update($this->input->post('id'), ['ativo' => null]) or exit(json_encode(['erro' => $this->IcomSpComunicadoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function visualizar()
    {
        $this->load->model('icom_sp_comunicado_model', 'IcomSpComunicadoModel');

        $data = $this->IcomSpComunicadoModel
            ->select('titulo, arquivo')
            ->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpComunicadoModel->errors()]));
        }

        echo json_encode($data);
    }
}
