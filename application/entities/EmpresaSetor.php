<?php

include_once APPPATH . 'entities/Entity.php';

class EmpresaSetor extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_area' => '?int',
        'nome' => 'string',
        'cnpj' => '?string',
    ];

    //--------------------------------------------------------------------

}
