<?php

include_once APPPATH . 'entities/Entity.php';

class IcomCliente extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'nome_fantasia' => '?string',
        'cnpj' => '?string',
        'data_vencimento_contrato' => '?date',
        'tipo' => 'string',
        'centro_custo' => '?string',
        'condicoes_pagamento' => '?string',
        'valor_contratual_mensal' => '?float',
        'valor_minutos_excedidos' => '?float',
        'qtde_horas_contratadas' => '?float',
        'endereco' => '?string',
        'observacoes' => '?string',
        'contato_principal' => '?string',
        'telefone_contato_principal' => '?string',
        'email_contato_principal' => '?string',
        'cargo_contato_principal' => '?string',
        'contato_secundario' => '?string',
        'telefone_contato_secundario' => '?string',
        'email_contato_secundario' => '?string',
        'cargo_contato_secundario' => '?string',
    ];

    //--------------------------------------------------------------------

}
