<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Municipio_model extends MY_Model
{
    protected $table = 'municipios';
    protected $primaryKey = 'cod_mun';
    protected $useAutoIncrement = false;
    protected $validationRules = [
        'cod_mun' => 'required|is_natural_no_zero|max_length[11]',
        'cod_uf' => 'required|integer|max_length[11]',
        'municipio' => 'required|max_length[30]',
    ];

    //--------------------------------------------------------------------

}
