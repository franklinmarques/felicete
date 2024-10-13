<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Arquivo_temp_model extends MY_Model
{
    protected $table = 'arquivos_temp';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_usuario' => 'integer|max_length[11]',
        'arquivo' => 'uploaded[arquivo]|max_length[65535]',
    ];
    protected $beforeInsert = ['configurarUsuario'];

    protected $uploadConfig = [
        'arquivo' => ['upload_path' => './arquivos/temp/', 'allowed_types' => '*']
    ];


    //--------------------------------------------------------------------

    protected function configurarUsuario($data)
    {
        if (array_key_exists('data', $data) === false) {
            return $data;
        }

        $data['data']['id_usuario'] = $this->session->userdata('id');

        return $data;
    }

}
