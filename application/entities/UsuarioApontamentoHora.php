<?php

include_once APPPATH . 'entities/Entity.php';

class UsuarioApontamentoHora extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_usuario' => 'int',
        'data_hora' => 'datetime',
        'turno_evento' => 'string',
        'latitude' => '?float',
        'longitude' => '?float',
        'saldo_horas' => '?time',
        'banco_horas' => '?time',
        'descontos_folha' => '?time',
        'modo_cadastramento' => '?string',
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
