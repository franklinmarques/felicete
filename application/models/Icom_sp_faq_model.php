<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_sp_faq_model extends MY_Model
{
    protected $table = 'icom_sp_faqs';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_cliente' => 'required|is_natural_no_zero|max_length[11]',
        'data' => 'required|valid_date',
        'formato' => 'is_natural_no_zero|less_than_equal_to[3]',
        'titulo' => 'required|max_length[50]',
        'pergunta' => 'max_length[65535]',
        'resposta' => 'max_length[65535]',
        'arquivo_video' => 'max_length[255]',
        'palavras_chave' => 'max_length[65535]',
        'ativo' => 'exact_length[1]',
    ];

    protected $uploadConfig = [
        'arquivo_video' => ['upload_path' => './arquivos/icom/videos/', 'allowed_types' => '*'],
    ];

    //--------------------------------------------------------------------

}
