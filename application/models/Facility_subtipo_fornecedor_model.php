<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Facility_subtipo_fornecedor_model extends MY_Model
{
    protected $table = 'facilities_subtipos_fornecedores';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
    ];

    //--------------------------------------------------------------------

}
