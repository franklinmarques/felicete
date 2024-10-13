<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Facility_conta_item_model extends MY_Model
{
    protected $table = 'facilities_contas_itens';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_unidade' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'medidor' => 'required|max_length[65535]',
        'endereco' => 'required|max_length[65535]',
    ];

    //--------------------------------------------------------------------

}
