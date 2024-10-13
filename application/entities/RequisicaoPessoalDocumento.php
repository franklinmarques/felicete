<?php

include_once APPPATH . 'entities/Entity.php';

class RequisicaoPessoalDocumento extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_candidato' => 'int',
        'nome_arquivo' => 'string',
        'tipo_arquivo' => 'string',
        'data_upload' => 'datetime',
    ];

    //--------------------------------------------------------------------

}
