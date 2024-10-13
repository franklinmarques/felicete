<?php

include_once APPPATH . 'entities/Entity.php';

class EiAlunoTurma extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_semestre' => 'int',
        'id_disciplina' => 'int',
        'id_cuidador' => '?int',
        'dia_semana' => '?int',
        'hora_inicio' => '?time',
        'hora_termino' => '?time',
        'periodo' => '?string',
        'nota' => '?float',
    ];

    //--------------------------------------------------------------------

}
