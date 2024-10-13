<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recursos_apoio_sp_telefones_uteis extends MY_Controller
{
    public function ajax_list()
    {
        $idEstado = $this->input->post('id_estado');
        $idCidade = $this->input->post('id_cidade');
        $idCategoria = $this->input->post('id_categoria');
        $idCliente = $this->input->post('id_cliente');
        $idServico = $this->input->post('id_servico');

        $qb = $this->db
            ->select('a.nome AS nome_categoria, a.id AS id_categoria')
            ->select('c.nome AS nome_cliente, c.id AS id_cliente')
            ->select('b.nome AS nome_servico, b.telefone_1, b.telefone_2, b.id AS id_servico')
            ->select('a.id_estado, d2.uf AS nome_estado')
            ->select('a.id_cidade, e2.municipio AS nome_cidade')
            ->join('estados d2', 'd2.cod_uf = a.id_estado', 'left')
            ->join('municipios e2', 'e2.cod_mun = a.id_cidade', 'left')
            ->join('icom_sp_telefones_uteis_clientes c', 'c.id_categoria = a.id', 'left')
            ->join('icom_sp_telefones_uteis_servicos b', 'b.id_cliente = c.id', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if (!empty($idEstado)) {
            $qb->where('c.id_estado', $idEstado);
        }
        if (!empty($idCidade)) {
            $qb->where('c.id_cidade', $idCidade);
        }
        if (!empty($idCategoria)) {
            $qb->where('a.id', $idCategoria);
        }
        if (!empty($idCliente)) {
            $qb->where('c.id', $idCliente);
        }
        if (!empty($idServico)) {
            $qb->where('b.id', $idServico);
        }
        $sql = $qb->get_compiled_select('icom_sp_telefones_uteis_categorias a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            if ($row->id_cliente) {
                $acoesCliente = '<button type="button" class="btn btn-info btn-xs" onclick="editTelefoneUtilCliente(\'' . $row->id_cliente . '\')" title="Editar cliente"><i class="glyphicon glyphicon-pencil"></i></button>
				                 <button type="button" class="btn btn-danger btn-xs" onclick="deleteTelefoneUtilCliente(\'' . $row->id_cliente . '\')" title="Excluir cliente"><i class="glyphicon glyphicon-trash"></i></button>
				                 <button type="button" class="btn btn-info btn-xs" onclick="addTelefoneUtilServico(\'' . $row->id_cliente . '\')" title="Adicionar serviço"><i class="glyphicon glyphicon-plus"></i> Serviço</button>';
            } else {
                $acoesCliente = '<button type="button" class="btn btn-info btn-xs" disabled title="Editar cliente"><i class="glyphicon glyphicon-pencil"></i></button>
				                 <button type="button" class="btn btn-danger btn-xs" disabled title="Excluir cliente"><i class="glyphicon glyphicon-trash"></i></button>
				                 <button type="button" class="btn btn-info btn-xs" disabled title="Adicionar serviço"><i class="glyphicon glyphicon-plus"></i> Serviço</button>';
            }

            if ($row->id_servico) {
                $acoesServico = '<button type="button" class="btn btn-info btn-xs" onclick="editTelefoneUtilServico(\'' . $row->id_servico . '\')" title="Editar servico"><i class="glyphicon glyphicon-pencil"></i></button>
				 			     <button type="button" class="btn btn-danger btn-xs" onclick="deleteTelefoneUtilServico(\'' . $row->id_servico . '\')" title="Excluir servico"><i class="glyphicon glyphicon-trash"></i></button>';
            } else {
                $acoesServico = '<button type="button" class="btn btn-info btn-xs" disabled title="Editar servico"><i class="glyphicon glyphicon-pencil"></i></button>
				 			     <button type="button" class="btn btn-danger btn-xs" disabled title="Excluir servico"><i class="glyphicon glyphicon-trash"></i></button>';
            }

            $data[] = [
                $row->nome_categoria,
                '<button type="button" class="btn btn-info btn-xs" onclick="editTelefoneUtilCategoria(\'' . $row->id_categoria . '\')" title="Editar categoria"><i class="glyphicon glyphicon-pencil"></i></button>
				 <button type="button" class="btn btn-danger btn-xs" onclick="deleteTelefoneUtilCategoria(\'' . $row->id_categoria . '\')" title="Excluir categoria"><i class="glyphicon glyphicon-trash"></i></button>
				 <button type="button" class="btn btn-info btn-xs" onclick="addTelefoneUtilCliente(\'' . $row->id_categoria . '\')" title="Adicionar cliente"><i class="glyphicon glyphicon-plus"></i> Empresa</button>',
                $row->nome_cliente,
                $acoesCliente,
                $row->nome_servico,
                $row->telefone_1,
                $row->telefone_2,
                $acoesServico,
            ];
        }

        $output->data = $data;

        $rowEstados = $this->db
            ->select('c.cod_uf, c.estado')
            ->join('icom_sp_telefones_uteis_categorias b', 'b.id = a.id_categoria')
            ->join('estados c', 'c.cod_uf = a.id_estado')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->group_by('c.cod_uf')
            ->get('icom_sp_telefones_uteis_clientes a')
            ->result_array();

        $estados = array_column($rowEstados, 'estado', 'cod_uf');
        $output->estados = form_dropdown('', ['' => 'Todos'] + $estados, $idEstado);

        $qb = $this->db
            ->select('c.cod_mun, c.municipio')
            ->join('icom_sp_telefones_uteis_categorias b', 'b.id = a.id_categoria')
            ->join('municipios c', 'c.cod_mun = a.id_cidade')
            ->where('b.id_empresa', $this->session->userdata('empresa'));
        if ($idEstado) {
            $qb->where('a.id_estado', $idEstado);
        }
        $rowCidades = $qb
            ->group_by('c.cod_mun')
            ->get('icom_sp_telefones_uteis_clientes a')
            ->result_array();

        $cidades = array_column($rowCidades, 'municipio', 'cod_mun');
        $output->cidades = form_dropdown('', ['' => 'Todas'] + $cidades, $idCidade);

        $rowCategorias = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get('icom_sp_telefones_uteis_categorias')
            ->result_array();

        $categorias = array_column($rowCategorias, 'nome', 'id');
        $output->categorias = form_dropdown('', ['' => 'Todas'] + $categorias, $idCategoria);

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('icom_sp_telefones_uteis_categorias b', 'b.id = a.id_categoria')
            ->where('b.id_empresa', $this->session->userdata('empresa'));
        if ($idEstado) {
            $qb->where('b.id_estado', $idEstado);
        }
        if ($idCidade) {
            $qb->where('b.id_cidade', $idCidade);
        }
        if ($idCategoria) {
            $qb->where('b.id', $idCategoria);
        }
        $rowClientes = $qb
            ->get('icom_sp_telefones_uteis_clientes a')
            ->result_array();

        $clientes = array_column($rowClientes, 'nome', 'id');
        $output->clientes = form_dropdown('', ['' => 'Todas'] + $clientes, $idCliente);

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('icom_sp_telefones_uteis_clientes b', 'b.id = a.id_cliente')
            ->join('icom_sp_telefones_uteis_categorias c', 'c.id = b.id_categoria')
            ->where('c.id_empresa', $this->session->userdata('empresa'));
        if ($idEstado) {
            $qb->where('c.id_estado', $idEstado);
        }
        if ($idCidade) {
            $qb->where('c.id_cidade', $idCidade);
        }
        if ($idCategoria) {
            $qb->where('c.id', $idCategoria);
        }
        if ($idCliente) {
            $qb->where('b.id', $idCliente);
        }
        $rowServicos = $qb
            ->get('icom_sp_telefones_uteis_servicos a')
            ->result_array();

        $servicos = array_column($rowServicos, 'nome', 'id');
        $output->servicos = form_dropdown('', ['' => 'Todos'] + $servicos, $idServico);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_new_cliente()
    {
        $rowCategorias = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('id', $this->input->post('id_categoria'))
            ->order_by('nome', 'asc')
            ->get('icom_sp_telefones_uteis_categorias')
            ->result_array();

        $categorias = ['' => 'selecione...'] + array_column($rowCategorias, 'nome', 'id');
        $data['categorias'] = form_dropdown('', $categorias, $this->input->post('id_categoria'));

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_new_servico()
    {
        $cliente = $this->db
            ->select('nome')
            ->where('id', $this->input->post('id_cliente'))
            ->get('icom_sp_telefones_uteis_clientes')
            ->row();

        $data['nome_cliente'] = $cliente->nome;

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_new()
    {
        $rowServicos = $this->db
            ->select('c.id, c.nome')
            ->join('icom_sp_telefones_uteis_categorias b', 'b.id = a.id_categoria')
            ->join('icom_sp_telefones_uteis_servicos c', 'c.id_categoria = b.id')
            ->where('a.id', $this->input->post('id_cliente'))
            ->order_by('c.nome', 'asc')
            ->get('icom_sp_telefones_uteis_clientes a')
            ->result_array();

        $servicos = ['' => 'selecione...'] + array_column($rowServicos, 'nome', 'id');
        $data['servicos'] = form_dropdown('', $servicos, '');

        $cliente = $this->db
            ->select('nome')
            ->where('id', $this->input->post('id_cliente'))
            ->get('icom_sp_telefones_uteis_clientes')
            ->row();

        $data['nome_cliente'] = $cliente->nome;

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_categoria()
    {
        $this->load->model('icom_sp_telefone_util_categoria_model', 'IcomSpTelefoneUtilCategoriaModel');

        $data = $this->IcomSpTelefoneUtilCategoriaModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpTelefoneUtilCategoriaModel->errors()]));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_cliente()
    {
        $this->load->model('icom_sp_telefone_util_cliente_model', 'IcomSpTelefoneUtilClienteModel');

        $data = $this->IcomSpTelefoneUtilClienteModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpTelefoneUtilClienteModel->errors()]));
        }

        $rowCategorias = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('id', $data->id_categoria)
            ->order_by('nome', 'asc')
            ->get('icom_sp_telefones_uteis_categorias')
            ->result_array();

        $categorias = ['' => 'selecione...'] + array_column($rowCategorias, 'nome', 'id');
        $data->categorias = form_dropdown('', $categorias, $data->id_categoria);

        $rowCidades = $this->db
            ->select('cod_mun, municipio')
            ->where('cod_uf', $data->id_estado)
            ->order_by('municipio', 'asc')
            ->get('municipios')
            ->result_array();

        $cidades = ['' => 'Todas'] + array_column($rowCidades, 'municipio', 'cod_mun');
        $data->cidades = form_dropdown('', $cidades, $data->id_cidade);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function selecionar_cidades_opcionais()
    {
        $rowCidades = $this->db
            ->select('cod_mun, municipio')
            ->where('cod_uf', $this->input->post('id_estado'))
            ->get('municipios')
            ->result_array();

        $cidades = ['' => 'Todas'] + array_column($rowCidades, 'municipio', 'cod_mun');
        $data['cidades'] = form_dropdown('', $cidades, '');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_servico()
    {
        $this->load->model('icom_sp_telefone_util_servico_model', 'IcomSpTelefoneUtilServicoModel');

        $data = $this->IcomSpTelefoneUtilServicoModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpTelefoneUtilServicoModel->errors()]));
        }

        $cliente = $this->db
            ->select('nome')
            ->where('id', $data->id_cliente)
            ->get('icom_sp_telefones_uteis_clientes')
            ->row();

        $data->nome_cliente = $cliente->nome;

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $this->load->model('icom_sp_telefone_util_model', 'IcomSpTelefoneUtilModel');

        $data = $this->IcomSpTelefoneUtilModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpTelefoneUtilModel->errors()]));
        }

        $rowServicos = $this->db
            ->select('c.id, c.nome')
            ->join('icom_sp_telefones_uteis_categorias b', 'b.id = a.id_categoria')
            ->join('icom_sp_telefones_uteis_servicos c', 'c.id_categoria = b.id')
            ->where('a.id', $data->id_cliente)
            ->order_by('c.nome', 'asc')
            ->get('icom_sp_telefones_uteis_clientes a')
            ->result_array();

        $servicos = ['' => 'selecione...'] + array_column($rowServicos, 'nome', 'id');
        $data->servicos = form_dropdown('', $servicos, $data->id_servico);

        $cliente = $this->db
            ->select('nome')
            ->where('id', $data->id_cliente)
            ->get('icom_sp_telefones_uteis_clientes')
            ->row();

        $data->nome_cliente = $cliente->nome;
        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save_categoria()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomSpTelefoneUtilCategoria', $this->input->post());

        $this->load->model('icom_sp_telefone_util_categoria_model', 'IcomSpTelefoneUtilCategoriaModel');

        $this->IcomSpTelefoneUtilCategoriaModel->setValidationLabel('nome', 'Nome');

        $this->IcomSpTelefoneUtilCategoriaModel->save($data) or exit(json_encode(['erro' => $this->IcomSpTelefoneUtilCategoriaModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_save_cliente()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomSpTelefoneUtilCliente', $this->input->post());

        $this->load->model('icom_sp_telefone_util_cliente_model', 'IcomSpTelefoneUtilClienteModel');

        $this->IcomSpTelefoneUtilClienteModel->setValidationLabel('nome', 'Nome');
        $this->IcomSpTelefoneUtilClienteModel->setValidationLabel('id_estado', 'Estado');
        $this->IcomSpTelefoneUtilClienteModel->setValidationLabel('id_cidade', 'Cidade');
        $this->IcomSpTelefoneUtilClienteModel->setValidationLabel('observacoes', 'Observações');

        $this->IcomSpTelefoneUtilClienteModel->save($data) or exit(json_encode(['erro' => $this->IcomSpTelefoneUtilClienteModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_save_servico()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomSpTelefoneUtilServico', $this->input->post());

        $this->load->model('icom_sp_telefone_util_servico_model', 'IcomSpTelefoneUtilServicoModel');

        $registroExistente = $this->IcomSpTelefoneUtilServicoModel
            ->where('id !=', $data->id)
            ->where('id_cliente', $data->id_cliente)
            ->where('nome', $data->nome)
            ->find();

        if ($registroExistente) {
            exit(json_encode(['erro' => 'O registro já existe.']));
        }

        $this->IcomSpTelefoneUtilServicoModel->setValidationLabel('nome', 'Nome');
        $this->IcomSpTelefoneUtilServicoModel->setValidationLabel('telefone_1', 'Telefone 1');
        $this->IcomSpTelefoneUtilServicoModel->setValidationLabel('telefone_2', 'Telefone 2');
        $this->IcomSpTelefoneUtilServicoModel->setValidationLabel('url', 'Site');
        $this->IcomSpTelefoneUtilServicoModel->setValidationLabel('observacoes', 'Observações');
        $this->IcomSpTelefoneUtilServicoModel->setValidationLabel('campo_extra', 'Campo extra');

        $this->IcomSpTelefoneUtilServicoModel->save($data) or exit(json_encode(['erro' => $this->IcomSpTelefoneUtilServicoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomSpTelefoneUtil', $this->input->post());

        $this->load->model('icom_sp_telefone_util_model', 'IcomSpTelefoneUtilModel');

        $this->IcomSpTelefoneUtilModel->setValidationLabel('descricao', 'Descrição');
        $this->IcomSpTelefoneUtilModel->setValidationLabel('observacoes', 'Observações');

        $this->IcomSpTelefoneUtilModel->save($data) or exit(json_encode(['erro' => $this->IcomSpTelefoneUtilModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_categoria()
    {
        $this->load->model('icom_sp_telefone_util_categoria_model', 'IcomSpTelefoneUtilCategoriaModel');

        $this->IcomSpTelefoneUtilCategoriaModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomSpTelefoneUtilCategoriaModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_cliente()
    {
        $this->load->model('icom_sp_telefone_util_cliente_model', 'IcomSpTelefoneUtilClienteModel');

        $this->IcomSpTelefoneUtilClienteModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomSpTelefoneUtilClienteModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_servico()
    {
        $this->load->model('icom_sp_telefone_util_servico_model', 'IcomSpTelefoneUtilServicoModel');

        $this->IcomSpTelefoneUtilServicoModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomSpTelefoneUtilServicoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('icom_sp_telefone_util_model', 'IcomSpTelefoneUtilModel');

        $this->IcomSpTelefoneUtilModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomSpTelefoneUtilModel->errors()]));

        echo json_encode(['status' => true]);
    }
}
