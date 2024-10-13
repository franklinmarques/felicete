<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Estado_model extends MY_Model
{
    protected $table = 'estados';
    protected $primaryKey = 'cod_uf';
    protected $useAutoIncrement = false;
    protected $validationRules = [
        'cod_uf' => 'required|is_natural_no_zero|max_length[2]',
        'estado' => 'required|max_length[30]',
        'uf' => 'required|exact_length[2]',
        'cod_capital' => 'is_natural_no_zero|max_length[11]',
    ];

    //--------------------------------------------------------------------

}
