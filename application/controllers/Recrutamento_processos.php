<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recrutamento_processos extends MY_Controller
{
    public function index()
    {
        $this->gerenciar();
    }

    //--------------------------------------------------------------------

    public function gerenciar()
    {
        $data = [
            'id_usuario' => '',
            'id_candidato' => '',
            'recrutamento' => '',
            'nome_candidato' => '',
            'nome_cargo' => '',
            'nome_recrutamento' => '',
            'modelos' => ['' => 'selecione ...'],
        ];

        if ($this->uri->rsegment(3)) {
            $row = $this->db
                ->select('a.id, a.nome, c.cargo AS nome_cargo, b.id AS candidato')
                ->select('d.id AS id_recrutamento, d.nome AS nome_recrutamento')
                ->join('recrutamento_candidatos b', 'b.id_usuario = a.id')
                ->join('recrutamento_cargos c', 'c.id = b.id_cargo')
                ->join('recrutamento d', 'd.id = c.id_recrutamento')
                ->where('b.id', $this->uri->rsegment(3))
                ->get('recrutamento_usuarios a')
                ->row();

            if ($row) {
                $data['id_usuario'] = $row->id;
                $data['id_candidato'] = $row->candidato;
                $data['recrutamento'] = $row->id_recrutamento;
                $data['nome_candidato'] = $row->nome;
                $data['nome_cargo'] = $row->nome_cargo;
                $data['nome_recrutamento'] = $row->nome_recrutamento;
            }
        }

        $rows = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get('recrutamento_modelos')
            ->result();

        foreach ($rows as $row) {
            $data['modelos'][$row->id] = $row->nome;
        }

        $this->load->view('recrutamento_processos', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $idUsuario = null, string $idCandidato = null)
    {
        $sql = "SELECT s.cargo,
                       s.id,
                       s.nome,
                       s.data_inicio, 
                       s.data_termino, 
                       (CASE s.tipo 
                        WHEN 'C' THEN ''
                        WHEN 'D' THEN s.digitacao_resposta 
                        WHEN 'E' THEN s.total_nota 
                        WHEN 'I' THEN s.total_nota 
                        ELSE (s.soma_resposta * 100 / s.soma_peso) END) AS aproveitamento,
                       s.tipo,
                       s.digitacao_pergunta
                FROM (SELECT d.id, 
                             b.cargo,
                             e.nome,
                             e.tipo,
                             DATE_FORMAT(d.data_inicio, '%d/%m/%Y') AS data_inicio, 
                             DATE_FORMAT(d.data_termino, '%d/%m/%Y') AS data_termino,
                             (SELECT SUM(x.peso)
                              FROM (SELECT g.id_modelo, 
                                           MAX(f.peso) AS peso
                                    FROM recrutamento_alternativas f
                                    INNER JOIN recrutamento_perguntas g ON
                                               g.id = f.id_pergunta
                                    GROUP BY g.id) x 
                              WHERE x.id_modelo = e.id) AS soma_peso,
                             (SELECT SUM(i.peso)
                              FROM recrutamento_resultados h 
                              INNER JOIN recrutamento_alternativas i ON 
                                         i.id = h.id_alternativa 
                              WHERE h.id_teste = d.id) AS soma_resposta,
                             (SELECT ROUND(SUM(nota) / COUNT(id), 1) 
                               FROM recrutamento_resultados 
                               WHERE id_teste = d.id) AS total_nota,
                             (CASE e.tipo WHEN 'D' THEN (SELECT j.pergunta FROM recrutamento_perguntas j WHERE j.id_modelo = e.id) ELSE null END) AS digitacao_pergunta,
                             (CASE e.tipo WHEN 'D' THEN (SELECT k.resposta FROM recrutamento_resultados k WHERE k.id_teste = d.id) ELSE null END) AS digitacao_resposta
                      FROM `recrutamento` a 
                      LEFT JOIN recrutamento_cargos b ON
                                 b.id_recrutamento = a.id
                      LEFT JOIN recrutamento_candidatos c ON
                                c.id_cargo = b.id AND c.id_usuario = '$idUsuario'
                      LEFT JOIN recrutamento_testes d ON 
                                d.id_candidato = c.id
                      LEFT JOIN recrutamento_modelos e ON
                                e.id = d.id_modelo";
        if ($idCandidato) {
            $sql .= " WHERE c.id = '$idCandidato' AND d.id IS NOT NULL";
        }
        $sql .= ') s';

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            if ($row->tipo === 'D') {
                similar_text($row->digitacao_pergunta, $row->aproveitamento, $percent);
                $aproveitamento = $row->aproveitamento !== null ? number_format($percent, 1, ',', '') : null;
            } elseif ($row->tipo === 'C') {
                $aproveitamento = null;
            } else {
                $aproveitamento = $row->aproveitamento !== null ? number_format($row->aproveitamento, 1, ',', '') : null;
            }

            if ($row->nome) {
                $acoes = '<button class="btn btn-sm btn-info" title="Editar" onclick="editTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                          <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                          <a class="btn btn-sm btn-primary" href="' . site_url('recrutamento/relatorio/' . $row->id) . '" title="Relatório"><i class="glyphicon glyphicon-list-alt"></i> Relatório</a>';
            } else {
                $acoes = '<button class="btn btn-sm btn-info disabled"><i class="glyphicon glyphicon-pencil"></i></button>
                          <button class="btn btn-sm btn-danger disabled"><i class="glyphicon glyphicon-trash"></i></button>
                          <button class="btn btn-sm btn-primary disabled"><i class="glyphicon glyphicon-list-alt"></i> Relatório</button>';
            }

            $data[] = [
                $row->cargo,
                '<button class="btn btn-info btn-sm" title="Adicionar teste" onclick="addTeste()"><i class="glyphicon glyphicon-plus"></i> Adicionar teste</button>',
                $row->nome,
                $row->data_inicio,
                $row->data_termino,
                $aproveitamento,
                $acoes,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(string $id = null)
    {
        $data = $this->db
            ->get_where('recrutamento_testes', ['id' => $id])
            ->row();

        $data->hora_inicio = date('H:i', strtotime($data->data_inicio));
        $data->hora_termino = date('H:i', strtotime($data->data_termino));
        $data->data_inicio = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_inicio)));
        $data->data_termino = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_termino)));

        $data->aleatorizacao_ok = $this->db
                ->select('aleatorizacao')
                ->where('id', $data->id_modelo)
                ->get_where('recrutamento_modelos')
                ->row()
                ->aleatorizacao ?? null;

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();

        if (empty($data['id_modelo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Nenhum modelo selecionado']));
        }

        $dataInicio = strtotime(str_replace('/', '-', $data['data_inicio'] . ' ' . $data['hora_inicio'] . ':00'));
        $dataTermino = strtotime(str_replace('/', '-', $data['data_termino'] . ' ' . $data['hora_termino'] . ':59'));

        if (!($dataInicio && $dataTermino)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Data de início ou término não encontrada']));
        }
        if ($dataTermino < $dataInicio) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Data de início maior do que a Data de término']));
        }
        if (($data['minutos_duracao'] * 60) > ($dataTermino - $dataInicio + 86400)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Tempo máximo maior que minutos entre as datas de início e término']));
        }

        $data['data_inicio'] = date('Y-m-d H:i:s', $dataInicio);
        $data['data_termino'] = date('Y-m-d H:i:s', $dataTermino);

        $perguntas = $data['perguntas'] ?? '';
        $alternativas = $data['alternativas'] ?? '';
        $aleatorizacao = $perguntas && $alternativas ? 'T' : $perguntas . $alternativas;
        $data['aleatorizacao'] = strlen($aleatorizacao) > 0 ? $aleatorizacao : null;

        unset($data['hora_inicio'], $data['hora_termino'], $data['perguntas'], $data['alternativas']);

        $status = $this->db->insert('recrutamento_testes', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_add_cargo()
    {
        $data = [
            'id_recrutamento' => $this->input->post('id_recrutamento'),
            'cargo' => $this->input->post('cargo'),
        ];

        if (empty($data['cargo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O cargo não deve ficar sem nome']));
        }

        $this->db->trans_begin();

        $this->db->insert('recrutamento_cargos', $data);

        $data2 = [
            'id_cargo' => $this->db->insert_id(),
            'id_usuario' => $this->input->post('id_usuario'),
        ];

        $this->db->insert('recrutamento_candidatos', $data2);

        $status = $this->db->trans_status();
        if ($status === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->input->post();

        if (empty($data['id_modelo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Nenhum modelo selecionado']));
        }

        $dataInicio = strtotime(str_replace('/', '-', $data['data_inicio'] . ' ' . $data['hora_inicio'] . ':00'));
        $dataTermino = strtotime(str_replace('/', '-', $data['data_termino'] . ' ' . $data['hora_termino'] . ':59'));

        if (!($dataInicio && $dataTermino)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Data de início ou término não encontrada']));
        }
        if ($dataTermino < $dataInicio) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Data de início maior do que a Data de término']));
        }
        if (($data['minutos_duracao'] * 60) > ($dataTermino - $dataInicio + 86400)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Tempo máximo maior que minutos entre as datas de início e término']));
        }

        $data['data_inicio'] = date('Y-m-d H:i:s', $dataInicio);
        $data['data_termino'] = date('Y-m-d H:i:s', $dataTermino);

        $perguntas = $data['perguntas'] ?? '';
        $alternativas = $data['alternativas'] ?? '';
        $aleatorizacao = $perguntas && $alternativas ? 'T' : $perguntas . $alternativas;
        $data['aleatorizacao'] = strlen($aleatorizacao) > 0 ? $aleatorizacao : null;

        $where = ['id' => $data['id']];
        unset($data['id'], $data['hora_inicio'], $data['hora_termino'], $data['perguntas'], $data['alternativas']);

        $status = $this->db->update('recrutamento_testes', $data, $where);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete(string $id = null)
    {
        $status = $this->db->delete('recrutamento_testes', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }
}
