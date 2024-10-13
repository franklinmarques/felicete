<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ei_mapa_visitacao_model extends MY_Model
{
    protected $table = 'ei_mapa_visitacoes';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_mapa_unidade' => 'required|is_natural_no_zero|max_length[11]',
        'tipo_atividade' => 'max_length[14]',
        'data_visita' => 'required|valid_date',
        'data_visita_anterior' => 'valid_date',
        'id_supervisor_visitante' => 'is_natural_no_zero|max_length[11]',
        'supervisor_visitante' => 'max_length[255]',
        'cliente' => 'integer|max_length[11]',
        'municipio' => 'max_length[255]',
        'escola' => 'max_length[255]',
        'unidade_visitada' => 'integer|max_length[11]',
        'prestadores_servicos_tratados' => 'max_length[255]',
        'coordenador_responsavel' => 'integer|max_length[11]',
        'motivo_visita' => 'integer|max_length[1]',
        'gastos_materiais' => 'decimal|max_length[11]',
        'sumario_visita' => 'max_length[4294967295]',
        'observacoes' => 'max_length[4294967295]',
    ];

    public const TIPOS_ATIVIDADES = [
        'escola' => 'Visita escola',
        'cliente' => 'Visita cliente',
        'presencial' => 'Reunião presencial',
        'online' => 'Reunião online',
        'administrativa' => 'Atividade administrativa',
        'outra' => 'Outras',
    ];
    public const MOTIVOS_ATIVIDADES = [
        '1' => 'Visita realizada',
        '2' => 'Visita programada',
        '3' => 'Solicitação da unidade',
        '4' => 'Solicitação de materiais',
        '5' => 'Processo seletivo',
        '6' => 'Ocorrência com aluno',
        '7' => 'Ocorrência com funcionário',
        '8' => 'Ocorrência na escola',
        '9' => 'Atividades administrativas',
    ];

    //--------------------------------------------------------------------

}
