<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_sp_telefone_util_servico_model extends MY_Model
{
    protected $table = 'icom_sp_telefones_uteis_servicos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_cliente' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'telefone_1' => 'max_length[255]',
        'telefone_2' => 'max_length[255]',
        'url' => 'max_length[255]',
        'observacoes' => 'max_length[65535]',
        'campo_extra' => 'max_length[255]',
    ];

    //--------------------------------------------------------------------

}
