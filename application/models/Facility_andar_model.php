<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Facility_andar_model extends MY_Model
{
    protected $table = 'facilities_andares';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_unidade' => 'required|is_natural_no_zero|max_length[11]',
        'andar' => 'required|max_length[20]',
    ];

    //--------------------------------------------------------------------

}
