<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Usuario_apontamento_hora_model extends MY_Model
{
    protected $table = 'usuarios_apontamentos_horas';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_usuario' => 'required|is_natural_no_zero|max_length[11]',
        'data_hora' => 'required|valid_date',
        'turno_evento' => 'required|in_list[C,F,E,S]',
        'latitude' => 'max_length[9]',
        'longitude' => 'max_length[9]',
        'saldo_horas' => 'valid_time',
        'banco_horas' => 'valid_time',
        'descontos_folha' => 'valid_time',
        'modo_cadastramento' => 'in_list[A,M]',
        'id_depto' => 'is_natural_no_zero|max_length[11]',
        'id_area' => 'is_natural_no_zero|max_length[11]',
        'id_setor' => 'is_natural_no_zero|max_length[11]',
        'justificativa' => 'max_length[65535]',
        'aceite_justificativa' => 'in_list[A,N]',
        'data_aceite' => 'valid_datetime',
        'observacoes_aceite' => 'max_length[65535]',
        'id_usuario_aceite' => 'is_natural_no_zero|max_length[11]',
    ];
    protected $beforeUpdate = ['registrarAceite'];

    public const TURNOS_EVENTO = [
        'N' => 'Presença normal',
        'H' => 'Folga',
        'X' => 'Hora extra',
        'C' => 'Compensação',
        'F' => 'Falta S/A',
        'J' => 'Falta C/A',
        'A' => 'Falta A/C',
        'E' => 'Entrada',
        'S' => 'Saída',
    ];
    public const MODOS_CADASTRAMENTO = [
        'A' => 'Automático',
        'M' => 'Manual',
    ];
    public const ACEITES_JUSTIFICATIVA = [
        'A' => 'Aceita',
        'N' => 'Não aceita',
    ];

    //--------------------------------------------------------------------

    protected function registrarAceite($data)
    {
        if (empty($data['data'])) {
            return $data;
        }

        $data['data']['data_aceite'] = date('Y-m-d H:i:s');
        $data['data']['id_usuario_aceite'] = $this->session->userdata('id');

        return $data;
    }

}
