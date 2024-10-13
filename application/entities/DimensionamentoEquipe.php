<?php

include_once APPPATH . 'entities/Entity.php';

class DimensionamentoEquipe extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_depto' => '?int',
        'id_area' => '?int',
        'id_setor' => '?int',
        'nome' => 'string',
        'total_componentes' => 'int',
    ];

    //--------------------------------------------------------------------

}
