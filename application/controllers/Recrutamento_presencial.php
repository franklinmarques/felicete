<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recrutamento_presencial extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        if ($this->uri->rsegment(2) === 'testes') {
            $this->tipo_usuario = ['candidato'];
        } else {
            $this->tipo_usuario = ['empresa', 'selecionador'];
        }

        if ($this->tipo_usuario && !in_array($this->session->userdata('tipo'), $this->tipo_usuario)) {
            show_error('Acesso não autorizado ' . $this->session->userdata('tipo') . '-' . implode(',', $this->tipo_usuario), 403, 'Erro 403');
        }
    }

    //--------------------------------------------------------------------

    public function index()
    {
        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['candidato'] = '';
        $data['nome_candidato'] = '';

        $this->load->view('recrutamento_presencial', $data);
    }

    //--------------------------------------------------------------------

    public function candidatos()
    {
        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['candidato'] = '';
        $data['nome_candidato'] = '';

        $row = $this->db
            ->select('id, nome')
            ->where('id', $this->uri->rsegment(3, 0))
            ->get('recrutamento_usuarios')
            ->row();

        if ($row) {
            $data['candidato'] = $row->id;
            $data['nome_candidato'] = $row->nome;
        }

        $this->load->view('recrutamento_presencial', $data);
    }

    //--------------------------------------------------------------------

    public function processos()
    {
        $data = [
            'id_usuario' => $this->uri->rsegment(3),
            'id_candidato' => '',
            'recrutamento' => '',
            'nome_candidato' => '',
            'nome_cargo' => '',
            'nome_recrutamento' => '',
            'modelos' => ['' => 'selecione ...'],
        ];

        if ($this->uri->rsegment(3)) {
            $row = $this->db
                ->select('a.id, a.nome, b.id AS candidato')
                ->select('d.id AS id_recrutamento, d.nome AS nome_recrutamento')
                ->join('recrutamento_candidatos b', 'b.id_usuario = a.id', 'left')
                ->join('recrutamento_cargos c', 'c.id = b.id_cargo', 'left')
                ->join('recrutamento d', 'd.id = c.id_recrutamento', 'left')
                ->where('d.id', $this->uri->rsegment(3))
                ->where('a.id', $this->uri->rsegment(4))
                ->get('recrutamento_usuarios a')
                ->row();

            if ($row) {
                $data['id_usuario'] = $row->id;
                $data['id_candidato'] = $row->candidato;
                $data['recrutamento'] = $row->id_recrutamento;
                $data['nome_candidato'] = $row->nome;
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

    public function testes()
    {
        $data['candidato'] = $this->session->userdata('id');
        $data['teste'] = $this->uri->rsegment(3);

        switch ($data['teste']) {
            case 'matematica':
                $data['nome_teste'] = 'Matemática';
                break;
            case 'raciocinio-logico':
                $data['nome_teste'] = 'Raciocínio Lógico';
                break;
            case 'portugues':
                $data['nome_teste'] = 'Português';
                break;
            case 'lideranca':
                $data['nome_teste'] = 'Liderança';
                break;
            case 'perfil-personalidade':
                $data['nome_teste'] = 'Perfil-Personalidade';
                break;
            case 'digitacao':
                $data['nome_teste'] = 'Digitação';
                break;
            case 'interpretacao':
                $data['nome_teste'] = 'Interpretação';
                break;
            case 'entrevista':
                $data['nome_teste'] = 'Entrevista por Competências';
                break;
            default:
                $data['nome_teste'] = '';
        }

        $this->load->view('recrutamento_testes', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $idCandidato = null)
    {
        $empresa = $this->session->userdata('empresa');
        $post = $this->input->post();

        $sql = "SELECT s.nome,
                       s.tipo_vaga,
                       s.requisitante,
                       s.previsao_inicio,
                       s.data_inicio,
                       s.data_termino,
                       s.status,
                       s.id
                FROM (SELECT DISTINCT(a.id), 
                             a.nome, 
                             NULL AS tipo_vaga,
                             a.requisitante,
                             NULL AS previsao_inicio,
                             a.data_inicio,
                             a.data_termino,
                             (case a.status 
                              when 'N' then 'Não iniciado' 
                              when 'A' then 'Ativo'
                              when 'C' then 'Cancelado'
                              when 'F' then 'Fechado'
                              else '' end) AS status
                      FROM recrutamento a ";
        if ($idCandidato) {
            $sql .= 'INNER JOIN recrutamento_cargos b ON 
                                b.id_recrutamento = a.id 
                     INNER JOIN recrutamento_candidatos c ON 
                                c.id_cargo = b.id
                     INNER JOIN recrutamento_usuarios d ON 
                                d.id = c.id_usuario ';
        }
        $sql .= "WHERE a.id_empresa = '$empresa'";
        if ($idCandidato) {
            $sql .= " AND c.id_usuario = '$idCandidato'";
        }
        if ($post['busca']) {
            $sql .= " AND a.status = '{$post['busca']}'";
        }
        $sql .= ') s';

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            if ($idCandidato) {
                $acoes = '<a class="btn btn-sm btn-primary" href="' . site_url('recrutamento/processos/' . $row->id . '/' . $idCandidato) . '" title="Ver processo"><i class="glyphicon glyphicon-list"></i> Ver processo</a>';
            } else {
                $acoes = '<button class="btn btn-sm btn-info" title="Editar" onclick="editTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                          <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                          <a class="btn btn-sm btn-primary" href="' . site_url('recrutamento_presencial_cargos/gerenciar/' . $row->id) . '" title="Ver processo"><i class="glyphicon glyphicon-list"></i> Ver processo</a>';
            }

            $data[] = [
                $row->nome,
                $row->tipo_vaga,
                $row->requisitante,
                $row->previsao_inicio,
                $row->data_inicio ? date('d/m/Y', strtotime(str_replace('-', '/', $row->data_inicio))) : '',
                $row->data_termino ? date('d/m/Y', strtotime(str_replace('-', '/', $row->data_termino))) : '',
                $row->status,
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
            ->get_where('recrutamento', ['id' => $id])
            ->row();

        $data->data_inicio = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_inicio)));
        $data->data_termino = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_termino)));

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();
        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['data_inicio'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_inicio'])));
        $data['data_termino'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_termino'])));

        $status = $this->db->insert('recrutamento', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->input->post();
        $data['data_inicio'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_inicio'])));
        $data['data_termino'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_termino'])));

        $where = ['id' => $data['id']];
        unset($data['id']);

        $status = $this->db->update('recrutamento', $data, $where);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete(string $id = null)
    {
        $status = $this->db->delete('recrutamento', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function relatorio(string $idTeste = null, ?bool $pdf = false)
    {
        $empresa = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $data['foto'] = 'imagens/usuarios/' . $empresa->foto;
        $data['foto_descricao'] = 'imagens/usuarios/' . $empresa->foto_descricao;

        $sql = "SELECT c.id_requisicao,
					   a.numero AS nome, 
                       e.id AS id_teste,
                       f.id AS id_modelo, 
                       f.nome AS modelo, 
                       f.tipo,
                       DATE_FORMAT(a.data_abertura, '%d/%m/%Y') AS data_abertura, 
                       DATE_FORMAT(e.data_inicio, '%d/%m/%Y') AS data_inicio, 
                       DATE_FORMAT(e.data_termino, '%d/%m/%Y') AS data_termino,
                       IFNULL(h.nome, a.requisitante_externo) AS requisitante, 
                       b.nome AS cargo, 
                       d.nome AS candidato,
                       g.nota,
                       CONCAT_WS('/', b.nome , b2.nome) AS cargo_funcao
                FROM requisicoes_pessoal a
                INNER JOIN empresa_cargos b ON
                           b.id = a.id_cargo
                INNER JOIN empresa_funcoes b2 ON
                           b2.id = a.id_funcao
                INNER JOIN requisicoes_pessoal_candidatos c ON
                           c.id_requisicao = a.id
                INNER JOIN recrutamento_usuarios d ON
                           d.id = c.id_usuario
                INNER JOIN requisicoes_pessoal_testes e ON 
                           e.id_candidato = c.id
                INNER JOIN recrutamento_modelos f ON 
                           f.id = e.id_modelo
                LEFT JOIN usuarios h ON
                           h.id = a.requisitante_interno
                LEFT JOIN requisicoes_pessoal_resultados g ON
                          g.id_teste = f.id
                WHERE e.id = '$idTeste'";

        $data['teste'] = $this->db->query($sql)->row();

        if ($data['teste']->tipo === 'D' || $data['teste']->tipo === 'I') {
            $pergunta = $this->db
                ->select('c.id, c.pergunta, d.resposta, d.nota')
                ->select('TIMESTAMPDIFF(MINUTE, a.data_acesso, a.data_envio) AS minutos', false)
                ->join('recrutamento_modelos b', 'b.id = a.id_modelo')
                ->join('recrutamento_perguntas c', 'c.id_modelo = b.id', 'left')
                ->join('requisicoes_pessoal_resultados d', 'd.id_teste = a.id', 'left')
                ->where('a.id', $data['teste']->id_teste)
                ->get('requisicoes_pessoal_testes a')
                ->row();

            $data['teste']->caracteres = strlen(preg_replace('/[^a-záàâãéèêíïóôõöúçñ0-9]/i', '', $pergunta->resposta));
            if ($data['teste']->tipo === 'D') {
                similar_text($pergunta->pergunta, $pergunta->resposta, $percent);
                $data['teste']->total = round($percent, 1);
            } else {
                $data['teste']->total = $pergunta->nota + 0;
            }
            $data['teste']->minutos = (int)$pergunta->minutos;
            $data['teste']->id_pergunta = $pergunta->id;
            $data['resposta'] = nl2br($pergunta->resposta);
        } elseif ($data['teste']->tipo === 'C') {
            $perguntas = $this->db
                ->select('a.tipo_eneagrama, b.peso')
                ->join('requisicoes_pessoal_resultados c', "c.id_pergunta = a.id AND c.id_teste = '{$data['teste']->id_teste}'", 'left')
                ->join('recrutamento_alternativas b', 'b.id_modelo = a.id_modelo AND b.id = c.id_alternativa', 'left')
                ->where('a.id_modelo', $data['teste']->id_modelo)
                ->group_by('a.id')
                ->get('recrutamento_perguntas a')
                ->result();

            $eneagramas = [
                '1' => 0,
                '2' => 0,
                '3' => 0,
                '4' => 0,
                '5' => 0,
                '6' => 0,
                '7' => 0,
                '8' => 0,
                '9' => 0,
            ];
            foreach ($perguntas as $pergunta) {
                $eneagramas[$pergunta->tipo_eneagrama] += $pergunta->peso;
            }

            $data['eneagrama'] = $eneagramas;
            $tipos = [
                '1' => 'Perfeccionista',
                '2' => 'Prestativo',
                '3' => 'Competitivo',
                '4' => 'Romântico',
                '5' => 'Observador',
                '6' => 'Questionador',
                '7' => 'Sonhador',
                '8' => 'Confrontador',
                '9' => 'Preservacionista',
            ];
            $data['tipos'] = array_intersect_key($tipos, array_filter($eneagramas));

            $notasMaximas = [];
            $notasMaximas2 = [];
            $notasMaximas3 = [];
            arsort($eneagramas);
            foreach ($eneagramas as $idComp => $eneagrama) {
                if ($eneagrama >= max($eneagramas)) {
                    $notasMaximas[$idComp] = $eneagrama;
                } elseif ($eneagrama >= max(array_diff($eneagramas, $notasMaximas))) {
                    $notasMaximas2[$idComp] = $eneagrama;
                } elseif ($eneagrama >= max(array_diff($eneagramas, $notasMaximas, $notasMaximas2))) {
                    $notasMaximas3[$idComp] = $eneagrama;
                } else {
                    break;
                }
            }

            $data['notas_maximas'] = array_keys($notasMaximas);
            $data['notas_maximas2'] = array_keys($notasMaximas2);
            $data['notas_maximas3'] = array_keys($notasMaximas3);
            $data['descritivos'] = array_intersect($data['notas_maximas'], array_keys(array_filter($eneagramas)));
        } elseif ($data['teste']->tipo === 'E') {
            $perguntas = $this->db
                ->select('c.id, c.pergunta, c.competencia, d.resposta, d.nota')
                ->join('recrutamento_modelos b', 'b.id = a.id_modelo')
                ->join('recrutamento_perguntas c', 'b.id = c.id_modelo', 'left')
                ->join('requisicoes_pessoal_resultados d', 'd.id_pergunta = c.id AND d.id_teste = a.id', 'left')
                ->where('a.id', $data['teste']->id_teste)
                ->where('a.id_modelo', $data['teste']->id_modelo)
                ->get('requisicoes_pessoal_testes a')
                ->result();

            $competencia = null;
            $k = -1;
            $data['competencias'] = $arrNota = [];
            foreach ($perguntas as $pergunta) {
                if ($pergunta->competencia != $competencia) {
                    $competencia = $pergunta->competencia;
                    $k++;
                }
                $arrNota[] = $pergunta->nota;
                $data['competencias'][$k][] = $pergunta;
            }

            $data['teste']->total = number_format(array_sum($arrNota) / max(count($arrNota), 1), 1, ',', '');
        } elseif ($data['teste']->tipo === 'F') {
            $data['perguntas'] = $this->db
                ->select('c.id, c.pergunta, c.competencia, d.resposta, e.alternativa, d.nota')
                ->join('recrutamento_modelos b', 'b.id = a.id_modelo')
                ->join('recrutamento_perguntas c', 'b.id = c.id_modelo', 'left')
                ->join('requisicoes_pessoal_resultados d', 'd.id_pergunta = c.id AND d.id_teste = a.id', 'left')
                ->join('recrutamento_alternativas e', 'e.id = d.id_alternativa AND e.id_pergunta = c.id', 'left')
                ->join('recrutamento_modelo_preferencias f', 'f.indice = e.peso', 'left')
                ->where('a.id', $data['teste']->id_teste)
                ->where('a.id_modelo', $data['teste']->id_modelo)
                ->order_by('c.id', 'asc')
                ->get('requisicoes_pessoal_testes a')
                ->result();

            $aproveitamento = count(array_filter(array_column($data['perguntas'], 'resposta')));
            $total = count((array)$data['perguntas']);
            $data['teste']->total = round($aproveitamento * 100 / max($total, 1));

            $resultados = ['I' => 0, 'C' => 0, 'O' => 0, 'A' => 0];
            $resultadosPercentuais = $resultados;

            foreach ($data['perguntas'] as $pergunta) {
                if ($pergunta->resposta) {
                    $resultados[$pergunta->resposta] += 1;
                }
            }

            $data['resultado'] = [
                'direito' => $resultados['I'] + $resultados['C'],
                'anterior' => $resultados['I'] + $resultados['O'],
                'posterior' => $resultados['A'] + $resultados['C'],
                'esquerdo' => $resultados['A'] + $resultados['O'],
            ];

            $resultadosTotal = array_sum(array_values($data['resultado']));
            $resultadoMajoritario = ['direito' => 0, 'anterior' => 0, 'posterior' => 0, 'esquerdo' => 0];
            foreach ($data['resultado'] as $k => $value) {
                $flagPercentual = $resultadosTotal > 0 ? ($value * 100 / $resultadosTotal) : 0;
                $data['resultado_percentual'][$k] = $flagPercentual . '%';
                if (count(array_filter($resultadoMajoritario)) <= 2 and $flagPercentual >= max($resultadoMajoritario)) {
                    $resultadoMajoritario[$k] = $flagPercentual;
                }
            }

            foreach ($resultadoMajoritario as $k => $valor) {
                $data['resultado_percentual_majoritario'][$k] = $valor > 0 ? 1 : 0;
            }

            $totalQuestoes = count($data['perguntas']);
            if ($totalQuestoes > 0) {
                foreach ($resultados as $indice => $resultado) {
                    $resultadosPercentuais[$indice] = $resultado * 100 / $totalQuestoes;
                }
            }
            $data['resultado_total'] = $resultadosPercentuais;
            arsort($resultadosPercentuais);

            $indicesMajoritarios = [];
            $flagPercentuaisMajoritarios = [];
            foreach ($resultadosPercentuais as $indice => $resultadoPercentual) {
                if (count($flagPercentuaisMajoritarios) >= 2 and max($flagPercentuaisMajoritarios) > $resultadoPercentual) {
                    break;
                }
                $indicesMajoritarios[] = $indice;
                $flagPercentuaisMajoritarios[] = $resultadoPercentual;
            }

            $perfilComportamental = $this->db
                ->select('caracteristicas_principais, tracos_comportamentais')
                ->select(["CONCAT(pontos_fortes_titulo, ', ', pontos_fortes_descricao) AS pontos_fortes"], false)
                ->select('pontos_melhoria_descricao, motivacoes, valores')
                ->where_in('indice', $indicesMajoritarios)
                ->order_by("FIELD(indice, '" . implode("','", $indicesMajoritarios) . "')")
                ->get('recrutamento_modelo_preferencias')
                ->result();

            $fields = [
                'caracteristicas_principais' => 'Características principais',
                'tracos_comportamentais' => 'Traços comportamentais',
                'pontos_fortes' => 'Pontos fortes',
                'pontos_melhoria_descricao' => 'Pontos de melhorias',
                'motivacoes' => 'Motivações',
                'valores' => 'Valores',
            ];

            $data['perfil_comportamental'] = [];
            foreach ($perfilComportamental as $k => $perfil) {
                foreach ($perfil as $field => $value) {
                    if (isset($fields[$field])) {
                        $data['perfil_comportamental'][$fields[$field]][$k] = $value;
                    }
                }
            }

            $data['aba_impressa'] = $this->input->get('aba_impressa');
        } elseif ($data['teste']->tipo === 'O') {
            $sqlResultado = $this->db
                ->select('NULL', false)
                ->select(['SUM(IF(c.peso = 1, a.valor, 0)) AS sp_gv'], false)
                ->select(['SUM(IF(c.peso = 2, a.valor, 0)) AS ct_tk'], false)
                ->select(['SUM(IF(c.peso = 3, a.valor, 0)) AS cs_hd'], false)
                ->select(['SUM(IF(c.peso = 4, a.valor, 0)) AS ad_dl'], false)
                ->join('recrutamento_perguntas b', 'b.id = a.id_pergunta')
                ->join('recrutamento_alternativas c', 'c.id = a.id_alternativa')
                ->where('a.id_teste', $idTeste)
                ->group_by('a.id_pergunta')
                ->order_by('a.id_pergunta', 'asc')
                ->get('requisicoes_pessoal_resultados a')
                ->result_array();

            $resultadoMajoritario = [null, 'sp_gv' => null, 'ct_tk' => null, 'cs_hd' => null, 'ad_dl' => null];
            $resultadoSecundario = [null, 'sp_gv' => null, 'ct_tk' => null, 'cs_hd' => null, 'ad_dl' => null];
            foreach ($sqlResultado as $k => $row) {
                if (in_array($k, [0, 1, 2, 6, 7, 8, 12, 13, 14])) {
                    $resultadoMajoritario['sp_gv'] += $row['sp_gv'];
                    $resultadoMajoritario['ct_tk'] += $row['ct_tk'];
                    $resultadoMajoritario['cs_hd'] += $row['cs_hd'];
                    $resultadoMajoritario['ad_dl'] += $row['ad_dl'];
                } else {
                    $resultadoSecundario['sp_gv'] += $row['sp_gv'];
                    $resultadoSecundario['ct_tk'] += $row['ct_tk'];
                    $resultadoSecundario['cs_hd'] += $row['cs_hd'];
                    $resultadoSecundario['ad_dl'] += $row['ad_dl'];
                }
            }

            $indiceRespostaMajoritaria = array_search(max($resultadoMajoritario), array_values($resultadoMajoritario));
            $indiceRespostaSecundaria = array_search(max($resultadoSecundario), array_values($resultadoSecundario));

            $data['laudoPerfilPrimario'] = $this->db
                ->select("'" . array_search(max($resultadoMajoritario), $resultadoMajoritario) . "' AS tipo", false)
                ->select("'" . max($resultadoMajoritario) . "' AS nota", false)
                ->select('a.nome, a.estilo_personalidade_majoritario, a.estilo_personalidade_secundario')
                ->select(["GROUP_CONCAT(DISTINCT b.nome ORDER BY b.nome SEPARATOR ';<br>') AS comportamentos_normais"], false)
                ->select(["GROUP_CONCAT(DISTINCT c.nome ORDER BY c.nome SEPARATOR ';<br>') AS comportamentos_estresse"], false)
                ->join('pesquisa_lifo_comportamentos b', "b.id_estilo = a.id AND b.situacao_comportamental = 'N'", 'left')
                ->join('pesquisa_lifo_comportamentos c', "c.id_estilo = a.id AND c.situacao_comportamental = 'E'", 'left')
                ->where('a.id_empresa', $this->session->userdata('empresa'))
                ->where('a.indice_resposta', $indiceRespostaMajoritaria)
                ->get('pesquisa_lifo_estilos a')
                ->row();

            $data['laudoPerfilSecundario'] = $this->db
                ->select("'" . array_search(max($resultadoSecundario), $resultadoSecundario) . "' AS tipo", false)
                ->select("'" . max($resultadoMajoritario) . "' AS nota", false)
                ->select('a.nome, a.estilo_personalidade_majoritario, a.estilo_personalidade_secundario')
                ->select(["GROUP_CONCAT(DISTINCT b.nome ORDER BY b.nome SEPARATOR ';<br>') AS comportamentos_normais"], false)
                ->select(["GROUP_CONCAT(DISTINCT c.nome ORDER BY c.nome SEPARATOR ';<br>') AS comportamentos_estresse"], false)
                ->join('pesquisa_lifo_comportamentos b', "b.id_estilo = a.id AND b.situacao_comportamental = 'N'", 'left')
                ->join('pesquisa_lifo_comportamentos c', "c.id_estilo = a.id AND c.situacao_comportamental = 'E'", 'left')
                ->where('a.id_empresa', $this->session->userdata('empresa'))
                ->where('a.indice_resposta', $indiceRespostaSecundaria)
                ->get('pesquisa_lifo_estilos a')
                ->row();

            $resultado = array_combine([null, 1, 2, 3, 4], $sqlResultado[0] ?? [null, null, null, null, null]);

            $indiceResposta = array_search(max($resultado), $resultado);

            $data['laudoPerfil'] = $this->db
                ->select('a.nome, a.estilo_personalidade_majoritario, a.estilo_personalidade_secundario')
                ->select(["GROUP_CONCAT(DISTINCT b.nome ORDER BY b.nome SEPARATOR ';<br>') AS comportamentos_normais"], false)
                ->select(["GROUP_CONCAT(DISTINCT c.nome ORDER BY c.nome SEPARATOR ';<br>') AS comportamentos_estresse"], false)
                ->join('pesquisa_lifo_comportamentos b', "b.id_estilo = a.id AND b.situacao_comportamental = 'N'", 'left')
                ->join('pesquisa_lifo_comportamentos c', "c.id_estilo = a.id AND c.situacao_comportamental = 'E'", 'left')
                ->where('a.id_empresa', $this->session->userdata('empresa'))
                ->where('a.indice_resposta', $indiceResposta)
                ->get('pesquisa_lifo_estilos a')
                ->row();

            if (!empty($data['teste']->estilo_personalidade_majoritario)) {
                $data['laudoPerfil']->estilo_personalidade_majoritario = $data['teste']->estilo_personalidade_majoritario;
                $data['laudoPerfilPrimario']->estilo_personalidade_majoritario = $data['teste']->estilo_personalidade_majoritario;
            }
            if (!empty($data['teste']->estilo_personalidade_secundario)) {
                $data['laudoPerfil']->estilo_personalidade_secundario = $data['teste']->estilo_personalidade_secundario;
                $data['laudoPerfilSecundario']->estilo_personalidade_secundario = $data['teste']->estilo_personalidade_secundario;
            }
        } else {
            $perguntas = $this->db
                ->select('a.id, a.pergunta, a.competencia, a.tipo_resposta, MAX(b.peso) AS peso, c.resposta, c.nota')
                ->join('recrutamento_alternativas b', 'b.id_pergunta = a.id', 'left')
                ->join('requisicoes_pessoal_resultados c', "c.id_pergunta = a.id AND c.id_teste = {$data['teste']->id_teste}", 'left')
                ->where('a.id_modelo', $data['teste']->id_modelo)
                ->group_by('a.id')
                ->get('recrutamento_perguntas a')
                ->result();

            $total = 0;

            foreach ($perguntas as $pergunta) {
                $alternativas = $this->db
                    ->select('a.id, b.alternativa, b.peso')
                    ->select("IF(a.tipo_resposta IN ('A', 'N'), IF(CHAR_LENGTH(c.resposta) > 0, 1, 0), d.peso) AS resposta", false)
                    ->join('recrutamento_alternativas b', 'b.id_pergunta = a.id', 'left')
                    ->join('requisicoes_pessoal_resultados c', "c.id_pergunta = a.id AND c.id_teste = {$data['teste']->id_teste}", 'left')
                    ->join('recrutamento_alternativas d', 'd.id = b.id AND d.id = c.id_alternativa', 'left')
                    ->where('a.id', $pergunta->id)
                    ->get('recrutamento_perguntas a')
                    ->result();

                $pergunta->alternativas = $alternativas;

                $count = 0;
                foreach ($alternativas as $alternativa) {
                    $count += $alternativa->resposta;
                }
                $total += ($pergunta->peso ? $count * 100 / $pergunta->peso : 0);
            }

            $data['perguntas'] = $perguntas;
            $data['teste']->total = count($perguntas) ? round($total / count($perguntas), 2) : 0;
        }

        if ($pdf) {
            if ($data['teste']->tipo == 'C') {
                $data['chart_valores'] = $this->input->post('chart_valores');
                return $this->load->view('getrecrutamento_relatorioEneagrama', $data, true);
            } elseif ($data['teste']->tipo == 'E') {
                return $this->load->view('getrecrutamento_relatorioEntrevista', $data, true);
            } elseif ($data['teste']->tipo == 'F') {
                return $this->load->view('getrecrutamento_relatorioPreferencias', $data, true);
            } elseif ($data['teste']->tipo == 'O') {
                return $this->load->view('getrecrutamento_relatorioLifo', $data, true);
            }
            return $this->load->view('getrecrutamento_relatorio', $data, true);
        } elseif ($data['teste']->tipo == 'C') {
            $this->load->view('recrutamento_presencial_relatorio_eneagrama', $data);
        } elseif ($data['teste']->tipo == 'E') {
            $this->load->view('recrutamento_presencial_relatorio_entrevista', $data);
        } elseif ($data['teste']->tipo == 'F') {
            $this->load->view('recrutamento_presencial_relatorio_preferencias', $data);
        } elseif ($data['teste']->tipo == 'O') {
            $this->load->view('recrutamento_presencial_relatorio_lifo', $data);
        } else {
            $this->load->view('recrutamento_presencial_relatorio', $data);
        }
    }

    //--------------------------------------------------------------------

    public function pdf_relatorio()
    {
        $this->load->library('m_pdf');

        $stylesheet = 'table.recrutamento thead th { font-size: 14px; padding: 5px; text-align: center; font-weight: bold; } ';
        $stylesheet .= 'table.recrutamento thead tr, table.recrutamento tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= 'table.recrutamento tbody tr th { font-size: 13px; padding: 2px; } ';
        $stylesheet .= 'table.recrutamento tbody tr:nth-child(2) td { border-top: 1px solid #ddd;} ';
        $stylesheet .= 'table.recrutamento tbody td { font-size: 13px; padding: 5px; border-top: 1px solid #ddd;} ';
        $stylesheet .= 'table.recrutamento tbody td strong { font-weight: bold; } ';

        $stylesheet .= 'table.resultado tr th, table.resultado tr td { font-size: 13px; padding: 5px; } ';
        $stylesheet .= 'table.resultado thead tr th { background-color: #f5f5f5; } ';
        $stylesheet .= 'table.resultado thead tr th.text-center { width: auto; } ';
        $stylesheet .= 'table.resultado tbody tr th { background-color: #dff0d8; } ';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->relatorio($this->uri->rsegment(3), true));

        $sql = "SELECT a.numero AS processo,
                       d.nome
                FROM requisicoes_pessoal a
                INNER JOIN empresa_cargos b ON
                           b.id = a.id_cargo
                INNER JOIN requisicoes_pessoal_candidatos c ON
                           c.id_requisicao = a.id
                INNER JOIN recrutamento_usuarios d ON
                           d.id = c.id_usuario
                INNER JOIN requisicoes_pessoal_testes e ON
                           e.id_candidato = c.id
                WHERE e.id = {$this->uri->rsegment(3)}";

        $row = $this->db->query($sql)->row();

        $this->m_pdf->pdf->Output("PS - $row->processo - $row->nome.pdf", 'D');
    }

    //--------------------------------------------------------------------

    public function pdf_eneagrama()
    {
        $this->load->library('m_pdf');

        $stylesheet = 'table.recrutamento thead th { font-size: 14px; padding: 5px; text-align: center; font-weight: bold; } ';
        $stylesheet .= 'table.recrutamento thead tr, table.recrutamento tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= 'table.recrutamento tbody tr th { font-size: 13px; padding: 2px; } ';
        $stylesheet .= 'table.recrutamento tbody tr:nth-child(2) td { border-top: 1px solid #ddd;} ';
        $stylesheet .= 'table.recrutamento tbody td { font-size: 12px; padding: 5px; border-top: 1px solid #ddd;} ';
        $stylesheet .= 'table.recrutamento tbody td strong { font-weight: bold; } ';

        $stylesheet .= 'table.resultado tr th, table.resultado tr td { font-size: 13px; padding: 5px; } ';
        $stylesheet .= 'table.resultado thead tr th { background-color: #f5f5f5; } ';
        $stylesheet .= 'table.resultado thead tr th.text-center { width: auto; } ';
        $stylesheet .= 'table.resultado tbody tr td.success { background-color: #dff0d8; } ';
        $stylesheet .= 'table.resultado tbody tr td:nth-child(1) { vertical-align: top; word-wrap: break-word; width: 45%; } ';
        $stylesheet .= 'table.resultado tbody tr td:nth-child(2) { vertical-align: top; word-wrap: break-word;  width: 45%; word-break: break-all; } ';

        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->relatorio($this->uri->rsegment(3), true));

        $sql = "SELECT a.numero AS processo,
                       d.nome
                FROM requisicoes_pessoal a
                INNER JOIN empresa_cargos b ON
                           b.id = a.id_cargo
                INNER JOIN requisicoes_pessoal_candidatos c ON
                           c.id_requisicao = a.id
                INNER JOIN recrutamento_usuarios d ON
                           d.id = c.id_usuario
                INNER JOIN requisicoes_pessoal_testes e ON
                           e.id_candidato = c.id
                WHERE e.id = {$this->uri->rsegment(3)}";

        $row = $this->db->query($sql)->row();

        $this->m_pdf->pdf->Output("$row->nome - Relatório Eneagrama.pdf", 'D');
    }

    //--------------------------------------------------------------------

    public function pdf_lifo()
    {
        $this->load->library('m_pdf');

        $stylesheet = 'table.recrutamento thead th { font-size: 11px; padding: 5px; text-align: center; font-weight: bold; } ';
        $stylesheet .= 'table.recrutamento thead tr, table.recrutamento tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= 'table.recrutamento tbody tr th { font-size: 10px; padding: 2px; } ';
        $stylesheet .= 'table.recrutamento tbody tr:nth-child(2) td { border-top: 1px solid #ddd; } ';
        $stylesheet .= 'table.recrutamento tbody td { font-size: 10px; padding: 5px; border-top: 1px solid #ddd;} ';
        $stylesheet .= 'table.recrutamento tbody td strong { font-weight: bold; } ';
        $stylesheet .= 'table.recrutamento { border-bottom: 5px solid #ddd; } ';

        $stylesheet .= 'table.laudo tr th, table.laudo tr td { font-size: 10px !important; padding: 5px; } ';
        $stylesheet .= 'table.laudo thead tr th { background-color: #f5f5f5; } ';
        $stylesheet .= 'table.laudo thead tr th.text-center { width: auto; } ';
        $stylesheet .= 'table.laudo tbody tr td.success { background-color: #dff0d8; } ';
        $stylesheet .= 'table.laudo tbody tr td:nth-child(1) { vertical-align: top; word-wrap: break-word; width: 45%; } ';
        $stylesheet .= 'table.laudo tbody tr td:nth-child(2) { vertical-align: top; word-wrap: break-word;  width: 45%; word-break: break-all; } ';

        $this->m_pdf->pdf->setTopMargin(60);
        $this->m_pdf->pdf->AddPage('P');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->relatorio($this->uri->rsegment(3), true));

        $sql = "SELECT a.numero AS processo,
                       d.nome
                FROM requisicoes_pessoal a
                INNER JOIN empresa_cargos b ON
                           b.id = a.id_cargo
                INNER JOIN requisicoes_pessoal_candidatos c ON
                           c.id_requisicao = a.id
                INNER JOIN recrutamento_usuarios d ON
                           d.id = c.id_usuario
                INNER JOIN requisicoes_pessoal_testes e ON
                           e.id_candidato = c.id
                WHERE e.id = {$this->uri->rsegment(3)}";

        $row = $this->db->query($sql)->row();

        $this->m_pdf->pdf->Output("$row->nome - Relatório LIFO.pdf", 'D');
    }

    //--------------------------------------------------------------------

    public function pdf_entrevista()
    {
        $this->load->library('m_pdf');

        $stylesheet = 'table.recrutamento thead th { font-size: 14px; padding: 5px; text-align: center; font-weight: bold; } ';
        $stylesheet .= 'table.recrutamento thead tr, table.recrutamento tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= 'table.recrutamento tbody tr th { font-size: 13px; padding: 2px; } ';
        $stylesheet .= 'table.recrutamento tbody tr:nth-child(2) td { border-top: 1px solid #ddd;} ';
        $stylesheet .= 'table.recrutamento tbody td { font-size: 12px; padding: 5px; border-top: 1px solid #ddd;} ';
        $stylesheet .= 'table.recrutamento tbody td strong { font-weight: bold; } ';

        $stylesheet .= 'table.resultado tr th, table.resultado tr td { font-size: 13px; padding: 5px; } ';
        $stylesheet .= 'table.resultado thead tr th { background-color: #f5f5f5; } ';
        $stylesheet .= 'table.resultado thead tr th.text-center { width: auto; } ';
        $stylesheet .= 'table.resultado tbody tr td.success { background-color: #dff0d8; } ';
        $stylesheet .= 'table.resultado tbody tr td:nth-child(1) { vertical-align: top; word-wrap: break-word; width: 45%; } ';
        $stylesheet .= 'table.resultado tbody tr td:nth-child(2) { vertical-align: top; word-wrap: break-word;  width: 45%; word-break: break-all; } ';

        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->relatorio($this->uri->rsegment(3), true));

        $sql = "SELECT a.numero AS processo,
                       d.nome
                FROM requisicoes_pessoal a
                INNER JOIN empresa_cargos b ON
                           b.id = a.id_cargo
                INNER JOIN requisicoes_pessoal_candidatos c ON
                           c.id_requisicao = a.id
                INNER JOIN recrutamento_usuarios d ON
                           d.id = c.id_usuario
                INNER JOIN requisicoes_pessoal_testes e ON
                           e.id_candidato = c.id
                WHERE e.id = {$this->uri->rsegment(3)}";

        $row = $this->db->query($sql)->row();

        $this->m_pdf->pdf->Output("$row->nome - Relatório Entrevista.pdf", 'D');
    }

    //--------------------------------------------------------------------

    public function pdf_preferencia_questionario()
    {
        $_GET['aba_impressa'] = 'questionario';
        $this->pdfPreferencia('Preferencia_questionario');
    }

    //--------------------------------------------------------------------

    public function pdf_preferencia_laudo()
    {
        $_GET['aba_impressa'] = 'laudo';
        $this->pdfPreferencia('Preferencia_laudo');
    }

    //--------------------------------------------------------------------

    private function pdfPreferencia(string $titulo)
    {
        $this->load->library('m_pdf');

        $stylesheet = 'table.recrutamento thead th { font-size: 13px; padding: 5px; text-align: center; font-weight: bold; } ';
        $stylesheet .= 'table.recrutamento thead tr, table.recrutamento tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= 'table.recrutamento tbody tr th { font-size: 12px; padding: 2px; } ';
        $stylesheet .= 'table.recrutamento tbody tr:nth-child(2) td { border-top: 1px solid #ddd;} ';
        $stylesheet .= 'table.recrutamento tbody td { font-size: 11px; padding: 5px; border-top: 1px solid #ddd;} ';
        $stylesheet .= 'table.recrutamento tbody td strong { font-weight: bold; } ';

        $stylesheet .= 'table.resultado tr th, table.resultado tr td { font-size: 12px; padding: 5px; } ';
        $stylesheet .= 'table.resultado thead tr th { background-color: #f5f5f5; } ';
        $stylesheet .= 'table.resultado thead tr th.text-center { width: auto; } ';
        $stylesheet .= 'table.resultado tbody tr td.success { background-color: #dff0d8; } ';
        $stylesheet .= 'table.resultado tbody tr td:nth-child(1) { vertical-align: top; word-wrap: break-word; width: 45%; } ';
        $stylesheet .= 'table.resultado tbody tr td:nth-child(2) { vertical-align: top; word-wrap: break-word;  width: 45%; word-break: break-all; } ';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->relatorio($this->uri->rsegment(3), true));

        $sql = "SELECT a.numero AS processo,
                       d.nome
                FROM requisicoes_pessoal a
                INNER JOIN empresa_cargos b ON
                           b.id = a.id_cargo
                INNER JOIN requisicoes_pessoal_candidatos c ON
                           c.id_requisicao = a.id
                INNER JOIN recrutamento_usuarios d ON
                           d.id = c.id_usuario
                INNER JOIN requisicoes_pessoal_testes e ON
                           e.id_candidato = c.id
                WHERE e.id = '{$this->uri->rsegment(3)}'";

        $row = $this->db->query($sql)->row();

        $this->m_pdf->pdf->Output("$row->nome - Relatório $titulo.pdf", 'D');
    }
}
