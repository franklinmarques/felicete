<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ei_valor_faturamento_model extends MY_Model
{
    protected $table = 'ei_valores_faturamentos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_contrato' => 'required|is_natural_no_zero|max_length[11]',
        'ano' => 'required|is_natural_no_zero|max_length[4]',
        'semestre' => 'required|numeric|max_length[1]',
        'id_cargo' => 'integer|max_length[11]',
        'id_funcao' => 'required|integer|max_length[11]',
        'qtde_horas' => 'valid_time',
        'valor' => 'decimal|max_length[11]',
        'valor_pagamento' => 'decimal|max_length[11]',
        'valor2' => 'decimal|max_length[11]',
        'valor_pagamento2' => 'decimal|max_length[11]',
    ];

    //--------------------------------------------------------------------

}
