<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ei_medicao_mensal_funcao_model extends MY_Model
{
    protected $table = 'ei_medicoes_mensais_funcoes';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_medicao_mensal' => 'required|is_natural_no_zero|max_length[11]',
        'cargo' => 'required|max_length[255]',
        'funcao' => 'required|max_length[255]',
        'total_pessoas' => 'required|integer|max_length[11]',
        'total_horas' => 'required|valid_time',
        'receita_efetuada' => 'required|numeric|max_length[11]',
        'pagamentos_efetuados' => 'required|numeric|max_length[11]',
        'resultado_monetario' => 'required|numeric|max_length[11]',
        'resultado_percentual' => 'required|numeric|max_length[11]',
    ];

    //--------------------------------------------------------------------

}
