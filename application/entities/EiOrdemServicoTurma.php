<?php

include_once APPPATH . 'entities/Entity.php';

class EiOrdemServicoTurma extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_os_aluno' => 'int',
        'id_os_horario' => 'int',
    ];

    //--------------------------------------------------------------------

}
