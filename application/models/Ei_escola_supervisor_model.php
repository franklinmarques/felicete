<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ei_escola_supervisor_model extends MY_Model
{
    protected $table = 'ei_escolas_supervisores';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_escola' => 'required|is_natural_no_zero|max_length[11]',
        'id_supervisor' => 'required|is_natural_no_zero|max_length[11]',
        'id_usuario' => 'required|is_natural_no_zero|max_length[11]',
        'turno' => 'exact_length[1]',
    ];

    //--------------------------------------------------------------------

}
