<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Candidato_formacao_model extends MY_Model
{
    protected $table = 'candidatos_formacoes';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_candidato' => 'required|is_natural_no_zero|max_length[11]',
        'id_escolaridade' => 'required|is_natural_no_zero|max_length[11]',
        'curso' => 'max_length[255]',
        'tipo' => 'exact_length[1]',
        'instituicao' => 'required|max_length[255]',
        'ano_conclusao' => 'is_natural_no_zero|max_length[4]',
        'concluido' => 'required|numeric|max_length[1]',
    ];

    //--------------------------------------------------------------------

}
