<?php

include_once APPPATH . 'entities/Entity.php';

class UsuarioApontamentoHora2 extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_usuario' => 'int',
        'id_old' => '?int',
        'data_hora' => 'datetime',
        'turno_evento' => 'string',
        'numero_turno' => '?int',
        'data_hora_entrada' => 'datetime',
        'tipo_evento_entrada' => 'string',
        'data_hora_saida' => '?datetime',
        'tipo_evento_saida' => '?string',
        'latitude' => '?float',
        'longitude' => '?float',
        'saldo_horas' => '?time',
        'saldo_horas2' => '?time',
        'banco_horas' => '?time',
        'descontos_folha' => '?time',
        'modo_automatico' => '?int',
        'entrada_automatica' => '?int',
        'saida_automatica' => '?int',
        'id_depto' => '?int',
        'id_area' => '?int',
        'id_setor' => '?int',
        'justificativa' => '?string',
        'aceite_justificativa' => '?string',
        'data_aceite' => '?datetime',
        'observacoes_aceite' => '?string',
        'id_usuario_aceite' => '?int',
    ];

    //--------------------------------------------------------------------

}
