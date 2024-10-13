<?php

include_once APPPATH . 'entities/Entity.php';

class PapdHipoteseDiagnostica extends Entity
{
    protected $casts = [
        'id' => 'int',
        'nome' => 'string',
        'id_instituicao' => 'int',
    ];

    //--------------------------------------------------------------------

}
