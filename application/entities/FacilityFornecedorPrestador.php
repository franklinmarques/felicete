<?php

include_once APPPATH . 'entities/Entity.php';

class FacilityFornecedorPrestador extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'tipo' => 'int',
        'id_subtipo' => 'int',
        'vinculo' => '?int',
        'pessoa_contato' => '?string',
        'telefone' => '?string',
        'email' => '?string',
        'status' => 'int',
    ];

    //--------------------------------------------------------------------

}
