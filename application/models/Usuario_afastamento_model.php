<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Usuario_afastamento_model extends MY_Model
{
    protected $table = 'usuarios_afastamentos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_usuario' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'data_afastamento' => 'required|valid_date',
        'motivo_afastamento' => 'integer|max_length[1]',
        'motivo_afastamento_bck' => 'max_length[255]',
        'data_pericia_medica' => 'valid_date',
        'data_limite_beneficio' => 'valid_date',
        'data_retorno' => 'valid_date',
        'historico_afastamento' => 'max_length[65535]',
    ];

    public const MOTIVOS_AFASTAMENTO = [
        '1' => 'Afastado (auxílio doença - INSS)',
        '2' => 'Afastado (maternidade)',
        '3' => 'Afastado (acidente)',
        '4' => 'Afastado (aposentadoria/invalidez)',
        '5' => 'Afastado (auxílio doença - atestado)',
    ];

    //--------------------------------------------------------------------

    public function atualizarStatusUsuario($data)
    {
        if ($data['id'] or $data['data']['id_usuario']) {
            return $data;
        }

        $idUsuario = $data['data']['id_usuario'];

        $this->load->model('usuario_model', 'UsuarioModel');

        $status = $this->statusUsuario();

        $this->UsuarioModel->update($idUsuario, ['status' => $status[$data['data']['motivo_afastamento']] ?? '5']);

        return $data;
    }

    //--------------------------------------------------------------------

    public function statusUsuario($value = null)
    {
        if ($this->load->is_loaded('UsuarioModel') == false) {
            $this->load->model('usuario_model', 'UsuarioModel');
        }

        $retorno = [];
        foreach ($this->UsuarioModel::STATUS as $i => $v) {
            if (in_array($v, self::MOTIVOS_AFASTAMENTO)) {
                $retorno[array_search($v, self::MOTIVOS_AFASTAMENTO)] = $i;
            }
        }

        return is_null($value) ? $retorno : ($retorno[$value] ?? null);
    }

}
