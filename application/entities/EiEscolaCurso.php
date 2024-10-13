<?php

include_once APPPATH . 'entities/Entity.php';

class EiEscolaCurso extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_escola' => 'int',
        'id_curso' => 'int',
        'id_diretoria_curso' => '?int',
    ];

    //--------------------------------------------------------------------

}
