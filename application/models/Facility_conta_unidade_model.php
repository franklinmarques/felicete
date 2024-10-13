<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Facility_conta_unidade_model extends MY_Model
{
    protected $table = 'facilities_contas_unidades';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_conta_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
    ];

    //--------------------------------------------------------------------

}
