<?php

include_once APPPATH . 'entities/Entity.php';

class CdFrequencia extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_matriculado' => 'int',
        'data' => 'date',
        'status' => '?string',
    ];

    //--------------------------------------------------------------------

}
