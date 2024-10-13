<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_sp_operadora_model extends MY_Model
{
    protected $table = 'icom_sp_operadoras';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'nome_operadora' => 'required|max_length[255]',
        'link_acesso' => 'max_length[255]',
    ];

    //--------------------------------------------------------------------

}
