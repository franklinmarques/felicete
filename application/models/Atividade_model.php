<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Atividade_model extends MY_Model
{
    protected $table = 'atividades';
    protected $createdField = 'data_cadastro';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_atividade_mae' => 'is_natural_no_zero|max_length[11]',
        'id_usuario' => 'required|is_natural_no_zero|max_length[11]',
        'tipo' => 'required|in_list[G,O]',
        'prioridade' => 'required|integer|max_length[1]',
        'cliente_solicitante' => 'max_length[255]',
        'atividade' => 'required|max_length[65535]',
        'data_cadastro' => 'required|valid_datetime',
        'data_limite' => 'required|valid_datetime',
        'data_lembrete' => 'required|valid_date',
        'data_fechamento' => 'valid_datetime',
        'status' => 'required|integer|max_length[1]',
        'observacoes' => 'max_length[65535]',
        'proximos_passos' => 'max_length[65535]',
        'pendencias' => 'max_length[65535]',
    ];

    public const TIPO = [
        'G' => 'Gestão',
        'O' => 'Operacional',
    ];
    public const PRIORIDADE = [
        '0' => 'Baixa',
        '1' => 'Média',
        '2' => 'Alta',
    ];
    public const STATUS = [
        '0' => 'Não-finalizado',
        '1' => 'Finalizado',
    ];

    //--------------------------------------------------------------------

}
