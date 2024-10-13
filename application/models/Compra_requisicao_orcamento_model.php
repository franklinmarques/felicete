<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Compra_requisicao_orcamento_model extends MY_Model
{
    protected $table = 'compras_requisicoes_orcamentos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'status' => 'required|in_list[RCA,RCST,OS,OSA,PCE,PE,SSE,SF]',
        'prioridade' => 'required|is_natural_no_zero|max_length[11]',
        'data_abertura' => 'required|valid_date',
        'data_desejada' => 'valid_date',
        'data_recebimento' => 'valid_date',
        'data_encerramento' => 'valid_date',
        'id_depto' => 'required|is_natural_no_zero|max_length[11]',
        'id_area' => 'required|is_natural_no_zero|max_length[11]',
        'id_setor' => 'required|is_natural_no_zero|max_length[11]',
        'id_requisitante' => 'required|is_natural_no_zero|max_length[11]',
        'itens_solicitados' => 'required|max_length[65535]',
        'sugestao_fornecedor_preferencial' => 'max_length[65535]',
    ];

    public const STATUS = [
        'RCA' => 'Requisição de compra aberta',
        'RCST' => 'Requisição de compra sendo tratada',
        'OS' => 'Orçamento solicitado',
        'OSA' => 'Orçamento sendo analisado',
        'PCE' => 'Pedido de compra emitido - Aguardando entrega',
        'PE' => 'Produto entregue',
        'SSE' => 'Serviço sendo realizado',
        'SF' => 'Serviço finalizado',
    ];
    public const PRIORIDADES = [
        '1' => 'Baixa',
        '2' => 'Média',
        '3' => 'Alta',
    ];

    //--------------------------------------------------------------------

}
