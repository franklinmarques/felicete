<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_faturamento_aprovacao_model extends MY_Model
{
    protected $table = 'icom_faturamentos_aprovacoes';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'mes_referencia' => 'required|is_natural_no_zero|less_than_equal_to[12]',
        'ano_referencia' => 'required|is_natural_no_zero|max_length[11]',
        'id_usuario_aprovador' => 'required|is_natural_no_zero|max_length[11]',
        'data_aprovacao' => 'required|valid_datetime',
    ];

    //--------------------------------------------------------------------

}
