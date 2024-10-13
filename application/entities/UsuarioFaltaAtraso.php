<?php

include_once APPPATH . 'entities/Entity.php';

class UsuarioFaltaAtraso extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_usuario' => 'int',
        'id_colaborador' => '?int',
        'id_depto' => 'int',
        'id_area' => 'int',
        'id_setor' => 'int',
        'data' => 'date',
        'falta' => '?int',
        'horas_atraso' => '?time',
        'id_colaborador_sub' => '?int',
        'status' => 'string',
        'observacoes' => '?string',
    ];

    //--------------------------------------------------------------------

}
