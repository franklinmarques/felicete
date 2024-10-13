<?php

include_once APPPATH . 'entities/Entity.php';

class EadCursoQuestao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'nome' => 'string',
        'id_pagina' => 'int',
        'tipo' => '?string',
        'conteudo' => '?string',
        'feedback_correta' => '?string',
        'feedback_incorreta' => '?string',
        'observacoes' => '?string',
        'aleatorizacao' => '?string',
        'id_biblioteca' => '?int',
        'id_copia' => '?int',
    ];

    //--------------------------------------------------------------------

}
