<?php

include_once APPPATH . 'entities/Entity.php';

class Geolocalizacao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'local' => '?string',
        'endereco' => '?string',
        'numero' => '?int',
        'bairro' => '?string',
        'id_cidade' => '?int',
        'id_estado' => '?int',
        'latitude' => '?string',
        'longitude' => '?string',
        'email' => '?string',
        'usuario' => '?string',
        'senha' => '?string',
        'ativo' => '?int',
    ];

    //--------------------------------------------------------------------

}
