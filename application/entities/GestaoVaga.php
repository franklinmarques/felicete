<?php

include_once APPPATH . 'entities/Entity.php';

class GestaoVaga extends Entity
{
    protected $casts = [
        'codigo' => 'int',
        'id_empresa' => 'int',
        'data_abertura' => 'date',
        'status' => 'int',
        'id_requisicao_pessoal' => 'int',
        'id_cargo' => 'int',
        'id_funcao' => 'int',
        'formacao_minima' => '?int',
        'formacao_especifica_minima' => '?string',
        'perfil_profissional_desejado' => '?string',
        'quantidade' => 'int',
        'estado_vaga' => '?string',
        'cidade_vaga' => '?string',
        'bairro_vaga' => '?string',
        'tipo_vinculo' => 'int',
        'remuneracao' => 'float',
        'beneficios' => '?string',
        'horario_trabalho' => '?string',
        'contato_selecionador' => '?string',
    ];

    //--------------------------------------------------------------------

}
