<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_pagamento_solicitacao_model extends MY_Model
{
    protected $table = 'icom_pagamentos_solicitacoes';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_profissional_alocado' => 'required|is_natural_no_zero|max_length[11]',
        'nota_fiscal' => 'required|max_length[255]',
        'mes_referencia' => 'required|is_natural_no_zero|less_than_equal_to[12]',
        'ano_referencia' => 'required|is_natural_no_zero|max_length[4]',
        'nome_solicitante' => 'max_length[255]',
        'cnpj' => 'max_length[18]',
        'centro_custo' => 'max_length[255]',
        'id_depto_prestador' => 'max_length[255]',
        'tipo_pagamento' => 'in_list[D,I]',
        'total_sessoes' => 'integer|max_length[11]',
        'total_horas' => 'numeric|max_length[11]',
        'valor_total' => 'required|numeric|max_length[11]',
        'data_validacao' => 'valid_date',
        'assinatura_validador' => 'max_length[255]',
        'data_emissao' => 'valid_datetime',
        'assinatura' => 'max_length[255]',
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
