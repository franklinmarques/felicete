<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Facility_fornecedor_prestador_model extends MY_Model
{
    protected $table = 'facilities_fornecedores_prestadores';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'tipo' => 'required|integer|max_length[1]',
        'id_subtipo' => 'required|is_natural_no_zero|max_length[11]',
        'vinculo' => 'integer|exact_length[1]',
        'pessoa_contato' => 'max_length[255]',
        'telefone' => 'max_length[255]',
        'email' => 'max_length[255]',
        'status' => 'required|numeric|max_length[1]',
    ];

    public const TIPOS = [
        '1' => 'Produto',
        '2' => 'Serviço',
    ];
    public const VINCULOS = [
        '1' => 'Contrato mensal',
        '2' => 'Contratação esporádica',
    ];
    public const STATUS = [
        '1' => 'Ativo',
        '2' => 'Inativo',
    ];

    //--------------------------------------------------------------------

}
