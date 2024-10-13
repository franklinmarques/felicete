<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_faturamento_solicitacao_model extends MY_Model
{
    protected $table = 'icom_faturamentos_solicitacoes';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_cliente' => 'required|is_natural_no_zero|max_length[11]',
        'conta_corrente' => 'max_length[255]',
        'mes_referencia' => 'required|is_natural_no_zero|less_than_equal_to[12]',
        'ano_referencia' => 'required|is_natural_no_zero|max_length[4]',
        'cnpj' => 'max_length[18]',
        'endereco' => 'max_length[255]',
        'telefone' => 'max_length[255]',
        'email' => 'valid_email|max_length[255]',
        'contato' => 'max_length[255]',
        'condicoes_pagamento' => 'max_length[255]',
        'centro_custo' => 'max_length[255]',
        'total_sessoes' => 'required|integer|max_length[11]',
        'valor_total' => 'required|numeric|max_length[11]',
        'data_validacao' => 'valid_date',
        'valor_hora_contratado' => 'numeric|max_length[11]',
        'valor_minutos_excedidos' => 'numeric|max_length[11]',
        'qtde_horas_contratadas' => 'numeric|max_length[11]',
        'qtde_minutos_excedentes' => 'numeric|max_length[11]',
        'valor_faturamento_excedente' => 'numeric|max_length[11]',
        'assinatura_validador' => 'max_length[255]',
        'telefone_validador' => 'max_length[255]',
        'email_validador' => 'max_length[255]',
        'data_emissao' => 'valid_datetime',
        'assinatura' => 'max_length[255]',
        'observacoes' => 'max_length[255]',
        'bloqueado' => 'is_natural_no_zero|less_than[2]',
    ];
    protected $beforeInsert = ['setDataEmissao'];

    //--------------------------------------------------------------------

    protected function setDataEmissao($data)
    {
        if (array_key_exists('data', $data) === false) {
            return $data;
        }

        $data['data']['data_emissao'] = date('Y-m-d H:i:s');

        return $data;
    }

}
