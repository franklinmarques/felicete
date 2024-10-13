<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Requisicao_pessoal_fonte_model extends MY_Model
{
    protected $table = 'requisicoes_pessoal_fontes';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
    ];

    //--------------------------------------------------------------------

}
