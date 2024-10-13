<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Cd_evento_model extends MY_Model
{
    protected $table = 'cd_eventos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'codigo' => 'required|max_length[30]',
        'nome' => 'required|max_length[255]',
        'id_empresa' => 'required|integer|max_length[11]',
    ];

    //--------------------------------------------------------------------

}
