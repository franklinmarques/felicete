<?php

include_once APPPATH . 'entities/Entity.php';

/**
 * Class EiUsuarioFrequencia
 */
class EiUsuarioFrequencia extends Entity
{

    protected $casts = [
        'id' => 'int',
        'id_usuario' => 'int',
        'data_evento' => 'date',
        'periodo_atual' => 'int',
        'horario_entrada_1' => '?time',
        'horario_entrada_real_1' => '?datetime',
        'horario_saida_1' => '?time',
        'horario_saida_real_1' => '?datetime',
        'horario_entrada_2' => '?time',
        'horario_entrada_real_2' => '?datetime',
        'horario_saida_2' => '?time',
        'horario_saida_real_2' => '?datetime',
        'horario_entrada_3' => '?time',
        'horario_entrada_real_3' => '?datetime',
        'horario_saida_3' => '?time',
        'horario_saida_real_3' => '?datetime',
        'observacoes' => '?string',
        'avaliacao_justificativa' => '?string',
        'justificativa' => '?string',
        'id_escola' => '?int',
        'alunos' => '?string',
        'status_entrada_1' => '?string',
        'status_entrada_2' => '?string',
        'status_entrada_3' => '?string',
        'status_saida_1' => '?string',
        'status_saida_2' => '?string',
        'status_saida_3' => '?string',
        'automatico_entrada_1' => '?int',
        'automatico_entrada_2' => '?int',
        'automatico_entrada_3' => '?int',
        'automatico_saida_1' => '?int',
        'automatico_saida_2' => '?int',
        'automatico_saida_3' => '?int',
    ];

    //--------------------------------------------------------------------

}
