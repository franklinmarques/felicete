<?php

include_once APPPATH . 'entities/Entity.php';

class EiMatriculadoTurma extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_matriculado' => 'int',
        'id_alocado_horario' => 'int',
    ];

    //--------------------------------------------------------------------

}
