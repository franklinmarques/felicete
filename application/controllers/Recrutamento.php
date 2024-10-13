<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recrutamento extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        if ($this->uri->rsegment(2) === 'testes') {
            $this->tipo_usuario = ['candidato', 'candidato_externo'];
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

        $this->load->view('recrutamento', $data);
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

        $this->load->view('recrutamento', $data);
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
            case 'personalidade-eneagrama':
                $data['nome_teste'] = 'Personalidade - Eneagrama';
                break;
            case 'personalidade-jung':
                $data['nome_teste'] = 'Personalidade - Jung';
                break;
            case 'personalidade-lifo':
                $data['nome_teste'] = 'Personalidade - Estilos LIFO';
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
            case 'preferencias':
                $data['nome_teste'] = 'Entrevista por Preferências Cerebral & Perfil Comportamental';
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
                       s.requisitante,
                       s.data_inicio,
                       s.data_termino,
                       s.status,
                       s.id
                FROM (SELECT DISTINCT(a.id), 
                             a.nome, 
                             a.requisitante,
                             a.data_inicio,
                             a.data_termino,
                             (CASE a.status 
                                   WHEN 'N' THEN 'Não iniciado' 
                                   WHEN 'A' THEN 'Ativo'
                                   WHEN 'C' THEN 'Cancelado'
                                   WHEN 'F' THEN 'Fechado'
                                   ELSE '' END) AS status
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
                $acoes = '<a class="btn btn-sm btn-success" href="' . site_url('recrutamento/processos/' . $row->id . '/' . $idCandidato) . '" title="Ver processo"><i class="glyphicon glyphicon-list"></i> Ver processo</a>';
            } else {
                $acoes = '<button class="btn btn-sm btn-primary" title="Editar" onclick="editTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                          <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                          <a class="btn btn-sm btn-success" href="' . site_url('recrutamento_cargos/gerenciar/' . $row->id) . '" title="Ver processo"><i class="glyphicon glyphicon-list"></i> Ver processo</a>';
            }

            $data[] = [
                $row->nome,
                $row->requisitante,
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
            ->select('id, foto, foto_descricao')
            ->get_where('usuarios', ['id' => $this->session->userdata('empresa')])
            ->row();

        $data['foto'] = 'imagens/usuarios/' . $empresa->foto;
        $data['foto_descricao'] = 'imagens/usuarios/' . $empresa->foto_descricao;

        $sql = "SELECT a.nome, 
                       e.id AS id_teste,
                       f.id AS id_modelo, 
                       f.nome AS modelo, 
                       f.tipo,
                       DATE_FORMAT(e.data_inicio, '%d/%m/%Y') AS data_inicio, 
                       DATE_FORMAT(e.data_termino, '%d/%m/%Y') AS data_termino,
                       a.requisitante, 
                       b.cargo, 
                       d.nome AS candidato,
                       g.nota
                FROM recrutamento a
                INNER JOIN recrutamento_cargos b ON
                           b.id_recrutamento = a.id
                INNER JOIN recrutamento_candidatos c ON
                           c.id_cargo = b.id
                INNER JOIN recrutamento_usuarios d ON
                           d.id = c.id_usuario
                INNER JOIN recrutamento_testes e ON 
                           e.id_candidato = c.id
                INNER JOIN recrutamento_modelos f ON 
                           f.id = e.id_modelo
                LEFT JOIN recrutamento_resultados g ON
                          g.id_teste = f.id
                WHERE e.id = '$idTeste'";

        $data['teste'] = $this->db->query($sql)->row();

        if ($data['teste']->tipo === 'D' || $data['teste']->tipo === 'I') {
            $pergunta = $this->db
                ->select('c.id, c.pergunta, d.resposta, d.nota')
                ->select('TIMESTAMPDIFF(MINUTE, a.data_acesso, a.data_envio) AS minutos', false)
                ->join('recrutamento_modelos b', 'b.id = a.id_modelo')
                ->join('recrutamento_perguntas c', 'c.id_modelo = b.id', 'left')
                ->join('recrutamento_resultados d', 'd.id_teste = a.id', 'left')
                ->where('a.id', $data['teste']->id_teste)
                ->get('recrutamento_testes a')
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
                ->join('recrutamento_resultados c', "c.id_pergunta = a.id AND c.id_teste = '{$data['teste']->id_teste}'", 'left')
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
                ->join('recrutamento_resultados d', 'd.id_pergunta = c.id AND d.id_teste = a.id', 'left')
                ->where('a.id', $data['teste']->id_teste)
                ->where('a.id_modelo', $data['teste']->id_modelo)
                ->get('recrutamento_testes a')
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
        } else {
            $perguntas = $this->db
                ->select('a.id, a.pergunta, a.competencia, MAX(b.peso) AS peso')
                ->join('recrutamento_alternativas b', 'b.id_pergunta = a.id')
                ->where('a.id_modelo', $data['teste']->id_modelo)
                ->group_by('a.id')
                ->get('recrutamento_perguntas a')
                ->result();

            $total = 0;

            foreach ($perguntas as $pergunta) {
                $sql = "SELECT a.alternativa,
                           a.peso,
                           d.peso AS resposta
                    FROM recrutamento_alternativas a
                    INNER JOIN recrutamento_perguntas b ON
                               b.id = a.id_pergunta
                    LEFT JOIN recrutamento_resultados c ON
                              c.id_alternativa = a.id AND
                              c.id_teste = '{$data['teste']->id_teste}'
                    LEFT JOIN recrutamento_alternativas d ON
                              d.id = c.id_alternativa
                    WHERE a.id_pergunta = '$pergunta->id'";

                $alternativas = $this->db->query($sql)->result();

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
            }
            return $this->load->view('getrecrutamento_relatorio', $data, true);
        } elseif ($data['teste']->tipo == 'C') {
            $this->load->view('recrutamento_relatorio_eneagrama', $data);
        } elseif ($data['teste']->tipo == 'E') {
            $this->load->view('recrutamento_relatorio_entrevista', $data);
        } else {
            $this->load->view('recrutamento_relatorio', $data);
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

        $sql = "SELECT a.nome AS processo,
                       d.nome
                FROM recrutamento a
                INNER JOIN recrutamento_cargos b ON
                           b.id_recrutamento = a.id
                INNER JOIN recrutamento_candidatos c ON
                           c.id_cargo = b.id
                INNER JOIN recrutamento_usuarios d ON
                           d.id = c.id_usuario
                INNER JOIN recrutamento_testes e ON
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

        $sql = "SELECT a.nome AS processo,
                       d.nome
                FROM recrutamento a
                INNER JOIN recrutamento_cargos b ON
                           b.id_recrutamento = a.id
                INNER JOIN recrutamento_candidatos c ON
                           c.id_cargo = b.id
                INNER JOIN recrutamento_usuarios d ON
                           d.id = c.id_usuario
                INNER JOIN recrutamento_testes e ON
                           e.id_candidato = c.id
                WHERE e.id = {$this->uri->rsegment(3)}";

        $row = $this->db->query($sql)->row();

        $this->m_pdf->pdf->Output("$row->nome - Relatório Eneagrama.pdf", 'D');
    }

    //--------------------------------------------------------------------

    public function pdf_lifo()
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

        $sql = "SELECT a.nome AS processo,
                       d.nome
                FROM recrutamento a
                INNER JOIN recrutamento_cargos b ON
                           b.id_recrutamento = a.id
                INNER JOIN recrutamento_candidatos c ON
                           c.id_cargo = b.id
                INNER JOIN recrutamento_usuarios d ON
                           d.id = c.id_usuario
                INNER JOIN recrutamento_testes e ON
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

        $sql = "SELECT a.nome AS processo,
                       d.nome
                FROM recrutamento a
                INNER JOIN recrutamento_cargos b ON
                           b.id_recrutamento = a.id
                INNER JOIN recrutamento_candidatos c ON
                           c.id_cargo = b.id
                INNER JOIN recrutamento_usuarios d ON
                           d.id = c.id_usuario
                INNER JOIN recrutamento_testes e ON
                           e.id_candidato = c.id
                WHERE e.id = {$this->uri->rsegment(3)}";

        $row = $this->db->query($sql)->row();

        $this->m_pdf->pdf->Output("$row->nome - Relatório Entrevista.pdf", 'D');
    }
}
