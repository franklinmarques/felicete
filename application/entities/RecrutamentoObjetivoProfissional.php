<?php

include_once APPPATH . 'entities/Entity.php';

class RecrutamentoObjetivoProfissional extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_usuario' => 'int',
        'objetivos' => 'string',
        'areas_interesse' => 'string',
        'pretensao_salarial' => '?float',
    ];

    //--------------------------------------------------------------------

}
