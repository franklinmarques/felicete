<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ead_pilula_conhecimento_model extends MY_Model
{
    protected $table = 'ead_pilulas_conhecimento';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'id_curso' => 'required|is_natural_no_zero|max_length[11]',
        'id_pilula_conhecimento_area' => 'is_natural_no_zero|max_length[11]',
        'publico' => 'required|numeric|max_length[1]',
    ];

    //--------------------------------------------------------------------

}
