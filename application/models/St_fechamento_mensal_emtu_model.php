<?php

defined('BASEPATH') or exit('No direct script access allowed');

class St_fechamento_mensal_emtu_model extends MY_Model
{
    protected $table = 'st_fechamentos_mensais_emtu';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_alocacao' => 'required|is_natural_no_zero|max_length[11]',
        'mes' => 'required|is_natural_no_zero|less_than_equal_to[12]',
        'ano' => 'required|is_natural_no_zero|max_length[4]',
        'unidade' => 'required|max_length[255]',
        'qtde_dados' => 'integer|max_length[11]',
        'qtde_digitadores' => 'integer|max_length[11]',
        'qtde_dias_uteis' => 'integer|max_length[11]',
        'valor_receita' => 'numeric|max_length[11]',
        'valor_custo_fixo' => 'numeric|max_length[11]',
        'valor_custo_variavel' => 'numeric|max_length[11]',
        'valor_custo_total' => 'numeric|max_length[11]',
        'valor_resultado' => 'numeric|max_length[11]',
        'resultado_percentual' => 'numeric|max_length[5]',
    ];

    //--------------------------------------------------------------------

}
