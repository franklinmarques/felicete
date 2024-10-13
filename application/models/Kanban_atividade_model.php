<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Kanban_atividade_model extends MY_Model
{
    protected $table = 'kanban_atividades';
    protected $createdField = 'data_criacao';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'id_quadro' => 'required|is_natural_no_zero|max_length[11]',
        'id_usuario_responsavel' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[50]',
        'descricao' => 'max_length[65535]',
        'ordem' => 'is_natural_no_zero|max_length[11]',
        'status' => 'required|in_list[D,N,A]',
        'id_etapa_atual' => 'required|is_natural_no_zero|max_length[11]',
        'data_limite' => 'valid_datetime',
        'tempo_estimado' => 'valid_time',
        'tempo_gasto' => 'valid_time',
        'data_criacao' => 'required|valid_datetime',
        'data_fechamento' => 'valid_datetime',
    ];
    protected $beforeInsert = ['atualizarOrdem'];

    public const STATUS = [
        'D' => 'Dentro do prazo',
        'N' => 'No prazo',
        'A' => 'Atrasado',
    ];

    //--------------------------------------------------------------------

    public function atualizarOrdem($data)
    {
        if (array_key_exists('data', $data) == false) {
            return $data;
        }

        $totalAtividades = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('id_quadro', $data['data']['id_quadro'])
            ->where('id_etapa_atual', $data['data']['id_etapa_atual'])
            ->get($this->table)
            ->num_rows();

        $data['data']['ordem'] = $totalAtividades + 1;

        return $data;
    }

}
