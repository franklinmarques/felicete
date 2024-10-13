<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_pagamento_consolidado_model extends MY_Model
{
    protected $table = 'icom_pagamentos_consolidados';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_aprovacao' => 'required|is_natural_no_zero|max_length[11]',
        'id_usuario_prestador' => 'required|is_natural_no_zero|max_length[11]',
        'total_horas' => 'numeric|max_length[11]',
        'valor_total' => 'numeric|max_length[11]',
        'data_validacao' => 'valid_date',
        'assinatura_validador' => 'max_length[255]',
    ];

    //--------------------------------------------------------------------

}
