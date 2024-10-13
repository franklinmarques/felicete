<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Kanban_coluna_model extends MY_Model
{
    protected $table = 'kanban_colunas';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_quadro' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'cor' => 'regex_match[/^#[0-9A-F]{6}$/i]',
    ];

    //--------------------------------------------------------------------

}
