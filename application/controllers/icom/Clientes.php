<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Clientes extends MY_Controller
{
    public function index()
    {
        $empresa = $this->session->userdata('empresa');

        $this->db
            ->select('id, nome')
            ->where('id_empresa', $empresa);
        if ($this->session->userdata('tipo') == 'funcionario') {
            $this->db->where('codigo', $this->session->userdata('id'));
        }
        $arrProdutos = $this->db->order_by('nome', 'asc')
            ->get('icom_produtos')
            ->result_array();

        $produtos = array_column($arrProdutos, 'nome', 'id');

        $this->load->model('icom_cliente_model', 'IcomClienteModel');

        $estados = $this->db->order_by('uf')->get('estados')->result_array();

        $data = [
            'empresa' => $empresa,
            'produtos' => $produtos,
            'tipos' => ['' => 'selecione...'] + $this->IcomClienteModel::TIPOS,
            'estados' => ['' => '...'] + array_column($estados, 'uf', 'cod_uf'),
        ];

        $this->load->view('icom/clientes', $data);
    }

    //--------------------------------------------------------------------

    public function listar()
    {
        $this->load->model('icom_cliente_model', 'IcomClienteModel');
        parse_str($this->input->post('busca'), $busca);

        $query = $this->db
            ->select('a.*, b.nome AS profissional', false)
            ->select(["GROUP_CONCAT(DISTINCT d.nome ORDER BY d.nome ASC SEPARATOR ', ') AS produtos"], false)
            ->join('usuarios b', 'b.id = a.id_profissional', 'left')
            ->join('icom_clientes_produtos c', 'c.id_cliente = a.id', 'left')
            ->join('icom_produtos d', 'd.id = c.id_produto', 'left');
        if ($this->session->userdata('tipo') == 'empresa') {
            $query = $query->where('a.id_empresa', $this->session->userdata('empresa'));
        } else {
            $query = $query->where('a.id_profissional', $this->session->userdata('id'));
        }
        if (!empty($busca['id_profissional'])) {
            $query = $query->where('a.id_profissional', $busca['id_profissional']);
        }
        if (array_key_exists('status', $busca) and strlen($busca['status']) > 0) {
            $query = $query->where('a.tipo', $busca['status']);
        }
        $query = $query
            ->group_by('a.id')
            ->get($this->IcomClienteModel->getTable() . ' a');

        $config = [
            'select' => ['nome', 'profissional', 'produtos', 'tipo', 'telefone_contato_principal', 'email_contato_principal', 'id'],
            'search' => ['nome', 'profissional', 'produtos', 'tipo', 'telefone_contato_principal', 'email_contato_principal'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $data = [];

        $tipos = $this->IcomClienteModel::TIPOS;

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->profissional,
                $row->produtos,
                $tipos[$row->tipo] ?? null,
                $row->telefone_contato_principal,
                $row->email_contato_principal,
                '<button class="btn btn-sm btn-info" onclick="editCliente(\'' . $row->id . '\')" title="Editar cliente"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteCliente(\'' . $row->id . '\')" title="Excluir cliente"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        $query = $this->db
            ->select('a.id_profissional, b.nome AS nome_profissional, a.tipo', false)
            ->join('usuarios b', 'b.id = a.id_profissional', 'left');
        if ($this->session->userdata('tipo') == 'empresa') {
            $query = $query->where('a.id_empresa', $this->session->userdata('empresa'));
        } else {
            $query = $query->where('a.id_profissional', $this->session->userdata('id'));
        }
        $rows = $query
            ->group_by('a.id')
            ->get($this->IcomClienteModel->getTable() . ' a')
            ->result();

        $profissionais = $status = [];
        foreach ($rows as $row) {
            if (!is_null($row->id_profissional)) {
                $profissionais[$row->id_profissional] = $row->nome_profissional;
            }
            if (!is_null($row->tipo)) {
                $status[$row->tipo] = $tipos[$row->tipo];
            }
        }
        asort($profissionais);
        asort($status);
        $status = ['' => 'Todos'] + $status;
        if (empty($profissionais) or $this->session->userdata('tipo') != 'funcionario') {
            $profissionais = ['' => 'Todos'] + $profissionais;
        }
        $output->profissionais = form_dropdown('', $profissionais, $busca['id_profissional'] ?? '');
        $output->status = form_dropdown('', $status, $busca['status'] ?? '');

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function novo()
    {
        $qb = $this->db->select('id, nome');
        if ($this->session->userdata('tipo') == 'empresa') {
            $qb->where('id_empresa', $this->session->userdata('empresa'))
                ->where('tipo', 'funcionario')
                ->where('nivel_acesso !=', NIVEL_ACESSO_PACIENTE)
                ->where_in('status', [USUARIO_ATIVO, USUARIO_EM_EXPERIENCIA]);
        } else {
            $qb->where('id', $this->session->userdata('id'));
        }
        $profissionais = $qb->get('usuarios')->result_array();
        $profissionais = array_column($profissionais, 'nome', 'id');
        $opcaoVazia = $this->session->userdata('tipo') == 'empresa' ? ['' => 'selecione...'] : [];
        $data = [
            'profissionais' => form_dropdown('', $opcaoVazia + $profissionais, '')
        ];
        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function editar()
    {
        $this->load->model('icom_cliente_model', 'IcomClienteModel');

        $data = $this->IcomClienteModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomClienteModel->errors()]));
        }

        $data = $this->IcomClienteModel->formatData($data);

        $this->load->model('icom_cliente_produto_model', 'IcomClienteProdutoModel');

        $clientesProdutos = $this->IcomClienteProdutoModel
            ->setTable('icom_clientes_produtos a')
            ->select('a.id AS id_cliente_produto')
            ->select('a.id_produto')
            ->select('b.nome AS nome_produto')
            ->select('a.valor_faturamento')
            ->select('a.valor_pagamento')
            ->join('icom_produtos b', 'b.id = a.id_produto')
            ->where('a.id_cliente', $data->id)
            ->findAll();

        $clientesProdutos = $this->IcomClienteProdutoModel->formatData($clientesProdutos);

        $qb = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'));
        if ($data->id_profissional) {
            $qb->where('codigo', $data->id_profissional);
        }
        $produtos = $qb
            ->order_by('nome', 'asc')
            ->get('icom_produtos')
            ->result_array();
        $produtos = array_column($produtos, 'nome', 'id');

        $qb = $this->db->select('id, nome');
        if ($this->session->userdata('tipo') == 'empresa') {
            $qb->where('id_empresa', $this->session->userdata('empresa'))
                ->where('tipo', 'funcionario')
                ->where('nivel_acesso !=', NIVEL_ACESSO_PACIENTE)
                ->where_in('status', [USUARIO_ATIVO, USUARIO_EM_EXPERIENCIA]);
        } else {
            $qb->where('id', $this->session->userdata('id'));
        }
        $profissionais = $qb->get('usuarios')->result_array();
        $profissionais = array_column($profissionais, 'nome', 'id');
        $opcaoVazia = $this->session->userdata('tipo') == 'empresa' ? ['' => 'selecione...'] : [];
        $profissionais = form_dropdown('', $opcaoVazia + $profissionais, $data->id_profissional);

        echo json_encode([
            'profissionais' => $profissionais,
            'clientes' => $data,
            'produtos' => form_dropdown('', ['' => 'selecione...'] + $produtos, ''),
            'clientes_produtos' => $clientesProdutos,
        ]);
    }

    //--------------------------------------------------------------------

    public function atualizar_produtos()
    {
        $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'));
        if ($idProfissional = $this->input->post('id_profissional')) {
            $this->db->where('codigo', $idProfissional);
        }
        $arrProdutos = $this->db->order_by('nome', 'asc')
            ->get('icom_produtos')
            ->result_array();

        $produtos = array_column($arrProdutos, 'nome', 'id');
        echo json_encode([
            'produtos' => form_dropdown('', ['' => 'selecione...'] + $produtos)
        ]);
    }

    //--------------------------------------------------------------------

    public function atualizar_valores_produto()
    {
        $data = $this->db
            ->select('valor_faturamento, valor_pagamento')
            ->where('id', $this->input->post('id_cliente_produto'))
            ->where('id_cliente', $this->input->post('id_cliente'))
            ->where('id_produto', $this->input->post('id_produto'))
            ->get('icom_clientes_produtos')
            ->row_array();
        if (empty($data)) {
            $data = $this->db
                ->select('custo AS valor_faturamento, preco AS valor_pagamento', false)
                ->where('id', $this->input->post('id_produto'))
                ->get('icom_produtos')
                ->row_array();
        }
        echo json_encode([
            'valor_faturamento' => str_replace('.', ',', $data['valor_faturamento'] ?? null),
            'valor_pagamento' => str_replace('.', ',', $data['valor_pagamento'] ?? null),
        ]);
    }

    //--------------------------------------------------------------------

    public function atualizar_cidades()
    {
        $idEstado = $this->input->post('id_estado');
        $cidades = $this->db
            ->select('a.cod_mun, a.municipio')
            ->join('estados b', 'b.cod_uf = a.cod_uf')
            ->join('estados c', 'c.cod_uf = b.cod_uf AND b.cod_capital = a.cod_mun', 'left')
            ->where('a.cod_uf', $idEstado)
            ->where('c.cod_uf', null)
            ->order_by('a.municipio', 'asc')
            ->get('municipios a')
            ->result_array();
        $cidades = array_column($cidades, 'municipio', 'cod_mun');
        $data = ['cidades' => form_dropdown('', ['' => 'selecione...'] + $cidades, $idEstado)];
        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function salvar()
    {
        $rows = $this->input->post();

        $rowsProdutos = [
            'id' => $rows['id_cliente_produto'],
            'id_cliente' => $rows['id'],
            'id_profissional' => $rows['id_profissional'],
            'id_produto' => $rows['id_produto'],
            'valor_faturamento' => $rows['valor_faturamento'],
            'valor_pagamento' => $rows['valor_pagamento'],
        ];

        unset($rows['id_cliente_produto']);
        unset($rows['id_produto']);
        unset($rows['valor_faturamento']);
        unset($rows['valor_pagamento']);

        $this->load->library('entities');
        $data = $this->entities->create('IcomCliente', $rows);

        $this->load->model('icom_cliente_model', 'IcomClienteModel');

        $this->IcomClienteModel->setValidationLabel('nome', 'Razão Social');
        $this->IcomClienteModel->setValidationLabel('id_profissional', 'Profissional');
        $this->IcomClienteModel->setValidationLabel('nome_fantasia', 'Nome Fantasia');
        $this->IcomClienteModel->setValidationLabel('observacoes', 'Observações');
        $this->IcomClienteModel->setValidationLabel('data_vencimento_contrato', 'Data de Vencimento do Contrato');
        $this->IcomClienteModel->setValidationLabel('contato_principal', 'Contato Principal');
        $this->IcomClienteModel->setValidationLabel('endereco', 'Endereço');
        $this->IcomClienteModel->setValidationLabel('tipo', 'Tipo cliente');
        $this->IcomClienteModel->setValidationLabel('condicoes_pagamento', 'Condições Pagamento');
        $this->IcomClienteModel->setValidationLabel('centro_custo', 'Centro Custo');
        $this->IcomClienteModel->setValidationLabel('valor_contratual_mensal', 'Valor contratual mensal');
        $this->IcomClienteModel->setValidationLabel('valor_minutos_excedidos', 'Valor contratual mensal');
        $this->IcomClienteModel->setValidationLabel('qtde_horas_contratadas', 'Quantidade horas contratadas');
        $this->IcomClienteModel->setValidationLabel('telefone_contato_principal', 'Telefone do Contato Principal');
        $this->IcomClienteModel->setValidationLabel('email_contato_principal', 'E-mail do Contato Principal');
        $this->IcomClienteModel->setValidationLabel('cargo_contato_principal', 'Cargo do Contato Principal');
        $this->IcomClienteModel->setValidationLabel('contato_secundario', 'Contato Secundario');
        $this->IcomClienteModel->setValidationLabel('telefone_contato_secundario', 'Telefone do Contato Secundario');
        $this->IcomClienteModel->setValidationLabel('email_contato_secundario', 'E-mail do Contato Secundario');
        $this->IcomClienteModel->setValidationLabel('cargo_contato_secundario', 'Cargo do Contato Secundario');

        $this->db->trans_start();

        $this->IcomClienteModel->save($data) or exit(json_encode(['erro' => $this->IcomClienteModel->errors()]));

        $rowsProdutos['id_cliente'] = $data->id ?: $this->IcomClienteModel->getInsertId();

        $usuario = $this->db
            ->where('email', $rows['email_contato_principal'])
            ->where('nivel_acesso', NIVEL_ACESSO_PACIENTE)
            ->get('usuarios')
            ->row();
        $usuarioStatus = [USUARIO_INATIVO, USUARIO_ATIVO, USUARIO_ATIVAR];
        if ($this->load->is_loaded('Auth') == false) {
            $this->load->library('Auth');
        }
        $senhaEncriptada = preg_replace('/\D/', '', $rows['telefone_contato_principal']);
        $senhaEncriptada = $this->auth->encryptPassword(substr($senhaEncriptada, -4));
        $dataUsuario = [
            'id_empresa' => $usuario->id_empresa ?? $this->session->userdata('empresa'),
            'nome' => $usuario->nome ?? $rows['nome'],
            'tipo' => $usuario->tipo ?? 'funcionario',
            'email' => $usuario->telefone ?? $rows['email_contato_principal'],
            'senha' => $usuario->senha ?? $senhaEncriptada,
            'token' => $usuario->token ?? uniqid(),
            'telefone' => $usuario->email ?? $rows['telefone_contato_principal'],
            'cpf' => $usuario->cpf ?? $rows['cpf'],
            'endereco' => $usuario->endereco ?? $rows['endereco'],
            'nome_banco' => $usuario->nome_banco ?? $rows['banco'],
            'agencia_bancaria' => $usuario->agencia_bancaria ?? $rows['agencia'],
            'conta_bancaria' => $usuario->conta_bancaria ?? $rows['conta'],
            'status' => $usuario->status ?? $usuarioStatus[$rows['tipo']] ?? USUARIO_INATIVO,
            'nivel_acesso' => $usuario->nivel_acesso ?? NIVEL_ACESSO_PACIENTE,
            'recolher_menu' => '1'
        ];
        if (is_null($usuario)) {
            $dataUsuario['data_cadastro'] = date('Y-m-d H:i:s');
            $this->db->insert('usuarios', $dataUsuario);
        } else {
            $dataUsuario['data_editado'] = date('Y-m-d H:i:s');
            $this->db->update('usuarios', $dataUsuario, $usuario->id);
        }

        $data2 = [];
        foreach (array_filter($rowsProdutos['id_produto']) as $k => $produto) {
            $entity = [
                'id' => $rowsProdutos['id'][$k],
                'id_cliente' => $rowsProdutos['id_cliente'],
                'id_produto' => $produto,
                'valor_faturamento' => $rowsProdutos['valor_faturamento'][$k] ?: 0,
                'valor_pagamento' => $rowsProdutos['valor_pagamento'][$k] ?: 0,
            ];

            $data2[] = $this->entities->create('IcomClienteProduto', $entity);
        }

        $this->load->model('icom_cliente_produto_model', 'IcomClienteProdutoModel');

        $this->IcomClienteProdutoModel->setValidationLabel('id_produto', 'Tipo de Produto');
        $this->IcomClienteProdutoModel->setValidationLabel('valor_faturamento', 'Valor pagamento (intérprete)');
        $this->IcomClienteProdutoModel->setValidationLabel('valor_pagamennto', 'Valor faturamento (empresa)');

        $produtosExistentes = $this->IcomClienteProdutoModel
            ->where('id_cliente', $data->id)
            ->findAll();

        $idsProdutos = array_column($data2, 'id');
        foreach ($produtosExistentes as $produtoExistente) {
            if (in_array($produtoExistente->id, $idsProdutos) == false) {
                $this->IcomClienteProdutoModel->delete($produtoExistente->id) or exit(json_encode(['erro' => $this->IcomClienteProdutoModel->errors()]));
            }
        }

        foreach ($data2 as $row) {
            $this->IcomClienteProdutoModel->save($row) or exit(json_encode(['erro' => $this->IcomClienteProdutoModel->errors()]));
        }

        $this->db->trans_complete();

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function salvar2()
    {
        $rows = $this->input->post();

        $rowsProdutos = [
            'id' => $rows['id_cliente_produto'],
            'id_cliente' => $rows['id'],
            'id_profissional' => $rows['id_profissional'],
            'id_produto' => $rows['id_produto'],
            'valor_faturamento' => $rows['valor_faturamento'],
            'valor_pagamento' => $rows['valor_pagamento'],
        ];

        unset($rows['id_cliente_produto']);
        unset($rows['id_produto']);
        unset($rows['valor_faturamento']);
        unset($rows['valor_pagamento']);

        $this->load->library('entities');

        $data = $this->entities->create('IcomCliente', $rows);
        $data2 = [];
        foreach (array_filter($rowsProdutos['id_produto']) as $k => $produto) {
            $entity = [
                'id' => $rowsProdutos['id'][$k],
                'id_cliente' => $rowsProdutos['id_cliente'],
                'id_produto' => $produto,
                'valor_faturamento' => $rowsProdutos['valor_faturamento'][$k],
                'valor_pagamento' => $rowsProdutos['valor_pagamento'][$k],
            ];

            $data2[] = $this->entities->create('IcomClienteProduto', $entity);
        }

        $this->load->model('icom_cliente_model', 'IcomClienteModel');

        $this->IcomClienteModel->setValidationLabel('nome', 'Nome Cliente');
        $this->IcomClienteModel->setValidationLabel('id_profissional', 'Profissional');
        $this->IcomClienteModel->setValidationLabel('observacoes', 'Observações');
        $this->IcomClienteModel->setValidationLabel('data_vencimento_contrato', 'Data de Vencimento do Contrato');
        $this->IcomClienteModel->setValidationLabel('contato_principal', 'Contato Principal');
        $this->IcomClienteModel->setValidationLabel('telefone_contato_principal', 'Telefone do Contato Principal');
        $this->IcomClienteModel->setValidationLabel('email_contato_principal', 'E-mail do Contato Principal');
        $this->IcomClienteModel->setValidationLabel('cargo_contato_principal', 'Cargo do Contato Principal');
        $this->IcomClienteModel->setValidationLabel('contato_secundario', 'Contato Secundario');
        $this->IcomClienteModel->setValidationLabel('telefone_contato_secundario', 'Telefone do Contato Secundario');
        $this->IcomClienteModel->setValidationLabel('email_contato_secundario', 'E-mail do Contato Secundario');
        $this->IcomClienteModel->setValidationLabel('cargo_contato_secundario', 'Cargo do Contato Secundario');

        $this->load->model('icom_cliente_produto_model', 'IcomClienteProdutoModel');

        $this->IcomClienteProdutoModel->setValidationLabel('id_produto', 'Tipo de Produto');
        $this->IcomClienteProdutoModel->setValidationLabel('valor_faturamento', 'Valor pagamento (intérprete)');
        $this->IcomClienteProdutoModel->setValidationLabel('valor_pagamennto', 'Valor faturamento (empresa)');

        $this->IcomClienteModel->validate($data) or exit(json_encode(['erro' => $this->IcomClienteModel->errors()]));

        foreach ($data2 as $row) {
            $this->IcomClienteProdutoModel->validate($row) or exit(json_encode(['erro' => $this->IcomClienteProdutoModel->errors()]));
        }

        $this->IcomClienteModel->skipValidation();
        $this->IcomClienteProdutoModel->skipValidation();

        $this->db->trans_start();

        $this->IcomClienteModel->save($data) or exit(json_encode(['erro' => $this->IcomClienteModel->errors()]));

        $produtosExistentes = $this->IcomClienteProdutoModel
            ->where('id_cliente', $data->id)
            ->findAll();

        $idsProdutos = array_column($data2, 'id');
        foreach ($produtosExistentes as $produtoExistente) {
            if (in_array($produtoExistente->id, $idsProdutos) == false) {
                $this->IcomClienteProdutoModel->delete($produtoExistente->id) or exit(json_encode(['erro' => $this->IcomClienteProdutoModel->errors()]));
            }
        }

        foreach ($data2 as $row) {
            $this->IcomClienteProdutoModel->save($row) or exit(json_encode(['erro' => $this->IcomClienteProdutoModel->errors()]));
        }

        $this->db->trans_complete();

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir()
    {
        $this->load->model('icom_cliente_model', 'IcomClienteModel');
        $cliente = $this->IcomClienteModel->find($this->input->post('id'));

        $this->db->trans_start();
        $this->IcomClienteModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomClienteModel->errors()]));
        $this->IcomClienteModel->where(['email_contato_principal' => $cliente->email_contato_principal])->find();
        $count = $this->db
            ->where('email_contato_principal', $cliente->email_contato_principal)
            ->get('icom_clientes')
            ->num_rows();
        if ($count == 0) {
            $this->db->delete('usuarios', ['email' => $cliente->email_contato_principal]);
        }
        $this->db->trans_complete();

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function pdf()
    {
        $this->load->library('m_pdf');

        $stylesheet = '#clientes thead tr th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= '#clientes thead tr, #medicao tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= '#clientes tbody td { font-size: 11px; padding: 5px; } ';
        $stylesheet .= '#table thead th { font-size: 12px; padding: 5px; background-color: #f5f5f5;} ';
        $stylesheet .= '#table tbody td { font-size: 12px; padding: 5px; vertical-align: top; } ';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->relatorio(true));

        $this->load->library('Calendar');

        $mesAno = $this->calendar->get_month_name(date('m')) . '/' . date('Y');

        $this->m_pdf->pdf->Output('Mapa de Clientes/Prospects_' . $mesAno . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function relatorio($isPdf = false)
    {
        $qb = $this->db
            ->select('foto, foto_descricao');
        if ($this->session->userdata('tipo') == 'funcionario') {
            $qb->where('id', $this->session->userdata('id'));
        } else {
            $qb->where('id', $this->session->userdata('empresa'));
        }
        $data = $qb
            ->get('usuarios')
            ->row_array();

        $qb = $this->db
            ->select('nome, tipo, telefone_contato_principal, email_contato_principal')
            ->where('id_empresa', $this->session->userdata('empresa'));
        if ($this->session->userdata('tipo') == 'funcionario') {
            $qb->where('id_profissional', $this->session->userdata('id'));
        }
        $data['rows'] = $qb
            ->order_by('nome', 'asc')
            ->get('icom_clientes')
            ->result();

        $this->load->model('icom_cliente_model', 'IcomClienteModel');
        $data['tipos'] = $this->IcomClienteModel::TIPOS;

        $data['data'] = date('d/m/Y');

        $data['is_pdf'] = $isPdf === true;

        if ($data['is_pdf']) {
            return $this->load->view('icom/pdf_clientes', $data, true);
        }

        $this->load->view('icom/relatorio_clientes', $data);
    }
}
