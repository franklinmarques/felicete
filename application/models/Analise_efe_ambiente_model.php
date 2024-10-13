<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analise_efe_ambiente_model extends MY_Model
{
    protected $table = 'analise_efe_ambientes';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_analise' => 'required|is_natural_no_zero|max_length[11]',
        'status' => 'required|integer|exact_length[1]',
        'risco_oportunidade' => 'required|max_length[65535]',
        'peso' => 'is_natural|less_than_equal_to[100]',
        'impacto' => 'integer|exact_length[1]',
        'probabilidade_ocorrencia' => 'is_natural|less_than_equal_to[100]',
        'resultado' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[500]',
    ];

    public const STATUS = [
        '0' => 'Risco',
        '1' => 'Oportunidade',
    ];
    public const IMPACTO = [
        '1' => 'Muito reduzido',
        '2' => 'Reduzido',
        '3' => 'Médio',
        '4' => 'Elevado',
        '5' => 'Muito elevado',
    ];

    //--------------------------------------------------------------------

}
