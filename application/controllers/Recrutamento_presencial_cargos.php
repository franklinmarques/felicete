<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Recrutamento_presencial_cargos extends MY_Controller
{
    public function index()
    {
        $this->gerenciar();
    }

    //--------------------------------------------------------------------

    public function gerenciar()
    {
        $data = [
            'requisicao' => '',
            'nome_requisicao' => '',
            'numero_vagas' => '',
            'numero_contratados' => '',
            'data_abertura' => '',
            'nome_requisitante' => '',
            'previsao_inicio' => '',
            'cargo_funcao' => '',
            'data_aprovacao' => '',
            'aprovado_por' => '',
            'tempo_aprovacao' => '',
            'dias_restantes' => '',
            'spa' => '',
            'local_trabalho' => '',
        ];

        if ($this->uri->rsegment(3)) {
            $row = $this->db
                ->select('a.id, a.numero, a.spa, a.numero_vagas, a.local_trabalho, a.aprovado_por')
                ->select("CASE a.tipo_vaga WHEN 'I' THEN 'Interna' WHEN 'E' THEN 'Externa' ELSE 'Indefinido' END AS tipo_vaga", false)
                ->select("DATE_FORMAT(a.data_abertura, '%d/%m/%Y') AS data_abertura", false)
                ->select("DATE_FORMAT(a.previsao_inicio, '%d/%m/%Y') AS previsao_inicio", false)
                ->select("DATE_FORMAT(a.data_aprovacao, '%d/%m/%Y') AS data_aprovacao", false)
                ->select('DATEDIFF(a.data_aprovacao, a.data_abertura) AS tempo_aprovacao', false)
                ->select('DATEDIFF(a.previsao_inicio, NOW()) AS dias_restantes', false)
                ->select("IFNULL(CONCAT(b.nome, '/', c.nome), a.cargo_funcao_alternativo) AS cargo_funcao", false)
                ->select("CONCAT(e.nome, '/', f.nome) AS area_setor", false)
                ->select("CONCAT(d.nome, '/', e.nome, ' - ', f.nome) AS estrutura", false)
                ->select("IF(a.tipo_vaga = 'I', g.nome, a.requisitante_externo)  AS requisitante", false)
                ->join('empresa_cargos b', 'b.id = a.id_cargo', 'left')
                ->join('empresa_funcoes c', 'c.id = a.id_funcao', 'left')
                ->join('empresa_departamentos d', 'd.id = a.id_depto', 'left')
                ->join('empresa_areas e', 'e.id = a.id_area', 'left')
                ->join('empresa_setores f', 'f.id = a.id_setor', 'left')
                ->join('usuarios g', 'g.id = a.requisitante_interno', 'left')
                ->where('a.id', $this->uri->rsegment(3))
                ->get('requisicoes_pessoal a')
                ->row();

            if ($row) {
                $data['numero_contratados'] = $this->db
                    ->where('id_requisicao', $row->id)
                    ->where('aprovado', '1')
                    ->get('requisicoes_pessoal_candidatos')
                    ->num_rows();

                $data['requisicao'] = $row->id;
                $data['nome_requisicao'] = $row->numero;
                $data['numero_vagas'] = $row->numero_vagas;
                $data['data_abertura'] = $row->data_abertura;
                $data['previsao_inicio'] = $row->previsao_inicio;
                $data['cargo_funcao'] = $row->cargo_funcao;
                $data['data_aprovacao'] = $row->data_aprovacao;
                $data['aprovado_por'] = $row->aprovado_por;
                $data['tempo_aprovacao'] = $row->tempo_aprovacao;
                $data['dias_restantes'] = $row->dias_restantes;
                $data['spa'] = $row->spa;
                $data['local_trabalho'] = $row->local_trabalho;
                if ($row->tipo_vaga == 'Externa') {
                    $data['nome_requisitante'] = $row->requisitante;
                } elseif ($this->session->userdata('tipo') == 'selecionador') {
                    $data['nome_requisitante'] = $row->estrutura . ' - ' . $row->requisitante;
                } else {
                    $data['nome_requisitante'] = $row->area_setor . ' - ' . $row->requisitante;
                }
            }
        }

        $estagios = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get('requisicoes_pessoal_estagios')
            ->result();

        $data['estagios'] = ['' => 'selecione...'] + array_column($estagios, 'nome', 'id');

        $escolaridade = $this->db
            ->select('id, nome')
            ->order_by('id', 'asc')
            ->get('escolaridades')
            ->result();

        $data['escolaridade'] = ['' => 'selecione...'] + array_column($escolaridade, 'nome', 'id');

        $estados = $this->db
            ->order_by('estado', 'asc')
            ->get('estados')
            ->result();

        $data['estados'] = ['' => 'selecione...'] + array_column($estados, 'estado', 'cod_uf');

        $cidades = $this->db
            ->where('cod_uf', ESTADO_DEFAULT)
            ->order_by('municipio', 'asc')
            ->get('municipios')
            ->result();

        $data['cidades'] = ['' => 'selecione...'] + array_column($cidades, 'municipio', 'cod_mun');

        $this->load->view('recrutamento_presencial_cargo', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $id = null)
    {
        $sql = "SELECT s.id, 
                       s.cargo_funcao, 
                       s.id_usuario,
                       s.candidato,
                       s.id_candidato,
                       (CASE s.tipo_modelo 
                        WHEN 'C' THEN ''
                        WHEN 'D' THEN s.digitacao_resposta 
                        WHEN 'E' THEN s.total_nota 
                        WHEN 'I' THEN s.total_nota 
                        ELSE (s.soma_resposta * 100 / s.soma_peso) END) AS aproveitamento1,
                       s.aprovado,
                       s.aproveitamento2
                FROM (SELECT a.id, 
                             CONCAT(b.nome, '/', c.nome) AS cargo_funcao, 
                             d.id_usuario,
                             e.nome AS candidato,
                             d.id AS id_candidato,
                             d.aprovado,
                             g.tipo AS tipo_modelo,
                             (SELECT SUM(x.peso)
                              FROM (SELECT g1.id_modelo, 
                                           MAX(f1.peso) AS peso
                                    FROM recrutamento_alternativas f1
                                    INNER JOIN recrutamento_perguntas g1 ON
                                               g1.id = f1.id_pergunta
                                    GROUP BY g1.id) x 
                              WHERE x.id_modelo = g.id) AS soma_peso,
                             (SELECT SUM(i.peso)
                              FROM requisicoes_pessoal_resultados h 
                              INNER JOIN recrutamento_alternativas i ON 
                                         i.id = h.id_alternativa 
                              WHERE h.id_teste = f.id) AS soma_resposta,
                             (SELECT ROUND(SUM(nota) / COUNT(id), 1) 
                               FROM requisicoes_pessoal_resultados 
                               WHERE id_teste = f.id) AS total_nota,
                             (CASE g.tipo WHEN 'D' THEN (SELECT j.pergunta FROM recrutamento_perguntas j WHERE j.id_modelo = g.id) ELSE null END) AS digitacao_pergunta,
                             (CASE g.tipo WHEN 'D' THEN (SELECT k.resposta FROM requisicoes_pessoal_resultados k WHERE k.id_teste = f.id) ELSE null END) AS digitacao_resposta,
                             AVG(f.nota_aproveitamento) AS aproveitamento2
                      FROM requisicoes_pessoal a
                      INNER JOIN empresa_cargos b
                                 ON b.id = a.id_cargo
                      INNER JOIN empresa_funcoes c
                                 ON c.id = a.id_funcao
                      LEFT JOIN requisicoes_pessoal_candidatos d
                                ON d.id_requisicao = a.id
                      LEFT JOIN recrutamento_usuarios e
                                ON e.id = d.id_usuario
                      LEFT JOIN requisicoes_pessoal_testes f
                                ON f.id_candidato = d.id
                      LEFT JOIN recrutamento_modelos g
                                ON g.id = f.id_modelo";
        if ($id) {
            $sql .= " WHERE a.id = '$id'";
        }
        $sql .= ' GROUP BY a.id, d.id)s';

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            if ($row->candidato) {
                if ($row->aprovado === 1) {
                    $acoesCandidato = '<button class="btn btn-sm btn-danger" title="Excluir candidato" onclick="deleteCandidato(\'' . $row->id_candidato . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                                       <button class="btn btn-sm btn-info" title="Desaprovar candidato" onclick="desaprovarCandidato(\'' . $row->id_candidato . '\')"><i class="glyphicon glyphicon-ok"></i> Aprovado</button>';
                } elseif ($row->aprovado === 0) {
                    $acoesCandidato = '<button class="btn btn-sm btn-danger" title="Excluir candidato" onclick="deleteCandidato(\'' . $row->id_candidato . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                                       <button class="btn btn-sm btn-warning" title="Desaprovar candidato" onclick="desaprovarCandidato(\'' . $row->id_candidato . '\')"><i class="glyphicon glyphicon-ok"></i> Reprovado</button>';
                } else {
                    $acoesCandidato = '<button class="btn btn-sm btn-danger" title="Excluir candidato" onclick="deleteCandidato(\'' . $row->id_candidato . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                                       <button class="btn btn-sm btn-success" title="Aprovar candidato" onclick="aprovarCandidato(\'' . $row->id_candidato . '\')"><i class="glyphicon glyphicon-ok"></i> Aprovar</button>';
                }
            } else {
                $acoesCandidato = '<button class="btn btn-sm btn-danger disabled"><i class="glyphicon glyphicon-trash"></i></button>
                                   <button class="btn btn-sm btn-success disabled"><i class="glyphicon glyphicon-ok"></i> Aprovar</button>';
            }
            $row[] = number_format($row->aproveitamento1, 1, ',', '');
            if ($row->candidato) {
                $acaoProcessoOnline = '<a class="btn btn-sm btn-primary" href="' . site_url('recrutamento_presencial_processos/online/' . $row->id_candidato) . '" title="Ver processo"><i class="glyphicon glyphicon-list-alt"></i> Testes</a>';
            } else {
                $acaoProcessoOnline = '<button class="btn btn-sm btn-primary disabled"><i class="glyphicon glyphicon-list-alt"></i> Testes</button>';
            }
            $row[] = number_format($row->aproveitamento2, 1, ',', '');
            if ($row->candidato) {
                $acaoProcessoPresencial = '<a class="btn btn-sm btn-primary" href="' . site_url('recrutamento_presencial_processos/presencial/' . $row->id_candidato) . '" title="Ver processo"><i class="glyphicon glyphicon-list-alt"></i> Testes</a>';
            } else {
                $acaoProcessoPresencial = '<button class="btn btn-sm btn-primary disabled"><i class="glyphicon glyphicon-list-alt"></i> Testes</button>';
            }

            $data[] = [
                $row->id,
                $row->cargo_funcao,
                '<button class="btn btn-sm btn-info" title="Adicionar candidato" onclick="addCandidato(\'' . $row->id . '\')"><i class="glyphicon glyphicon-plus"></i> Candidato</button>',
                $row->candidato,
                $acoesCandidato,
                number_format($row->aproveitamento1, 1, ',', ''),
                $acaoProcessoOnline,
                number_format($row->aproveitamento2, 1, ',', ''),
                $acaoProcessoPresencial,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_candidatos(string $id = null)
    {
        $post = $this->input->post();

        $sql = "SELECT s.id, 
                       s.candidato,
                       s.telefone,
                       s.email,
                       s.deficiencia,
                       s.fonte_contratacao,
                       s.status,
                       s.data_selecao,
                       s.resultado_selecao,
                       s.data_requisitante,
                       s.resultado_requisitante,
                       s.antecedentes_criminais,
                       s.restricoes_financeiras,
                       s.data_exame_admissional,
                       s.endereco_exame_admissional,
                       s.resultado_exame_admissional,
                       s.nome_status,
                       s.data_admissao,
                       s.id_usuario,
                       IF(s.tipo_modelo NOT IN ('C','D', 'E', 'I', 'F'), (s.soma_resposta * 100 / s.soma_peso), s.aproveitamento1) AS aproveitamento1,
                       s.cargo_funcao, 
                       s.aproveitamento2,
                       s.id_candidato,
                       s.observacoes,
                       s.desempenho_perfil,
                       CASE WHEN s.aproveitamento1 BETWEEN 0 AND 20 THEN 'Insuficiente'
                            WHEN s.aproveitamento1 BETWEEN 21 AND 40 THEN 'Fraco'
                            WHEN s.aproveitamento1 BETWEEN 41 AND 60 THEN 'Médio'
                            WHEN s.aproveitamento1 BETWEEN 61 AND 80 THEN 'Bom'
                            WHEN s.aproveitamento1 BETWEEN 81 AND 100 THEN 'Ótimo'
                            END AS aproveitamento1b,
                       CASE WHEN s.aproveitamento2 BETWEEN 0 AND 20 THEN 'Insuficiente'
                            WHEN s.aproveitamento2 BETWEEN 21 AND 40 THEN 'Fraco'
                            WHEN s.aproveitamento2 BETWEEN 41 AND 60 THEN 'Médio'
                            WHEN s.aproveitamento2 BETWEEN 61 AND 80 THEN 'Bom'
                            WHEN s.aproveitamento2 BETWEEN 81 AND 100 THEN 'Ótimo'
                            END AS aproveitamento2b,
                       s.aprovado
                FROM (SELECT a.id, 
                             CONCAT(b.nome, '/', c.nome) AS cargo_funcao, 
                             d.id AS id_candidato,
                             d.id_usuario,
                             d.observacoes,
                             d.desempenho_perfil,
                             IF(CHAR_LENGTH(d.observacoes) > 0, 'Obs', '') AS observacoes2,
                             IFNULL(e.nome, i.nome) AS candidato,
                             IFNULL(e.telefone, i.telefone) AS telefone,
                             IFNULL(e.email, i.email) AS email,
                             IFNULL(h.tipo, i.deficiencia) AS deficiencia,
                             IFNULL(e.fonte_contratacao, IFNULL(i.fonte_contratacao, 'Nenhuma')) AS fonte_contratacao,
                             DATE_FORMAT(d.data_selecao, '%d/%m/%Y %H:%i') AS data_selecao,
                             CASE d.resultado_selecao
                                  WHEN 'A' THEN 'Selecionado'
                                  WHEN 'D' THEN 'Desistiu'
                                  WHEN 'N' THEN 'Não compareceu'
                                  WHEN 'X' THEN 'Aprovado'
                                  WHEN 'R' THEN 'Reprovado'
                                  WHEN 'S' THEN 'Stand by'
                                  END AS resultado_selecao,
                             DATE_FORMAT(d.data_requisitante, '%d/%m/%Y %H:%i') AS data_requisitante,
                             CASE d.resultado_requisitante
                                  WHEN 'A' THEN 'Selecionado'
                                  WHEN 'C' THEN 'Aprovado'
                                  WHEN 'D' THEN 'Desistiu'
                                  WHEN 'N' THEN 'Não compareceu'
                                  WHEN 'X' THEN 'Aprovado'
                                  WHEN 'R' THEN 'Reprovado'
                                  WHEN 'S' THEN 'Stand by'
                                  END AS resultado_requisitante,
                             CASE d.antecedentes_criminais
                                  WHEN 1 THEN 'Antecedentes'
                                  WHEN 0 THEN 'Nada consta'
                                  END AS antecedentes_criminais,
                             CASE d.restricoes_financeiras
                                  WHEN 1 THEN 'Com restrições'
                                  WHEN 0 THEN 'Sem restrições'
                                  END AS restricoes_financeiras,
                             DATE_FORMAT(d.data_exame_admissional, '%d/%m/%Y %H:%i') AS data_exame_admissional,
                             d.endereco_exame_admissional,
                             CASE d.resultado_exame_admissional
                                  WHEN 1 THEN 'Apto'
                                  WHEN 0 THEN 'Não apto'
                                  END AS resultado_exame_admissional,
                             DATE_FORMAT(d.data_admissao, '%d/%m/%Y') AS data_admissao,
                             d.status,
                             CASE d.status
                                  WHEN 'A' THEN 'Agendado'
                                  WHEN 'P' THEN 'Em processo'
                                  WHEN 'F' THEN 'Fora do perfil'
                                  WHEN 'N' THEN 'Não atende ou recado'
                                  WHEN 'R' THEN 'Não responde mensagem'
                                  WHEN 'S' THEN 'Sem interesse'
                                  WHEN 'I' THEN 'Telefone errado'
                                  END AS nome_status,
                             d.aprovado,
                             g.tipo AS tipo_modelo,
                             (SELECT SUM(x.peso)
                              FROM (SELECT g1.id_modelo, 
                                           MAX(f1.peso) AS peso
                                    FROM recrutamento_alternativas f1
                                    INNER JOIN recrutamento_perguntas g1 ON
                                               g1.id = f1.id_pergunta
                                    GROUP BY g1.id) x 
                              WHERE x.id_modelo = g.id) AS soma_peso,
                             (SELECT SUM(i.peso)
                              FROM requisicoes_pessoal_resultados h 
                              INNER JOIN recrutamento_alternativas i ON 
                                         i.id = h.id_alternativa 
                              WHERE h.id_teste = f.id) AS soma_resposta,
                             CASE g.tipo 
                                  WHEN g.tipo = 'C' THEN ''
                                  WHEN g.tipo = 'D' THEN (SELECT k.resposta FROM requisicoes_pessoal_resultados k WHERE k.id_teste = f.id)
                                  WHEN g.tipo = 'F' THEN (SELECT ROUND(SUM(IF(CHAR_LENGTH(k.resposta) > 0, 1, k.resposta)) / COUNT(k.id), 1) 
                                  						  FROM requisicoes_pessoal_resultados k 
                                  						  WHERE k.id_teste = f.id)
                                  WHEN g.tipo IN ('E', 'I') THEN (SELECT ROUND(SUM(nota) / COUNT(id), 1) 
                                                                  FROM requisicoes_pessoal_resultados 
                                                                  WHERE id_teste = f.id)
                                  END AS aproveitamento1,
                             AVG(f.nota_aproveitamento) AS aproveitamento2
                      FROM requisicoes_pessoal a
                      INNER JOIN requisicoes_pessoal_candidatos d
                                 ON d.id_requisicao = a.id
                      LEFT JOIN recrutamento_usuarios e
                                ON e.id = d.id_usuario
                      LEFT JOIN empresa_cargos b
                                 ON b.id = a.id_cargo
                      LEFT JOIN empresa_funcoes c
                                 ON c.id = a.id_funcao
                      LEFT JOIN requisicoes_pessoal_testes f
                                ON f.id_candidato = d.id
                      LEFT JOIN recrutamento_modelos g
                                ON g.id = f.id_modelo
                      LEFT JOIN deficiencias h 
                                ON h.id = e.deficiencia
                      LEFT JOIN recrutamento_google i
                                ON i.id = d.id_usuario_banco
                      WHERE (d.status != 'E' OR d.status IS NULL)";
        if ($id) {
            $sql .= " AND a.id = '$id'";
        }
        $sql2 = $sql;
        if ($post['candidato']) {
            $sql .= " AND (e.nome = '{$post['candidato']}' OR i.nome = '{$post['candidato']}')";
        }
        if ($post['status']) {
            $sql .= ' AND d.status IN (' . preg_replace('/\w/', '\'$0\'', $post['status']) . ')';
        }
        if ($post['resultado_selecao']) {
            $sql .= " AND d.resultado_selecao = '{$post['resultado_selecao']}'";
        }
        if ($post['resultado_requisitante']) {
            $sql .= ' AND d.resultado_requisitante IN (' . preg_replace('/\w/', '\'$0\'', $post['resultado_requisitante']) . ')';
        }
        if (strlen($post['antecedentes_criminais']) > 0) {
            $sql .= " AND IFNULL(d.antecedentes_criminais, 0) = {$post['antecedentes_criminais']}";
        }
        if (strlen($post['restricoes_financeiras']) > 0) {
            $sql .= " AND IFNULL(d.restricoes_financeiras, 0) = {$post['restricoes_financeiras']}";
        }
        if (strlen($post['resultado_exame_admissional']) > 0) {
            $sql .= " AND IFNULL(d.resultado_exame_admissional, 0) = {$post['resultado_exame_admissional']}";
        }
        if (strlen($post['aprovado']) > 0) {
            $sql .= " AND IFNULL(d.aprovado, 0) = {$post['aprovado']}";
        }
        $sql .= ' GROUP BY a.id, d.id) s';
        $sql2 .= ' GROUP BY a.id, d.id) s ORDER BY s.candidato ASC';

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $sqlCandidatos = $this->db->query($sql2)->result_array();
        $candidatos = ['' => 'Todos'] + array_column($sqlCandidatos, 'candidato', 'candidato');
        $output->candidatos = form_dropdown('', $candidatos, $post['candidato']);

        $data = [];
        foreach ($output->data as $row) {
            $btnObs = $row->observacoes ? 'btn-warning' : 'btn-info';
            if ($row->candidato) {
                $acoesCandidato = '<button class="btn btn-sm btn-info" onclick="documentos(\'' . $row->id_candidato . '\')" title="Gerenciar documentos"><i class="glyphicon glyphicon-file"></i></button>
                                   <button class="btn btn-sm btn-danger" title="Excluir candidato" onclick="deleteCandidato(\'' . $row->id_candidato . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                                   <button class="btn btn-sm  ' . $btnObs . '" title="Editar observações" onclick="editObservacoes(\'' . $row->id_candidato . '\')">Obs.</button>';
            } else {
                $acoesCandidato = '<button class="btn btn-sm btn-info disabled" title="Gerenciar documentos"><i class="glyphicon glyphicon-file"></i></button>
                                   <button class="btn btn-sm btn-danger disabled" title="Excluir candidato"><i class="glyphicon glyphicon-trash"></i></button>
                                   <button class="btn btn-sm ' . $btnObs . ' disabled" title="Editar observações">Obs.</button>';
            }

            if ($row->id_usuario) {
                $acaoPerfil = '<a href="' . site_url('recrutamento_candidatos/perfil/' . $row->id_usuario) . '">' . $row->candidato . '</a>';
            } else {
                $acaoPerfil = $row->candidato;
            }

            if (strlen($row->email) > 0) {
                $acaoEmailSelecao = '<button type="button" class="btn btn-info btn-xs email_selecao" onclick="enviarEmail(\'' . $row->id_candidato . '\')"><i class="fa fa-envelope"></i></button>';
            } else {
                $acaoEmailSelecao = '<button type="button" class="btn btn-danger btn-xs disabled"><i class="fa fa-envelope"></i></button>';
            }

            if (strlen($row->data_requisitante) > 0) {
                if (strlen($row->email) > 0) {
                    $acaoEmailRequisitante = '<button type="button" class="btn btn-info btn-xs email_requisitante" onclick="enviarEmail(\'' . $row->id_candidato . '\')"><i class="fa fa-envelope"></i></button>';
                } else {
                    $acaoEmailRequisitante = '<button type="button" class="btn btn-danger btn-xs" disabled><i class="fa fa-envelope"></i></button>';
                }
            } else {
                $acaoEmailRequisitante = '';
            }

            if ($row->resultado_requisitante === 'Aprovado') {
                if (strlen($row->email) > 0) {
                    $acaoEmailExameAdmissional = '<button type="button" class="btn btn-info btn-xs email_exame_admissional" onclick="enviarEmail(\'' . $row->id_candidato . '\')"><i class="fa fa-envelope"></i></button>';
                } else {
                    $acaoEmailExameAdmissional = '<button type="button" class="btn btn-danger btn-xs" disabled><i class="fa fa-envelope"></i></button>';
                }
            } else {
                $acaoEmailExameAdmissional = '';
            }

            if ($row->resultado_requisitante === 'Aprovado') {
                if (strlen($row->email) > 0) {
                    $acaoEmailResultado = '<button type="button" class="btn btn-info btn-xs email_resultado" onclick="enviarEmail(\'' . $row->id_candidato . '\')"><i class="fa fa-envelope"></i></button>';
                } else {
                    $acaoEmailResultado = '<button type="button" class="btn btn-danger btn-xs" disabled><i class="fa fa-envelope"></i></button>';
                }
            } else {
                $acaoEmailResultado = '';
            }

            if ($row->candidato) {
                if ($row->aprovado) {
                    $acaoAprovacao = '<button class="btn btn-sm btn-success disabled" onclick="desaprovarCandidato(\'' . $row->id_candidato . '\')" title="Candidato contratado"><i class="glyphicon glyphicon-ok"></i></button>';
                } elseif ($row->resultado_exame_admissional === 'Não apto' or $row->antecedentes_criminais === 'Antecedentes') {
                    $acaoAprovacao = '<button class="btn btn-sm btn-warning" onclick="forcarAprovacaoCandidato(\'' . $row->id_candidato . '\')" title="Contratar candidato"><i class="glyphicon glyphicon-save"></i></button>';
                } else {
                    $acaoAprovacao = '<button class="btn btn-sm btn-warning" onclick="aprovarCandidato(\'' . $row->id_candidato . '\')" title="Contratar candidato"><i class="glyphicon glyphicon-save"></i></button>';
                }
            } else {
                $acaoAprovacao = '<button class="btn btn-sm btn-success disabled"><i class="glyphicon glyphicon-ok"></i></button>';
            }

            if (strlen($row->data_admissao) > 0) {
                if (strlen($row->email) > 0) {
                    $acaoEmailContratacao = '<button type="button" class="btn btn-info btn-xs email_contratacao" onclick="enviarEmail(\'' . $row->id_candidato . '\')"><i class="fa fa-envelope"></i></button>';
                } else {
                    $acaoEmailContratacao = '<button type="button" class="btn btn-danger btn-xs" disabled><i class="fa fa-envelope"></i></button>';
                }
            } else {
                $acaoEmailContratacao = '';
            }

            if ($row->candidato) {
                $acaoPreocessoOnline = '<a class="btn btn-sm btn-primary" href="' . site_url('recrutamento_presencial_processos/online/' . $row->id_candidato) . '" title="Acessar testes online"><i class="glyphicon glyphicon-list-alt"></i></a>';
            } else {
                $acaoPreocessoOnline = '<button class="btn btn-sm btn-primary disabled"><i class="glyphicon glyphicon-list-alt"></i></button>';
            }

            if ($row->candidato) {
                $acaoProcessoPresencial = '<a class="btn btn-sm btn-primary" href="' . site_url('recrutamento_presencial_processos/presencial/' . $row->id_candidato) . '" title="Acessar testes presenciais"><i class="glyphicon glyphicon-list-alt"></i></a>';
            } else {
                $acaoProcessoPresencial = '<button class="btn btn-sm btn-primary disabled"><i class="glyphicon glyphicon-list-alt"></i></button>';
            }

            $data[] = [
                $acoesCandidato,
                $acaoPerfil,
                $row->telefone,
                '<a href="mailto:' . $row->email . '">' . $row->email . '</a>',
                $row->deficiencia,
                $row->fonte_contratacao,
                $row->nome_status,
                $row->data_selecao,
                $acaoEmailSelecao,
                $row->resultado_selecao,
                $row->data_requisitante,
                $acaoEmailRequisitante,
                $row->resultado_requisitante,
                $row->antecedentes_criminais,
                $row->restricoes_financeiras,
                $acaoEmailExameAdmissional,
                $row->data_exame_admissional,
                $acaoEmailResultado,
                $row->resultado_exame_admissional,
                $acaoAprovacao,
                $row->data_admissao,
                $acaoEmailContratacao,
                str_replace('.', ',', round($row->aproveitamento1, 1)) . '%',
                $acaoPreocessoOnline,
                str_replace('.', ',', round($row->aproveitamento2, 1)) . '%',
                $acaoProcessoPresencial,
                $row->id_candidato,
                $row->status,
                $row->id_usuario,
                $row->candidato,
                $row->endereco_exame_admissional,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_ame()
    {
        parse_str($this->input->post('busca'), $arrBusca);
        $busca = $arrBusca ?? [];

        $qb = $this->db
            ->select('a.id, b.id AS id_usuario, a.nome, f.municipio, g.tipo AS deficiencia')
            ->select('a.telefone, a.email, a.fonte_contratacao, b.id_requisicao')
            ->select("(CASE a.status WHEN 'A' THEN 'Ativo' WHEN 'E' THEN 'Excluído' END) AS status", false)
            ->select('b.data_selecao, b.data_requisitante')
            ->select(["DATE_FORMAT(b.data_admissao, '%d/%m/%Y') AS data_admissao"], false)
            ->join('requisicoes_pessoal_candidatos b', 'b.id_usuario = a.id', 'left')
            ->join('requisicoes_pessoal c', 'c.id = b.id_requisicao', 'left')
            ->join('empresa_cargos d', 'd.id = c.id_cargo', 'left')
            ->join('empresa_funcoes e', 'e.id = c.id_funcao', 'left')
            ->join('municipios f', 'f.cod_mun = a.cidade', 'left')
            ->join('deficiencias g', 'g.id = a.deficiencia', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if (!empty($busca['estado'])) {
            $qb->where('a.estado', $busca['estado']);
        }
        if (!empty($busca['cidade'])) {
            $qb->where_in('a.cidade', $busca['cidade']);
        }
        if (!empty($busca['bairro'])) {
            $qb->where_in('a.bairro', $busca['bairro']);
        }
        if (!empty($busca['deficiencia'])) {
            $qb->where_in('a.deficiencia', $busca['deficiencia']);
        }
        if (!empty($busca['escolaridade'])) {
            $qb->where_in('a.escolaridade', $busca['escolaridade']);
        }
        if (!empty($busca['sexo'])) {
            $qb->where('a.sexo', $busca['sexo']);
        }
        if (!empty($busca['cargo_funcao'])) {
            $qb->where("CONCAT(d.nome, '/' , e.nome) = ", "'{$busca['cargo_funcao']}'", false);
        }
        if (!empty($busca['idade_minima'])) {
            $qb->where("a.data_nascimento <= SUBDATE(NOW(), INTERVAL {$busca['idade_minima']} YEAR)");
        }
        if (!empty($busca['idade_maxima'])) {
            $qb->where("a.data_nascimento >= SUBDATE(NOW(), INTERVAL {$busca['idade_maxima']} YEAR)");
        }
        if (!empty($busca['resultado_selecao'])) {
            $qb->where('b.resultado_selecao', $busca['resultado_selecao']);
        }
        if (!empty($busca['resultado_representante'])) {
            $qb->where('b.resultado_requisitante', $busca['resultado_representante']);
        }
        $query = $qb
            ->order_by('a.nome', 'ASC')
            ->group_by('a.id')
            ->get('recrutamento_usuarios a');

        $config = [
            'search' => ['nome', 'telefone', 'email', 'fonte_contratacao'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            if ($row->id_requisicao) {
                $btn = '<button type="button" class="btn btn-sm btn-success" onclick="salvarBancoNovo(\'' . $row->id . '\')" title="Incluir"><i class="glyphicon glyphicon-plus"></i></button>
                        <button type="button" class="btn btn-sm btn-primary" title="Detalhes" onclick="detalhesCandidato(\'' . $row->id . '\')">CV</button>
                        <button type="button" class="btn btn-sm btn-warning" title="Histórico" onclick="historicoCandidato(\'' . $row->id . '\')">Hist.</button>';
            } else {
                $btn = '<button type="button" class="btn btn-sm btn-success" onclick="salvarBancoNovo(\'' . $row->id . '\')" title="Incluir"><i class="glyphicon glyphicon-plus"></i></button>
                        <button type="button" class="btn btn-sm btn-primary" title="Detalhes" onclick="detalhesCandidato(\'' . $row->id . '\')">CV</button>
                        <button type="button" class="btn btn-sm btn-primary" title="Histórico" onclick="historicoCandidato(\'' . $row->id . '\')">Hist.</button>';
            }

            $data[] = [
                $btn,
                form_checkbox(['name' => 'id[]', 'value' => $row->id, 'class' => 'id_banco']),
                $row->data_admissao,
                $row->municipio,
                $row->nome,
                $row->deficiencia,
                $row->telefone,
                $row->fonte_contratacao,
                $row->id,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_banco()
    {
        parse_str($this->input->post('busca'), $arrBusca);
        $busca = $arrBusca ?? [];
        $idRequisicao = $this->uri->rsegment(3, $busca['id_requisicao']);
        unset($busca['id_requisicao'], $busca['table_google_length']);
        $post = $this->input->post();

        $qb = $this->db
            ->select('a.*, b.id_requisicao', false)
            ->join('requisicoes_pessoal_candidatos b', "b.id_usuario_banco = a.id AND b.id_requisicao = '$idRequisicao'", 'left');
        if (count(array_filter($busca)) > 0 or strlen($post['search']['value']) > 0) {
            if (!empty($busca['cliente'])) {
                $qb->where('a.cliente', $busca['cliente']);
            }
            if (!empty($busca['usuario'])) {
                $qb->where('a.nome', $busca['usuario']);
            }
            if (!empty($busca['cargo'])) {
                $qb->where('a.cargo', $busca['cargo']);
            }
            if (!empty($busca['cidade'])) {
                $qb->where('a.cidade', $busca['cidade']);
            }
            if (!empty($busca['deficiencia'])) {
                $qb->where('a.deficiencia', $busca['deficiencia']);
            }
            if (!empty($busca['idade_minima'])) {
                $qb->where("a.data_nascimento <= SUBDATE(NOW(), INTERVAL {$busca['idade_minima']} YEAR)");
            }
            if (!empty($busca['idade_maxima'])) {
                $qb->where("a.data_nascimento >= SUBDATE(NOW(), INTERVAL {$busca['idade_maxima']} YEAR)");
            }
            if (!empty($busca['resultado_entrevista_rh'])) {
                $qb->where('a.resultado_entrevista_rh', $busca['resultado_entrevista_rh']);
            }
            if (!empty($busca['resultado_entrevista_cliente'])) {
                $qb->where('a.resultado_entrevista_cliente', $busca['resultado_entrevista_cliente']);
            }
        } else {
            $qb->where('a.id', null);
        }
        $sql = $qb
            ->get_compiled_select('recrutamento_google a');

        $this->load->library('dataTables', ['search' => ['nome']]);
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            if ($row->id_requisicao) {
                $acoes = '<button type="button" class="btn btn-sm btn-success disabled" title="Incluído"><i class="glyphicon glyphicon-ok"></i></button>
                          <button type="button" class="btn btn-sm btn-primary" title="Detalhes" onclick="detalhesCandidato(\'' . $row->id . '\')"><i class="glyphicon glyphicon-info-sign"></i></button>';
            } else {
                $acoes = '<button type="button" class="btn btn-sm btn-success" onclick="salvarBancoGoogle(\'' . $row->id . '\')" title="Incluir"><i class="glyphicon glyphicon-plus"></i></button>
                          <button type="button" class="btn btn-sm btn-primary" title="Detalhes" onclick="detalhesCandidato(\'' . $row->id . '\')"><i class="glyphicon glyphicon-info-sign"></i></button>';
            }

            $data[] = [
                $acoes,
                $row->cliente,
                $row->cargo,
                $row->cidade,
                $row->nome,
                $row->deficiencia,
                $row->telefone,
                $row->email,
                $row->fonte_contratacao,
                $row->status,
                $row->data_entrevista_rh,
                $row->resultado_entrevista_rh,
                $row->data_entrevista_cliente,
                $row->resultado_entrevista_cliente,
                $row->observacoes,
                $row->id,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_interessados()
    {
        parse_str($this->input->post('busca'), $arrBusca);
        $busca = $arrBusca ?? [];

        $qb = $this->db
            ->select('a.id, b.id AS id_usuario, a.nome, f.municipio, g.tipo AS deficiencia')
            ->select('a.telefone, a.email, a.fonte_contratacao, a.status, a.observacoes, b.id_requisicao')
            ->join('municipios f', 'f.cod_mun = a.cidade', 'left')
            ->join('deficiencias g', 'g.id = a.deficiencia', 'left')
            ->join('requisicoes_pessoal_candidatos b', "b.id_usuario = a.id AND b.id_requisicao = '{$busca['id_requisicao']}'", 'left')
            ->join('requisicoes_pessoal c', 'c.id = b.id_requisicao', 'left')
            ->join('empresa_cargos d', 'd.id = c.id_cargo', 'left')
            ->join('empresa_funcoes e', 'e.id = c.id_funcao', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('a.nivel_acesso', 'E')
            ->where('b.status', 'E');
        if (!empty($busca['estado'])) {
            $qb->where('a.estado', $busca['estado']);
        }
        if (!empty($busca['cidade'])) {
            $qb->where('a.cidade', $busca['cidade']);
        }
        if (!empty($busca['bairro'])) {
            $qb->where('a.bairro', $busca['bairro']);
        }
        if (!empty($busca['deficiencia'])) {
            $qb->where('a.deficiencia', $busca['deficiencia']);
        }
        if (!empty($busca['escolaridade'])) {
            $qb->where('a.escolaridade', $busca['escolaridade']);
        }
        if (!empty($busca['sexo'])) {
            $qb->where('a.sexo', $busca['sexo']);
        }
        if (!empty($busca['cargo_funcao'])) {
            $qb->where("CONCAT(d.nome, '/' , e.nome) = ", "'{$busca['cargo_funcao']}'", false);
        }
        if (!empty($busca['resultado_selecao'])) {
            $qb->where('b.resultado_selecao', $busca['resultado_selecao']);
        }
        if (!empty($busca['resultado_representante'])) {
            $qb->where('b.resultado_requisitante', $busca['resultado_representante']);
        }
        $query = $qb->get('recrutamento_usuarios a');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                '<button type="button" class="btn btn-sm btn-success" onclick="salvarInteressado(\'' . $row->id_usuario . '\')" title="Incluir"><i class="glyphicon glyphicon-plus"></i></button>
                 <button type="button" class="btn btn-sm btn-primary" title="Detalhes" onclick="detalhesCandidato(\'' . $row->id . '\')"><i class="glyphicon glyphicon-info-sign"></i></button>',
                null,
                null,
                $row->municipio,
                $row->nome,
                $row->deficiencia,
                $row->telefone,
                $row->email,
                $row->fonte_contratacao,
                $row->status,
                null,
                null,
                null,
                null,
                $row->observacoes,
                $row->id,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_candidatos()
    {
        $empresa = $this->session->userdata('empresa');
        $where = $this->input->post();
        $options = [];

        $fontes = $this->db
            ->select('id, nome')
            ->where('id_empresa', $empresa)
            ->order_by('nome', 'asc')
            ->get('requisicoes_pessoal_fontes')
            ->result();

        $options['fonte_contratacao'] = ['' => 'selecione...'] + array_column($fontes, 'nome', 'nome');

        $sql = "SELECT a.cod_uf, 
                       a.uf 
                FROM estados a 
                INNER JOIN recrutamento_usuarios b ON 
                           b.estado = a.cod_uf 
                WHERE b.id_empresa = '$empresa'";

        $estados = $this->db->query($sql)->result();

        $options['estado'] = ['' => 'Todos'] + array_column($estados, 'uf', 'cod_uf');

        $qb = $this->db
            ->select('a.cod_mun, a.municipio ')
            ->join('recrutamento_usuarios b', 'b.cidade = a.cod_mun')
            ->where('b.id_empresa', $empresa);
        if ($where['estado']) {
            $qb->where('a.cod_uf', $where['estado']);
        }
        $cidades = $qb
            ->group_by('a.cod_mun')
            ->get('municipios a')
            ->result();

        $options['cidade'] = array_column($cidades, 'municipio', 'cod_mun');

        $qb = $this->db
            ->select('DISTINCT(bairro) AS bairro', false)
            ->where('id_empresa', $empresa)
            ->where('CHAR_LENGTH(bairro) >', 0);
        if ($where['estado']) {
            $qb->where('estado', $where['estado']);
        }
        if (!empty($where['cidade'])) {
            $qb->where_in('cidade', $where['cidade']);
        }
        $bairros = $qb
            ->get('recrutamento_usuarios')
            ->result();

        $options['bairro'] = array_column($bairros, 'bairro', 'bairro');
        $sql2 = "SELECT a.id, 
                        a.tipo 
                 FROM deficiencias a 
                 INNER JOIN recrutamento_usuarios b ON 
                            b.deficiencia = a.id 
                 WHERE b.id_empresa = '$empresa'";

        $deficiencias = $this->db->query($sql2)->result();

        $options['deficiencia'] = array_column($deficiencias, 'tipo', 'id');
        $sql3 = "SELECT DISTINCT(a.escolaridade) AS id, 
                        b.nome
                 FROM recrutamento_usuarios a 
                 INNER JOIN escolaridades b ON 
                            b.id = a.escolaridade
                 WHERE a.id_empresa = '$empresa'";

        $escolaridade = $this->db->query($sql3)->result();

        $options['escolaridade'] = array_column($escolaridade, 'nome', 'id');
        $sql4 = "SELECT DISTINCT(sexo) AS id, 
                        CASE sexo WHEN 'M' THEN 'Masculino' WHEN 'F' THEN 'Feminino' END AS nome
                 FROM recrutamento_usuarios 
                 WHERE id_empresa = '$empresa'";

        $sexos = $this->db->query($sql4)->result();

        $options['sexo'] = ['' => 'Todos'] + array_column($sexos, 'nome', 'id');
        $sql5 = "SELECT CONCAT(c.nome, '/', d.nome) AS cargo_funcao
                 FROM requisicoes_pessoal_candidatos a
                 INNER JOIN requisicoes_pessoal b ON 
                            b.id = a.id_requisicao
                 INNER JOIN empresa_cargos c ON 
                            c.id = b.id_cargo
                 INNER JOIN empresa_funcoes d ON 
                            d.id = b.id_funcao
                 WHERE b.id_empresa = '$empresa' AND 
                       b.id = {$where['id_requisicao']}
                 GROUP BY c.id, d.id 
                 ORDER BY c.nome ASC, 
                          d.nome ASC";

        $cargosFuncoes = $this->db->query($sql5)->result();

        $options['cargo_funcao'] = array_column($cargosFuncoes, 'cargo_funcao', 'cargo_funcao');

        $clientes = $this->db
            ->select('IFNULL(a.requisitante_externo, b.nome) AS requisitante', false)
            ->join('usuarios b', 'b.id = a.requisitante_interno')
            ->where('a.id_empresa', $empresa)
            ->get('requisicoes_pessoal a')
            ->result();

        $options['cliente'] = ['' => 'Todos'] + array_column($clientes, 'requisitante', 'requisitante');

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('requisicoes_pessoal_candidatos b', 'b.id_usuario = a.id', 'left')
            ->join('requisicoes_pessoal c', 'c.id = b.id_requisicao', 'left')
            ->join('empresa_cargos d', 'd.id = c.id_cargo', 'left')
            ->join('empresa_funcoes e', 'e.id = c.id_funcao', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if ($where['estado']) {
            $this->db->where('a.estado', $where['estado']);
        }
        if (!empty($where['cidade'])) {
            $qb->where_in('a.cidade', $where['cidade']);
        }
        if (!empty($where['bairro'])) {
            $qb->where_in('a.bairro', $where['bairro']);
        }
        if (!empty($where['deficiencia'])) {
            $qb->where_in('a.deficiencia', $where['deficiencia']);
        }
        if (!empty($where['escolaridade'])) {
            $qb->where_in('a.escolaridade', $where['escolaridade']);
        }
        if ($where['sexo']) {
            $qb->where('a.sexo', $where['sexo']);
        }
        if (!empty($where['cargo_funcao'])) {
            $qb->where_in('e.nome', $where['cargo_funcao']);
        }
        if ($where['resultado_selecao']) {
            $qb->where('b.resultado_selecao', $where['resultado_selecao']);
        }
        if ($where['resultado_representante']) {
            $qb->where('b.resultado_requisitante', $where['resultado_representante']);
        }
        $rows = $qb
            ->order_by('a.nome', 'ASC')
            ->get('recrutamento_usuarios a')
            ->result();

        $options['usuarios'] = array_column($rows, 'nome', 'id');
        $data['clientes'] = form_dropdown('', $options['cliente'], $where['cliente'], 'id = "estado" class="form-control filtro input-sm"');
        $data['estados'] = form_dropdown('', $options['estado'], $where['estado'], 'id = "estado" class="form-control filtro input-sm"');
        $data['cidades'] = form_multiselect('', $options['cidade'], $where['cidade'] ?? [], 'id = "cidade" class="form-control filtro input-sm"');
        $data['bairros'] = form_multiselect('', $options['bairro'], $where['bairro'] ?? [], 'id = "bairro" class="form-control filtro input-sm"');
        $data['deficiencias'] = form_multiselect('', $options['deficiencia'], $where['deficiencia'] ?? [], 'id = "deficiencia" class="form-control filtro input-sm"');
        $data['fonte_contratacao'] = form_dropdown('', $options['fonte_contratacao'], '', 'id="fonte_contratacao" name="fonte_contratacao" class="form-control"');
        $data['escolaridade'] = form_multiselect('', $options['escolaridade'], $where['escolaridade'] ?? [], 'id = "escolaridade" class="form-control filtro input-sm"');
        $data['cargo_funcao'] = form_multiselect('', $options['cargo_funcao'], $where['cargo_funcao'] ?? [], 'id = "cargo_funcao" class="form-control filtro input-sm"');
        $data['candidatos'] = form_multiselect('id_usuario[]', $options['usuarios'], [], 'id = "id_usuario" class="form-control demo1"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_bancos()
    {
        $where = $this->input->post();

        $cliente = $this->db
            ->select('DISTINCT(cliente) AS cliente')
            ->where('CHAR_LENGTH(cliente) >', 0)
            ->order_by('cliente', 'asc')
            ->get('recrutamento_google')
            ->result();

        $options['clientes'] = ['' => 'selecione...'] + array_column($cliente, 'cliente', 'cliente');

        $this->db->select('DISTINCT(cidade) AS cidade');
        if (!empty($where['cliente'])) {
            $this->db->start_cache();
            $this->db->where('cliente', $where['cliente']);
            $this->db->stop_cache();
        }
        $this->db->where('CHAR_LENGTH(cidade) >', 0);
        $this->db->order_by('cidade', 'asc');
        $cidade = $this->db->get('recrutamento_google')->result();
        $options['cidades'] = ['' => 'selecione...'] + array_column($cidade, 'cidade', 'cidade');
        $this->db->select('DISTINCT(cargo) AS cargo');
        if (!empty($where['cidade'])) {
            $this->db->start_cache();
            $this->db->where('cidade', $where['cidade']);
            $this->db->stop_cache();
        }
        $this->db->where('CHAR_LENGTH(cargo) >', 0);
        $this->db->order_by('cargo', 'asc');
        $cargo = $this->db->get('recrutamento_google')->result();
        $options['cargos'] = ['' => 'selecione...'] + array_column($cargo, 'cargo', 'cargo');
        $this->db->select('DISTINCT(deficiencia) AS deficiencia');
        if (!empty($where['cargo'])) {
            $this->db->start_cache();
            $this->db->where('cargo', $where['cargo']);
            $this->db->stop_cache();
        }
        $this->db->where('CHAR_LENGTH(deficiencia) >', 0);
        $this->db->order_by('deficiencia', 'asc');
        $deficiencia = $this->db->get('recrutamento_google')->result();
        $options['deficiencias'] = ['' => 'Todas'] + array_column($deficiencia, 'deficiencia', 'deficiencia');
        $this->db->select('DISTINCT(resultado_entrevista_rh) AS rh');
        $this->db->where('CHAR_LENGTH(resultado_entrevista_rh) >', 0);
        $this->db->order_by('resultado_entrevista_rh', 'asc');
        $rh = $this->db->get('recrutamento_google')->result();
        $options['resultado_rh'] = ['' => 'Todos'] + array_column($rh, 'rh', 'rh');
        $this->db->select('DISTINCT(resultado_entrevista_cliente) AS cli');
        $this->db->where('CHAR_LENGTH(resultado_entrevista_cliente) >', 0);
        $this->db->order_by('resultado_entrevista_cliente', 'asc');
        $cli = $this->db->get('recrutamento_google')->result();
        $options['resultado_cli'] = ['' => 'Todos'] + array_column($cli, 'cli', 'cli');
        $this->db->flush_cache();

        $data['clientes'] = form_dropdown('', $options['clientes'], $where['cliente'], 'id = "estado" class="form-control filtro input-sm"');
        $data['cidades'] = form_dropdown('', $options['cidades'], $where['cidade'], 'id = "estado" class="form-control filtro input-sm"');
        $data['cargos'] = form_dropdown('', $options['cargos'], $where['cargo'], 'id = "estado" class="form-control filtro input-sm"');
        $data['deficiencias'] = form_dropdown('', $options['deficiencias'], $where['deficiencia'], 'id = "estado" class="form-control filtro input-sm"');
        $data['resultados_rh'] = form_dropdown('', $options['resultado_rh'], $where['resultado_entrevista_rh'], 'id = "estado" class="form-control filtro input-sm"');
        $data['resultados_cli'] = form_dropdown('', $options['resultado_cli'], $where['resultado_entrevista_cliente'], 'id = "estado" class="form-control filtro input-sm"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(string $id = null)
    {
        $data = $this->db
            ->get_where('recrutamento_cargos', ['id' => $id])
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_observacoes()
    {
        $data = $this->db
            ->select(['IFNULL(b.nome, c.nome) AS nome_candidato'], false)
            ->select('a.id, a.observacoes, a.desempenho_perfil')
            ->join('recrutamento_usuarios b', 'b.id = a.id_usuario', 'left')
            ->join('recrutamento_google c', 'c.id = a.id_usuario_banco', 'left')
            ->where('a.id', $this->input->post('id'))
            ->get('requisicoes_pessoal_candidatos a')
            ->row();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Registro não encontrado.']));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();
        if (empty($data['cargo'])) {
            exit(json_encode(['erro' => 'O cargo não deve ficar sem nome']));
        }

        $status = $this->db->insert('recrutamento_cargos', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_add_candidato_novo()
    {
        $data = $this->input->post();
        $idRequisicao = $data['id_requisicao'];
        unset($data['id_requisicao']);

        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'Nenhum candidato selecionado']));
        }
        if (strlen($data['email']) > 0 and !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            exit(json_encode(['erro' => 'Endereço de e-mail inválido']));
        }

        $qb = $this->db
            ->select('nome, email')
            ->where('nome', $data['nome']);
        if (strlen($data['email'])) {
            $qb->or_where('email', $data['email']);
        }
        $candidato = $qb
            ->get('recrutamento_usuarios')
            ->row();

        if (!empty($candidato->nome)) {
            exit(json_encode(['erro' => 'Já existe um candidato cadastrado com esse nome']));
        }
        if (!empty($candidato->email)) {
            exit(json_encode(['erro' => 'Já existe um candidato cadastrado com esse e-mail']));
        }

        $this->db->trans_begin();

        $data2 = [
            'nome' => $data['nome'],
            'id_empresa' => $this->session->userdata('empresa'),
            'telefone' => $data['telefone'],
            'deficiencia' => $data['deficiencia'],
            'fonte_contratacao' => $data['fonte_contratacao'],
            'email' => strlen($data['email']) > 0 ? $data['email'] : null,
            'senha' => $data['senha'],
            'token' => uniqid(),
            'data_inscricao' => date('Y-m-d H:i:s'),
            'nivel_acesso' => 'C',
            'status' => 'A',
        ];

        $this->db->insert('recrutamento_usuarios', $data2);

        if ($this->db->trans_status()) {
            $data = [
                'id_requisicao' => $idRequisicao,
                'id_usuario' => $this->db->insert_id(),
                'data_inscricao' => date('Y-m-d H:i:s'),
                'antecedentes_criminais' => null,
                'restricoes_financeiras' => null,
                'resultado_exame_admissional' => null,
                'observacoes' => null,
            ];

            $this->db->insert('requisicoes_pessoal_candidatos', $data);
        }

        $status = $this->db->trans_status();

        if ($status == false) {
            $this->db->trans_rollback();
            exit(json_encode(['erro' => 'Não foi possível cadastrar o candidato.']));
        }

        $this->db->trans_commit();

        echo json_encode(['status' => $status]);
    }

    //--------------------------------------------------------------------

    public function ajax_add_candidato()
    {
        $id = $this->input->post('id');
        $idRequisicao = $this->input->post('id_requisicao');

        $usuario = $this->db
            ->select('id')
            ->get_where('recrutamento_usuarios', ['id' => $id])
            ->row();

        if (empty($usuario)) {
            exit(json_encode(['erro' => 'Candidato não encontrado.']));
        }
        $data = [
            'id_requisicao' => $idRequisicao,
            'id_usuario' => $usuario->id,
            'data_inscricao' => date('Y-m-d H:i:s'),
            'antecedentes_criminais' => null,
            'restricoes_financeiras' => null,
            'resultado_exame_admissional' => null,
            'observacoes' => null,
        ];

        $status = $this->db->insert('requisicoes_pessoal_candidatos', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_add_grupo_candidatos()
    {
        parse_str($this->input->post('id'), $id);

        if (!empty($id['id']) === false) {
            exit(json_encode(['erro' => 'Nenhum candidato selecionado.']));
        }

        $idUsuarios = $id['id'];
        $idRequisicao = $this->input->post('id_requisicao');

        $usuarios = $this->db
            ->select('id')
            ->where_in('id', $idUsuarios)
            ->get('recrutamento_usuarios')
            ->result();

        if (empty($usuarios)) {
            exit(json_encode(['erro' => 'Nenhum candidato encontrado.']));
        }

        $data = [
            'id_requisicao' => $idRequisicao,
            'antecedentes_criminais' => null,
            'restricoes_financeiras' => null,
            'resultado_exame_admissional' => null,
            'observacoes' => null,
        ];
        $status = true;

        $this->db->trans_begin();

        foreach ($usuarios as $usuario) {
            $data['id_usuario'] = $usuario->id;
            $data['data_inscricao'] = date('Y-m-d H:i:s');

            $this->db->insert('requisicoes_pessoal_candidatos', $data);

            if ($this->db->trans_status() === false) {
                $status = false;
                break;
            }
        }

        if ($status === false) {
            $this->db->trans_rollback();
            exit(json_encode(['erro' => 'Não foi possível cadastrar o(s) candidato(s).']));
        }

        $this->db->trans_commit();

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_add_banco()
    {
        $id = $this->input->post('id');
        $idRequisicao = $this->input->post('id_requisicao');

        $usuario = $this->db
            ->select('id')
            ->get_where('recrutamento_google', ['id' => $id])
            ->row();

        if (empty($usuario)) {
            exit(json_encode(['erro' => 'Candidato não encontrado.']));
        }

        $data = [
            'id_requisicao' => $idRequisicao,
            'data_inscricao' => date('Y-m-d H:i:s'),
            'id_usuario' => null,
            'id_usuario_banco' => $usuario->id,
            'antecedentes_criminais' => null,
            'resultado_exame_admissional' => null,
        ];

        $status = $this->db->insert('requisicoes_pessoal_candidatos', $data);

        if ($status) {
            $cidade = $this->db
                ->select('cod_mun')
                ->get_where('municipios', ['municipio' => $data['cidade']])
                ->row();

            $deficiencia = $this->db
                ->select('id')
                ->get_where('deficiencias', ['tipo' => $data['deficiencia']])
                ->row();

            $data2 = [
                'nome' => $data['nome'],
                'cidade' => $cidade->cod_mun ?? null,
                'deficiencia' => $deficiencia->id ?? null,
                'telefone' => $data['telefone'],
                'email' => $data['email'],
                'fonte_contratacao' => $data['fonte_contratacao'],
                'status' => $data['status'],
                'observacoes' => $data['observacoes'],
            ];

            $this->db->insert('recrutamento_usuarios', $data2);
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_add_interessado()
    {
        $data = [
            'status' => 'A',
        ];
        $status = $this->db->update('requisicoes_pessoal_candidatos', $data, ['id' => $this->input->post('id')]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->input->post();

        if (empty($data['cargo'])) {
            exit(json_encode(['erro' => 'O cargo não deve ficar sem nome']));
        }

        $where = ['id' => $data['id']];
        unset($data['id']);

        $status = $this->db->update('recrutamento_cargos', $data, $where);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_candidato()
    {
        $data = $this->input->post();

        $qb = $this->db;
        if (isset($data['status'])) {
            $qb->set('status', strlen($data['status']) > 0 ? $data['status'] : null);
        }
        if (isset($data['data_selecao'])) {
            if (strlen($data['data_selecao']) > 0) {
                $qb->set('data_selecao', date('Y-m-d H:i', strtotime(str_replace('/', '-', $data['data_selecao'] . ' ' . $data['hora_selecao']))));
            } else {
                $qb->set('data_selecao', null);
            }
            unset($data['hora_selecao']);
        }
        if (isset($data['resultado_selecao'])) {
            if (strlen($data['resultado_selecao']) > 0 and strlen($data['data_selecao']) > 0) {
                $qb->set('resultado_selecao', $data['resultado_selecao']);
            } else {
                $qb->set('resultado_selecao', null);
            }
        }
        if (isset($data['data_requisitante'])) {
            if (strlen($data['data_requisitante']) > 0) {
                $qb->set('data_requisitante', date('Y-m-d H:i', strtotime(str_replace('/', '-', $data['data_requisitante'] . ' ' . $data['hora_requisitante']))));
            } else {
                $qb->set('data_requisitante', null);
            }
            unset($data['hora_requisitante']);
        }
        if (isset($data['resultado_requisitante'])) {
            if (strlen($data['resultado_requisitante']) > 0 and strlen($data['data_requisitante']) > 0) {
                $qb->set('resultado_requisitante', $data['resultado_requisitante']);
            } else {
                $qb->set('resultado_requisitante', null);
            }
        }
        if (isset($data['antecedentes_criminais'])) {
            if (strlen($data['antecedentes_criminais']) > 0) {
                $qb->set('antecedentes_criminais', $data['antecedentes_criminais']);
            } else {
                $qb->set('antecedentes_criminais', null);
            }
        }
        if (isset($data['restricoes_financeiras'])) {
            if (strlen($data['restricoes_financeiras']) > 0) {
                $qb->set('restricoes_financeiras', $data['restricoes_financeiras']);
            } else {
                $qb->set('restricoes_financeiras', null);
            }
        }
        if (isset($data['data_exame_admissional'])) {
            if (strlen($data['data_exame_admissional']) > 0) {
                $qb->set('data_exame_admissional', date('Y-m-d H:i', strtotime(str_replace('/', '-', $data['data_exame_admissional'] . ' ' . $data['hora_exame_admissional']))));
            } else {
                $qb->set('data_exame_admissional', null);
            }
        }
        if (isset($data['endereco_exame_admissional'])) {
            if (strlen($data['endereco_exame_admissional']) > 0) {
                $qb->set('endereco_exame_admissional', $data['endereco_exame_admissional']);
            } else {
                $qb->set('endereco_exame_admissional', null);
            }
        }
        if (isset($data['resultado_exame_admissional'])) {
            if (strlen($data['resultado_exame_admissional']) > 0 and strlen($data['data_exame_admissional']) > 0) {
                $qb->set('resultado_exame_admissional', $data['resultado_exame_admissional']);
            } else {
                $qb->set('resultado_exame_admissional', null);
            }
        }
        if (isset($data['data_admissao'])) {
            if (strlen($data['data_admissao']) > 0) {
                $qb->set('data_admissao', date('Y-m-d', strtotime(str_replace('/', '-', $data['data_admissao']))));
            } else {
                $qb->set('data_admissao', null);
            }
        }
        if (isset($data['observacoes'])) {
            if (strlen($data['observacoes']) > 0) {
                $qb->set('observacoes', $data['observacoes']);
            } else {
                $qb->set('observacoes', null);
            }
        }
        if (isset($data['desempenho_perfil'])) {
            if (strlen($data['desempenho_perfil']) > 0) {
                $qb->set('desempenho_perfil', $data['desempenho_perfil']);
            } else {
                $qb->set('desempenho_perfil', null);
            }
        }
        $status = $qb
            ->where('id', $this->input->post('id'))
            ->update('requisicoes_pessoal_candidatos');

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete(string $id = null)
    {
        $status = $this->db->delete('recrutamento_cargos', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_candidato(string $id = null)
    {
        $status = $this->db->delete('requisicoes_pessoal_candidatos', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function get_tipo()
    {
        $row = $this->db
            ->get_where('pesquisa_modelos', ['id' => $this->input->post('id')])
            ->row();

        $result = '';
        if ($row) {
            $result = $row->tipo;
        }

        echo $result;
    }

    //--------------------------------------------------------------------

    public function aprovar_candidato(string $id = null)
    {
        $status = $this->db->update('requisicoes_pessoal_candidatos', ['aprovado' => 1], ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function desaprovar_candidato(string $id = null)
    {
        $status = $this->db->update('requisicoes_pessoal_candidatos', ['aprovado' => null], ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function status(string $id = null)
    {
        $sql = "SELECT a.id, 
                       b.nome, 
                       b.tipo, 
                       DATE_FORMAT(a.data_inicio, '%d/%m/%Y') AS data_inicio, 
                       DATE_FORMAT(a.data_termino, '%d/%m/%Y') AS data_termino, 
                       'PESQUISA DE CLIMA - ANDAMENTO' as titulo
                FROM pesquisa a 
                INNER JOIN pesquisa_modelos b ON 
                           b.id = a.id_modelo 
                WHERE a.id = '$id'";

        $row = $this->db->query($sql)->row();

        if ($row->tipo == 'P') {
            $row->titulo = 'PESQUISA DE PERFIL - ANDAMENTO';
            $query = "SELECT c.nome, 
                             c.funcao, 
                             CONCAT_WS('/', c.depto, c.area, c.setor) AS depto, 
                             DATE_FORMAT(c.data_admissao, '%d/%m/%Y') AS data_admissao
                      FROM pesquisa_avaliados a 
                      INNER JOIN pesquisa b ON 
                                 b.id = a.id_pesquisa 
                      INNER JOIN usuarios c ON
                                 c.id = a.id_avaliado
                      WHERE a.id_pesquisa = '$row->id'";

            $data['avaliado'] = $this->db->query($query)->row();
        }
        $data['pesquisa'] = $row;

        $query = "SELECT s.nome, 
                         s.funcao, 
                         s.depto, 
                         (s.qtde_perguntas > 0 AND s.qtde_respostas > 0) AS status 
                  FROM (SELECT c.nome, 
                               c.funcao, 
                               CONCAT_WS('/', c.depto, c.area, c.setor) AS depto, 
                               (SELECT count(p.id) 
                                FROM pesquisa_perguntas p 
                                INNER JOIN pesquisa_modelos m ON 
                                           m.id = p.id_modelo 
                                WHERE m.id = b.id_modelo) AS qtde_perguntas,
                               (SELECT count(r.id_pergunta) 
                                FROM pesquisa_resultados r 
                                WHERE r.id_avaliador = a.id) AS qtde_respostas
                        FROM pesquisa_avaliadores a 
                        INNER JOIN pesquisa b ON 
                                   b.id = a.id_pesquisa 
                        INNER JOIN usuarios c ON
                                   c.id = a.id_avaliador
                        WHERE a.id_pesquisa = '$row->id') s";

        $avaliadores = $this->db->query($query)->result();

        foreach ($avaliadores as $avaliador) {
            $data['avaliadores'][] = $avaliador;
        }

        $this->load->view('pesquisa_status', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_relatorio(string $id = null)
    {
        $depto = $this->input->post('depto');
        $area = $this->input->post('area');
        $setor = $this->input->post('setor');
        $data = $this->getRelatorio($id, $depto, $area, $setor);
        $output = [
            'draw' => $this->input->post('draw'),
            'data' => $data,
        ];
        //output to json format
        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    private function getRelatorio(?int $id, ?string $depto, ?string $area, ?string $setor): array
    {
        $where = array_filter(['b.depto' => $depto, 'b.area' => $area, 'b.setor' => $setor]);

        $qb = $this->db
            ->select('a.id')
            ->join('usuarios b', 'b.id = a.id_avaliador')
            ->where('a.id_pesquisa', $id);
        if ($where) {
            $qb->where($where);
        }
        $rows = $qb
            ->get('pesquisa_avaliadores a')
            ->result();

        $avaliadores = [];
        foreach ($rows as $row) {
            $avaliadores[] = $row->id;
        }
        $strAvaliadores = implode(',', $avaliadores);

        $sql = "SELECT a.id,
                       d.categoria,
                       a.pergunta 
                FROM pesquisa_perguntas a 
                INNER JOIN pesquisa_modelos b ON 
                           b.id = a.id_modelo 
                INNER JOIN pesquisa c ON
                           c.id_modelo = b.id
                LEFT JOIN pesquisa_categorias d ON
                          d.id = a.id_categoria
                WHERE c.id = '$id' 
                ORDER BY d.id, 
                         a.id";

        $perguntas = $this->db->query($sql)->result();

        $sql3 = "SELECT a.id,
                        a.alternativa, 
                        a.peso 
                 FROM pesquisa_alternativas a 
                 INNER JOIN pesquisa_modelos b ON 
                            b.id = a.id_modelo 
                 INNER JOIN pesquisa c ON
                            c.id_modelo = b.id
                 WHERE c.id = '$id' AND 
                       a.id_pergunta IS NULL";

        $alternativas = $this->db->query($sql3)->result();

        $data = [];
        if ($avaliadores) {
            $sql4 = "SELECT distinct(a.id_pergunta), 
                        a.id_alternativa, 
                        COUNT(a.id_alternativa) / (SELECT count(b.id_pergunta) 
                                                   FROM pesquisa_resultados b 
                                                   WHERE b.id_avaliador IN ($strAvaliadores) and 
                                                         b.id_pergunta = a.id_pergunta) * 100 AS resposta
                 FROM pesquisa_resultados a
                 WHERE a.id_avaliador IN ($strAvaliadores) 
                 GROUP BY a.id_pergunta, 
                          a.id_alternativa";

            $rows2 = $this->db->query($sql4)->result();

            $resultado = [];
            foreach ($rows2 as $row2) {
                $resultado[$row2->id_pergunta][$row2->id_alternativa] = $row2->resposta;
            }
        }
        foreach ($perguntas as $pergunta) {
            $row = [];
            $row[] = $pergunta->categoria;
            $row[] = $pergunta->pergunta;
            $resposta = [];
            if (isset($resultado[$pergunta->id])) {
                $resposta = $resultado[$pergunta->id];
            }
            foreach ($alternativas as $alternativa) {
                if (isset($resposta[$alternativa->id])) {
                    $row[] = round($resposta[$alternativa->id], 2);
                } elseif ($resposta) {
                    $row[] = 0;
                } else {
                    $row[] = null;
                }
            }
            $data[] = $row;
        }

        return $data;
    }

    //--------------------------------------------------------------------

    public function pdf_relatorio()
    {
        $this->load->library('m_pdf');
        $stylesheet = 'table.pesquisa thead th {
                        font - size: 11px; padding: 5px; text - align: center; font - weight: normal; } ';
        $stylesheet .= 'table.pesquisa tbody tr {
                        border - width: 5px; border - color: #ddd; } ';
        $stylesheet .= 'table.pesquisa tbody tr th { font-size: 11px; padding: 2px; } ';
        $stylesheet .= 'table.pesquisa tbody tr:nth-child(2) td { border-top: 1px solid #ddd;} ';
        $stylesheet .= 'table.pesquisa tbody td { font-size: 11px; padding: 5px; border-top: 1px solid #ddd;} ';
        $stylesheet .= 'table.pesquisa tbody td strong { font-weight: bold; } ';
        $stylesheet .= 'table.resultado tr th, table.resultado tr td { font-size: 11px; padding: 5px; } ';
        $stylesheet .= 'table.resultado thead tr th { background-color: #f5f5f5; } ';
        $stylesheet .= 'table.resultado thead tr th.text-center { width: auto; } ';
        $stylesheet .= 'table.resultado tbody tr th { background-color: #dff0d8; } ';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->relatorio($this->uri->rsegment(3), true));

        $sql = "SELECT a.nome
                FROM pesquisa a 
                WHERE a.id = {$this->uri->rsegment(3)}";

        $row = $this->db->query($sql)->row();

        $this->m_pdf->pdf->Output($row->nome . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function relatorio(string $idPesquisa = null, ?bool $pdf = false)
    {
        if (empty($idPesquisa)) {
            $idPesquisa = $this->uri->rsegment(3);
        }

        $sql = "SELECT a.id, 
                       b.nome, 
                       b.tipo, 
                       '{
                $this->input->get('depto')}' AS depto,
                       '{
                $this->input->get('area')}' AS area,
                       '{
                $this->input->get('setor')}' AS setor,
                       DATE_FORMAT(a.data_inicio, '%d/%m/%Y') AS data_inicio, 
                       DATE_FORMAT(a.data_termino, '%d/%m/%Y') AS data_termino
                FROM pesquisa a 
                INNER JOIN pesquisa_modelos b ON 
                           b.id = a.id_modelo 
                WHERE a.id = '$idPesquisa'";

        $row = $this->db->query($sql)->row();

        $data['pesquisa'] = $row;

        $sql2 = "SELECT a.alternativa
                 FROM pesquisa_alternativas a 
                 INNER JOIN pesquisa_modelos b ON 
                            b.id = a.id_modelo 
                 INNER JOIN pesquisa c ON
                            c.id_modelo = b.id
                 WHERE c.id = '$row->id' AND 
                       a.id_pergunta IS NULL";

        $alternativas = $this->db->query($sql2)->result();

        $data['alternativas'] = $alternativas;

        foreach (['depto', 'area', 'setor'] as $field) {
            $sql3 = "SELECT DISTINCT(c.$field)  
                     FROM pesquisa_avaliadores a 
                     INNER JOIN pesquisa b ON 
                                b.id = a.id_pesquisa 
                     INNER JOIN usuarios c ON 
                                c.id = a.id_avaliador
                     WHERE a.id_pesquisa = '$row->id' AND 
                           c.$field IS NOT NULL";

            $rows = $this->db->query($sql3)->result();

            $data[$field] = [];
            foreach ($rows as $row2) {
                $data[$field][$row2->$field] = $row2->$field;
            }
        }

        $data['is_pdf'] = $pdf;

        if ($pdf) {
            $depto = $this->input->get('depto');
            $area = $this->input->get('area');
            $setor = $this->input->get('setor');
            $data['data'] = $this->getRelatorio($idPesquisa, $depto, $area, $setor);

            return $this->load->view('getpesquisa_relatorio', $data, true);
        }

        $this->load->view('pesquisa_relatorio', $data);
    }

    //--------------------------------------------------------------------

    public function enviar_email()
    {
        $mensagem = $this->input->post('mensagem');
        if (strlen($mensagem) == 0) {
            exit(json_encode(['erro' => 'O texto de e-mail está vazio.']));
        }

        $tipo = $this->input->post('tipo');
        if (strlen($tipo) == 0) {
            exit(json_encode(['erro' => 'Selecione uma das opções de envio de e-mail.']));
        }

        $remetente = $this->db
            ->select('a.nome, a.email, IFNULL(b.email, a.email) AS email_empresa', false)
            ->join('usuarios b', 'b.id = a.id_empresa', 'left')
            ->where('a.id', $this->session->userdata('id'))
            ->get('usuarios a')
            ->row();

        $email = [
            'titulo' => 'E-mail de notificação para Processo Seletivo',
            'id_remetente' => $this->session->userdata('id'),
            'data_cadastro' => date('Y-m-d H:i:s'),
            'mensagem' => $mensagem,
        ];

        $qb = $this->db
            ->select('(CASE WHEN c.id IS NOT NULL THEN c.email WHEN d.id IS NOT NULL THEN d.email END) AS email', false)
            ->join('requisicao_pessoal_candidatos b', 'b.id_requisicao = a.id')
            ->join('recrutamento_usuarios c', 'c.id = b.id_usuario', 'left')
            ->join('recrutamento_google d', 'd.id = b.id_usuario_banco', 'left')
            ->where('a.id', $this->input->post('id_requisicao'))
            ->where('(c.email IS NOT NULL OR d.email IS NOT NULL)');
        $idCandidato = $this->input->post('id_candidato');
        if ($idCandidato) {
            $qb->where('b.id', $idCandidato);
        }
        switch ($tipo) {
            case '1':
                $qb->where('b.data_selecao IS NOT NULL');
                break;
            case '2':
                $qb->where('b.data_requisitante IS NOT NULL');
                break;
            case '3':
                $qb->where('(b.data_exame_admissional IS NOT NULL)');
                break;
            case '4':
                $qb->where('b.resultado_exame_admissional IS NOT NULL');
                break;
            case '5':
                $qb->where('b.data_admissao IS NOT NULL');
                break;
            default:
                exit(json_encode(['erro' => 'A opção de envio de e-mail é inválida.']));
        }
        $destinatarios = $qb
            ->group_by(['a.id', 'b.id'])
            ->get('requisicoes_pessoal a')
            ->result();

        $this->load->library('email');

        foreach ($destinatarios as $destinatario) {
            $this->email->from($remetente->email, $remetente->nome);
            $this->email->to($destinatario->email);
            $this->email->subject($email['titulo']);
            $this->email->message($email['mensagem']);

            if ($this->email->send()) {
                $email['id_destinatario'] = $destinatario->id_usuario;

                $this->db->query($this->db->insert_string('mensagens_recebidas', $email));
                $this->db->query($this->db->insert_string('mensagens_enviadas', $email));
            } else {
                exit(json_encode(['erro' => 'Não foi possível enviar o e-mail.']));
            }

            $this->email->clear();
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function filtrar_cidades()
    {
        $arrCidades = $this->db
            ->where('cod_uf', $this->input->post('cod_uf'))
            ->order_by('municipio', 'asc')
            ->get('municipios')
            ->result();

        $cidades = ['' => 'selecione...'] + array_column($arrCidades, 'municipio', 'cod_mun');
        $data['cidades'] = form_dropdown('', $cidades, '');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function recuperar_dados_requisicao()
    {
        $estagios = $this->db
            ->select('mensagem')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('id', $this->input->post('id'))
            ->get('requisicoes_pessoal_estagios')
            ->row();

        $data = $estagios->mensagem ?? null;

        echo json_encode(['mensagem' => $data]);
    }

    //--------------------------------------------------------------------

    public function relatorio_selecao($id = '', $isPdf = false)
    {
        $usuario = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $data = [
            'foto' => 'imagens/usuarios/' . $usuario->foto,
            'foto_descricao' => 'imagens/usuarios/' . $usuario->foto_descricao,
            'requisicao' => '',
            'nome_requisicao' => '',
            'numero_vagas' => '',
            'numero_contratados' => '',
            'data_abertura' => '',
            'nome_requisitante' => '',
            'previsao_inicio' => '',
            'cargo_funcao' => '',
            'data_aprovacao' => '',
            'aprovado_por' => '',
            'tempo_aprovacao' => '',
            'dias_restantes' => '',
            'spa' => '',
            'local_trabalho' => '',
            'is_pdf' => $isPdf,
        ];

        if ($id) {
            $row = $this->db
                ->select('a.id, a.numero, a.spa, a.numero_vagas, a.local_trabalho, a.aprovado_por')
                ->select("CASE a.tipo_vaga WHEN 'I' THEN 'Interna' WHEN 'E' THEN 'Externa' ELSE 'Indefinido' END AS tipo_vaga", false)
                ->select("DATE_FORMAT(a.data_abertura, '%d/%m/%Y') AS data_abertura", false)
                ->select("DATE_FORMAT(a.previsao_inicio, '%d/%m/%Y') AS previsao_inicio", false)
                ->select("DATE_FORMAT(a.data_aprovacao, '%d/%m/%Y') AS data_aprovacao", false)
                ->select('DATEDIFF(a.data_aprovacao, a.data_abertura) AS tempo_aprovacao', false)
                ->select('DATEDIFF(a.previsao_inicio, NOW()) AS dias_restantes', false)
                ->select("IFNULL(CONCAT(b.nome, '/', c.nome), a.cargo_funcao_alternativo) AS cargo_funcao", false)
                ->select("CONCAT(e.nome, '/', f.nome) AS area_setor", false)
                ->select("CONCAT(d.nome, '/', e.nome, ' - ', f.nome) AS estrutura", false)
                ->select("IF(a.tipo_vaga = 'I', g.nome, a.requisitante_externo)  AS requisitante", false)
                ->join('empresa_cargos b', 'b.id = a.id_cargo', 'left')
                ->join('empresa_funcoes c', 'c.id = a.id_funcao', 'left')
                ->join('empresa_departamentos d', 'd.id = a.id_depto', 'left')
                ->join('empresa_areas e', 'e.id = a.id_area', 'left')
                ->join('empresa_setores f', 'f.id = a.id_setor', 'left')
                ->join('usuarios g', 'g.id = a.requisitante_interno', 'left')
                ->where('a.id', $id)
                ->get('requisicoes_pessoal a')
                ->row();

            if ($row) {
                $data['numero_contratados'] = $this->db
                    ->where('id_requisicao', $row->id)
                    ->where('aprovado', '1')
                    ->get('requisicoes_pessoal_candidatos')
                    ->num_rows();

                $data['requisicao'] = $row->id;
                $data['nome_requisicao'] = $row->numero;
                $data['numero_vagas'] = $row->numero_vagas;
                $data['data_abertura'] = $row->data_abertura;
                $data['previsao_inicio'] = $row->previsao_inicio;
                $data['cargo_funcao'] = $row->cargo_funcao;
                $data['data_aprovacao'] = $row->data_aprovacao;
                $data['aprovado_por'] = $row->aprovado_por;
                $data['tempo_aprovacao'] = $row->tempo_aprovacao;
                $data['dias_restantes'] = $row->dias_restantes;
                $data['spa'] = $row->spa;
                $data['local_trabalho'] = $row->local_trabalho;
                if ($row->tipo_vaga == 'Externa') {
                    $data['nome_requisitante'] = $row->requisitante;
                } elseif ($this->session->userdata('tipo') == 'selecionador') {
                    $data['nome_requisitante'] = $row->estrutura . ' - ' . $row->requisitante;
                } else {
                    $data['nome_requisitante'] = $row->area_setor . ' - ' . $row->requisitante;
                }
            }
        }

        $subQuery = $this->db
            ->join('requisicoes_pessoal_candidatos b', 'b.id_requisicao = a.id')
            ->where('a.id', $id)
            ->where("(b.status != 'E' OR b.status IS NULL)", null, false)
            ->get_compiled_select('requisicoes_pessoal a');

        $data['qtdeCandidatosTrabalhados'] = $this->db
            ->query($subQuery)
            ->num_rows();

        $data['qtdeCandidatosEntrevistadosRh'] = $this->db
            ->query($subQuery . ' AND b.resultado_selecao IS NOT NULL')
            ->num_rows();

        $data['qtdeCandidatosAprovadosRh'] = $this->db
            ->query($subQuery . " AND b.resultado_selecao = 'X'")
            ->num_rows();

        $data['qtdeCandidatosEntrevistadosRequisitante'] = $this->db
            ->query($subQuery . ' AND b.resultado_requisitante IS NOT NULL')
            ->num_rows();

        $data['qtdeCandidatosAprovadosRequisitante'] = $this->db
            ->query($subQuery . " AND b.resultado_requisitante IN ('C', 'X')")
            ->num_rows();

        $data['qtdeCandidatosAntecedentesCriminais'] = $this->db
            ->query($subQuery . ' AND b.antecedentes_criminais = 1')
            ->num_rows();

        $data['qtdeCandidatosRestricoesFinanceiras'] = $this->db
            ->query($subQuery . ' AND b.restricoes_financeiras = 1')
            ->num_rows();

        $data['qtdeCandidatosAptosExameMedico'] = $this->db
            ->query($subQuery . ' AND b.resultado_exame_admissional = 1')
            ->num_rows();

        $data['qtdeCandidatosContratados'] = $this->db
            ->query($subQuery . ' AND b.aprovado = 1')
            ->num_rows();

        if ($isPdf) {
            return $this->load->view('recrutamento_presencial_pdf_selecao', $data, true);
        }

        $this->load->view('recrutamento_presencial_relatorio_selecao', $data);
    }

    //--------------------------------------------------------------------

    public function pdf_selecao($id)
    {
        $this->load->library('m_pdf');

        $stylesheet = '#table thead tr th { border-top: 4px solid #ddd; padding-top: 8px; } ';
        $stylesheet .= 'table.selecao {  border: 1px solid #333; margin-bottom: 0px; } ';
        $stylesheet .= 'table.selecao thead tr th { font-size: 14px; padding: 4px; background-color: #f5f5f5; border: 1px solid #333;  } ';
        $stylesheet .= 'table.selecao tbody tr td { font-size: 13px; padding: 4px; vertical-align: top; border: 1px solid #333;  } ';

        $this->m_pdf->pdf->setTopMargin(80);
        $this->m_pdf->pdf->AddPage('P');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->relatorio_selecao($id, true));

        $nome = 'Relatório do Processo Seletivo - ' . $id;

        $this->m_pdf->pdf->Output($nome . '.pdf', 'D');
    }
}
