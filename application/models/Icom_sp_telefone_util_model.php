<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_sp_telefone_util_model extends MY_Model
{
    protected $table = 'icom_sp_telefones_uteis';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_cliente' => 'required|is_natural_no_zero|max_length[11]',
        'id_servico' => 'required|is_natural_no_zero|max_length[11]',
        'descricao' => 'required|max_length[255]',
        'observacoes' => 'max_length[65535]',
    ];

    //--------------------------------------------------------------------

}
