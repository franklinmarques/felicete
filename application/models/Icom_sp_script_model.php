<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_sp_script_model extends MY_Model
{
    protected $table = 'icom_sp_scripts';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_tipo' => 'required|is_natural_no_zero|max_length[11]',
        'data' => 'required|valid_date',
        'formato' => 'is_natural_no_zero|less_than_equal_to[3]',
        'titulo' => 'required|max_length[50]',
        'conteudo' => 'max_length[65535]',
        'arquivo_video' => 'max_length[255]',
        'arquivo_pdf' => 'max_length[255]',
        'palavras_chave' => 'max_length[65535]',
        'ativo' => 'exact_length[1]',
    ];

    protected $uploadConfig = [
        'arquivo_video' => ['upload_path' => './arquivos/icom/videos/', 'allowed_types' => '*'],
        'arquivo_pdf' => ['upload_path' => './arquivos/icom/pdf/', 'allowed_types' => '*'],
    ];

    //--------------------------------------------------------------------

}
