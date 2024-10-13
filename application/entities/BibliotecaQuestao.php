<?php

include_once APPPATH . 'entities/Entity.php';

class BibliotecaQuestao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_pagina' => 'int',
        'id_atividadeperguntas' => 'int',
        'id_usuario' => 'int',
    ];

    //--------------------------------------------------------------------

}
