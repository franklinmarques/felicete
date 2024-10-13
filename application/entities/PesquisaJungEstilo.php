<?php

include_once APPPATH . 'entities/Entity.php';

class PesquisaJungEstilo extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'laudo_comportamental_padrao' => '?string',
        'perfil_preponderante' => 'string',
        'atitude_primaria' => 'string',
        'atitude_secundaria' => 'string',
    ];

    //--------------------------------------------------------------------

}
