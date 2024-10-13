<?php

include_once APPPATH . 'entities/Entity.php';

class AnaliseEfeAmbiente extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_analise' => 'int',
        'status' => 'int',
        'risco_oportunidade' => 'string',
        'peso' => '?int',
        'impacto' => '?int',
        'probabilidade_ocorrencia' => '?int',
        'resultado' => '?float',
    ];

    //--------------------------------------------------------------------

}
