<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Cd_insumo_model extends MY_Model
{
    protected $table = 'cd_insumos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'tipo' => 'required|max_length[255]',
    ];

    //--------------------------------------------------------------------

}
