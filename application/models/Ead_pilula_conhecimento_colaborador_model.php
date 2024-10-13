<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ead_pilula_conhecimento_colaborador_model extends MY_Model
{
    protected $table = 'ead_pilulas_conhecimento_colaboradores';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_pilula_conhecimento' => 'required|is_natural_no_zero|max_length[11]',
        'id_usuario' => 'required|is_natural_no_zero|max_length[11]',
    ];

    //--------------------------------------------------------------------

}
