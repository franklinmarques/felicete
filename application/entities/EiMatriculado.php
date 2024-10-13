<?php

include_once APPPATH . 'entities/Entity.php';

class EiMatriculado extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_alocacao_escola' => 'int',
        'id_os_aluno' => '?int',
        'id_aluno' => '?int',
        'aluno' => 'string',
        'id_aluno_curso' => '?int',
        'id_curso' => '?int',
        'curso' => '?string',
        'id_disciplina' => '?int',
        'disciplina' => '?string',
        'hipotese_diagnostica' => '?string',
        'modulo' => 'string',
        'status' => 'string',
        'data_inicio' => '?date',
        'data_termino' => '?date',
        'data_recesso' => '?date',
        'media_semestral' => '?float',
    ];

    //--------------------------------------------------------------------

}
