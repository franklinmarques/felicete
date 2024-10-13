<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analise_lucratividade_model extends MY_Model
{
    protected $table = 'analise_lucratividade';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'data' => 'required|valid_date',
        'descricao' => 'max_length[65535]',
    ];

    //--------------------------------------------------------------------

}
