<?php

include_once APPPATH . 'entities/Entity.php';

class RequisicaoPessoalAprovador extends Entity
{
    protected $casts = [
        'id_usuario' => 'int',
    ];

    //--------------------------------------------------------------------

}
