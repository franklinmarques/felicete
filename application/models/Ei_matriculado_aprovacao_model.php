<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ei_matriculado_aprovacao_model extends MY_Model
{
    protected $table = 'ei_matriculados_aprovacoes';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_matriculado' => 'required|is_natural_no_zero|max_length[11]',
        'id_alocado' => 'required|is_natural_no_zero|max_length[11]',
        'cargo' => 'max_length[255]',
        'funcao' => 'max_length[255]',
        'data_referencia' => 'valid_date',
        'data_hora_aprovacao_escola' => 'valid_datetime',
        'nome_aprovador_escola' => 'max_length[255]',
        'status_aprovacao_escola' => 'exact_length[1]',
        'observacoes_escola' => 'max_length[65535]',
        'data_hora_aprovacao_cps' => 'valid_datetime',
        'nome_aprovador_cps' => 'max_length[255]',
        'status_aprovacao_cps' => 'exact_length[1]',
        'observacoes_cps' => 'max_length[65535]',
    ];

    public const STATUS = [
        '1' => 'Fechando medição',
        '2' => 'Validar medição',
        '3' => 'Ajustar medição',
        '4' => 'Medição validada',
    ];

    //--------------------------------------------------------------------

}
