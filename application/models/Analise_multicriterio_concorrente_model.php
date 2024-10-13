<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analise_multicriterio_concorrente_model extends MY_Model
{
    protected $table = 'analise_multicriterios_concorrentes';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_analise' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
    ];

    //--------------------------------------------------------------------

}
