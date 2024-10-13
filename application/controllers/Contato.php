<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Contato extends MY_Controller
{
    public function nova_mensagem()
    {
        $this->load->helper('form');
        $this->load->view('fale_conosco');
    }

    //--------------------------------------------------------------------

    public function enviar_mensagem()
    {
        header('Content-type: text/json');
        $this->load->helper(['date']);

        $post = $this->input->post();

        //Verifica o POST
        if ($post['mensagem']) {
            # Variáveis
            $remetente = $this->session->userdata('email');
            $assunto = $post['assunto'];
            $mensagem = $post['mensagem'];

            $this->load->helper('phpmailer');

            if (!mail($remetente, $assunto, $mensagem)) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Erro no envio da mensagem. Por favor, tente mais tarde', 'redireciona' => 0, 'pagina' => '']));
            }

            echo json_encode(['retorno' => 1, 'aviso' => 'Mensagem enviada com sucesso', 'redireciona' => 1, 'pagina' => site_url('contato/nova_mensagem')]);
        }
    }
}
