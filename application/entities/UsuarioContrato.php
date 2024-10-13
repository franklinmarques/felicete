<?php

include_once APPPATH . 'entities/Entity.php';

class UsuarioContrato extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_usuario' => 'int',
        'data_assinatura' => 'date',
        'id_depto' => 'int',
        'id_area' => 'int',
        'id_setor' => 'int',
        'id_cargo' => 'int',
        'id_funcao' => 'int',
        'contrato' => '?string',
        'valor_posto' => 'float',
        'conversor_dia' => '?float',
        'conversor_hora' => '?float',
    ];

    //--------------------------------------------------------------------

}
