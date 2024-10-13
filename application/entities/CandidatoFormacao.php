<?php

include_once APPPATH . 'entities/Entity.php';

class CandidatoFormacao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_candidato' => 'int',
        'id_escolaridade' => 'int',
        'curso' => '?string',
        'tipo' => '?string',
        'instituicao' => 'string',
        'ano_conclusao' => '?int',
        'concluido' => 'int',
    ];

    //--------------------------------------------------------------------

}
