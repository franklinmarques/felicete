<?php

include_once APPPATH . 'entities/Entity.php';

class Biblioteca extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_usuario' => 'int',
        'tipo' => 'int',
        'categoria' => 'int',
        'titulo' => 'string',
        'descricao' => 'string',
        'link' => 'string',
        'disciplina' => 'string',
        'ano_serie' => 'string',
        'tema_curricular' => 'string',
        'uso' => 'string',
        'licenca' => 'string',
        'produzido_por' => 'string',
        'tags' => 'string',
        'data_cadastro' => 'datetime',
        'data_editado' => 'datetime',
    ];

    //--------------------------------------------------------------------

}
