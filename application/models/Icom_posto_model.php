<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_posto_model extends MY_Model
{
    protected $table = 'icom_postos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_setor' => 'required|is_natural_no_zero|max_length[11]',
        'id_supervisor' => 'is_natural_no_zero|max_length[11]',
        'id_usuario' => 'required|is_natural_no_zero|max_length[11]',
        'id_funcao' => 'required|is_natural_no_zero|max_length[11]',
        'categoria' => 'required|in_list[CLT,MEI]',
        'matricula' => 'integer|max_length[11]',
        'endereco_ip1' => 'valid_ip',
        'endereco_ip2' => 'valid_ip',
        'valor_hora_mei' => 'numeric|max_length[11]',
        'qtde_horas_mei' => 'valid_time',
        'qtde_horas_dia_mei' => 'valid_time',
        'valor_mes_clt' => 'numeric|max_length[11]',
        'qtde_meses_clt' => 'valid_time',
        'qtde_horas_dia_clt' => 'valid_time',
        'dia_semana' => 'max_length[17]',
        'horario_entrada' => 'valid_time',
        'horario_intervalo' => 'valid_time',
        'horario_retorno' => 'valid_time',
        'horario_saida' => 'valid_time',
        'horas_dia' => 'valid_time',
        'minutos_descanso_dia' => 'valid_time',
        'dia_semana_extra_1' => 'max_length[17]',
        'horario_entrada_extra_1' => 'valid_time',
        'horario_intervalo_extra_1' => 'valid_time',
        'horario_retorno_extra_1' => 'valid_time',
        'horario_saida_extra_1' => 'valid_time',
        'horas_dia_extra_1' => 'valid_time',
        'minutos_descanso_dia_extra_1' => 'valid_time',
        'dia_semana_extra_2' => 'max_length[17]',
        'horario_entrada_extra_2' => 'valid_time',
        'horario_intervalo_extra_2' => 'valid_time',
        'horario_retorno_extra_2' => 'valid_time',
        'horario_saida_extra_2' => 'valid_time',
        'horas_dia_extra_2' => 'valid_time',
        'minutos_descanso_dia_extra_2' => 'valid_time',
        'data_edicao' => 'valid_date',
        'tipo_ultimo_evento' => 'in_list[E,S]',
    ];
    protected $beforeInsert = ['atualizarDataEdicao'];
    protected $beforeUpdate = ['atualizarDataEdicao'];
    protected $afterInsert = ['atualizarEnderecoIP'];
    protected $afterUpdate = ['atualizarEnderecoIP'];

    public const CATEGORIAS = [
        'CLT' => 'CLT',
        'MEI' => 'MEI',
    ];
    public const DIAS_SEMANA = [
        '' => 'Período normal',
        '1' => 'Domingo',
        '2' => 'Segunda-feira',
        '3' => 'Terça-feira',
        '4' => 'Quarta-feira',
        '5' => 'Quinta-feira',
        '6' => 'Sexta-feira',
        '7' => 'Sábado',
        'F' => 'Feriado',
        'E' => 'Emenda de feriado',
    ];
    public const DIAS_SEMANA_EXTRA_1 = [
        '1' => 'Domingo',
        '2' => 'Segunda-feira',
        '3' => 'Terça-feira',
        '4' => 'Quarta-feira',
        '5' => 'Quinta-feira',
        '6' => 'Sexta-feira',
        '7' => 'Sábado',
        'F' => 'Feriado',
        'E' => 'Emenda de feriado',
    ];
    public const DIAS_SEMANA_EXTRA_2 = [
        '1' => 'Domingo',
        '2' => 'Segunda-feira',
        '3' => 'Terça-feira',
        '4' => 'Quarta-feira',
        '5' => 'Quinta-feira',
        '6' => 'Sexta-feira',
        '7' => 'Sábado',
        'F' => 'Feriado',
        'E' => 'Emenda de feriado',
    ];

    //--------------------------------------------------------------------

    protected function atualizarDataEdicao($data)
    {
        if (array_key_exists('data', $data) == false) {
            return $data;
        }

        $data['data']['data_edicao'] = date('Y-m-d');

        return $data;
    }

    //--------------------------------------------------------------------

    protected function atualizarEnderecoIP($data)
    {
        if (!$data['result'] or array_key_exists('data', $data) == false) {
            return $data;
        }

        $this->db
            ->set('endereco_ip1', $data['data']['endereco_ip1'])
            ->set('endereco_ip2', $data['data']['endereco_ip2'])
            ->where('id', $data['data']['id_usuario'])
            ->update('usuarios');

        return $data;
    }

}
