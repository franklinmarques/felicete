<?php

include_once APPPATH . 'entities/Entity.php';

class IcomProduto extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_setor' => 'int',
        'codigo' => 'string',
        'nome' => 'string',
        'tipo' => 'string',
        'dupla' => '?int',
        'preco' => 'decimal',
        'custo' => '?decimal',
        'tipo_cobranca' => 'string',
        'centro_custo' => '?string',
        'complementos' => '?string',
    ];

    //--------------------------------------------------------------------

}
