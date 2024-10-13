<?php

include_once APPPATH . 'entities/Entity.php';

class DimensionamentoEquipeMembro extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_equipe' => 'int',
        'id_usuario' => 'int',
    ];

    //--------------------------------------------------------------------

}
