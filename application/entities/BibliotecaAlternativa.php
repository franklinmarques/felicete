<?php

include_once APPPATH . 'entities/Entity.php';

class BibliotecaAlternativa extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_questao' => 'int',
        'alternativa' => 'string',
        'peso' => 'int',
    ];

    //--------------------------------------------------------------------

}
