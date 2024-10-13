<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Dimensionamento_executor_model extends MY_Model
{
    protected $table = 'dimensionamento_executores';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_crono_analise' => 'required|is_natural_no_zero|max_length[11]',
        'tipo' => 'required|exact_length[1]',
        'id_equipe' => 'is_natural_no_zero|max_length[11]',
        'id_usuario' => 'is_natural_no_zero|max_length[11]',
        'status_apontamento_ativo' => 'integer|max_length[1]',
        'tipo_apuracao' => 'exact_length[1]',
        'nivel_apuracao' => 'integer|max_length[1]',
        'id_processo_apuracao' => 'integer|max_length[11]',
        'id_atividade_apuracao' => 'integer|max_length[11]',
        'id_etapa_apuracao' => 'integer|max_length[11]',
        'data_inicio_apuracao' => 'valid_date',
        'data_termino_apuracao' => 'valid_date',
    ];

    public const TIPOS = [
        'E' => 'Equipes',
        'C' => 'Colaboradores',
    ];
    public const STATUS_APONTAMENTO = [
        '1' => 'Ativo',
        '0' => 'Inativo',
    ];
    public const TIPOS_APURACAO = [
        'A' => 'Automático',
        'M' => 'Manual',
    ];
    public const NIVEIS_APURACAO = [
        '1' => 'Processo',
        '2' => 'Atividade',
        '3' => 'Etapa',
    ];

    //--------------------------------------------------------------------

}
