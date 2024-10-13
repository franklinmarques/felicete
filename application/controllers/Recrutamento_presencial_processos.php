<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recrutamento_presencial_processos extends MY_Controller
{
    public function index()
    {
        $this->online();
    }

    //--------------------------------------------------------------------

    public function online()
    {
        $data = [
            'id_usuario' => '',
            'id_candidato' => '',
            'requisicao' => '',
            'nome_candidato' => '',
            'nome_cargo' => '',
            'nome_requisicao' => '',
            'modelos' => ['' => 'selecione ...'],
        ];

        if ($this->uri->rsegment(3)) {
            $row = $this->db
                ->select('IFNULL(d.id, e.id) AS id', false)
                ->select('IFNULL(d.nome, e.nome) AS nome', false)
                ->select('c.nome AS nome_cargo, a.id AS candidato, b.id AS id_requisicao, b.numero AS nome_requisicao', false)
                ->join('requisicoes_pessoal b', 'b.id = a.id_requisicao')
                ->join('empresa_cargos c', 'c.id = b.id_cargo', 'left')
                ->join('recrutamento_usuarios d', 'd.id = a.id_usuario', 'left')
                ->join('recrutamento_google e', 'e.id = a.id_usuario_banco', 'left')
                ->where('a.id', $this->uri->rsegment(3))
                ->get('requisicoes_pessoal_candidatos a')
                ->row();

            if ($row) {
                $data['id_usuario'] = $row->id;
                $data['id_candidato'] = $row->candidato;
                $data['requisicao'] = $row->id_requisicao;
                $data['nome_candidato'] = $row->nome;
                $data['nome_cargo'] = $row->nome_cargo;
                $data['nome_requisicao'] = $row->nome_requisicao;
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

        $this->load->view('recrutamento_presencial_processos', $data);
    }

    //--------------------------------------------------------------------

    public function presencial()
    {
        $data = [
            'id_usuario' => '',
            'id_candidato' => '',
            'requisicao' => '',
            'nome_candidato' => '',
            'nome_cargo' => '',
            'nome_requisicao' => '',
            'modelos' => ['' => 'selecione ...'],
        ];

        if ($this->uri->rsegment(3)) {
            $row = $this->db
                ->select('IFNULL(d.id, e.id) AS id', false)
                ->select('IFNULL(d.nome, e.nome) AS nome', false)
                ->select('c.nome AS nome_cargo, a.id AS candidato, b.id AS id_requisicao, b.numero AS nome_requisicao', false)
                ->join('requisicoes_pessoal b', 'b.id = a.id_requisicao')
                ->join('empresa_cargos c', 'c.id = b.id_cargo', 'left')
                ->join('recrutamento_usuarios d', 'd.id = a.id_usuario', 'left')
                ->join('recrutamento_google e', 'e.id = a.id_usuario_banco', 'left')
                ->where('a.id', $this->uri->rsegment(3))
                ->get('requisicoes_pessoal_candidatos a')
                ->row();

            if ($row) {
                $data['id_usuario'] = $row->id;
                $data['id_candidato'] = $row->candidato;
                $data['requisicao'] = $row->id_requisicao;
                $data['nome_candidato'] = $row->nome;
                $data['nome_cargo'] = $row->nome_cargo;
                $data['nome_requisicao'] = $row->nome_requisicao;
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

        $this->load->view('recrutamento_presencial_processos2', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $idUsuario = null, string $idCandidato = null, string $tipoTeste = null)
    {
        $sql = "SELECT s.cargo,
                       s.id,
                       s.nome,
                       s.data_inicio, 
                       s.data_termino, 
                       (CASE s.tipo_modelo 
                        WHEN 'C' THEN ''
                        WHEN 'J' THEN ''
                        WHEN 'D' THEN s.digitacao_resposta 
                        WHEN 'E' THEN s.total_nota 
                        WHEN 'I' THEN s.total_nota 
                        ELSE IF(s.tipo_modelo IN ('C', 'J', 'D', 'E', 'I', 'F'), 100, s.soma_resposta * 100 / s.soma_peso) END) AS aproveitamento,
                       s.tipo_modelo,
                       s.tipo_teste,
                       s.nota_aproveitamento,
                       s.digitacao_pergunta
                FROM (SELECT d.id, 
                             b.nome AS cargo,
                             d.tipo_teste,
                             d.nota_aproveitamento,
                             IFNULL(e.nome, d.nome) AS nome,
                             e.tipo AS tipo_modelo,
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
                              FROM requisicoes_pessoal_resultados h 
                              INNER JOIN recrutamento_alternativas i ON 
                                         i.id = h.id_alternativa 
                              WHERE h.id_teste = d.id) AS soma_resposta,
                             (SELECT ROUND(SUM(nota) / COUNT(id), 1) 
                               FROM requisicoes_pessoal_resultados 
                               WHERE id_teste = d.id) AS total_nota,
                             (CASE e.tipo WHEN 'D' THEN (SELECT DISTINCT(j.pergunta) FROM recrutamento_perguntas j WHERE j.id_modelo = e.id) ELSE null END) AS digitacao_pergunta,
                             (CASE e.tipo WHEN 'D' THEN (SELECT DISTINCT(k.resposta) FROM recrutamento_resultados k WHERE k.id_teste = d.id) ELSE null END) AS digitacao_resposta
                      FROM requisicoes_pessoal a 
                      LEFT JOIN empresa_cargos b ON
                                 b.id = a.id_cargo
                      LEFT JOIN requisicoes_pessoal_candidatos c ON
                                c.id_requisicao = a.id
                      LEFT JOIN recrutamento_candidatos c2 ON
                                c2.id = c.id_usuario AND c.id_usuario = '$idUsuario'
                      LEFT JOIN requisicoes_pessoal_testes d ON 
                                d.id_candidato = c.id
                      LEFT JOIN recrutamento_modelos e ON
                                e.id = d.id_modelo
                      WHERE 1";
        if ($idCandidato) {
            $sql .= " AND c.id = '$idCandidato' AND d.id IS NOT NULL";
        }
        if ($tipoTeste) {
            $sql .= " AND d.tipo_teste = '" . ($tipoTeste === '2' ? 'P' : 'O') . "'";
        }
        $sql .= ') s';

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            if ($row->tipo_teste === 'P') {
                $notaAproveitamento = str_replace('.', ',', $row->nota_aproveitamento);
            } elseif ($row->tipo_modelo === 'D') {
                similar_text($row->digitacao_pergunta, $row->aproveitamento, $percent);
                $notaAproveitamento = $row->aproveitamento !== null ? number_format($percent, 1, ',', '') : null;
            } elseif ($row->tipo_modelo === 'C') {
                $notaAproveitamento = null;
            } else {
                $notaAproveitamento = is_numeric($row->aproveitamento) ? number_format($row->aproveitamento, 1, ',', '') : null;
            }

            if ($row->nome) {
                if ($row->tipo_teste === 'P') {
                    $acoesTeste = '<button class="btn btn-sm btn-info" title="Editar" onclick="editTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                                   <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                                   <button class="btn btn-sm btn-primary disabled" title="Relatório"><i class="glyphicon glyphicon-list-alt"></i> Relatório</button>';
                } else {
                    $acoesTeste = '<button class="btn btn-sm btn-info" title="Editar" onclick="editTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                                   <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                                   <a class="btn btn-sm btn-primary" href="' . site_url('recrutamento_presencial/relatorio/' . $row->id) . '" title="Relatório"><i class="glyphicon glyphicon-list-alt"></i> Relatório</a>';
                }
            } else {
                $acoesTeste = '<button class="btn btn-sm btn-info disabled"><i class="glyphicon glyphicon-pencil"></i></button>
                               <button class="btn btn-sm btn-danger disabled"><i class="glyphicon glyphicon-trash"></i></button>
                               <button class="btn btn-sm btn-primary disabled"><i class="glyphicon glyphicon-list-alt"></i> Relatório</button>';
            }

            $data[] = [
                $row->cargo,
                '<button class="btn btn-info btn-sm" title="Adicionar teste" onclick="addTeste()"><i class="glyphicon glyphicon-plus"></i> Adicionar teste</button>',
                $row->nome,
                $row->data_inicio,
                $row->data_termino,
                $notaAproveitamento,
                $acoesTeste,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(string $id = null)
    {
        $data = $this->db
            ->get_where('requisicoes_pessoal_testes', ['id' => $id])
            ->row();

        $data->hora_inicio = date('H:i', strtotime($data->data_inicio));
        $data->hora_termino = date('H:i', strtotime($data->data_termino));
        $data->data_inicio = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_inicio)));
        $data->data_termino = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_termino)));
        $data->nota_aproveitamento = number_format($data->nota_aproveitamento, 1, ',', '');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();

        if ($data['tipo_teste'] != 'P' and empty($data['id_modelo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Nenhum modelo selecionado']));
        }

        $dataInicio = strtotime(str_replace('/', '-', $data['data_inicio'] . ' ' . ($data['hora_inicio'] ?? '00:00') . ':00'));
        if ($data['tipo_teste'] != 'P') {
            $dataTermino = strtotime(str_replace('/', '-', $data['data_termino'] . ' ' . ($data['hora_termino'] ?? '23:59') . ':59'));
        } else {
            $dataTermino = null;
        }
        if ($data['tipo_teste'] == 'P' and empty($dataInicio)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Data de início não encontrada']));
        } elseif ($data['tipo_teste'] != 'P' and !($dataInicio && $dataTermino)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Data de início ou término não encontrada']));
        }
        if ($data['tipo_teste'] != 'P' and $dataTermino < $dataInicio) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Data de início maior do que a Data de término']));
        }
        if ($data['tipo_teste'] != 'P' and ($data['minutos_duracao'] * 60) > ($dataTermino - $dataInicio + 86400)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Tempo máximo maior que minutos entre as datas de início e término']));
        }

        $data['data_inicio'] = date('Y-m-d H:i:s', $dataInicio);
        $data['data_termino'] = $dataTermino ? date('Y-m-d H:i:s', $dataTermino) : null;
        if (isset($data['nota_aproveitamento'])) {
            if (strlen($data['nota_aproveitamento']) > 0) {
                $data['nota_aproveitamento'] = str_replace(',', '.', $data['nota_aproveitamento']);
            } else {
                $data['nota_aproveitamento'] = null;
            }
        }
        if (!empty($data['observacoes']) == false) {
            $data['observacoes'] = null;
        }

        $perguntas = $data['perguntas'] ?? '';
        $alternativas = $data['alternativas'] ?? '';
        $aleatorizacao = $perguntas && $alternativas ? 'T' : $perguntas . $alternativas;
        $data['aleatorizacao'] = strlen($aleatorizacao) > 0 ? $aleatorizacao : null;

        unset($data['hora_inicio'], $data['hora_termino'], $data['perguntas'], $data['alternativas']);

        $status = $this->db->insert('requisicoes_pessoal_testes', $data);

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

        if ($data['tipo_teste'] != 'P' and empty($data['id_modelo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Nenhum modelo selecionado']));
        }

        $dataInicio = strtotime(str_replace('/', '-', $data['data_inicio'] . ' ' . ($data['hora_inicio'] ?? '00:00') . ':00'));
        if ($data['tipo_teste'] != 'P') {
            $dataTermino = strtotime(str_replace('/', '-', $data['data_termino'] . ' ' . ($data['hora_termino'] ?? '23:59') . ':59'));
        } else {
            $dataTermino = null;
        }
        if ($data['tipo_teste'] == 'P' and empty($dataInicio)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Data de início ou término não encontrada']));
        } elseif ($data['tipo_teste'] != 'P' and !($dataInicio && $dataTermino)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Data de início ou término não encontrada']));
        }
        if ($data['tipo_teste'] != 'P' and $dataTermino < $dataInicio) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Data de início maior do que a Data de término']));
        }
        if ($data['tipo_teste'] != 'P' and ($data['minutos_duracao'] * 60) > ($dataTermino - $dataInicio + 86400)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Tempo máximo maior que minutos entre as datas de início e término']));
        }

        $data['data_inicio'] = date('Y-m-d H:i:s', $dataInicio);
        $data['data_termino'] = $dataTermino ? date('Y-m-d H:i:s', $dataTermino) : null;
        if (isset($data['nota_aproveitamento'])) {
            if (strlen($data['nota_aproveitamento']) > 0) {
                $data['nota_aproveitamento'] = str_replace(',', '.', $data['nota_aproveitamento']);
            } else {
                $data['nota_aproveitamento'] = null;
            }
        }
        if (!empty($data['observacoes']) == false) {
            $data['observacoes'] = null;
        }

        $perguntas = $data['perguntas'] ?? '';
        $alternativas = $data['alternativas'] ?? '';
        $aleatorizacao = $perguntas && $alternativas ? 'T' : $perguntas . $alternativas;
        $data['aleatorizacao'] = strlen($aleatorizacao) > 0 ? $aleatorizacao : null;
        $where = ['id' => $data['id']];
        unset($data['id'], $data['hora_inicio'], $data['hora_termino'], $data['perguntas'], $data['alternativas']);

        $status = $this->db->update('requisicoes_pessoal_testes', $data, $where);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete(string $id = null)
    {
        $status = $this->db->delete('requisicoes_pessoal_testes', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }
}
