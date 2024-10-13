<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analise_multicriterio_criterio_model extends MY_Model
{
    protected $table = 'analise_multicriterios_criterios';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_dimensao' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'descricao' => 'max_length[65535]',
        'peso' => 'is_natural|less_than_equal_to[100]',
    ];

    //--------------------------------------------------------------------

}
