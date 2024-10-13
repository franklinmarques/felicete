<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_sp_news_model extends MY_Model
{
    protected $table = 'icom_sp_news';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'data' => 'required|valid_date',
        'mes' => 'required|is_natural_no_zero|less_than_equal_to[12]',
        'ano' => 'required|numeric|max_length[4]',
        'descricao' => 'max_length[65535]',
        'arquivo' => 'required|max_length[255]',
        'privado' => 'exact_length[1]',
    ];

    protected $uploadConfig = ['arquivo' => ['upload_path' => './arquivos/icom/pdf/', 'allowed_types' => '*']];

    //--------------------------------------------------------------------

}
