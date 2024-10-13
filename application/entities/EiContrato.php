<?php

include_once APPPATH . 'entities/Entity.php';

class EiContrato extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_cliente' => 'int',
        'contrato' => 'string',
        'data_inicio' => 'date',
        'data_termino' => 'date',
        'minutos_tolerancia_entrada_saida' => '?int',
        'horario_padrao_banda_morta' => '?int',
        'data_reajuste1' => '?date',
        'indice_reajuste1' => '?float',
        'data_reajuste2' => '?date',
        'indice_reajuste2' => '?float',
        'data_reajuste3' => '?date',
        'indice_reajuste3' => '?float',
        'data_reajuste4' => '?date',
        'indice_reajuste4' => '?float',
        'data_reajuste5' => '?date',
        'indice_reajuste5' => '?float',
    ];

    //--------------------------------------------------------------------

}
