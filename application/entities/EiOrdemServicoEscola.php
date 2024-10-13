<?php

include_once APPPATH . 'entities/Entity.php';

class EiOrdemServicoEscola extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_ordem_servico' => 'int',
        'id_escola' => 'int',
    ];

    //--------------------------------------------------------------------

}
