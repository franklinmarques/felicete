<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analise_swot_ambiente_interno_model extends MY_Model
{
    protected $table = 'analise_swot_ambiente_interno';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_analise' => 'required|is_natural_no_zero|max_length[11]',
        'status' => 'required|integer|exact_length[1]',
        'ponto_fraco_forte' => 'required|max_length[65535]',
    ];

    public const STATUS = [
        '0' => 'Ponto fraco',
        '1' => 'Ponto forte',
    ];

    //--------------------------------------------------------------------

}
