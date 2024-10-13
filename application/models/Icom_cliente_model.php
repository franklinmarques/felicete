<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_cliente_model extends MY_Model
{
    protected $table = 'icom_clientes';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'nome_fantasia' => 'max_length[255]',
        'cpf' => 'max_length[18]',
        'data_vencimento_contrato' => 'valid_date',
//        'tipo' => 'in_list[I,L,M]',
        'banco' => 'max_length[255]',
        'agencia' => 'max_length[255]',
        'conta' => 'max_length[255]',
        'centro_custo' => 'max_length[25]',
        'condicoes_pagamento' => 'max_length[255]',
        'valor_contratual_mensal' => 'numeric|max_length[11]',
        'valor_minutos_excedidos' => 'numeric|max_length[11]',
        'qtde_horas_contratadas' => 'numeric|max_length[11]',
        'endereco' => 'max_length[255]',
        'observacoes' => 'max_length[65535]',
        'contato_principal' => 'max_length[255]',
        'telefone_contato_principal' => 'required|max_length[255]',
        'email_contato_principal' => 'valid_email|max_length[255]',
        'cargo_contato_principal' => 'max_length[50]',
        'contato_secundario' => 'max_length[255]',
        'telefone_contato_secundario' => 'max_length[255]',
        'email_contato_secundario' => 'valid_email|max_length[255]',
        'cargo_contato_secundario' => 'max_length[50]',
    ];

    public const TIPOS = [
        '1' => 'Ativo',
        '0' => 'Inativo',
        '2' => 'Suspenso',
//        'I' => 'ICOM',
//        'L' => 'Libras',
//        'M' => 'ICOM + Libras',
    ];

    //--------------------------------------------------------------------

}
