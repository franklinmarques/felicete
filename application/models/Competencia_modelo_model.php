<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Competencia_modelo_model extends MY_Model
{
    protected $table = 'competencias_modelos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'tipo' => 'required|exact_length[1]',
    ];

    public const TIPO = [
        'T' => 'Técnica',
        'C' => 'Comportamental',
    ];

    //--------------------------------------------------------------------

}
