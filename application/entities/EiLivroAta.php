<?php

include_once APPPATH . 'entities/Entity.php';

class EiLivroAta extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_usuario_frequencia' => 'int',
        'id_usuario' => 'int',
        'data' => 'date',
        'periodo' => '?int',
        'data_inicio_periodo' => '?date',
        'data_termino_periodo' => '?date',
        'profissional' => '?string',
        'alunos' => '?string',
        'curso' => '?string',
        'modulo' => '?string',
        'escola' => '?string',
        'atividades_realizadas' => '?string',
        'dificuldades_encontradas' => '?string',
        'sugestoes_observacoes' => '?string',
        'id_alocado' => '?int',
    ];

    //--------------------------------------------------------------------

}
