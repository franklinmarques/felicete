<?php

include_once APPPATH . 'entities/Entity.php';

class AnaliseLucratividadeAmbiente extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_analise' => 'int',
        'nome' => 'string',
        'categoria' => 'string',
        'nivel' => 'int',
        'potencial_valor' => '?decimal',
    ];

    //--------------------------------------------------------------------

}
