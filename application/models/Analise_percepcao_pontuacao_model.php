<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analise_percepcao_pontuacao_model extends MY_Model
{
    protected $table = 'analise_percepcao_pontuacoes';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_atributo' => 'required|is_natural_no_zero|max_length[11]',
        'id_concorrente' => 'is_natural_no_zero|max_length[11]',
        'id_grupo' => 'is_natural_no_zero|max_length[11]',
        'pontuacao' => 'required|integer|greater_than_equal_to[-10]|less_than_equal_to[10]',
    ];

    //--------------------------------------------------------------------

}
