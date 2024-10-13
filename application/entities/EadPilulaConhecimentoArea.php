<?php

include_once APPPATH . 'entities/Entity.php';

class EadPilulaConhecimentoArea extends Entity
{
    protected $casts = [
        'id' => 'int',
        'nome' => 'string',
    ];

    //--------------------------------------------------------------------

}
