<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_proposta_model extends MY_Model
{
    protected $table = 'icom_propostas';
    protected $primaryKey = 'codigo';
    protected $validationRules = [
        'codigo' => 'required|is_natural_no_zero|max_length[11]',
        'id_cliente' => 'required|is_natural_no_zero|max_length[11]',
        'id_setor' => 'required|is_natural_no_zero|max_length[11]',
        'codigo_alfa' => 'max_length[25]',
        'descricao' => 'required|max_length[255]',
        'tipo' => 'in_list[C,P]',
        'id_produto' => 'is_natural_no_zero|max_length[11]',
        'id_modelo_proposta' => 'is_natural_no_zero|max_length[11]',
        'descricao_abertura' => 'max_length[65535]',
        'descricao_objeto' => 'max_length[65535]',
        'descricao_complemento' => 'max_length[65535]',
        'descricao_condicoes_pagamento' => 'max_length[65535]',
        'quantidade_horas' => 'numeric|max_length[11]',
        'data_evento' => 'valid_date',
        'local_evento' => 'max_length[255]',
        'data_entrega' => 'required|valid_date',
        'probabilidade_fechamento' => 'is_natural|less_than_equal_to[100]',
        'valor' => 'required|numeric|max_length[11]',
        'status' => 'required|in_list[A,G,P,C]',
        'custo_produto_servico' => 'numeric|max_length[11]',
        'custo_administrativo' => 'numeric|max_length[11]',
        'impostos' => 'numeric|max_length[11]',
        'margem_liquida' => 'numeric|max_length[11]',
        'margem_liquida_percentual' => 'numeric|less_than_equal_to[100]',
        'detalhes' => 'max_length[65535]',
        'arquivo' => 'uploaded[arquivo]|mime_in[arquivo.pdf]|max_length[255]',
    ];

    protected $uploadConfig = ['arquivo' => ['upload_path' => './arquivos/icom/propostas/', 'allowed_types' => 'pdf']];

    public const TIPOS = [
        'C' => 'Customizada',
        'P' => 'Padrão',
    ];
    public const STATUS = [
        'A' => 'Aberta',
        'G' => 'Ganha',
        'P' => 'Perdida',
        'C' => 'Cancelada',
    ];

    //--------------------------------------------------------------------

}
