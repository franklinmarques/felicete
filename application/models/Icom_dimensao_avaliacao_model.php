<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_dimensao_avaliacao_model extends MY_Model
{
    protected $table = 'icom_dimensoes_avaliacao';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'peso_comportamental_1' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'peso_comportamental_2' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'peso_comportamental_3' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'peso_comportamental_4' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'peso_comportamental_5' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'peso_comportamental_6' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'descricao_comportamental_1' => 'max_length[65535]',
        'descricao_comportamental_2' => 'max_length[65535]',
        'descricao_comportamental_3' => 'max_length[65535]',
        'descricao_comportamental_4' => 'max_length[65535]',
        'descricao_comportamental_5' => 'max_length[65535]',
        'descricao_comportamental_6' => 'max_length[65535]',
        'peso_qualidade_1' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'peso_qualidade_2' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'peso_qualidade_3' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'peso_qualidade_4' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'peso_qualidade_5' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'peso_qualidade_6' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'peso_qualidade_7' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'peso_qualidade_8' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'peso_qualidade_9' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'peso_qualidade_10' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'peso_qualidade_11' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'peso_qualidade_12' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'peso_qualidade_13' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'peso_qualidade_14' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'peso_qualidade_15' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'descricao_qualidade_1' => 'max_length[65535]',
        'descricao_qualidade_2' => 'max_length[65535]',
        'descricao_qualidade_3' => 'max_length[65535]',
        'descricao_qualidade_4' => 'max_length[65535]',
        'descricao_qualidade_5' => 'max_length[65535]',
        'descricao_qualidade_6' => 'max_length[65535]',
        'descricao_qualidade_7' => 'max_length[65535]',
        'descricao_qualidade_8' => 'max_length[65535]',
        'descricao_qualidade_9' => 'max_length[65535]',
        'descricao_qualidade_10' => 'max_length[65535]',
        'descricao_qualidade_11' => 'max_length[65535]',
        'descricao_qualidade_12' => 'max_length[65535]',
        'descricao_qualidade_13' => 'max_length[65535]',
        'descricao_qualidade_14' => 'max_length[65535]',
        'descricao_qualidade_15' => 'max_length[65535]',
        'peso_infraestrutura_1' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'peso_infraestrutura_2' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'peso_infraestrutura_3' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'peso_infraestrutura_4' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'peso_infraestrutura_5' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'peso_infraestrutura_6' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'peso_infraestrutura_7' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'descricao_infraestrutura_1' => 'max_length[65535]',
        'descricao_infraestrutura_2' => 'max_length[65535]',
        'descricao_infraestrutura_3' => 'max_length[65535]',
        'descricao_infraestrutura_4' => 'max_length[65535]',
        'descricao_infraestrutura_5' => 'max_length[65535]',
        'descricao_infraestrutura_6' => 'max_length[65535]',
        'descricao_infraestrutura_7' => 'max_length[65535]',
    ];
    protected $beforeInsert = ['peencherDatasCadastro'];
    protected $beforeUpdate = ['preencherDataEdicao'];

    //--------------------------------------------------------------------

    protected function peencherDatasCadastro($data)
    {
        if (!array_key_exists('data', $data)) {
            return $data;
        }
        $data['data']['created_at'] = date('Y-m-d H:i:s');
        $data['data']['updated_at'] = date('Y-m-d H:i:s');
        return $data;
    }

    //--------------------------------------------------------------------

    protected function preencherDataEdicao($data)
    {
        if (empty($data['result']) or !array_key_exists('data', $data)) {
            return $data;
        }
        $data['data']['updated_at'] = date('Y-m-d H:i:s');
        return $data;
    }
}
