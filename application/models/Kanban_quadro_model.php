<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Kanban_quadro_model extends MY_Model
{
    protected $table = 'kanban_quadros';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
    ];

    //--------------------------------------------------------------------

}
