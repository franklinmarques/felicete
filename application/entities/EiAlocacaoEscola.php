<?php

include_once APPPATH . 'entities/Entity.php';

class EiAlocacaoEscola extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_alocacao' => 'int',
        'id_os_escola' => '?int',
        'id_escola' => '?int',
        'codigo' => '?int',
        'escola' => 'string',
        'municipio' => 'string',
        'ordem_servico' => 'string',
        'contrato' => 'string',
    ];

    //--------------------------------------------------------------------

}
