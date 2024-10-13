<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_sessao_pagamento_model extends MY_Model
{
    protected $table = 'icom_sessoes_pagamentos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_profissional' => 'required|is_natural_no_zero|max_length[11]',
        'id_cliente' => 'required|is_natural_no_zero|max_length[11]',
        'id_produto' => 'required|is_natural_no_zero|max_length[11]',
        'ano' => 'is_natural_no_zero|max_length[4]',
        'mes' => 'required|is_natural_no_zero|less_than_equal_to[12]',
        'valor_total' => 'required|numeric|max_length[11]',
        'valor_pagamento' => 'numeric|max_length[11]',
        'valor_residuo' => 'numeric|max_length[11]',
        'data_pagamento' => 'valid_date',
        'status' => 'in_list[Aberto,Parcial,Quitado]',
        'observacoes' => 'max_length[65535]',
    ];
    protected $beforeInsert = ['setDataAtualizacao', 'setDataCriacao'];
    protected $beforeUpdate = ['setDataAtualizacao'];

    public const STATUS = [
        'Aberto' => 'Aberto',
        'Parcial' => 'Parcial',
        'Quitado' => 'Quitado',
    ];

    //--------------------------------------------------------------------

    protected function setDataCriacao($data)
    {
        if (array_key_exists('data', $data) === false) {
            return $data;
        }

        $data['data']['created_at'] = date('Y-m-d H:i:s');

        return $data;
    }

    protected function setDataAtualizacao($data)
    {
        if (array_key_exists('data', $data) === false) {
            return $data;
        }

        $data['data']['updated_at'] = date('Y-m-d H:i:s');

        return $data;
    }
}
