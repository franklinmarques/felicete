<?php

include_once APPPATH . 'entities/Entity.php';

class EadPilulaConhecimento extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_curso' => 'int',
        'id_pilula_conhecimento_area' => '?int',
        'publico' => 'int',
    ];

    //--------------------------------------------------------------------

}
