<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_parametro_quantitativo_model extends MY_Model
{
    protected $table = 'icom_parametros_quantitativos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'titulo' => 'max_length[255]',
        'posicao' => 'required_with[titulo]|integer|max_length[11]',
        'tipo' => 'required_with[titulo]',
        'grau' => 'required_with[titulo]|integer|greater_than_equal_to[-1]|less_than_equal_to[1]',
        'range_0' => 'required_with[fator_0]|max_length[255]',
        'fator_0' => 'required_with[range_0]|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'range_1' => 'required_with[fator_1]|max_length[255]',
        'fator_1' => 'required_with[range_1]|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'range_2' => 'required_with[fator_2]|max_length[255]',
        'fator_2' => 'required_with[range_2]|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'range_3' => 'required_with[fator_3]|max_length[255]',
        'fator_3' => 'required_with[range_3]|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'range_4' => 'required_with[fator_4]|max_length[255]',
        'fator_4' => 'required_with[range_4]|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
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
