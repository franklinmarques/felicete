<?php

include_once APPPATH . 'entities/Entity.php';

class EiApontamento extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_alocado' => 'int',
        'data' => 'date',
        'id_horario' => '?int',
        'periodo' => '?int',
        'horario_inicio' => '?time',
        'status' => 'string',
        'id_usuario' => '?int',
        'id_alocado_sub1' => '?int',
        'id_alocado_sub2' => '?int',
        'horario_entrada_1' => '?datetime',
        'horario_saida_1' => '?datetime',
        'substituto_horario_1' => '?int',
        'horario_entrada_2' => '?datetime',
        'horario_saida_2' => '?datetime',
        'substituto_horario_2' => '?int',
        'horario_entrada_3' => '?datetime',
        'horario_saida_3' => '?datetime',
        'substituto_horario_3' => '?int',
        'desconto' => '?time',
        'desconto_1' => '?time',
        'desconto_2' => '?time',
        'desconto_3' => '?time',
        'desconto_sub1' => '?time',
        'desconto_sub2' => '?time',
        'observacoes' => '?string',
        'ocorrencia_cuidador_aluno' => '?string',
        'ocorrencia_professor' => '?string',
        'criado_em' => '?time',
        'atualizado_em' => '?time',
    ];

    //--------------------------------------------------------------------

}
