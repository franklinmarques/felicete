<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ei_apontamento_model extends MY_Model
{
    protected $table = 'ei_apontamento';

    protected $createdField = 'criado_em';

    protected $updatedField = 'atualizado_em';

    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_alocado' => 'required|is_natural_no_zero|max_length[11]',
        'data' => 'required|valid_date',
        'id_horario' => 'is_natural_no_zero|max_length[11]',
        'periodo' => 'numeric|less_than_equal_to[4]',
        'horario_inicio' => 'valid_time',
        'status' => 'required|in_list[FA,PV,AT,SA,FE,EM,RE,AF,EE,PN]',
        'id_usuario' => 'integer|max_length[11]',
        'id_alocado_sub1' => 'is_natural_no_zero|max_length[11]',
        'id_alocado_sub2' => 'is_natural_no_zero|max_length[11]',
        'horario_entrada_1' => 'valid_datetime',
        'horario_saida_1' => 'valid_datetime|after_datetime[horario_entrada_1]',
        'substituto_horario_1' => 'is_natural_no_zero|less_than_equal_to[2]',
        'horario_entrada_2' => 'valid_datetime|after_datetime[horario_saida_1]',
        'horario_saida_2' => 'valid_datetime|after_datetime[horario_entrada_2]',
        'substituto_horario_2' => 'is_natural_no_zero|less_than_equal_to[2]',
        'horario_entrada_3' => 'valid_datetime|after_datetime[horario_saida_2]',
        'horario_saida_3' => 'valid_datetime|after_datetime[horario_entrada_3]',
        'substituto_horario_3' => 'is_natural_no_zero|less_than_equal_to[2]',
        'desconto' => 'valid_time',
        'desconto_1' => 'valid_time',
        'desconto_2' => 'valid_time',
        'desconto_3' => 'valid_time',
        'desconto_sub1' => 'valid_time',
        'desconto_sub2' => 'valid_time',
        'observacoes' => 'max_length[4294967295]',
        'ocorrencia_cuidador_aluno' => 'max_length[4294967295]',
        'ocorrencia_professor' => 'max_length[4294967295]'
    ];

    protected static $status = [
        'FA' => 'Falta',
        'PV' => 'Posto vago',
        'AT' => 'Atraso',
        'SA' => 'Saída antecipada',
        'FE' => 'Feriado',
        'EM' => 'Emenda de feriado',
        'RE' => 'Recesso',
        'AF' => 'Aluno ausente',
        'EE' => 'Evento extra',
        'PN' => 'Presença normal',
        'SB' => 'Sábado',
        'DG' => 'Domingo',
    ];

    protected static $statusNegativos = [
        'FA' => 'Falta',
        'PV' => 'Posto vago',
        'AT' => 'Atraso',
        'SA' => 'Saída antecipada'
    ];

    protected static $periodo = [
        '0' => 'Madrugada',
        '1' => 'Manhã',
        '2' => 'Tarde',
        '3' => 'Noite'
    ];

    protected $beforeInsert = ['setIdHorario'];
    protected $beforeUpdate = ['setIdHorario'];

    protected $afterInsert = ['setUsuarioFrequencia'];
    protected $afterUpdate = ['setUsuarioFrequencia'];
    protected $beforeDelete = ['setUsuarioFrequencia'];

    //--------------------------------------------------------------------

    protected function setIdHorario($data)
    {
        if (!empty($data['data'])) {
            return $data;
        }

        $alocacao = $this->db
            ->select('c.*')
            ->join('ei_alocacao_escolas b', 'b.id = a.id_alocacao_escola')
            ->join('ei_alocacao c', 'c.id = b.id_alocacao')
            ->where('a.id', $data['id_alocado'])
            ->get('ei_alocados a')
            ->row();

        $semestre = $alocacao->semestre;
        $idMes = (int)date('n', strtotime($data['data'])) - ($semestre > 1 ? 6 : 0);

        $horario = $this->db
            ->where('id_alocado', $data['id_alocado'])
            ->where('dia_semana', date('w', strtotime($data['data'])))
            ->where('periodo', $data['periodo'])
            ->group_start()
            ->where('horario_inicio_mes' . $idMes, $data['horario_entrada_1'])
            ->or_where('horario_inicio_mes' . $idMes, $data['horario_entrada_2'])
            ->or_where('horario_inicio_mes' . $idMes, $data['horario_entrada_3'])
            ->or_where('horario_termino_mes' . $idMes, $data['horario_saida_1'])
            ->or_where('horario_termino_mes' . $idMes, $data['horario_saida_2'])
            ->or_where('horario_termino_mes' . $idMes, $data['horario_saida_3'])
            ->group_end()
            ->get('ei_alocados_horarios')
            ->row();

        $data['id_horario'] = $horario->id ?? null;

        return $data;
    }

    //--------------------------------------------------------------------

    protected function setUsuarioFrequencia($data)
    {
        $id = $data['id'] ?? $this->insertID;
        if (!is_array($id)) {
            $id = [$id];
        }

        $apontamento = $this->db
            ->where_in('id', $id)
            ->get('ei_apontamento')
            ->row();


        $alocado = $this->db
            ->select('a.*, b.id_escola, c.semestre', false)
            ->join('ei_alocacao_escolas b', 'b.id = a.id_alocacao_escola')
            ->join('ei_alocacao c', 'c.id = b.id_alocacao')
            ->where('a.id', $apontamento->id_alocado)
            ->get('ei_alocados a')
            ->row();

        $periodo = $apontamento->periodo ?? $this->input->post('periodo');
        $periodoExistente = $apontamento->periodo ?? null;
        $status = !empty($data['data']) ? ['FA' => 'FT', 'PV' => 'PV', 'FE' => 'FR', 'EM' => 'EF', 'RE' => 'RE', 'EE' => 'EE'] : [];

        $usuarioFrequencias = $this->db
            ->select("*, horario_entrada_{$periodo} AS horario_entrada", false)
            ->where('id_usuario', $alocado->id_cuidador)
            ->where('data_evento', $apontamento->data)
            ->where('id_escola', $alocado->id_escola)
            ->group_start()
            ->where('(horario_entrada_1 IS NOT NULL AND horario_saida_1 IS NULL)')
            ->or_where('(horario_entrada_2 IS NOT NULL AND horario_saida_2 IS NULL)')
            ->or_where('(horario_entrada_3 IS NOT NULL AND horario_saida_3 IS NULL)')
            ->group_end()
            ->order_by('horario_entrada_real_3', 'desc')
            ->order_by('horario_entrada_real_2', 'desc')
            ->order_by('horario_entrada_real_1', 'desc')
            ->get('ei_usuarios_frequencias')
            ->result();
        $usuarioFrequencia = $usuarioFrequencias[0] ?? null;
        foreach ($usuarioFrequencias as $row) {
            if (is_null($row->horario_entrada)) {
                $usuarioFrequencia = $row;
            }
        }

        if (isset($data['purge'])) {
            $frequenciaAtual = $this->db
                ->where("horario_entrada_real_{$periodo} IS NOT NULL")
                ->where("horario_saida_real_{$periodo} IS NOT NULL")
                ->where('id_usuario', $alocado->id_cuidador)
                ->where('data_evento', $apontamento->data)
                ->where('id_escola', $alocado->id_escola)
                ->get('ei_usuarios_frequencias')
                ->row();

            if (!empty($frequenciaAtual->id)) {
                switch ($periodo) {
                    case '0':
                        $this->db->where('horario_entrada_real_1 IS NULL AND horario_saida_real_1 IS NULL');
                        $this->db->or_where('horario_entrada_real_2 IS NULL AND horario_saida_real_2 IS NULL');
                        $this->db->or_where('horario_entrada_real_3 IS NULL AND horario_saida_real_3 IS NULL');
                        break;
                    case '1':
                        $this->db->where('horario_entrada_real_2 IS NULL AND horario_saida_real_2 IS NULL');
                        $this->db->where('horario_entrada_real_3 IS NULL AND horario_saida_real_3 IS NULL');
                        break;
                    case '2':
                        $this->db->where('horario_entrada_real_1 IS NULL AND horario_saida_real_1 IS NULL');
                        $this->db->where('horario_entrada_real_3 IS NULL AND horario_saida_real_3 IS NULL');
                        break;
                    case '3':
                        $this->db->where('horario_entrada_real_1 IS NULL AND horario_saida_real_1 IS NULL');
                        $this->db->where('horario_entrada_real_2 IS NULL AND horario_saida_real_2 IS NULL');
                        break;
                }
                $this->db
                    ->where('id', $frequenciaAtual->id)
                    ->delete('ei_usuarios_frequencias');
            }
            return $data;
        }

        $mes = date('m', strtotime($apontamento->data));
        $idMes = intval($mes) - (intval($alocado->semestre) > 1 ? 6 : 0);
        $diaSemana = date('w', strtotime($apontamento->data));
        $dataApontamento = $this->db
            ->select('a.id AS id_alocado_evento, j.*, f.minutos_tolerancia_entrada_saida', false)
            ->select("IF(j.status = 'EE', j.horario_entrada_{$periodo}, g.horario_inicio_mes{$idMes}) AS horario_inicio", false)
            ->select("IF(j.status = 'EE', j.horario_saida_{$periodo}, g.horario_termino_mes{$idMes}) AS horario_termino", false)
            ->select("IF(j.status = 'EE', CONCAT('Evento Extra (', TIME_FORMAT(SEC_TO_TIME(TIMESTAMPDIFF(SECOND, horario_entrada_{$periodo}, horario_saida_{$periodo})), '%H:%i'), ')'), j.observacoes) AS observacoes_medicao", false)
            ->select(["GROUP_CONCAT(i.aluno ORDER BY i.aluno ASC SEPARATOR ', ') AS alunos"], false)
            ->join('ei_alocacao_escolas b', 'b.id = a.id_alocacao_escola')
            ->join('ei_alocacao c', 'c.id = b.id_alocacao')
            ->join('ei_ordem_servico_escolas d', 'd.id = b.id_os_escola')
            ->join('ei_ordem_servico e', 'e.id = d.id_ordem_servico')
            ->join('ei_contratos f', 'f.id = e.id_contrato')
            ->join('ei_alocados_horarios g', "g.id_alocado = a.id AND g.dia_semana = '{$diaSemana}' AND g.periodo = '{$periodo}'", 'left')
            ->join('ei_matriculados_turmas h', 'h.id_alocado_horario = g.id', 'left')
            ->join('ei_matriculados i', 'i.id = h.id_matriculado AND i.id_alocacao_escola = b.id', 'left')
            ->join('ei_apontamento j', "j.id_alocado = a.id AND j.data = '{$apontamento->data}'", 'left')
            ->where('a.id', $alocado->id)
            ->get('ei_alocados a')
            ->row();
        if ($usuarioFrequencia) {
            if ($periodo) {
                $this->db
                    ->set('horario_entrada_' . $periodo, $dataApontamento->horario_inicio ?? null)
                    ->set('horario_saida_' . $periodo, $dataApontamento->horario_termino ?? null)
                    ->set('horario_entrada_real_' . $periodo, $data['data']['horario_entrada_' . $periodo] ?? null)
                    ->set('horario_saida_real_' . $periodo, $data['data']['horario_saida_' . $periodo] ?? null)
                    ->set('status_entrada_' . $periodo, $status[$apontamento->status] ?? null)
                    ->set('status_saida_' . $periodo, $status[$apontamento->status] ?? null);
            } else {
                $this->db
                    ->set('status_entrada_1', $status[$apontamento->status] ?? null)
                    ->set('status_saida_1', $status[$apontamento->status] ?? null)
                    ->set('status_entrada_2', $status[$apontamento->status] ?? null)
                    ->set('status_saida_2', $status[$apontamento->status] ?? null)
                    ->set('status_entrada_3', $status[$apontamento->status] ?? null)
                    ->set('status_saida_3', $status[$apontamento->status] ?? null);
            }
            $this->db
                ->set('observacoes', $dataApontamento->observacoes_medicao ?? null)
                ->where('id', $usuarioFrequencia->id)
                ->update('ei_usuarios_frequencias');
        } else {
            $dataFrequencia = [
                'id_usuario' => $alocado->id_cuidador,
                'data_evento' => $apontamento->data,
                'periodo_atual' => $periodo ?: 1,
                'id_escola' => $alocado->id_escola ?? null,
                'alunos' => $apontamento->alunos ?? null,
                'observacoes' => $apontamento->observacoes_medicao ?? null,
            ];

            if ($periodo) {
                $dataFrequencia['horario_entrada_real_' . $periodo] = $data['data']['horario_entrada_' . $periodo] ?? null;
                $dataFrequencia['horario_saida_real_' . $periodo] = $data['data']['horario_saida_' . $periodo] ?? null;
                $dataFrequencia['horario_entrada_' . $periodo] = $dataApontamento->horario_inicio ?? $dataFrequencia['horario_entrada_real_' . $periodo];
                $dataFrequencia['horario_saida_' . $periodo] = $dataApontamento->horario_termino ?? $dataFrequencia['horario_saida_real_' . $periodo];
                $dataFrequencia['status_entrada_' . $periodo] = $status[$apontamento->status] ?? null;
                $dataFrequencia['status_saida_' . $periodo] = $status[$apontamento->status] ?? null;
            } else {
                $dataFrequencia['status_entrada_1'] = $status[$apontamento->status] ?? null;
                $dataFrequencia['status_saida_1'] = $status[$apontamento->status] ?? null;
                $dataFrequencia['status_entrada_2'] = $status[$apontamento->status] ?? null;
                $dataFrequencia['status_saida_2'] = $status[$apontamento->status] ?? null;
                $dataFrequencia['status_entrada_3'] = $status[$apontamento->status] ?? null;
                $dataFrequencia['status_saida_3'] = $status[$apontamento->status] ?? null;
            }

            if ($data['data']['status'] == 'EE') {
//                var_dump($data['data']['horario_entrada_' . $periodo]);exit;
                $descontoEntrada = timeToSec(explode(' ', $data['data']['horario_entrada_' . $periodo])[1] ?? null);
                $descontoSaida = timeToSec(explode(' ', $data['data']['horario_saida_' . $periodo])[1] ?? null);
                $descontoObs = secToTime($descontoSaida - $descontoEntrada, false);
                $dataFrequencia['observacoes'] = "Evento Extra ({$descontoObs})";
            }

            $this->db->insert('ei_usuarios_frequencias', $dataFrequencia);
        }

        return $data;
    }

}
