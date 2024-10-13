<?php

include_once APPPATH . 'entities/Entity.php';

class AnaliseGeAtratividade extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_produto' => 'int',
        'nome' => 'string',
        'peso' => '?int',
        'classificacao' => '?int',
        'indice_relativo' => '?float',
        'indice_padrao' => '?int',
    ];

    //--------------------------------------------------------------------

}
