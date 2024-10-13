<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_sp_comunicado_subcategoria_model extends MY_Model
{
    protected $table = 'icom_sp_comunicados_subcategorias';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_categoria' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[25]',
    ];

    //--------------------------------------------------------------------

}
