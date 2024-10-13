<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Avaliacaoexp_alternativa_model extends MY_Model
{
    protected $table = 'avaliacao_exp_alternativas';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_modelo' => 'required|is_natural_no_zero|max_length[11]',
        'id_pergunta' => 'is_natural_no_zero|max_length[11]',
        'alternativa' => 'required|max_length[255]',
        'peso' => 'required|integer|max_length[3]',
    ];

    //--------------------------------------------------------------------

}
