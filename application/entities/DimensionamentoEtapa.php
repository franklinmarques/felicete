<?php

include_once APPPATH . 'entities/Entity.php';

class DimensionamentoEtapa extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_atividade' => 'int',
        'nome' => 'string',
        'grau_complexidade' => '?int',
        'tipo_atividade' => '?int',
        'tamanho_item' => '?int',
        'peso_item' => '?float',
    ];

    //--------------------------------------------------------------------

}
