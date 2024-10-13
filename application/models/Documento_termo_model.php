<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Documento_termo_model extends MY_Model
{
    protected $table = 'documentos_termos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'tipo' => 'required|integer|exact_length[1]',
        'arquivo' => 'required|uploaded[arquivo]|max_length[255]',
    ];
    protected $beforeInsert = ['setEmpresa'];
    protected $beforeUpdate = ['setEmpresa'];

    protected $uploadConfig = [
        'arquivo' => ['upload_path' => './arquivos/documentos/termos/', 'allowed_types' => 'pdf']
    ];

    public const TIPOS = [
        '1' => 'Termos de uso',
        '2' => 'Políticas de privacidade',
        '3' => 'Termos de consentimento',
    ];

    //--------------------------------------------------------------------

    protected function setEmpresa($data)
    {
        if (empty($data['data'])) {
            return $data;
        }
        $data['data']['id_empresa'] = $this->session->userdata('empresa');
        return $data;
    }

}
