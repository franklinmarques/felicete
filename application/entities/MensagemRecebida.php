<?php

include_once APPPATH . 'entities/Entity.php';

class MensagemRecebida extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_remetente' => 'int',
        'id_destinatario' => 'int',
        'titulo' => '?string',
        'mensagem' => 'string',
        'anexo' => '?string',
        'data_cadastro' => 'datetime',
        'status' => 'int',
    ];

    //--------------------------------------------------------------------

}
