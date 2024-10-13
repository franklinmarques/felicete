<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Empresa_cargo_model extends MY_Model
{
    protected $table = 'empresa_cargos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'familia_cbo' => 'integer|max_length[6]',
    ];

    //--------------------------------------------------------------------

}
