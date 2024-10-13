<?php

include_once APPPATH . 'entities/Entity.php';

class UsuarioExamePeriodico extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_usuario' => 'int',
        'data_programada' => 'date',
        'data_realizacao' => '?date',
        'data_entrega' => '?date',
        'data_entrega_copia' => '?date',
        'local_exame' => '?string',
        'observacoes' => '?string',
    ];

    //--------------------------------------------------------------------

}
