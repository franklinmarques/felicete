<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Pesquisa_jung_caracteristica_model extends MY_Model
{
    protected $table = 'pesquisa_jung_caracteristicas';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'tipo_comportamental' => 'required|exact_length[1]',
        'nome' => 'required|max_length[100]',
    ];

    //--------------------------------------------------------------------

}
