<?php

include_once APPPATH . 'entities/Entity.php';

class PapdMedicao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'ano' => 'int',
        'mes' => 'int',
        'total_pacientes_cadastrados' => 'int',
        'total_pacientes_inativos' => 'int',
        'total_pacientes_monitorados' => 'int',
    ];

    //--------------------------------------------------------------------

}
