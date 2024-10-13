<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Avaliacaoexp_pergunta_model extends MY_Model
{
    protected $table = 'avaliacao_exp_perguntas';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_modelo' => 'required|is_natural_no_zero|max_length[11]',
        'pergunta' => 'required|max_length[65535]',
        'tipo' => 'required|exact_length[1]',
    ];

    //--------------------------------------------------------------------

}
