<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Requisicao_pessoal_aprovador_model extends MY_Model
{
    protected $table = 'requisicoes_pessoal_aprovadores';
    protected $primaryKey = 'id_usuario';
    protected $useAutoIncrement = false;
    protected $validationRules = [
        'id_usuario' => 'required|is_natural_no_zero|max_length[11]',
    ];

    //--------------------------------------------------------------------

}
