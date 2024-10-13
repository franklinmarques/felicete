<?php

include_once APPPATH . 'entities/Entity.php';

class IcomAlocadoFeedback extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_alocado' => 'int',
        'id_usuario_orientador' => '?int',
        'nome_usuario_orientador' => 'string',
        'data' => 'date',
        'descricao' => '?string',
        'avaliacao_desempenho' => '?string',
        'plano_desenvolimento_melhorias' => '?string',
        'resultado' => '?string',
        'comportamental_1' => '?float',
        'comportamental_2' => '?float',
        'comportamental_3' => '?float',
        'comportamental_4' => '?float',
        'comportamental_5' => '?float',
        'comportamental_6' => '?float',
        'qualidade_1' => '?float',
        'qualidade_2' => '?float',
        'qualidade_3' => '?float',
        'qualidade_4' => '?float',
        'qualidade_5' => '?float',
        'qualidade_6' => '?float',
        'qualidade_7' => '?float',
        'qualidade_8' => '?float',
        'qualidade_9' => '?float',
        'qualidade_10' => '?float',
        'qualidade_11' => '?float',
        'qualidade_12' => '?float',
        'qualidade_13' => '?float',
        'qualidade_14' => '?float',
        'qualidade_15' => '?float',
        'infraestrutura_1' => '?float',
        'infraestrutura_2' => '?float',
        'infraestrutura_3' => '?float',
        'infraestrutura_4' => '?float',
        'infraestrutura_5' => '?float',
        'infraestrutura_6' => '?float',
        'infraestrutura_7' => '?float',
        'quantitiativo_1' => '?string',
        'quantitiativo_2' => '?string',
        'quantitiativo_3' => '?string',
        'quantitiativo_4' => '?string',
        'quantitiativo_5' => '?string',
        'quantitiativo_6' => '?string',
        'quantitiativo_7' => '?string',
        'desempenho_cp' => '?float',
        'desempenho_mq' => '?float',
        'desempenho_dq' => '?float',
        'desempenho_global' => '?float',
    ];

    //--------------------------------------------------------------------

}
