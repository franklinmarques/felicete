<?php

include_once APPPATH . 'entities/Entity.php';

class RecrutamentoAlternativa extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_modelo' => 'int',
        'id_pergunta' => '?int',
        'alternativa' => 'string',
        'peso' => '?string',
    ];

    //--------------------------------------------------------------------

}
