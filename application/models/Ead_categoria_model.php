<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ead_categoria_model extends MY_Model
{
    protected $table = 'ead_categorias';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
    ];

    //--------------------------------------------------------------------

}
