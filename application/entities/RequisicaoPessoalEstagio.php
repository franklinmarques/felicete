<?php

include_once APPPATH . 'entities/Entity.php';

class RequisicaoPessoalEstagio extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'destino_email' => 'string',
        'email_responsavel' => 'string',
        'mensagem' => '?string',
    ];

    //--------------------------------------------------------------------

}
