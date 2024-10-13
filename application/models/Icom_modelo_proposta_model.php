<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_modelo_proposta_model extends MY_Model
{
    protected $table = 'icom_modelos_propostas';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_produto' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'descricao_abertura' => 'max_length[65535]',
        'descricao_objeto' => 'max_length[65535]',
        'descricao_complemento' => 'max_length[65535]',
        'descricao_condicoes_pagamento' => 'max_length[65535]',
    ];

    //--------------------------------------------------------------------

}
