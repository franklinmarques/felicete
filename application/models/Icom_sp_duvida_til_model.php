<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_sp_duvida_til_model extends MY_Model
{
    protected $table = 'icom_sp_duvidas_tils';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'data' => 'required|valid_date',
        'titulo' => 'required|max_length[50]',
        'pergunta' => 'max_length[65535]',
        'resposta' => 'max_length[65535]',
        'conteudo_imagem' => 'max_length[255]',
        'palavras_chave' => 'max_length[65535]',
        'ativo' => 'exact_length[1]',
    ];

    //--------------------------------------------------------------------

}
