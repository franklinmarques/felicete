<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Compra_orcamento_model extends MY_Model
{
    protected $table = 'compras_orcamentos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'id_requisicao' => 'is_natural_no_zero|max_length[11]',
        'data' => 'required|valid_date',
        'tipo' => 'required|numeric|exact_length[1]',
        'id_subtipo' => 'is_natural_no_zero|max_length[11]',
    ];

    public const TIPOS = [
        '1' => 'Produto',
        '2' => 'Serviço',
    ];

    //--------------------------------------------------------------------

}
