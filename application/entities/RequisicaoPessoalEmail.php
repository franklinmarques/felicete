<?php

include_once APPPATH . 'entities/Entity.php';

class RequisicaoPessoalEmail extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => '?int',
        'colaborador' => 'string',
        'email' => 'string',
        'tipo_usuario' => 'int',
        'tipo_email' => '?int',
    ];

    //--------------------------------------------------------------------

}
