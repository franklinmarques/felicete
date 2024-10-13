<?php

defined('BASEPATH') or exit('No direct script access allowed');

class St_contrato_servico_model extends MY_Model
{
    protected $table = 'st_contratos_servicos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_contrato' => 'required|is_natural_no_zero|max_length[11]',
        'tipo' => 'required|integer|max_length[1]',
        'descricao' => 'required|max_length[255]',
        'data_reajuste' => 'valid_date',
        'valor' => 'required|decimal|max_length[11]',
    ];

    //--------------------------------------------------------------------

}
