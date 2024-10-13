<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analise_swot_dimensao_model extends MY_Model
{
    protected $table = 'analise_swot_dimensoes';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_analise' => 'required|is_natural_no_zero|max_length[11]',
        'tipo' => 'required|in_list[I,E]',
        'avaliacao' => 'required|max_length[65535]',
    ];

    public const TIPOS_AMBIENTE = [
        'I' => 'Interno',
        'E' => 'Externo',
    ];

    //--------------------------------------------------------------------

}
