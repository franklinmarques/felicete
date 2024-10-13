<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recrutamento_documentacao_model extends MY_Model
{
    protected $table = 'recrutamento_documentacoes';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_usuario' => 'required|is_natural_no_zero|max_length[11]',
        'tipo' => 'required|max_length[255]',
        'arquivo' => 'required|max_length[255]',
    ];

    //--------------------------------------------------------------------

}
