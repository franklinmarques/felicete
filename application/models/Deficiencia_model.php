<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Deficiencia_model extends MY_Model
{
    protected $table = 'deficiencias';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'tipo' => 'required|max_length[50]',
    ];

    //--------------------------------------------------------------------

}
