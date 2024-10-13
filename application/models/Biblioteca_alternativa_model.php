<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Biblioteca_alternativa_model extends MY_Model
{
    protected $table = 'biblioteca_alternativas';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_questao' => 'required|is_natural_no_zero|max_length[11]',
        'alternativa' => 'required|max_length[65535]',
        'peso' => 'required|integer|max_length[3]',
    ];

    //--------------------------------------------------------------------

}
