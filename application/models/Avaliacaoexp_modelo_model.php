<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Avaliacaoexp_modelo_model extends MY_Model
{
    protected $table = 'avaliacao_exp_modelos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'tipo' => 'required|exact_length[1]',
        'observacao' => 'max_length[4294967295]',
        'id_copia' => 'is_natural_no_zero|max_length[11]',
    ];

    public const TIPOS = [
        'A' => 'Avaliação periódica (múltiplas alternativas)',
        'D' => 'Avaliação de desempenho',
        'P' => 'Período de experiência',
        'M' => 'Avaliação de experiência (respostas mistas)',
    ];

    //--------------------------------------------------------------------

}
