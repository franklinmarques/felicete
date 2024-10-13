<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analise_lucratividade_ambiente_model extends MY_Model
{
    protected $table = 'analise_lucratividade_ambientes';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_analise' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'categoria' => 'required|in_list[A,B,C,D,E]',
        'nivel' => 'required|numeric|greater_than_equal_to[-1]|less_than_equal_to[3]',
        'potencial_valor' => 'numeric|max_length[11]',
    ];

    public const CATEGORIAS = [
        'A' => 'A',
        'B' => 'B',
        'C' => 'C',
        'D' => 'D',
        'E' => 'E',
    ];
    public const NIVEIS = [
        '3' => 'Alto',
        '2' => 'Médio',
        '1' => 'Baixo',
        '0' => 'Nenhum',
        '-1' => 'Variável',
    ];
    public const NIVEIS_POR_EXTENSO = [
        '3' => 'Alta lucratividade',
        '2' => 'Média lucratividade',
        '1' => 'Baixa lucratividade',
        '0' => 'Nenhuma lucratividade',
        '-1' => 'Lucratividade variável',
    ];

    //--------------------------------------------------------------------

}
