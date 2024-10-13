<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_produto_model extends MY_Model
{
    protected $table = 'icom_produtos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'id_setor' => 'required|is_natural_no_zero|max_length[11]',
        'codigo' => 'required|max_length[20]',
        'nome' => 'required|max_length[255]',
        'tipo' => 'required|in_list[P,S]',
        'dupla' => 'exact_length[1]',
        'preco' => 'required|numeric|greater_than_equal_to[0]|max_length[11]',
        'custo' => 'numeric|greater_than_equal_to[0]|max_length[10]',
        'tipo_cobranca' => 'required|in_list[H,M,C,E]',
        'centro_custo' => 'max_length[255]',
        'complementos' => 'max_length[4294967295]',
    ];

    public const TIPOS = [
        'P' => 'Produto',
        'S' => 'Serviço',
    ];
    public const TIPOS_COBRANCA = [
        'H' => 'Por hora',
        'M' => 'Por mês',
//        'C' => 'Por colaborador/mês',
//        'E' => 'Por entrega',
    ];

    //--------------------------------------------------------------------

}
