<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Cps extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('auth', ['url' => $this->uri->segment(3)]);
    }

    //--------------------------------------------------------------------

    public function index()
    {
        $data = [
            'imagem_fundo' => '',
            'video_fundo' => '',
            'tema' => '',
            'visualizacao_rodape' => '',
        ];
        $uri = $this->uri->segment(1);

        if ($uri != 'cps') {
            $row = $this->db
                ->where('url', $uri)
                ->get('usuarios')
                ->row();

            if ($row) {
                $data['imagem_fundo'] = $row->imagem_fundo;
                $data['video_fundo'] = $row->video_fundo;
                $data['visualizacao_rodape'] = $row->visualizacao_rodape;
            } else {
                show_404();
            }
        }

        $this->load->view('login_cps', $data);
    }

    //--------------------------------------------------------------------

    public function autenticar()
    {
        header('Content-type: text/json');

        $data = $this->input->post();

        if ($this->auth->validate($data) == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => $this->auth->errors()]));
        }

        $data['senha'] = $this->auth->encryptPassword($data['senha']);

        if ($this->auth->login($data) == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => $this->auth->errors()]));
        }

        echo json_encode([
            'retorno' => 1,
            'aviso' => 'Login efetuado com sucesso!',
            'redireciona' => 1,
            'pagina' => site_url('home'),
        ]);
    }

    //--------------------------------------------------------------------

    public function recuperar_senha()
    {
        header('Content-type: text/json');

        $data = $this->input->post();

        if ($this->auth->validate($data) == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => $this->auth->errors()]));
        }

        $data['email'] = trim($this->input->post('email'));

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Endereço de e-mail inválido']));
        }

        $usuario = $this->auth->getUsuarioByEmail($data['email']);

        if (empty($usuario)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Não existe nenhum usuário cadastrado com esse endereço de e-mail']));
        }

        $id = $usuario->id;
        $token = uniqid();

        $this->config->set_item('index_page', $usuario->url);

        if (!$this->db->set('token', $token)->where('id', $id)->update('usuarios')) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao editar token, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        $nome = in_array($usuario->tipo, ['administrador', 'empresa']) ? $usuario->tipo : $usuario->nome;

        $urlRedefinicaoSenha = site_url('redefinicao_senha/?token=' . $token);
        $mensagem = "<p style='text-align: center;'>
                        <h1>CPS</h1>
                    </p>
                    <hr/>
                    <p>Prezado(a) $nome,</p>
                    <p>Para alterar sua senha, acesso o endereço abaixo</p>
                    <p><a href='$urlRedefinicaoSenha'>$urlRedefinicaoSenha</a></p>
                    <p>Caso não tenha solicitado a alteração de senha, ignore este e-mail.</p>";

        $this->load->library('email');

        $this->email
            ->from('sistema@rhsuite.com.br', 'RhSuite')
            ->to($usuario->email)
            ->set_mailtype('html')
            ->subject('CPS - Redefinição de senha')
            ->message($mensagem);

        if ($this->email->send() == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao enviar e-mail, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Foi enviado um e-mail com endereço de redefinição de senha']);
    }
}
