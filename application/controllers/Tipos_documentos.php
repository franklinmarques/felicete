<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Tipos_documentos extends MY_Controller
{
    public function novo()
    {
        $this->load->view('documentos_tipos_novo');
    }

    //--------------------------------------------------------------------

    public function editar(string $id = null)
    {
        $dados['tipos'] = $this->db->query('SELECT id, descricao FROM documentos_tipos ORDER BY categoria ASC, posicao ASC')->result();
        $dados['row'] = $this->db->query('SELECT * FROM documentos_tipos WHERE id = ?', $id)->row();
        $dados['id'] = $id;
        if ($id) {
            $this->load->view('documentos_tipos_edicao', $dados);
        } else {
            redirect('tipos_documentos/gerenciar');
        }
    }

    //--------------------------------------------------------------------

    public function novo_db()
    {
        header('Content-type: text/json');

        $this->load->helper('date');

        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['descricao'] = $_POST['descricao'];
        $data['categoria'] = (int)$_POST['categoria'];
        $data['id_usuario'] = $this->session->userdata('id');

        # Validação
        if (empty($data['descricao']) || empty($data['categoria'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo Descrição não pode ficar em branco']));
        }

        $max = $this->db->query('SELECT MAX(IFNULL(posicao, 0)) + 1 AS posicao
                                 FROM documentos_tipos 
                                 WHERE id_usuario = ? AND categoria = ?', [$this->session->userdata('id'), $data['categoria']])->row();
        $data['posicao'] = $max->posicao ?? 1;

        if (!$this->db->query($this->db->insert_string('documentos_tipos', $data))) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao efetuar cadastro de tipo, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Cadastro de tipo efetuado com sucesso', 'redireciona' => 1, 'pagina' => site_url('documentos_tipos/gerenciar')]);
    }

    //--------------------------------------------------------------------

    public function editar_db()
    {
        header('Content-type: text/json');
        $this->load->helper(['date']);

        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['descricao'] = $_POST['descricao'];
        $data['categoria'] = (int)$_POST['categoria'];
        $id = $this->uri->rsegment(3, 0);

        # Validação
        if (empty($data['descricao']) || empty($data['categoria'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O campo Descrição não pode ficar em branco']));
        }

        $resultado = $this->db->query('SELECT id FROM documentos_tipos WHERE id = ?', $id);

        if ($resultado->num_rows() < 1) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'ID não localizado, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        # /Validação
        if (!$this->db->where('id', $id)->update('documentos_tipos', $data)) {
            echo json_encode(['retorno' => 0, 'aviso' => 'Erro ao efetuar cadastro de tipo, tente novamente, se o erro persistir entre em contato com o administrador']);
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Cadastro de tipo efetuado com sucesso', 'redireciona' => 1, 'pagina' => site_url('tipos_documentos/gerenciar')]);
    }

    //--------------------------------------------------------------------

    public function excluir()
    {
        header('Content-type: text/json');
        $this->load->helper(['date']);

        $id = $this->uri->rsegment(3, 0);

        $resultado = $this->db->query('SELECT id FROM documentos_tipos WHERE id = ?', $id);

        if ($resultado->num_rows() >= 1) {
            echo json_encode(['retorno' => 0, 'aviso' => 'Erro ao efetuar exclusão de tipo, tente novamente, se o erro persistir entre em contato com o administrador']);
        }

        $this->db->query('DELETE FROM documentos_tipos WHERE id = ?', $id);
        echo json_encode(['retorno' => 1, 'aviso' => 'Exclusão de tipo efetuada com sucesso', 'redireciona' => 1, 'pagina' => site_url('tipos_documentos/gerenciar')]);
    }

    //--------------------------------------------------------------------

    public function gerenciar()
    {
        $this->load->view('documentos_tipos');
    }

    //--------------------------------------------------------------------

    public function getTipo()
    {
        $sql = $this->db
            ->select("IF(categoria  = 1, 'Consultor', 'Organização') AS categoria, descricao, id", false)
            ->get_compiled_select('documentos_tipos');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->categoria,
                $row->descricao,
                '<a class="btn btn-primary btn-sm" href="' . site_url('tipos_documentos/editar/' . $row->id) . '"><i class="fa fa-pencil"></i> Editar</a>
                 <button class="btn btn-danger btn-sm" onclick="deleteTipoDocumento(\'' . $row->id . '\')"><i class="fa fa-trash"></i> Excluir</button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }
}
