<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Documentos extends MY_Controller
{
    private function removeCaracterEspecial(?string $texto): ?string
    {
        if (strlen($texto) == 0) {
            return null;
        }

        //desconvertendo do padrão entitie (tipo á para á)
        $texto = trim(html_entity_decode($texto));
        //tirando os acentos
        $texto = preg_replace('![áàãâä]+!u', 'a', $texto);
        $texto = preg_replace('![éèêë]+!u', 'e', $texto);
        $texto = preg_replace('![íìîï]+!u', 'i', $texto);
        $texto = preg_replace('![óòõôö]+!u', 'o', $texto);
        $texto = preg_replace('![úùûü]+!u', 'u', $texto);
        //parte que tira o cedilha e o ñ
        $texto = preg_replace('![ç]+!u', 'c', $texto);
        $texto = preg_replace('![ñ]+!u', 'n', $texto);
        //tirando outros caracteres invalidos
        $texto = preg_replace('[^a-z0-9\-]', '-', $texto);
        //tirando espaços
        $texto = str_replace(' ', '-', $texto);
        //trocando duplo espaço (hifen) por 1 hifen só
        $texto = str_replace('--', '-', $texto);
        $texto = str_replace('{', '', $texto);
        $texto = str_replace('}', '', $texto);
        $texto = str_replace('[', '', $texto);
        $texto = str_replace(']', '', $texto);
        $texto = str_replace('/', '', $texto);

        return strtolower($texto);
    }

    //--------------------------------------------------------------------

    public function excluir()
    {
        if ($this->session->userdata('tipo') != 'empresa') {
            redirect(site_url('home'));
        }

        $id = $this->input->post('id');

        $data = $this->db
            ->select('d.id, d.arquivo, td.categoria')
            ->join('documentos_tipos td', 'td.id = d.id_tipo')
            ->where('d.id', $id)
            ->where('d.id_usuario', $this->session->userdata('id'))
            ->order_by('d.descricao', 'asc')
            ->get('documentos d')
            ->row();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Erro ao excluir o arquivo, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        $this->db->trans_begin();

        $this->db
            ->where('id', $id)
            ->delete('documentos');

        $status = true;

        if ($this->db->trans_status()) {
            $pasta = $data->categoria == 1 ? 'colaborador' : 'organizacao';
            $status = unlink("./arquivos/documentos/$pasta/$data->arquivo");
        }

        if ($this->db->trans_status() == false or $status == false) {
            $this->db->trans_rollback();
            print_r([$this->db->trans_status(), $status]);
            exit(json_encode(['erro' => 'Erro ao excluir o arquivo, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        $this->db->trans_commit();

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function download()
    {
        $id = $this->input->post('id');

        $dados['resultado'] = $this->db->query('SELECT d.arquivo, td.categoria
                                                FROM documentos d
                                                INNER JOIN documentos_tipos td ON td.id = d.id_tipo
                                                WHERE d.id = ?', [$id]);

        if ($dados['resultado']->num_rows() > 0) {
            # Nome do arquivo
            $name = $dados['resultado']->row(0)->arquivo;

            # Subpasta do arquivo
            if ($dados['resultado']->row(0)->categoria == 1) {
                $pasta = 'colaborador';
            } else {
                $pasta = 'organizacao';
            }

            # Download
            $path = "./arquivos/documentos/$pasta/";
            // make sure it's a file before doing anything!
            if (is_file($path . $name)) {
                $this->load->helper('download');
                $data = file_get_contents($path . $name); // Read the file's contents
                force_download($name, $data);
            }
        }
    }

    //--------------------------------------------------------------------

    #Organização

    public function organizacao()
    {
        switch ($this->uri->rsegment(3)) {
            case 'gerenciar':
                $this->organizacao_gerenciar();
                break;
            case 'editar':
                $this->organizacao_editar();
                break;
            default:
                $dados['tipos'] = $this->db->query('SELECT id, descricao FROM documentos_tipos WHERE categoria = 2 ORDER BY posicao ASC')->result();
                $this->load->view('novo_documento_organizacao', $dados);
        }
    }

    //--------------------------------------------------------------------

    public function organizacao_gerenciar()
    {
        $this->load->view('documentos_organizacao');
    }

    //--------------------------------------------------------------------

    public function organizacao_editar()
    {
        if ($this->session->userdata('tipo') != 'empresa') {
            redirect(site_url('home'));
        }

        $dados['tipos'] = $this->db->query('SELECT id, descricao FROM documentos_tipos WHERE categoria = 2 ORDER BY posicao ASC')->result();
        $dados['documentos'] = $this->db->query('SELECT * FROM documentos WHERE id = ? AND id_usuario = ? LIMIT 1', [$this->uri->rsegment(3, 0), $this->session->userdata('id')]);

        if ($dados['documentos']->num_rows() > 0) {
            $dados['documentos'] = $dados['documentos']->result();
            $this->load->view('editar_documento_organizacao', $dados);
        } else {
            redirect('documentos/organizacao_gerenciar');
        }
    }

    //--------------------------------------------------------------------

    public function getDocumentoOrganizacao()
    {
        $sql = $this->db
            ->select('a.descricao, b.descricao AS tipo_descricao, a.id', false)
            ->join('documentos_tipos b', 'b.id = a.id_tipo AND b.categoria = 2')
            ->where('a.id_usuario', $this->session->userdata('empresa'))
            ->get_compiled_select('documentos a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        if ($this->session->userdata('tipo') == 'empresa') {
            foreach ($output->data as $row) {
                $data[] = [
                    $row->descricao,
                    $row->tipo_descricao,
                    '<a class="btn btn-primary btn-sm hidden-xs hidden-sm" href="' . site_url('documentos/organizacao_editar/' . $row->id) . '"><i class="fa fa-pencil"></i> Editar</a>
                     <a class="btn btn-primary btn-sm" href="' . site_url('documentos/visualizar/' . $row->id) . '"><i class="fa fa-eye"></i> Visualizar</a>
                     <button class="btn btn-info btn-sm hidden-xs hidden-sm" onclick="baixarDocumento(\'' . $row->id . '\')"><i class="fa fa-download"></i> Download</button>
                     <button class="btn btn-danger btn-sm hidden-xs hidden-sm" onclick="excluiArquivo(\'' . $row->id . '\')"><i class="fa fa-trash"></i> Excluir</button>',
                ];
            }
        } else {
            foreach ($output->data as $row) {
                $data[] = [
                    $row->descricao,
                    $row->tipo_descricao,
                    '<a class="btn btn-success btn-sm" href="' . site_url('documentos/visualizar/' . $row->id) . '"><i class="fa fa-eye"></i> Visualizar</a>
                     <button class="btn btn-info btn-sm hidden-xs hidden-sm" onclick="baixarDocumento(\'' . $row->id . '\')"><i class="fa fa-download"></i> Download</button>',
                ];
            }
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function documento_organizacao_db()
    {
        if ($this->session->userdata('tipo') != 'empresa') {
            redirect(site_url('home'));
        }

        $post = $this->input->post();
        if (!empty($post)) {
            $data['data_cadastro'] = date('Y-m-d H:i:s');
            $data['descricao'] = $post['descricao'];
            $data['observacoes'] = $post['observacoes'] ?? null;
            $data['id_tipo'] = (int)$post['id_tipo'];
            $data['id_usuario'] = $this->session->userdata('id');

            // Verifica os campos
            if (!empty($_FILES['arquivo']) && $data['descricao'] && $data['id_tipo']) {
                $config['upload_path'] = './arquivos/documentos/organizacao/';
                $config['allowed_types'] = 'jpeg|jpg|png|pdf';
                $config['max_size'] = '102400';

                $this->load->library('upload', $config);
                $_FILES['arquivo']['name'] = $this->removeCaracterEspecial($_FILES['arquivo']['name']);

                // Verifica o upload
                if ($this->upload->do_upload('arquivo')) {
                    $foto = $this->upload->data();
                    $data['arquivo'] = $foto['file_name'];

                    // Verifica se é pdf
                    if ($foto['file_ext'] === '.doc' || $foto['file_ext'] === '.docx') {
                        shell_exec('unoconv -f pdf ' . $config['upload_path'] . $foto['file_name']);
                        $data['arquivo'] = $foto['raw_name'] . '.pdf';
                        unlink($config['upload_path'] . $foto['file_name']);
                    }

                    if ($this->db->query($this->db->insert_string('documentos', $data))) {
                        exit(json_encode(['retorno' => 1, 'aviso' => 'Arquivo salvo com sucesso', 'redireciona' => 1, 'pagina' => site_url('documentos/organizacao_gerenciar/' . $data['id_usuario'])]));
                    } else {
                        exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao salvar o arquivo, tente novamente, se o erro persistir entre em contato com o administrador', 'redireciona' => 0]));
                    }
                } else {
                    exit(json_encode(['retorno' => 0, 'aviso' => 'Erro no upload do arquivo: ' . $this->upload->display_errors(), 'redireciona' => 0]));
                }
            }

            // Erro no preenchimento
            exit(json_encode(['retorno' => 0, 'aviso' => 'Todos os campos devem ser preenchidos', 'redireciona' => 0]));
        } else {
            redirect('documentos/organizacao');
        }
    }

    //--------------------------------------------------------------------

    public function editar_documento_organizacao_db()
    {
        if ($this->session->userdata('tipo') != 'empresa') {
            redirect(site_url('home'));
        }

        $post = $this->input->post();
        if (!empty($post)) {
            $data['id_usuario'] = $this->session->userdata('id');
            $data['descricao'] = $post['descricao'];
            $data['observacoes'] = $post['observacoes'] ?? null;
            $data['id_tipo'] = (int)$post['id_tipo'];
            $id = $this->uri->rsegment(3, 0);

            // Verifica os campos
            if (!empty($_FILES['arquivo']) && $_FILES['arquivo']['error'] == 0) {
                $config['upload_path'] = './arquivos/documentos/organizacao/';
                $config['allowed_types'] = 'jpeg|jpg|png|pdf';
                $config['max_size'] = '102400';

                $this->load->library('upload', $config);
                $_FILES['arquivo']['name'] = $this->removeCaracterEspecial($_FILES['arquivo']['name']);

                // Verifica o upload
                if ($this->upload->do_upload('arquivo')) {
                    $foto = $this->upload->data();
                    $data['arquivo'] = $foto['file_name'];

                    // Verifica se é pdf
                    if ($foto['file_ext'] === '.doc' || $foto['file_ext'] === '.docx') {
                        shell_exec('unoconv -f pdf ' . $config['upload_path'] . $foto['file_name']);
                        $data['arquivo'] = $foto['raw_name'] . '.pdf';
                        unlink($config['upload_path'] . $foto['file_name']);
                    }
                } else {
                    exit(json_encode(['retorno' => 0, 'aviso' => 'Erro no upload do arquivo: ' . $this->upload->display_errors(), 'redireciona' => 0]));
                }
            }

            if ($data['descricao'] && $data['id_tipo'] && $id > 0) {
                if ($this->db->where('id', $id)->update('documentos', $data)) {
                    exit(json_encode(['retorno' => 1, 'aviso' => 'Arquivo salvo com sucesso', 'redireciona' => 1, 'pagina' => site_url('documentos/organizacao_gerenciar/' . $data['id_usuario'])]));
                } else {
                    exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao salvar o arquivo, tente novamente, se o erro persistir entre em contato com o administrador', 'redireciona' => 0]));
                }
            }

            // Erro no preenchimento
            exit(json_encode(['retorno' => 0, 'aviso' => 'Todos os campos devem ser preenchidos', 'redireciona' => 0]));
        } else {
            redirect('documentos/colaborador');
        }
    }

    //--------------------------------------------------------------------

    # Colaborador

    public function documento_colaborador_db()
    {
        if ($this->session->userdata('tipo') != 'empresa') {
            redirect(site_url('home'));
        }

        $post = $this->input->post();
        if (!empty($post)) {
            $data['data_cadastro'] = date('Y-m-d H:i:s');
            $data['descricao'] = $post['descricao'];
            $data['observacoes'] = $post['observacoes'] ?? null;
            $data['id_tipo'] = (int)$post['id_tipo'];
            $data['id_colaborador'] = (int)$post['id_colaborador'];
            $data['id_usuario'] = $this->session->userdata('id');

            if ($data['id_colaborador'] < 1) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao salvar arquivo, id do colaborador não identificado ', 'redireciona' => 0]));
            }

            // Verifica os campos
            if (!empty($_FILES['arquivo']) && $data['descricao'] && $data['id_tipo']) {
                $config['upload_path'] = './arquivos/documentos/colaborador/';
                $config['allowed_types'] = 'jpeg|jpg|png|pdf';
                $config['max_size'] = '102400';

                $this->load->library('upload', $config);
                $_FILES['arquivo']['name'] = $this->removeCaracterEspecial($_FILES['arquivo']['name']);

                // Verifica o upload
                if ($this->upload->do_upload('arquivo')) {
                    $foto = $this->upload->data();
                    $data['arquivo'] = $foto['file_name'];

                    // Verifica se é pdf
                    if ($foto['file_ext'] === '.doc' || $foto['file_ext'] === '.docx') {
                        shell_exec('unoconv -f pdf ' . $config['upload_path'] . $foto['file_name']);
                        $data['arquivo'] = $foto['raw_name'] . '.pdf';
                        unlink($config['upload_path'] . $foto['file_name']);
                    }

                    if ($this->db->query($this->db->insert_string('documentos', $data))) {
                        exit(json_encode(['retorno' => 1, 'aviso' => 'Arquivo salvo com sucesso', 'redireciona' => 1, 'pagina' => site_url('documentos/colaborador_gerenciar/' . $data['id_colaborador'])]));
                    } else {
                        exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao salvar o arquivo, tente novamente, se o erro persistir entre em contato com o administrador', 'redireciona' => 0]));
                    }
                } else {
                    exit(json_encode(['retorno' => 0, 'aviso' => 'Erro no upload do arquivo: ' . $this->upload->display_errors(), 'redireciona' => 0]));
                }
            }

            // Erro no preenchimento
            exit(json_encode(['retorno' => 0, 'aviso' => 'Todos os campos devem ser preenchidos', 'redireciona' => 0]));
        }

        redirect('documentos/colaborador');
    }

    //--------------------------------------------------------------------

    public function colaborador_editar()
    {
        if ($this->session->userdata('tipo') != 'empresa') {
            redirect(site_url('home'));
        }

        $documentos = $this->db
            ->where('id', $this->uri->rsegment(4, 0))
            ->where('id_usuario', $this->session->userdata('id'))
            ->limit(1)
            ->get('documentos')
            ->result();

        if (empty($documentos)) {
            redirect('documentos/colaborador/gerenciar');
        }

        $tipos = $this->db
            ->select('id, descricao')
            ->where('categoria', 1)
            ->order_by('descricao', 'asc')
            ->get('documentos_tipos')
            ->result();

        $data = [
            'documentos' => $documentos,
            'tipos' => $tipos,
        ];

        $this->load->view('editar_documento_colaborador', $data);
    }

    //--------------------------------------------------------------------

    public function editar_documento_colaborador_db()
    {
        if ($this->session->userdata('tipo') != 'empresa') {
            redirect(site_url('home'));
        }

        $data = $this->db
            ->where('id', $this->uri->rsegment(3, 0))
            ->get('documentos')
            ->row();

        if (empty($data)) {
            redirect('documentos/colaborador');
        }

        $descricao = $this->input->post('descricao');
        $observacoes = $this->input->post('observacoes');
        $idTipo = $this->input->post('id_tipo');
        if (empty($idTipo) and empty($descricao)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Todos os campos devem ser preenchidos', 'redireciona' => 0]));
        }

        $data->id_tipo = $idTipo;
        $data->descricao = $descricao;
        $data->observacoes = $observacoes;

        if (!empty($_FILES['arquivo']) && $_FILES['arquivo']['error'] == 0) {
            $config['upload_path'] = './arquivos/documentos/colaborador/';
            $config['allowed_types'] = 'jpeg|jpg|png|pdf';
            $config['max_size'] = '012400';

            $this->load->library('upload', $config);
            $_FILES['arquivo']['name'] = $this->removeCaracterEspecial($_FILES['arquivo']['name']);

            if ($this->upload->do_upload('arquivo') == false) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Erro no upload do arquivo: ' . $this->upload->display_errors(), 'redireciona' => 0]));
            }

            $foto = $this->upload->data();
            $data->arquivo = $foto['file_name'];

            if ($foto['file_ext'] === '.doc' || $foto['file_ext'] === '.docx') {
                shell_exec('unoconv -f pdf ' . $config['upload_path'] . $foto['file_name']);
                $data->arquivo = $foto['raw_name'] . '.pdf';
                unlink($config['upload_path'] . $foto['file_name']);
            }
        }

        if ($this->db->where('id', $data->id)->update('documentos', $data) == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao salvar o arquivo, tente novamente, se o erro persistir entre em contato com o administrador', 'redireciona' => 0]));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Arquivo salvo com sucesso', 'redireciona' => 1, 'pagina' => site_url('documentos/colaborador_gerenciar/' . $data->id_colaborador)]);
    }

    //--------------------------------------------------------------------

    public function visualizacao_rapida()
    {
        $data = $this->db
            ->select('arquivo')
            ->where('id', $this->input->post('id'))
            ->get('documentos')
            ->row();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Documento não encontrado']));
        }

        $data->url_arquivo = base_url('arquivos/documentos/colaborador/' . $data->arquivo);
        if (pathinfo($data->url_arquivo, PATHINFO_EXTENSION) == 'pdf') {
            $data->url_arquivo = 'https://docs.google.com/gview?embedded=true&url=' . convert_accented_characters($data->url_arquivo);
        }
        unset($data->arquivo);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function colaborador()
    {
        $this->load->helper('form');
        switch ($this->uri->rsegment(3)) {
            case 'gerenciar':
                $this->colaborador_gerenciar();
                break;
            case 'editar':
                $this->colaborador_editar();
                break;
            default:
                $dados['tipos'] = $this->db
                    ->select('id, descricao')
                    ->where('categoria', 1)
                    ->order_by('descricao', 'asc')
                    ->get('documentos_tipos')
                    ->result();

                $this->load->view('novo_documento_colaborador', $dados);
        }
    }

    //--------------------------------------------------------------------

    public function colaborador_gerenciar()
    {
        if ($this->uri->rsegment(4) < 1) {
            redirect('home');
        }

        $this->load->view('documentos_colaborador');
    }

    //--------------------------------------------------------------------

    public function getDocumentoColaborador()
    {
        $sql = $this->db
            ->select('d.*, td.descricao AS tipo_descricao')
            ->join('documentos_tipos td', 'td.id = d.id_tipo')
            ->where('td.categoria', 1)
            ->where('d.id_colaborador', $this->uri->rsegment(3))
            ->order_by('d.descricao', 'asc')
            ->get_compiled_select('documentos d');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        if ($this->session->userdata('tipo') == 'empresa') {
            foreach ($output->data as $row) {
                $data[] = [
                    $row->descricao,
                    $row->tipo_descricao,
                    '<a class="btn btn-primary btn-sm hidden-xs hidden-sm" href="' . site_url('documentos/colaborador/editar/' . $row->id) . '"><i class="fa fa-edit"></i> Editar</a>
                     <a class="btn btn-primary btn-sm" href="' . site_url('documentos/visualizar/' . $row->id) . '"><i class="fa fa-eye"></i> Visualizar</a>                
                     <button class="btn btn-info btn-sm hidden-xs hidden-sm" onclick="baixarDocumento(\'' . $row->id . '\')"><i class="fa fa-download"></i> Download</button>
                     <button class="btn btn-danger btn-sm hidden-xs hidden-sm" onclick="excluiArquivo(\'' . $row->id . '\')"><i class="fa fa-trash"></i> Excluir</button>',
                ];
            }
        } else {
            foreach ($output->data as $row) {
                $data[] = [
                    $row->descricao,
                    $row->tipo_descricao,
                    '<a class="btn btn-primary btn-sm" href="' . site_url('documentos/visualizar/' . $row->id) . '"><i class="fa fa-eye"></i> Visualizar</a>
                     <button class="btn btn-info btn-sm hidden-xs hidden-sm" onclick="baixarDocumento(\'' . $row->id . '\')"><i class="fa fa-download"></i> Download</button>',
                ];
            }
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list1(string $idUsuario = null)
    {
        if (empty($idUsuario)) {
            $idUsuario = $this->uri->rsegment(3, 0);
        }

        $sql = $this->db
            ->select('a.descricao, a.observacoes, b.descricao AS tipo_descricao, a.id')
            ->join('documentos_tipos b', 'b.id = a.id_tipo')
            ->where('b.categoria', 1)
            ->where('a.id_colaborador', $idUsuario)
            ->get_compiled_select('documentos a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->tipo_descricao,
                $row->descricao,
                $row->observacoes,
                '<button type="button" class="btn btn-sm btn-info" onclick="editDocumento(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button type="button" class="btn btn-sm btn-danger" onclick="deleteDocumento(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                 <button type="button" class="btn btn-sm btn-info" onclick="visualizarDocumento(\'' . $row->id . '\')"><i class="fa fa-eye"></i> Visualizar</button>
                 <button type="button" class="btn btn-sm btn-info" onclick="baixarDocumento(\'' . $row->id . '\')"><i class="fa fa-download"></i> Download</button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(string $id = null)
    {
        $data = $this->db->get_where('documentos', ['id' => $id])->row();
        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function visualizar()
    {
        $data['arquivos'] = $this->db
            ->select('d.*, td.descricao AS tipo_descricao, td.categoria', false)
            ->join('documentos_tipos td', 'td.id = d.id_tipo')
            ->where('d.id', $this->uri->rsegment(3, 0))
            ->get('documentos d')
            ->row();

        $this->load->view('documentos_visualizacao', $data);
    }
}
