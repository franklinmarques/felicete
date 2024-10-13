<?php

include_once APPPATH . 'entities/Entity.php';

class EiDiretoriaCurso extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_diretoria' => 'int',
        'id_curso' => 'int',
    ];

    //--------------------------------------------------------------------

}
