<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_alocado_model extends MY_Model
{
    protected $table = 'icom_alocados';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_alocacao' => 'required|is_natural_no_zero|max_length[11]',
        'id_usuario' => 'is_natural_no_zero|max_length[11]',
        'nome_usuario' => 'required|max_length[255]',
        'id_funcao' => 'is_natural_no_zero|max_length[11]',
        'matricula' => 'integer|max_length[11]',
        'categoria' => 'required|in_list[CLT,MEI]',
        'nota_fiscal_pagto' => 'max_length[255]',
        'data_emissao_pagto' => 'valid_date',
        'codigo_alfa_pagto' => 'max_length[100]',
        'status_pagto' => 'numeric|max_length[1]',
        'justificativa_pagto' => 'max_length[255]',
        'data_liberacao_pagto' => 'valid_date',
        'data_emissao_nota' => 'valid_date',
        'data_aprovacao_pagto' => 'valid_datetime',
        'id_usuario_aprovador_pagto' => 'is_natural_no_zero|max_length[11]',
        'nome_aprovador_pagto' => 'max_length[255]',
        'observacoes_pagto' => 'max_length[65535]',
        'qtde_horas_pagto' => 'valid_time',
        'valor_total_pagto' => 'numeric|max_length[11]',
        'valor_hora_mei' => 'decimal|max_length[11]',
        'qtde_horas_mei' => 'valid_time',
        'qtde_horas_dia_mei' => 'valid_time',
        'valor_mes_clt' => 'numeric|max_length[11]',
        'qtde_meses_clt' => 'valid_time',
        'qtde_horas_dia_clt' => 'valid_time',
        'horario_entrada' => 'valid_time',
        'horario_intervalo' => 'valid_time',
        'horario_retorno' => 'valid_time',
        'horario_saida' => 'valid_time',
        'desconto_folha' => 'max_length[10]',
        'comprometimento' => 'numeric|less_than_equal_to[1]',
        'pontualidade' => 'numeric|less_than_equal_to[1]',
        'comportamental_1' => 'numeric|less_than_equal_to[1]',
        'comportamental_2' => 'numeric|less_than_equal_to[1]',
        'comportamental_3' => 'numeric|less_than_equal_to[1]',
        'comportamental_4' => 'numeric|less_than_equal_to[1]',
        'comportamental_5' => 'numeric|less_than_equal_to[1]',
        'comportamental_6' => 'numeric|less_than_equal_to[1]',
        'script' => 'is_natural_no_zero|less_than_equal_to[5]',
        'simpatia' => 'is_natural_no_zero|less_than_equal_to[5]',
        'empatia' => 'is_natural_no_zero|less_than_equal_to[5]',
        'postura' => 'is_natural_no_zero|less_than_equal_to[5]',
        'ferramenta' => 'is_natural_no_zero|less_than_equal_to[5]',
        'tradutorio' => 'is_natural_no_zero|less_than_equal_to[5]',
        'linguistico' => 'is_natural_no_zero|less_than_equal_to[5]',
        'neutralidade' => 'is_natural_no_zero|less_than_equal_to[5]',
        'discricao' => 'is_natural_no_zero|less_than_equal_to[5]',
        'fidelidade' => 'is_natural_no_zero|less_than_equal_to[5]',
        'tempo_medio' => 'valid_time',
        'qtde_atendidas' => 'integer|max_length[11]',
        'qtde_recusadas' => 'integer|max_length[11]',
        'taxa_ocupacao' => 'numeric|max_length[7]',
        'taxa_absenteismo' => 'numeric|max_length[7]',
        'qtde_reclamacoes' => 'integer|max_length[11]',
        'extra_1' => 'is_natural_no_zero|less_than_equal_to[5]',
        'extra_2' => 'is_natural_no_zero|less_than_equal_to[5]',
        'extra_3' => 'is_natural_no_zero|less_than_equal_to[5]',
        'feedback' => 'max_length[65535]',
    ];
    protected $beforeDelete = ['restaurarSaldoBancoHoras'];
    protected $afterDelete = ['atualizarSaldoBancoHoras'];

    public const CATEGORIAS = [
        'CLT' => 'CLT',
        'MEI' => 'MEI',
    ];
    public const STATUS_PAGTO = [
        '' => 'Validar valor',
        '1' => 'Eu concordo com o valor a ser pago',
    ];
    public const NIVEIS_PERFORMANCE = [
        '1' => 'Sem qualidade, muito abaixo das expectativas',
        '2' => 'Sem qualidade, abaixo das expectativas',
        '3' => 'Sem qualidade, porém alcança as expectativas e/ou com qualidade, porém não alcança as expectativas',
        '4' => 'Com qualidade, porém há necessidade de melhorias para alcançar as expectativas',
        '5' => 'Com qualidade, alcança as expectativas',
    ];
    public const NIVEIS_PERFORMANCE_OLD = [
        '1' => 'Muito abaixo do necessário',
        '2' => 'Um pouco abaixo do necessário',
        '3' => 'Dentro da média e do necessário',
        '4' => 'Um pouco acima do necessário',
        '5' => 'Muito acima do necessário',
    ];

    //--------------------------------------------------------------------

    protected function restaurarSaldoBancoHoras($data)
    {
        $this->db->trans_start();

        if (!empty($data[$this->primaryKey]) == false) {
            return $data;
        }

        $row = $this->db
            ->select('a.id_usuario, b.banco_horas_icom')
            ->select("SUM(TIME_TO_SEC(c.saldo_banco_horas)) AS saldo_banco_horas", false)
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->join('icom_apontamentos c', 'c.id_alocado = a.id', 'left')
            ->where_in('a.id', $data[$this->primaryKey])
            ->where('c.saldo_banco_horas IS NOT NULL')
            ->get('icom_alocados a')
            ->row();

        if (empty($row)) {
            return $data;
        }

        $this->load->helper('time');

        $bancoHoras = timeToSec($row->banco_horas_icom) - ($row->saldo_banco_horas ?? 0);

        $this->db->update('usuarios', ['banco_horas_icom' => secToTime($bancoHoras)], ['id' => $row->id_usuario]);

        return $data;
    }

    //--------------------------------------------------------------------

    protected function atualizarSaldoBancoHoras($data)
    {
        $this->db->trans_complete();

        return $data;
    }

}
