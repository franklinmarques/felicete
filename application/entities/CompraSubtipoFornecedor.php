<?php

include_once APPPATH . 'entities/Entity.php';

class CompraSubtipoFornecedor extends Entity
{
    protected $casts = [
        'id' => 'int',
        'nome' => 'string',
    ];

    //--------------------------------------------------------------------

}
