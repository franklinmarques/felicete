<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ei_pagamento_prestador_model extends MY_Model
{
    protected $table = 'ei_pagamentos_prestadores';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_alocacao' => 'required|is_natural_no_zero|max_length[11]',
        'id_cuidador' => 'is_natural_no_zero|max_length[11]',
        'cuidador' => 'max_length[255]',
        'cargo' => 'max_length[255]',
        'funcao' => 'max_length[255]',
        'id_substituto' => 'is_natural_no_zero|max_length[11]',
        'nome_substituto' => 'max_length[255]',
        'funcao_substituto' => 'max_length[255]',
        'mes_substituticao' => 'is_natural_no_zero|exact_length[1]',
        'nota_complementar ' => 'is_natural_no_zero|exact_length[1]',
        'id_complementar_1 ' => 'is_natural_no_zero|max_length[11]',
        'id_complementar_2 ' => 'is_natural_no_zero|max_length[11]',
        'nota_fiscal_mes1' => 'max_length[255]',
        'nota_fiscal_mes2' => 'max_length[255]',
        'nota_fiscal_mes3' => 'max_length[255]',
        'nota_fiscal_mes4' => 'max_length[255]',
        'nota_fiscal_mes5' => 'max_length[255]',
        'nota_fiscal_mes6' => 'max_length[255]',
        'nota_fiscal_mes7' => 'max_length[255]',
        'nota_fiscal_sub' => 'max_length[255]',
        'data_solicitacao_nota_mes1' => 'valid_date',
        'data_solicitacao_nota_mes2' => 'valid_date',
        'data_solicitacao_nota_mes3' => 'valid_date',
        'data_solicitacao_nota_mes4' => 'valid_date',
        'data_solicitacao_nota_mes5' => 'valid_date',
        'data_solicitacao_nota_mes6' => 'valid_date',
        'data_solicitacao_nota_mes7' => 'valid_date',
        'data_solicitacao_nota_sub' => 'valid_date',
        'data_emissao_mes1' => 'valid_date',
        'data_emissao_mes2' => 'valid_date',
        'data_emissao_mes3' => 'valid_date',
        'data_emissao_mes4' => 'valid_date',
        'data_emissao_mes5' => 'valid_date',
        'data_emissao_mes6' => 'valid_date',
        'data_emissao_mes7' => 'valid_date',
        'data_emissao_sub' => 'valid_date',
        'codigo_alfa_mes1' => 'max_length[100]',
        'codigo_alfa_mes2' => 'max_length[100]',
        'codigo_alfa_mes3' => 'max_length[100]',
        'codigo_alfa_mes4' => 'max_length[100]',
        'codigo_alfa_mes5' => 'max_length[100]',
        'codigo_alfa_mes6' => 'max_length[100]',
        'codigo_alfa_mes7' => 'max_length[100]',
        'codigo_alfa_sub' => 'max_length[100]',
        'valor_extra1_mes1' => 'decimal|max_length[11]',
        'valor_extra1_mes2' => 'decimal|max_length[11]',
        'valor_extra1_mes3' => 'decimal|max_length[11]',
        'valor_extra1_mes4' => 'decimal|max_length[11]',
        'valor_extra1_mes5' => 'decimal|max_length[11]',
        'valor_extra1_mes6' => 'decimal|max_length[11]',
        'valor_extra1_mes7' => 'decimal|max_length[11]',
        'valor_extra1_sub' => 'decimal|max_length[11]',
        'valor_extra2_mes1' => 'decimal|max_length[11]',
        'valor_extra2_mes2' => 'decimal|max_length[11]',
        'valor_extra2_mes3' => 'decimal|max_length[11]',
        'valor_extra2_mes4' => 'decimal|max_length[11]',
        'valor_extra2_mes5' => 'decimal|max_length[11]',
        'valor_extra2_mes6' => 'decimal|max_length[11]',
        'valor_extra2_mes7' => 'decimal|max_length[11]',
        'valor_extra2_sub' => 'decimal|max_length[11]',
        'justificativa1_mes1' => 'max_length[65535]',
        'justificativa1_mes2' => 'max_length[65535]',
        'justificativa1_mes3' => 'max_length[65535]',
        'justificativa1_mes4' => 'max_length[65535]',
        'justificativa1_mes5' => 'max_length[65535]',
        'justificativa1_mes6' => 'max_length[65535]',
        'justificativa1_mes7' => 'max_length[65535]',
        'justificativa1_sub' => 'max_length[65535]',
        'justificativa2_mes1' => 'max_length[65535]',
        'justificativa2_mes2' => 'max_length[65535]',
        'justificativa2_mes3' => 'max_length[65535]',
        'justificativa2_mes4' => 'max_length[65535]',
        'justificativa2_mes5' => 'max_length[65535]',
        'justificativa2_mes6' => 'max_length[65535]',
        'justificativa2_mes7' => 'max_length[65535]',
        'justificativa2_sub' => 'max_length[65535]',
        'data_liberacao_pagto_mes1' => 'valid_date',
        'data_liberacao_pagto_mes2' => 'valid_date',
        'data_liberacao_pagto_mes3' => 'valid_date',
        'data_liberacao_pagto_mes4' => 'valid_date',
        'data_liberacao_pagto_mes5' => 'valid_date',
        'data_liberacao_pagto_mes6' => 'valid_date',
        'data_liberacao_pagto_mes7' => 'valid_date',
        'data_liberacao_pagto_sub' => 'valid_date',
        'data_inicio_contrato_mes1' => 'valid_date',
        'data_inicio_contrato_mes2' => 'valid_date',
        'data_inicio_contrato_mes3' => 'valid_date',
        'data_inicio_contrato_mes4' => 'valid_date',
        'data_inicio_contrato_mes5' => 'valid_date',
        'data_inicio_contrato_mes6' => 'valid_date',
        'data_inicio_contrato_mes7' => 'valid_date',
        'data_inicio_contrato_sub' => 'valid_date',
        'data_termino_contrato_mes1' => 'valid_date',
        'data_termino_contrato_mes2' => 'valid_date',
        'data_termino_contrato_mes3' => 'valid_date',
        'data_termino_contrato_mes4' => 'valid_date',
        'data_termino_contrato_mes5' => 'valid_date',
        'data_termino_contrato_mes6' => 'valid_date',
        'data_termino_contrato_mes7' => 'valid_date',
        'data_termino_contrato_sub' => 'valid_date',
        'falta_anterior_mes1' => 'valid_time',
        'falta_anterior_mes2' => 'valid_time',
        'falta_anterior_mes3' => 'valid_time',
        'falta_anterior_mes4' => 'valid_time',
        'falta_anterior_mes5' => 'valid_time',
        'falta_anterior_mes6' => 'valid_time',
        'falta_anterior_mes7' => 'valid_time',
        'falta_anterior_sub' => 'valid_time',
        'falta_atual_mes1' => 'valid_time',
        'falta_atual_mes2' => 'valid_time',
        'falta_atual_mes3' => 'valid_time',
        'falta_atual_mes4' => 'valid_time',
        'falta_atual_mes5' => 'valid_time',
        'falta_atual_mes6' => 'valid_time',
        'falta_atual_mes7' => 'valid_time',
        'falta_atual_sub' => 'valid_time',
        'falta_posterior_mes7' => 'valid_time',
        'desconto_anterior_mes1' => 'valid_time',
        'desconto_anterior_mes2' => 'valid_time',
        'desconto_anterior_mes3' => 'valid_time',
        'desconto_anterior_mes4' => 'valid_time',
        'desconto_anterior_mes5' => 'valid_time',
        'desconto_anterior_mes6' => 'valid_time',
        'desconto_anterior_mes7' => 'valid_time',
        'desconto_anterior_sub' => 'valid_time',
        'desconto_atual_mes1' => 'valid_time',
        'desconto_atual_mes2' => 'valid_time',
        'desconto_atual_mes3' => 'valid_time',
        'desconto_atual_mes4' => 'valid_time',
        'desconto_atual_mes5' => 'valid_time',
        'desconto_atual_mes6' => 'valid_time',
        'desconto_atual_mes7' => 'valid_time',
        'desconto_atual_sub' => 'valid_time',
        'desconto_posterior_mes7' => 'valid_time',
        'pagamento_proporcional_inicio' => 'numeric|max_length[1]',
        'pagamento_proporcional_termino' => 'numeric|max_length[1]',
        'tipo_pagamento_mes1' => 'numeric|max_length[1]',
        'tipo_pagamento_mes2' => 'numeric|max_length[1]',
        'tipo_pagamento_mes3' => 'numeric|max_length[1]',
        'tipo_pagamento_mes4' => 'numeric|max_length[1]',
        'tipo_pagamento_mes5' => 'numeric|max_length[1]',
        'tipo_pagamento_mes6' => 'numeric|max_length[1]',
        'tipo_pagamento_mes7' => 'numeric|max_length[1]',
        'tipo_pagamento_sub' => 'numeric|max_length[1]',
        'status_mes1' => 'numeric|max_length[1]',
        'status_mes2' => 'numeric|max_length[1]',
        'status_mes3' => 'numeric|max_length[1]',
        'status_mes4' => 'numeric|max_length[1]',
        'status_mes5' => 'numeric|max_length[1]',
        'status_mes6' => 'numeric|max_length[1]',
        'status_mes7' => 'numeric|max_length[1]',
        'status_sub' => 'numeric|max_length[1]',
        'arquivo_nota_fiscal_mes1' => 'uploaded[arquivo_nota_fiscal_mes1]|mime_in[arquivo_nota_fiscal_mes1.pdf]|max_length[255]',
        'arquivo_nota_fiscal_mes2' => 'uploaded[arquivo_nota_fiscal_mes2]|mime_in[arquivo_nota_fiscal_mes2.pdf]|max_length[255]',
        'arquivo_nota_fiscal_mes3' => 'uploaded[arquivo_nota_fiscal_mes3]|mime_in[arquivo_nota_fiscal_mes3.pdf]|max_length[255]',
        'arquivo_nota_fiscal_mes4' => 'uploaded[arquivo_nota_fiscal_mes4]|mime_in[arquivo_nota_fiscal_mes4.pdf]|max_length[255]',
        'arquivo_nota_fiscal_mes5' => 'uploaded[arquivo_nota_fiscal_mes5]|mime_in[arquivo_nota_fiscal_mes5.pdf]|max_length[255]',
        'arquivo_nota_fiscal_mes6' => 'uploaded[arquivo_nota_fiscal_mes6]|mime_in[arquivo_nota_fiscal_mes6.pdf]|max_length[255]',
        'arquivo_nota_fiscal_mes7' => 'uploaded[arquivo_nota_fiscal_mes7]|mime_in[arquivo_nota_fiscal_mes7.pdf]|max_length[255]',
        'arquivo_nota_fiscal_sub' => 'uploaded[arquivo_nota_fiscal_sub]|mime_in[arquivo_nota_fiscal_sub.pdf]|max_length[255]',
        'validacao_nota_fiscal_mes1' => 'integer|exact_length[1]',
        'validacao_nota_fiscal_mes2' => 'integer|exact_length[1]',
        'validacao_nota_fiscal_mes3' => 'integer|exact_length[1]',
        'validacao_nota_fiscal_mes4' => 'integer|exact_length[1]',
        'validacao_nota_fiscal_mes5' => 'integer|exact_length[1]',
        'validacao_nota_fiscal_mes6' => 'integer|exact_length[1]',
        'validacao_nota_fiscal_mes7' => 'integer|exact_length[1]',
        'validacao_nota_fiscal_sub' => 'integer|exact_length[1]',
        'observacoes_mes1' => 'max_length[4294967295]',
        'observacoes_mes2' => 'max_length[4294967295]',
        'observacoes_mes3' => 'max_length[4294967295]',
        'observacoes_mes4' => 'max_length[4294967295]',
        'observacoes_mes5' => 'max_length[4294967295]',
        'observacoes_mes6' => 'max_length[4294967295]',
        'observacoes_mes7' => 'max_length[4294967295]',
        'observacoes_sub' => 'max_length[4294967295]',
        'mes_competencia_1' => 'integer|exact_length[1]',
        'mes_competencia_2' => 'integer|exact_length[1]',
        'mes_competencia_3' => 'integer|exact_length[1]',
        'mes_competencia_4' => 'integer|exact_length[1]',
        'mes_competencia_5' => 'integer|exact_length[1]',
        'mes_competencia_6' => 'integer|exact_length[1]',
        'mes_competencia_7' => 'integer|exact_length[1]',
        'mes_competencia_sub' => 'integer|exact_length[1]',
        'preservar_edicao_mes1' => 'integer|exact_length[1]',
        'preservar_edicao_mes2' => 'integer|exact_length[1]',
        'preservar_edicao_mes3' => 'integer|exact_length[1]',
        'preservar_edicao_mes4' => 'integer|exact_length[1]',
        'preservar_edicao_mes5' => 'integer|exact_length[1]',
        'preservar_edicao_mes6' => 'integer|exact_length[1]',
        'preservar_edicao_mes7' => 'integer|exact_length[1]',
        'preservar_edicao_sub' => 'integer|exact_length[1]',
        'data_criacao_mes1' => 'valid_date',
        'data_criacao_mes2' => 'valid_date',
        'data_criacao_mes3' => 'valid_date',
        'data_criacao_mes4' => 'valid_date',
        'data_criacao_mes5' => 'valid_date',
        'data_criacao_mes6' => 'valid_date',
        'data_criacao_mes7' => 'valid_date',
        'data_criacao_sub' => 'valid_date',
    ];

    protected $uploadConfig = [
        'arquivo_nota_fiscal_mes1' => ['upload_path' => './arquivos/ei/notas_fiscais/', 'allowed_types' => 'pdf'],
        'arquivo_nota_fiscal_mes2' => ['upload_path' => './arquivos/ei/notas_fiscais/', 'allowed_types' => 'pdf'],
        'arquivo_nota_fiscal_mes3' => ['upload_path' => './arquivos/ei/notas_fiscais/', 'allowed_types' => 'pdf'],
        'arquivo_nota_fiscal_mes4' => ['upload_path' => './arquivos/ei/notas_fiscais/', 'allowed_types' => 'pdf'],
        'arquivo_nota_fiscal_mes5' => ['upload_path' => './arquivos/ei/notas_fiscais/', 'allowed_types' => 'pdf'],
        'arquivo_nota_fiscal_mes6' => ['upload_path' => './arquivos/ei/notas_fiscais/', 'allowed_types' => 'pdf'],
        'arquivo_nota_fiscal_mes7' => ['upload_path' => './arquivos/ei/notas_fiscais/', 'allowed_types' => 'pdf'],
        'arquivo_nota_fiscal_sub' => ['upload_path' => './arquivos/ei/notas_fiscais/', 'allowed_types' => 'pdf'],
    ];

    public const STATUS = [
        '' => 'Validar valor',
        '1' => 'Eu concordo com o valor a ser pago',
        '2' => 'Eu não concordo com o valor a ser pago',
        '3' => 'Carta de correção',
        '4' => 'Nota complementar',
    ];

    //--------------------------------------------------------------------

    protected function renomearArquivosNotasFiscais($data)
    {
        if (is_null($data['data'])) {
            return $data;
        }

        $cuidador = $this->db
            ->select('nome, cnpj')
            ->where('id', $data['data']['id_cuidador'] ?? $this->session->userdata('id'))
            ->get('usuarios')
            ->row();

        if (empty($cuidador)) {
            return $data;
        }

        $alocacao = $this->db
            ->where('id', $data['data']['id_alocacao'] ?? null)
            ->get('ei_alocacoes')
            ->row();

        $ano = $alocacao->ano ?? date('Y');
        $mesesSemestre = $alocacao->semestre > 1 ? 6 : 0;
        $cuidador->nome = str_replace(' ', '_', trim($cuidador->nome));
        $cuidador->cnpj = str_replace([' ', '.', '/'], ['_', '_', ''], trim($cuidador->cnpj));
        $uploadConfig = $this->uploadConfig;

        foreach ($uploadConfig as $file => &$config) {
            if (array_key_exists($file, $data['data']) and !is_null($data['data'][$file]) and isset($_FILES[$file])) {
                $mes = preg_replace('/[^0-9]/', '', $file);
                if ($mes) {
                    $mes + $mesesSemestre;
                }
                $mes = str_pad($mes, 2, '0', STR_PAD_LEFT);
                $type = !empty($_FILES[$file]['name']) ? strstr($_FILES[$file]['name'], '.') : null;
                $config['file_name'] = implode('-', ['EI', $ano . $mes, $cuidador->nome, $cuidador->cnpj]) . $type;
                $data['data'][$file] = $config['file_name'];
            }
        }

        $this->uploadConfig = $uploadConfig;

        return $data;
    }

}
