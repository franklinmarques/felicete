<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ead_curso_alternativa_model extends MY_Model
{
    protected $table = 'ead_cursos_alternativas';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_questao' => 'required|is_natural_no_zero|max_length[11]',
        'alternativa' => 'required|max_length[65535]',
        'peso' => 'required|integer|max_length[3]',
        'id_copia' => 'integer|max_length[11]',
    ];

    //--------------------------------------------------------------------

}
