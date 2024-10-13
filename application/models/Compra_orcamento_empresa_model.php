<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Compra_orcamento_empresa_model extends MY_Model
{
    protected $table = 'compras_orcamentos_empresas';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_orcamento' => 'required|is_natural_no_zero|max_length[11]',
        'id_fornecedor' => 'required|is_natural_no_zero|max_length[11]',
        'empresa_contratada' => 'required|numeric|max_length[1]',
        'preco' => 'numeric|max_length[11]',
        'frete' => 'numeric|max_length[11]',
        'desconto' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'prazo_entrega' => 'valid_date',
        'validade_proposta' => 'valid_date',
        'contato' => 'max_length[255]',
        'telefone' => 'max_length[255]',
        'email' => 'max_length[255]',
        'status' => 'in_list[AO,AI,AP,AS,PE,SE]',
        'iq' => 'numeric|exact_length[1]',
        'observacoes' => 'max_length[255]',
    ];

    public const STATUS = [
        'AO' => 'Aguardando orçamento',
        'AI' => 'Aguardando aprovação interna',
        'AP' => 'Aguardando entrega do produto',
        'AS' => 'Aguardando execução do serviço',
        'PE' => 'Produto entregue',
        'SE' => 'Serviço entregue',
    ];
    public const IQ = [
        '0' => 'Péssimo',
        '1' => 'Ruim',
        '2' => 'Médio',
        '3' => 'Bom',
        '4' => 'Ótimo',
    ];

    //--------------------------------------------------------------------

}
