<?php

include_once APPPATH . 'entities/Entity.php';

class PesquisaAvaliado extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_pesquisa' => 'int',
        'id_avaliado' => 'int',
    ];

    //--------------------------------------------------------------------

}
