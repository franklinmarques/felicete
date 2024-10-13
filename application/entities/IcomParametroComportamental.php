<?php

include_once APPPATH . 'entities/Entity.php';

class IcomParametroComportamental extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'titulo' => '?string',
        'posicao' => 'int',
        'range_0' => '?string',
        'fator_0' => '?float',
        'range_1' => '?string',
        'fator_1' => '?float',
        'range_2' => '?string',
        'fator_2' => '?float',
        'range_3' => '?string',
        'fator_3' => '?float',
        'range_4' => '?string',
        'fator_4' => '?float',
    ];

    //--------------------------------------------------------------------

}
