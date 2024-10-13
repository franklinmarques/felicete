<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Papd_atividade_model extends MY_Model
{
    protected $table = 'papd_atividades';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'valor' => 'required|decimal|max_length[11]',
        'id_instituicao' => 'required|is_natural_no_zero|max_length[11]',
    ];

    //--------------------------------------------------------------------

}
