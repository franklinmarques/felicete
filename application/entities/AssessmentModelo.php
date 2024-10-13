<?php

include_once APPPATH . 'entities/Entity.php';

class AssessmentModelo extends Entity
{
    protected $casts = [
        'id' => 'int',
        'nome' => 'string',
        'id_empresa' => 'int',
        'tipo' => 'string',
        'tipo_old' => 'string',
        'observacoes' => '?string',
        'instrucoes' => '?string',
        'aleatorizacao' => '?string',
    ];

    //--------------------------------------------------------------------

}
