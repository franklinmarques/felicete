<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recrutamento_formacao_academica_model extends MY_Model
{
    protected $table = 'recrutamento_formacoes_academicas';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_usuario' => 'required|is_natural_no_zero|max_length[11]',
        'id_escolaridade' => 'required|is_natural_no_zero|max_length[11]',
        'curso' => 'max_length[255]',
        'tipo' => 'exact_length[1]',
        'instituicao' => 'required|max_length[255]',
        'ano_conclusao' => 'is_natural_no_zero|max_length[4]',
        'status' => 'required|integer|max_length[1]',
        'concluido' => 'required|integer|max_length[1]',
    ];

    public const STATUS = [
        '0' => 'Incompleto',
        '1' => 'Cursando',
        '2' => 'Completo',
    ];

    //--------------------------------------------------------------------

}
