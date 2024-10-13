<?php

include_once APPPATH . 'entities/Entity.php';

class DimensionamentoItem extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_etapa' => 'int',
        'nome' => 'string',
        'descricao' => '?string',
        'unidade_medida' => '?string',
        'valor' => '?float',
    ];

    //--------------------------------------------------------------------

}
