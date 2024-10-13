<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Empresa_funcao_model extends MY_Model
{
    protected $table = 'empresa_funcoes';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_cargo' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'ocupacao_cbo' => 'integer|max_length[2]',
    ];

    //--------------------------------------------------------------------

}
