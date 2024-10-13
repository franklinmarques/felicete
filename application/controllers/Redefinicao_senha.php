<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Redefinicao_senha extends CI_Controller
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
            'token' => $this->input->get('token'),
            'email' => null,
            'erro' => null,
            'nome_empresa' => 'RhSuite',
            'email_empresa' => 'contato@rhsuite.com.br',
            'logoempresa' => '',
            'logo' => '',
            'cabecalho' => '',
            'imagem_fundo' => '',
            'video_fundo' => '',
        ];

        $uri = $this->uri->segment(1);
        if ($uri != 'redefinicao_senha') {
            $empresa = $this->db
                ->where('url', $uri)
                ->get('usuarios')
                ->row();

            $data['nome_empresa'] = $empresa->nome;
            $data['email_empresa'] = $empresa->email;
            $data['logoempresa'] = $empresa->url;
            $data['logo'] = $empresa->foto;
            $data['cabecalho'] = $empresa->cabecalho;
            $data['imagem_fundo'] = $empresa->imagem_fundo;
            $data['video_fundo'] = $empresa->video_fundo;
        }

        if ($data['token']) {
            $usuario = $this->auth->getUsuarioByToken($data['token']);
            if ($usuario) {
                $data['email'] = $usuario->email;
            } else {
                $data['erro'] = 'Token inválido ou expirado.';
            }
        } else {
            $data['erro'] = 'Token inválido ou inexistente.';
        }

        if ($data['erro']) {
            $data['erro'] = '<div class="alert alert-danger">' . $data['erro'] . '</div>';
        }

        $this->load->view('redefinicao_senha', $data);
    }

    //--------------------------------------------------------------------

    public function confirmar()
    {
        $token = $this->input->post('token');
        $usuario = $this->auth->getUsuarioByToken($token);
        if (empty($usuario)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Token inválido ou expirado.']));
        }

        $senha = $this->input->post('nova_senha');
        $confirmacaoSenha = $this->input->post('confirmacao_nova_senha');

        if (strlen($senha) == 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'A senha não pode ficar em branco.']));
        } elseif (strlen($senha) > 255) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'A senha não pode exceder 255 caracteres.']));
        }
        if ($senha !== $confirmacaoSenha) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'A senha não coincide com a confirmação da senha.']));
        }

        $email = $this->input->post('email');
        if ($this->auth->validate(['email' => $email]) == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => $this->auth->errors()]));
        } elseif ($this->auth->getUsuarioByEmail($email) == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => $this->auth->errors()]));
        }

        $data = [
            'email' => $email,
            'senha' => $this->auth->encryptPassword($senha),
            'token' => uniqid(),
            'data_edicao' => date('Y-m-d H:i:s'),
        ];

        if (!$this->auth->updateUsuario($usuario->email, $usuario->tipo, $data)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao redefinir senha, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        if ($this->auth->login($data) == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => $this->auth->errors()]));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Senha alterada com sucesso', 'redireciona' => 1, 'pagina' => site_url('home')]);
    }
}