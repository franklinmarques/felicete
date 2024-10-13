<?php

include_once APPPATH . 'entities/Entity.php';

class PapdAtendimento extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_usuario' => 'int',
        'id_paciente' => 'int',
        'id_atividade' => 'int',
        'data_atendimento' => 'datetime',
    ];

    //--------------------------------------------------------------------

}
