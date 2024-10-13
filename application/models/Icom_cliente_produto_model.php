<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_cliente_produto_model extends MY_Model
{
    protected $table = 'icom_clientes_produtos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_cliente' => 'required|is_natural_no_zero|max_length[11]',
        'id_produto' => 'required|is_natural_no_zero|max_length[11]',
        'valor_faturamento' => 'numeric|max_length[11]',
        'valor_desconto' => 'numeric|max_length[11]',
    ];

    //--------------------------------------------------------------------

}
