<?php

include_once APPPATH . 'entities/Entity.php';

class IcomSpTelefoneEmergencial extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome_servico' => 'string',
        'id_estado' => 'int',
        'id_municipio' => 'int',
        'localidade' => 'string',
        'codigo_numerico' => 'int',
        'nome_prestadora' => 'string',
        'codigo_tridigito' => 'int',
        'telefone_1' => 'string',
        'telefone_alternativo_1' => '?string',
        'telefone_alternativo_2' => '?string',
    ];

    //--------------------------------------------------------------------

}
