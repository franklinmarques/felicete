<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Empresa_area_model extends MY_Model
{
    protected $table = 'empresa_areas';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_departamento' => 'is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
    ];

    //--------------------------------------------------------------------

}
