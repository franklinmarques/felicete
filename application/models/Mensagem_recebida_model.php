<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Mensagem_recebida_model extends MY_Model
{
    protected $table = 'mensagens_recebidas';
    protected $createdField = 'data_cadastro';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_remetente' => 'required|integer|max_length[11]',
        'id_destinatario' => 'required|integer|max_length[11]',
        'titulo' => 'max_length[65535]',
        'mensagem' => 'required|max_length[65535]',
        'anexo' => 'max_length[65535]',
        'data_cadastro' => 'required|valid_datetime',
        'status' => 'required|integer|max_length[2]',
    ];

    //--------------------------------------------------------------------

}
