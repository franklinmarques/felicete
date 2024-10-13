<?php

include_once APPPATH . 'entities/Entity.php';

class KanbanAtividade extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_modelo' => 'int',
        'id_usuario_responsavel' => 'int',
        'nome' => 'string',
        'descricao' => '?string',
        'ordem' => 'int',
        'status' => 'string',
        'id_etapa_atual' => 'int',
        'data_limite' => '?datetime',
        'tempo_estimado' => '?time',
        'tempo_gasto' => '?time',
        'data_criacao' => 'datetime',
        'data_fechamento' => '?datetime',
    ];

    //--------------------------------------------------------------------

}
