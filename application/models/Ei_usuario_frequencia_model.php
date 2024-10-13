<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ei_usuario_frequencia_model extends MY_Model
{
    protected $table = 'ei_usuarios_frequencias';
    protected $createdField = 'criado_em';
    protected $updatedField = 'atualizado_em';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_usuario' => 'required|is_natural_no_zero|max_length[11]',
        'data_evento' => 'required|valid_date',
        'periodo_atual' => 'required|is_natural_no_zero|less_than_equal_to[3]',
        'horario_entrada_1' => 'valid_time',
        'horario_entrada_real_1' => 'valid_datetime',
        'horario_saida_1' => 'valid_time|after_or_equal_time[horario_entrada_1]',
        'horario_saida_real_1' => 'valid_datetime|after_or_equal_datetime[horario_entrada_real_1]',
        'horario_entrada_2' => 'valid_time|after_or_equal_time[horario_saida_1]',
        'horario_entrada_real_2' => 'valid_datetime|after_or_equal_datetime[horario_saida_real_1]',
        'horario_saida_2' => 'valid_time|after_or_equal_time[horario_entrada_2]',
        'horario_saida_real_2' => 'valid_datetime|after_or_equal_datetime[horario_entrada_real_2]',
        'horario_entrada_3' => 'valid_time|after_or_equal_time[horario_saida_2]',
        'horario_entrada_real_3' => 'valid_datetime|after_or_equal_datetime[horario_saida_real_2]',
        'horario_saida_3' => 'valid_time|after_or_equal_time[horario_entrada_3]',
        'horario_saida_real_3' => 'valid_datetime|after_or_equal_datetime[horario_entrada_real_3]',
        'observacoes' => 'max_length[65535]',
        'justificativa' => 'max_length[65535]',
        'avaliacao_justificativa' => 'max_length[255]',
        'id_escola' => 'is_natural_no_zero|max_length[11]',
        'alunos' => 'max_length[65535]',
        'status_entrada_1' => 'in_list[FT,SA,AT,PV,PN,FR,EF,RE,EE,HE,SL,SB,DG]',
        'status_entrada_2' => 'in_list[FT,SA,AT,PV,PN,FR,EF,RE,EE,HE,SL,SB,DG]',
        'status_entrada_3' => 'in_list[FT,SA,AT,PV,PN,FR,EF,RE,EE,HE,SL,SB,DG]',
        'status_saida_1' => 'in_list[FT,SA,AT,PV,PN,FR,EF,RE,EE,HE,SL,SB,DG]',
        'status_saida_2' => 'in_list[FT,SA,AT,PV,PN,FR,EF,RE,EE,HE,SL,SB,DG]',
        'status_saida_3' => 'in_list[FT,SA,AT,PV,PN,FR,EF,RE,EE,HE,SL,SB,DG]',
        'automatico_entrada_1' => 'is_natural|less_than_equal_to[1]',
        'automatico_entrada_2' => 'is_natural|less_than_equal_to[1]',
        'automatico_entrada_3' => 'is_natural|less_than_equal_to[1]',
        'automatico_saida_1' => 'is_natural|less_than_equal_to[1]',
        'automatico_saida_2' => 'is_natural|less_than_equal_to[1]',
        'automatico_saida_3' => 'is_natural|less_than_equal_to[1]',
    ];
    protected $afterInsert = ['inserirApontamento'];
    protected $afterUpdate = ['atualizarApontamento'];
    protected $beforeDelete = ['excluirApontamento'];

    public const STATUS = [
        'FT' => 'Falta',
        'SA' => 'Saída antecipada',
        'AT' => 'Atraso',
        'PV' => 'Posto vago',
        'PN' => 'Presença normal',
        'FR' => 'Feriado',
        'EF' => 'Emenda de feriado',
        'RE' => 'Recesso',
        'EE' => 'Evento extra',
        'HE' => 'Evento de estudo',
        'SL' => 'Sábado letivo',
        'SB' => 'Sábado',
        'DG' => 'Domingo',
    ];

    //--------------------------------------------------------------------

    protected function inserirApontamento($data)
    {
        if (!empty($data['id']) == false) {
            return $data;
        }

        $medicoes = $this->find($data['id']);
        if (empty($medicoes)) {
            return $data;
        }

        if (!is_array($medicoes)) {
            $medicoes = [$medicoes];
        }

        foreach ($medicoes as $medicao) {
            for ($i = 1; $i <= 3; $i++) {
                $horarioEntrada = $data['data']['horario_entrada_real_' . $i];
                $horarioSaida = $data['data']['horario_saida_real_' . $i];

                if (strlen($horarioEntrada) == 0 and strlen($horarioSaida) == 0) {
                    continue;
                }

                $apontamento = $this->db
                    ->select('b.id AS id_alocado, b.id_cuidador, a.id')
                    ->join('ei_alocacoes_escolas c', 'c.id = b.id_alocacao_escola')
                    ->join('ei_apontamentos a', "a.id_alocado = b.id AND a.data = '{$medicao->data_evento}' AND a.periodo = '{$i}'", 'left', false)
                    ->where('c.id_escola', $medicao->id_escola)
                    ->where('b.id_cuidador', $medicao->id_usuario)
                    ->get('ei_alocados b')
                    ->row();

                if ($apontamento and empty($apontamento->id)) {
                    $dataApontamento = [
                        'id_alocado' => $apontamento->id_alocado,
                        'data' => $data['data']['data_evento'],
                        'periodo' => $i,
                        'status' => 'PN',
                        'id_usuario' => $apontamento->id_cuidador,
                        'horario_entrada_' . $i => $horarioEntrada,
                        'horario_saida_' . $i => $horarioSaida,
                        'criado_em' => date('Y-m-d H:i:s'),
                    ];

                    $this->db->insert('ei_apontamentos', $dataApontamento);
                }
            }
        }

        return $data;
    }

    //--------------------------------------------------------------------

    protected function atualizarApontamento($data)
    {
        if (!empty($data['id']) == false) {
            return $data;
        }

        $medicoes = $this->find($data['id']);
        if (empty($medicoes)) {
            return $data;
        }

        if (!is_array($medicoes)) {
            $medicoes = [$medicoes];
        }

        foreach ($medicoes as $medicao) {
            $apontamento = $this->db
                ->select('a.id')
                ->join('ei_alocados b', 'b.id = a.id_alocado')
                ->join('ei_alocacoes_escolas c', 'c.id = b.id_alocacao_escola')
                ->where('c.id_escola', $medicao->id_escola)
                ->where('b.id_cuidador', $medicao->id_usuario)
                ->where('a.data', $medicao->data_evento)
                ->get('ei_apontamentos a')
                ->row();

            $idApontamento = null;
            if ($apontamento) {
                if (!empty($data['data']['horario_entrada_real_1'])) {
                    $apontamento->horario_entrada_1 = $data['data']['horario_entrada_real_1'];
                }
                if (!empty($data['data']['horario_saida_real_1'])) {
                    $apontamento->horario_saida_1 = $data['data']['horario_saida_real_1'];
                }
                if (!empty($data['data']['horario_entrada_real_2'])) {
                    $apontamento->horario_entrada_2 = $data['data']['horario_entrada_real_2'];
                }
                if (!empty($data['data']['horario_saida_real_2'])) {
                    $apontamento->horario_saida_2 = $data['data']['horario_saida_real_2'];
                }
                if (!empty($data['data']['horario_entrada_real_3'])) {
                    $apontamento->horario_entrada_3 = $data['data']['horario_entrada_real_3'];
                }
                if (!empty($data['data']['horario_saida_real_3'])) {
                    $apontamento->horario_saida_3 = $data['data']['horario_saida_real_3'];
                }
                $idApontamento = $apontamento->id;
                unset($apontamento->id);
            }

            if (count((array)$apontamento) > 0) {
                $this->db
                    ->set($apontamento)
                    ->where('id', $idApontamento)
                    ->update('ei_apontamentos');
            }
        }

        return $data;
    }

    //--------------------------------------------------------------------

    protected function excluirApontamento($data)
    {
        if (!empty($data['id']) == false) {
            return $data;
        }

        $medicoes = $this->find($data['id']);
        if (empty($medicoes)) {
            return $data;
        }

        if (!is_array($medicoes)) {
            $medicoes = [$medicoes];
        }

        foreach ($medicoes as $medicao) {
            $apontamento = $this->db
                ->select('a.id')
                ->join('ei_alocados b', 'b.id = a.id_alocado')
                ->join('ei_alocacoes_escolas c', 'c.id = b.id_alocacao_escola')
                ->where('c.id_escola', $medicao->id_escola)
                ->where('b.id_cuidador', $medicao->id_usuario)
                ->where('a.data', $medicao->data_evento)
                ->get('ei_apontamentos a')
                ->row();

            if ($apontamento) {
                $this->db->delete('ei_apontamentos', ['id' => $apontamento->id]);
            }
        }

        return $data;
    }

}
