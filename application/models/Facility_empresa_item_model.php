<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Facility_empresa_item_model extends MY_Model
{
    protected $table = 'facilities_empresas_itens';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_facility_empresa' => 'is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[50]',
        'ativo' => 'required|numeric|max_length[1]',
    ];

    //--------------------------------------------------------------------

}
