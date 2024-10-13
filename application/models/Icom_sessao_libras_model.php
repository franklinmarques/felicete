<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_sessao_libras_model extends MY_Model
{
    protected $table = 'icom_sessoes_libras';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_produto' => 'required|is_natural_no_zero|max_length[11]',
        'id_cliente' => 'required|is_natural_no_zero|max_length[11]',
        'codigo_contrato' => 'is_natural_no_zero|max_length[11]',
        'data_evento' => 'required|valid_date',
        'id_recursao' => 'is_natural_no_zero|max_length[11]',
        'horario_inicio' => 'required|valid_time',
        'horario_termino' => 'required|valid_time|after_time[horario_inicio]',
        'qtde_horas' => 'required|numeric|less_than_equal_to[24]',
        'titulo_evento' => 'max_length[255]',
        'local_evento' => 'max_length[65535]',
        'requisitante_evento' => 'max_length[255]',
        'valor_faturamento' => 'numeric|max_length[11]',
        'valor_desconto' => 'numeric|max_length[11]',
        'custo_operacional' => 'numeric|max_length[11]',
        'custo_impostos' => 'numeric|max_length[11]',
        'id_depto_prestador_servico' => 'required|is_natural_no_zero|max_length[11]',
        'id_profissional_alocado' => 'is_natural_no_zero|max_length[11]',
        'valor_faturamento_profissional' => 'numeric|max_length[11]',
        'valor_pagamento_profissional' => 'numeric|max_length[11]',
        'data_criacao' => 'valid_date',
        'data_cancelamento' => 'valid_date',
        'hora_cancelamento' => 'valid_time',
        'observacoes' => 'max_length[65535]',
    ];
    protected $beforeInsert = ['setDataCriacao'];
    protected $beforeDelete = ['excluirSolicitacaoFaturamento', 'excluirSolicitacaoPagamento'];

    public const TIPOS_RECURSAO = [
        '1' => 'Dias',
        '2' => 'Semanas',
        '3' => 'Meses',
    ];
    public const STATUS = [
        '1' => 'Agendada', #azul
        '2' => 'Cancelada (cobrar)', #amarelo
        '3' => 'Cancelada (não cobrar)', #vermelho
        '4' => 'Realizada', #verde
        '5' => 'Atendimento parcial', #amarelo
    ];

    //--------------------------------------------------------------------

    protected function setDataCriacao($data)
    {
        if (array_key_exists('data', $data) === false) {
            return $data;
        }

        $data['data']['data_criacao'] = date('Y-m-d H:i:s');

        return $data;
    }

    //--------------------------------------------------------------------

    protected function excluirSolicitacaoFaturamento($data)
    {
        if (!empty($data['id']) == false) {
            return $data;
        }

        $sessoesLibras = $this->find($data['id']);

        if (!is_array($sessoesLibras)) {
            $sessoesLibras = [$sessoesLibras];
        }

        foreach ($sessoesLibras as $sessaoLibras) {
            $this->db
                ->where('id_cliente', $sessaoLibras->id_cliente)
                ->where('mes_referencia', date('m', strtotime($sessaoLibras->data_evento)))
                ->where('ano_referencia', date('m', strtotime($sessaoLibras->data_evento)))
                ->delete('icom_faturamentos_solicitacoes');
        }

        return $data;
    }

    //--------------------------------------------------------------------

    protected function excluirSolicitacaoPagamento($data)
    {
        if (!empty($data['id']) == false) {
            return $data;
        }

        $sessoesLibras = $this->find($data['id']);

        if (!is_array($sessoesLibras)) {
            $sessoesLibras = [$sessoesLibras];
        }

        foreach ($sessoesLibras as $sessaoLibras) {
            $this->db
                ->where('id_profissional_alocado', $sessaoLibras->id_profissional_alocado)
                ->where('mes_referencia', date('m', strtotime($sessaoLibras->data_evento)))
                ->where('ano_referencia', date('m', strtotime($sessaoLibras->data_evento)))
                ->delete('icom_pagamentos_solicitacoes');
        }

        return $data;
    }

}
