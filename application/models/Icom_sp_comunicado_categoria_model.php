<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_sp_comunicado_categoria_model extends MY_Model
{
    protected $table = 'icom_sp_comunicados_categorias';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[25]',
    ];

    //--------------------------------------------------------------------

}
