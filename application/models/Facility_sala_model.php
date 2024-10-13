<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Facility_sala_model extends MY_Model
{
    protected $table = 'facilities_salas';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_andar' => 'required|is_natural_no_zero|max_length[11]',
        'sala' => 'required|max_length[40]',
    ];

    //--------------------------------------------------------------------

}
