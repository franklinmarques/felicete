<?php

include_once APPPATH . 'entities/Entity.php';

class EmailAvaliacao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_avaliacao' => 'int',
        'texto_inicio' => 'string',
        'texto_cobranca' => 'string',
        'texto_fim' => 'string',
    ];

    //--------------------------------------------------------------------

}
