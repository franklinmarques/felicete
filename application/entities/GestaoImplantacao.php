<?php

include_once APPPATH . 'entities/Entity.php';

class GestaoImplantacao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'data_abertura' => 'date',
        'data_encerramento' => '?date',
        'estagio' => 'int',
        'status' => 'string',
        'porcentagem_execucao' => '?float',
        'nome_empresa' => 'string',
    ];

    //--------------------------------------------------------------------

}
