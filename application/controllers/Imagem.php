<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Imagem extends MY_Controller
{
    public function avatar()
    {
        include('m2brimagem.class.php');

        $arquivo = './imagens/usuarios/' . $this->uri->rsegment(3);
        $largura = 100;
        $altura = 100;

        $oImg = new m2brimagem($arquivo);
        if (($erro = $oImg->valida()) != 'OK') {
            exit(json_encode(['erro' => $erro]));
        }
        $oImg->redimensiona($largura, $altura, 'crop');
        $oImg->grava();
    }
}
