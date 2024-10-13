<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analise_adl_produto_model extends MY_Model
{
    protected $table = 'analise_adl_produtos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_analise' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'posicao' => 'required|is_natural_no_zero|less_than_equal_to[6]',
    ];

    public const POSICOES = [
        '6' => 'Dominante',
        '5' => 'Forte',
        '4' => 'Favorável',
        '3' => 'Sustentável',
        '2' => 'Fraco',
        '1' => 'Inviável',
    ];

    //--------------------------------------------------------------------

}
