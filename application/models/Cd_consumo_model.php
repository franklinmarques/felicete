<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Cd_consumo_model extends MY_Model
{
    protected $table = 'cd_consumos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_frequencia' => 'required|is_natural_no_zero|max_length[11]',
        'id_insumo' => 'required|is_natural_no_zero|max_length[11]',
        'qtde' => 'required|integer|max_length[11]',
    ];

    //--------------------------------------------------------------------

}
