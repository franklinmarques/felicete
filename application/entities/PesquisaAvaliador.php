<?php

include_once APPPATH . 'entities/Entity.php';

class PesquisaAvaliador extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_pesquisa' => 'int',
        'id_avaliador' => 'int',
        'id_avaliado' => '?int',
        'data_acesso' => '?datetime',
        'data_finalizacao' => '?datetime',
        'estilo_personalidade_majoritario' => '?string',
        'estilo_personalidade_secundario' => '?string',
        'laudo_comportamental_padrao' => '?string',
    ];

    //--------------------------------------------------------------------

}
