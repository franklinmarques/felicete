<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Competencia_avaliado_model extends MY_Model
{
    protected $table = 'competencias_avaliados';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_competencia' => 'required|is_natural_no_zero|max_length[11]',
        'id_usuario' => 'required|is_natural_no_zero|max_length[11]',
    ];

    //--------------------------------------------------------------------

}
