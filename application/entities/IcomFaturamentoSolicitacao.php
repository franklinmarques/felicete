<?php

include_once APPPATH . 'entities/Entity.php';

class IcomFaturamentoSolicitacao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_cliente' => 'int',
        'conta_corrente' => '?string',
        'mes_referencia' => 'int',
        'ano_referencia' => 'int',
        'cnpj' => '?string',
        'endereco' => '?string',
        'telefone' => '?string',
        'email' => '?string',
        'contato' => '?string',
        'email_secundario' => '?string',
        'contato_secundario' => '?string',
        'condicoes_pagamento' => '?string',
        'centro_custo' => '?string',
        'total_sessoes' => 'int',
        'valor_total' => 'float',
        'data_validacao' => '?date',
        'valor_hora_contratado' => '?float',
        'valor_minutos_excedidos' => '?float',
        'qtde_horas_contratadas' => '?float',
        'qtde_minutos_excedentes' => '?float',
        'valor_faturamento_excedente' => '?float',
        'assinatura_validador' => '?string',
        'telefone_validador' => '?string',
        'email_validador' => '?string',
        'data_emissao' => '?datetime',
        'assinatura' => '?string',
        'observacoes' => '?string',
        'bloqueado' => '?int',
    ];

    //--------------------------------------------------------------------

}
