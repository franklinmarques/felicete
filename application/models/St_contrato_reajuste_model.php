<?php

defined('BASEPATH') or exit('No direct script access allowed');

class St_contrato_reajuste_model extends MY_Model
{
    protected $table = 'st_contratos_reajustes';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_contrato' => 'required|is_natural_no_zero|max_length[11]',
        'data_reajuste' => 'required|valid_date',
        'valor_indice' => 'required|decimal|max_length[12]',
    ];

    //--------------------------------------------------------------------

}
