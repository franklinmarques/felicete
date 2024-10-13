<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_sp_contrato_model extends MY_Model
{
    protected $table = 'icom_sp_contratos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'data' => 'required|valid_date',
        'nome_responsavel' => 'required|max_length[255]',
        'nome_empresa' => 'required|max_length[255]',
        'telefone' => 'max_length[100]',
        'email' => 'required|valid_email',
        'motivo_ligacao' => 'required|max_length[65535]',
        'agente_comercial' => 'max_length[255]',
        'possui_interesse' => 'exact_length[1]',
    ];

    //--------------------------------------------------------------------

}
