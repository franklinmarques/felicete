<?php

include_once APPPATH . 'entities/Entity.php';

class EadCursoAlternativa extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_questao' => 'int',
        'alternativa' => 'string',
        'peso' => 'int',
        'id_copia' => '?int',
    ];

    //--------------------------------------------------------------------

}
