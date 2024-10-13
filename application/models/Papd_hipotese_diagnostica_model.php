<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Papd_hipotese_diagnostica_model extends MY_Model
{
    protected $table = 'papd_hipoteses_diagnosticas';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'id_instituicao' => 'required|is_natural_no_zero|max_length[11]',
    ];

    //--------------------------------------------------------------------

}
