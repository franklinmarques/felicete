<?php

include_once APPPATH . 'entities/Entity.php';

class EadPilulaConhecimentoColaborador extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_pilula_conhecimento' => 'int',
        'id_usuario' => 'int',
    ];

    //--------------------------------------------------------------------

}
