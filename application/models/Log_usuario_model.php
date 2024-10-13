<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Log_usuario_model extends MY_Model
{
    protected $table = 'acesso_sistema';
    protected $createdField = 'data_acesso';
    protected $updatedField = 'data_atualizacao';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_usuario' => 'required|integer|max_length[11]',
        'tipo' => 'max_length[20]',
        'data_acesso' => 'required|valid_datetime',
        'data_atualizacao' => 'valid_datetime|after_datetime[data_acesso]',
        'data_saida' => 'valid_datetime|after_datetime[data_atualizacao]',
        'endereco_ip' => 'valid_ip|max_length[45]',
        'agente_usuario' => 'max_length[255]',
        'id_sessao' => 'max_length[128]',
    ];
    protected $beforeInsert = ['configurarUsuario'];

    //--------------------------------------------------------------------

    protected function configurarUsuario($data)
    {
        if (array_key_exists('data', $data) === false) {
            return $data;
        }

        $data['data']['id_usuario'] = $this->session->userdata('id');
        $data['data']['tipo'] = $this->session->userdata('tipo');
        $data['data']['endereco_ip'] = $this->input->ip_address();
        $data['data']['agente_usuario'] = $this->input->user_agent();
        $data['data']['id_sessao'] = session_id();

        return $data;
    }

    //--------------------------------------------------------------------

    public function finalizar($data)
    {
        $this->disableUseTimestamps();

        $data['data_saida'] = date('Y-m-d H:i:s');

        $retorno = $this->update($data);

        $this->disableUseTimestamps(false);

        return $retorno;
    }

    //--------------------------------------------------------------------

    public function detalhes($idLog = null)
    {
        $log = $this->db
            ->select('id')
            ->where('id_usuario', $this->session->userdata('id'))
            ->order_by('id', 'desc')
            ->limit(1)
            ->get($this->table)
            ->row();

        $id = $log->id ?? null;

        $tempoLimite = $this->config->item('sess_expiration');

        $case = "CASE WHEN data_saida IS NOT NULL THEN 'finalizado'
                      WHEN DATE_ADD(IFNULL(data_atualizacao, data_acesso), INTERVAL {$tempoLimite} SECOND)  >= NOW() THEN 'logado'
                      ELSE 'expirado' END";

        $qb = $this->db
            ->select('*')
            ->select("DATE_FORMAT(data_acesso, '%d/%m/%Y &ensp; %H:%i:%s') AS data_hora_acesso", false)
            ->select("DATE_FORMAT(data_atualizacao, '%d/%m/%Y &ensp; %H:%i:%s') AS data_hora_atualizacao", false)
            ->select("DATE_FORMAT(data_saida, '%d/%m/%Y &ensp; %H:%i:%s') AS data_hora_saida", false)
            ->select("({$case}) AS status", false);
        if ($idLog) {
            $qb->where('id', $idLog);
        }
        $row = $qb
            ->get($this->table)
            ->row();

        $usuario = $this->db
            ->select('nome')
            ->get_where('usuarios', ['id' => $row->id_usuario])
            ->row();

        $row->nome = $usuario->nome ?? '';

        return $row;
    }

}
