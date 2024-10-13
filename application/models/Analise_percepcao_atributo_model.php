<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analise_percepcao_atributo_model extends MY_Model
{
    protected $table = 'analise_percepcao_atributos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_analise' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'descricao' => 'max_length[65535]',
        'descritivo_superior' => 'max_length[8]',
        'descritivo_inferior' => 'max_length[8]',
        'media_pontuacao' => 'numeric|greater_than_equal_to[-10]|less_than_equal_to[10]',
    ];

    public const DESCRITIVOS_SUPERIORES = [
        'Superior',
        'Máximo',
        'Máxima',
        'Elevado',
        'Elevada',
        'Maior',
    ];
    public const DESCRITIVOS_INFERIORES = [
        'Inferior',
        'Mínimo',
        'Mínima',
        'Reduzido',
        'Reduzida',
        'Menor',
    ];

    //--------------------------------------------------------------------

}
