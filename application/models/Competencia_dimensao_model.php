<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Competencia_dimensao_model extends MY_Model
{
    protected $table = 'competencias_dimensoes';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'id_modelo' => 'required|is_natural_no_zero|max_length[11]',
    ];

    //--------------------------------------------------------------------

}
