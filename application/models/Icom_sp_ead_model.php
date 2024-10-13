<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_sp_ead_model extends MY_Model
{
    protected $table = 'icom_sp_ead';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'titulo' => 'required|max_length[255]',
        'descricao' => 'max_length[65535]',
        'tipo_arquivo' => 'required|in_list[P,V]',
        'arquivo_pdf' => 'max_length[255]',
        'arquivo_video' => 'max_length[255]',
    ];

    protected $uploadConfig = [
        'arquivo_pdf' => ['upload_path' => './arquivos/icom/pdf/', 'allowed_types' => '*'],
        'arquivo_video' => ['upload_path' => './arquivos/icom/videos/', 'allowed_types' => '*'],
    ];

    //--------------------------------------------------------------------

}
