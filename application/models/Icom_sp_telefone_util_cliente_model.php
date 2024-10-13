<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_sp_telefone_util_cliente_model extends MY_Model
{
    protected $table = 'icom_sp_telefones_uteis_clientes';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'id_categoria' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'id_estado' => 'is_natural_no_zero|max_length[11]',
        'id_cidade' => 'is_natural_no_zero|max_length[11]',
        'observacoes' => 'max_length[65535]',
    ];

    //--------------------------------------------------------------------

}
