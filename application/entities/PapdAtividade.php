<?php

include_once APPPATH . 'entities/Entity.php';

class PapdAtividade extends Entity
{
    protected $casts = [
        'id' => 'int',
        'nome' => 'string',
        'valor' => 'float',
        'id_instituicao' => 'int',
    ];

    //--------------------------------------------------------------------

}
