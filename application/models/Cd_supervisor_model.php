<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Cd_supervisor_model extends MY_Model
{
    protected $table = 'cd_supervisores';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_supervisor' => 'required|is_natural_no_zero|max_length[11]',
        'id_escola' => 'required|is_natural_no_zero|max_length[11]',
        'turno' => 'required|exact_length[1]',
    ];

    public const TURNOS = [
        '' => 'Integral',
        'M' => 'Manhã',
        'T' => 'Tarde',
        'N' => 'Noite',
    ];

    //--------------------------------------------------------------------

}
