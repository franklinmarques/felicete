<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recrutamento_alternativa_model extends MY_Model
{
    protected $table = 'recrutamento_alternativas';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_modelo' => 'required|is_natural_no_zero|max_length[11]',
        'id_pergunta' => 'is_natural_no_zero|max_length[11]',
        'alternativa' => 'required|max_length[4294967295]',
        'peso' => 'max_length[2]',
    ];

    //--------------------------------------------------------------------

}
