<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Competencia_sugestao_model extends MY_Model
{
    protected $table = 'competencias_sugestoes';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[200]',
        'tipo' => 'required|integer|max_length[11]',
    ];

    public const TIPO = [
        '1' => 'Técnica',
        '2' => 'Comportamental',
    ];

    //--------------------------------------------------------------------

}
