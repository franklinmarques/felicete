<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Gestao_implantacoes extends MY_Controller
{
    public function index()
    {
        $id = $this->session->userdata('id');
        $tipo = $this->session->userdata('tipo');
        $nivelAcesso = $this->session->userdata('nivel');

        $usuario = $this->db
            ->select('depto, id_depto, area, setor')
            ->where('id', $id)
            ->get('usuarios')
            ->row_array();

        $this->load->model('gestao_implantacao_model', 'GestaoImplantacaoModel');

        $empresas = $this->GestaoImplantacaoModel->order_by('nome_empresa')->findAll();
        $empresas = array_column($empresas, 'nome_empresa', 'nome_empresa');

        $data = [
            'status' => ['' => 'Todas'] + $this->GestaoImplantacaoModel::STATUS,
            'estagios' => ['' => 'Todos'] + $this->GestaoImplantacaoModel::ESTAGIOS,
            'empresas' => ['' => 'Todas'] + $empresas,
            'tipo' => $tipo,
            'nivel' => $nivelAcesso,
            'depto' => '',
            'id_depto' => '',
            'usuario' => $usuario,
            'deptos' => [],
            'areas' => [],
            'setores' => [],
            'cargos' => ['' => 'selecione...'],
            'funcoes' => ['' => 'selecione...'],
            'modulo' => '',
            'idUsuario' => ($tipo == 'funcionario' ? $id : ''),
            'aprovadores' => false
        ];

        $qb = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where_in('tipo', ['funcionario', 'selecionador']);
        if ($tipo == 'funcionario' and !in_array($nivelAcesso, [7, 8, 18])) {
            $qb->where('id', $id);
        } else {
            $data['requisitantes'] = ['' => 'selecione...'];
        }
        $requisitantes = $qb
            ->order_by('nome', 'asc')
            ->get('usuarios')
            ->result();

        foreach ($requisitantes as $requisitante) {
            $data['requisitantes'][$requisitante->id] = $requisitante->nome;
        }

        $this->load->view('gestao_implantacoes', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $estagio = $this->input->post('estagio');
        $status = $this->input->post('status');
        $nomeEmpresa = $this->input->post('nome_empresa');

        $qb = $this->db
            ->select('id, data_abertura, data_encerramento, estagio')
            ->select('status, porcentagem_execucao, nome_empresa');
        if ($estagio) {
            $qb->where('estagio', $estagio);
        }
        if ($status) {
            $qb->where('status', $status);
        }
        if ($nomeEmpresa) {
            $qb->where('nome_empresa', $nomeEmpresa);
        }
        $sql = $qb->get_compiled_select('gestao_implantacoes');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $this->load->model('gestao_implantacao_model', 'GestaoImplantacaoModel');

        $data = [];
        $grupoStatus = $this->GestaoImplantacaoModel::STATUS;
        $estagios = $this->GestaoImplantacaoModel::ESTAGIOS;

        foreach ($output->data as $row) {
            $data[] = [
                $row->id,
                dateFormat($row->data_abertura),
                dateFormat($row->data_encerramento),
                $estagios[$row->estagio] ?? null,
                $grupoStatus[$row->status] ?? null,
                numberFormat($row->porcentagem_execucao, false),
                $row->nome_empresa,
                '<button type="button" class="btn btn-sm btn-info" onclick="editImplantacao(\'' . $row->id . '\')" title="Editar"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button type="button" class="btn btn-sm btn-danger" onclick="deleteImplantacao(\'' . $row->id . '\')" title="Excluir"><i class="glyphicon glyphicon-trash"></i></button>
                 <button type="button" class="btn btn-sm btn-info" onclick="editStatus(\'' . $row->id . '\')" title="Editar status">Status</button>
                 <a class="btn btn-sm btn-primary" href="' . site_url('gestao_implantacoes/processos/' . $row->id) . '" title="Processo Seletivo">Processo</a>
                 <a class="btn btn-sm btn-primary" href="' . site_url('gestao_implantacoes/relatorio/' . $row->id) . '" title="Imprimir gestão de implantação"><i class="glyphicon glyphicon-print"></i></a>'
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function relatorio($id)
    {
        $this->load->view('gestao_implantacoes_relatorio', $this->gerarRelatorio($id));
    }

    //--------------------------------------------------------------------

    private function gerarRelatorio($id): array
    {
        $usuario = $this->db
            ->select('foto, foto_descricao')
            ->get_where('usuarios', ['id' => $this->session->userdata('empresa')])
            ->row();

        $data['foto'] = 'imagens/usuarios/' . $usuario->foto;
        $data['foto_descricao'] = 'imagens/usuarios/' . $usuario->foto_descricao;

        $sql = "SELECT a.id, 
                       a.numero,
                       DATE_FORMAT(a.data_abertura, '%d/%m/%Y') AS data_abertura,
                       DATE_FORMAT(a.data_fechamento, '%d/%m/%Y') AS data_fechamento,
                       DATE_FORMAT(a.data_suspensao, '%d/%m/%Y') AS data_suspensao,
                       DATE_FORMAT(a.data_cancelamento, '%d/%m/%Y') AS data_cancelamento,
                       DATE_FORMAT(a.data_processo_seletivo, '%d/%m/%Y') AS data_processo_seletivo,
                       IF(a.tipo_vaga = 'I', b.nome, b2.nome) AS requisitante,
                       CASE a.requisicao_confidencial
                            WHEN 0 THEN 'Não confidencial'
                            WHEN 1 THEN 'Confidencial'
                            ELSE 'Indefinida' END AS requisicao_confidencial,
                       CASE a.tipo_vaga
                            WHEN 'I' THEN 'Interno'
                            WHEN 'E' THEN 'Externo'
                            ELSE 'Indefinida' END AS tipo_vaga,
                       CONCAT_WS('/', c.nome, d.nome, e.nome) AS estrutura,
                       a.numero_contrato,
                       CASE a.regime_contratacao 
                            WHEN 1 THEN 'CLT'
                            WHEN 2 THEN 'MEI'
                            WHEN 3 THEN 'PJ'
                            WHEN 4 THEN 'Autônomo'
                            WHEN 5 THEN 'ME'
                            WHEN 6 THEN 'LTDA'
                            WHEN 7 THEN 'MEI - Esporádico'
                            WHEN 8 THEN 'Temporário'
                            WHEN 9 THEN 'Estágio'
                            WHEN 10 THEN 'Outros'
                            END AS regime_contratacao,
                       a.centro_custo,
                       f.nome AS cargo,
                       g.nome AS funcao,
                       a.cargo_funcao_alternativo,
                       a.numero_vagas,
                       a.vagas_deficiente,
                       CASE a.justificativa_contratacao 
                            WHEN 'A' THEN 'Aumento de quadro'
                            WHEN 'S' THEN 'Substituição'
                            WHEN 'T' THEN 'Transferência'
                            END AS justificativa_contratacao,
                       a.colaborador_substituto,
                       a.possui_indicacao,
                       a.colaboradores_indicados,
                       a.indicador_responsavel,
                       CASE WHEN a.vale_alimentacao > 0 THEN 'Vale alimentacao' END AS vale_alimentacao,
                       CASE WHEN a.vale_transporte > 0 THEN 'Vale transporte' END AS vale_transporte,
                       CASE WHEN a.vale_refeicao > 0 THEN 'Vale refeição' END AS vale_refeicao,
                       CASE WHEN a.assistencia_medica > 0 THEN 'Assistência médica' END AS assistencia_medica,
                       CASE WHEN a.plano_odontologico > 0 THEN 'Plano odontológico' END AS plano_odontologico,
                       CASE WHEN a.cesta_basica > 0 THEN 'Cesta básica' END AS cesta_basica,
                       CASE WHEN a.participacao_resultados > 0 THEN 'Ajuda de custo' END AS participacao_resultados,
                       NULL AS beneficios,
                       CONCAT('R$ ', FORMAT(a.remuneracao_mensal, 2, 'de_DE')) AS remuneracao_mensal,
                       a.horario_trabalho,
                       DATE_FORMAT(a.previsao_inicio, '%d/%m/%Y') AS previsao_inicio,
                       a.local_trabalho,
                       a.municipio,
                       CASE WHEN a.exame_clinico > 0 THEN 'Exame clínico' END AS exame_clinico,
                       CASE WHEN a.audiometria > 0 THEN 'Audiometria' END AS audiometria,
                       CASE WHEN a.laudo_cotas > 0 THEN 'Laudo_cotas' END AS laudo_cotas,
                       a.exame_outros,
                       NULL AS exames_necessarios,
                       a.perfil_geral,
                       a.competencias_tecnicas,
                       a.competencias_comportamentais,
                       a.atividades_associadas,
                       a.observacoes,
                       a.id_depto,
                       a.nome_pai,
                       a.nome_mae,
                       DATE_FORMAT(a.data_nascimento, '%d/%m/%Y') AS data_nascimento,
                       a.rg,
                       DATE_FORMAT(a.rg_data_emissao, '%d/%m/%Y') AS rg_data_emissao,
                       a.rg_orgao_emissor,
                       a.cpf,
                       a.pis,
                       a.departamento_informacoes,
                       NULL AS candidatos_aprovados
                FROM requisicoes_pessoal a
                LEFT JOIN empresa_cargos f ON
                           f.id = a.id_cargo
                LEFT JOIN empresa_funcoes g ON
                           g.id = a.id_funcao
                LEFT JOIN empresa_departamentos c 
                           ON c.id = a.id_depto
                LEFT JOIN empresa_areas d 
                           ON d.id = a.id_area
                LEFT JOIN empresa_setores e
                           ON e.id = a.id_setor
                LEFT JOIN usuarios b
                           ON b.id = a.requisitante_interno
                LEFT JOIN usuarios b2
                           ON b2.id = a.requisitante_externo
                WHERE a.id_empresa = '{$this->session->userdata('empresa')}' 
                      AND a.id = '$id'";

        $row = $this->db->query($sql)->row();

        $beneficios = [
            $row->vale_alimentacao,
            $row->vale_transporte,
            $row->vale_refeicao,
            $row->assistencia_medica,
            $row->plano_odontologico,
            $row->cesta_basica,
            $row->participacao_resultados,
        ];

        $examesNecessarios = [
            $row->exame_clinico,
            $row->audiometria,
            $row->laudo_cotas,
            $row->exame_outros,
        ];

        $row->beneficios = implode(';<br>', array_filter($beneficios));
        $row->exames_necessarios = implode(';<br>', array_filter($examesNecessarios));

        $candidatosAprovados = $this->db
            ->select('b.nome')
            ->select("DATE_FORMAT(a.data_admissao, '%d/%m/%Y') AS data_admissao", false)
            ->join('recrutamento_usuarios b', 'b.id = a.id_usuario')
            ->where('a.id_requisicao', $row->id)
            ->where('a.aprovado', 1)
            ->get('requisicoes_pessoal_candidatos a')
            ->result();

        $row->candidatos_aprovados = $candidatosAprovados;

        $data['row'] = $row;
        $data['mostrar_aprovados'] = $this->input->get_post('aprovados');

        return $data;
    }

    //--------------------------------------------------------------------

    public function pdf($id)
    {
        $this->load->library('m_pdf');

        $stylesheet = 'table.implantacao thead th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= 'table.implantacao tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= 'table.implantacao tbody tr th { font-size: 11px; padding: 2px; } ';
        $stylesheet .= 'table.implantacao tbody td { font-size: 12px; padding: 1px; border-top: 1px solid #ddd;} ';
        $stylesheet .= 'table.implantacao tbody td strong { font-weight: bold; } ';

        $stylesheet .= 'table.dados thead th { font-size: 12px; padding: 5px; border-bottom: 2px solid #ddd; } ';
        $stylesheet .= 'table.dados thead tr.active td { background-color: #e5e5e5; }';
        $stylesheet .= 'table.dados tbody td { font-size: 12px; padding: 5px; border-top: 1px solid #ddd; word-wrap: break-word;} ';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->load->view('gestao_implantacoes_pdf', $this->gerarRelatorio($id), true));

        if ($this->input->post('id')) {
            $this->m_pdf->pdf->Output('arquivos/temp/Implantação - ' . $this->input->post('id') . '.pdf', 'F');
        } else {
            $this->m_pdf->pdf->Output('Implantação - ' . $id . '.pdf', 'D');
        }
    }

    //--------------------------------------------------------------------

    public function relatorio_consolidado()
    {
        $this->load->view('gestao_implantacoes_relatorio_consolidado', $this->gerarRelatorioConsolidado());
    }

    //--------------------------------------------------------------------

    private function gerarRelatorioConsolidado(): array
    {
        $usuario = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $status = explode(',', $this->input->get('status'));
        $dataInicio = strToDate($this->input->get('data_inicio'));
        $dataTermino = strToDate($this->input->get('data_termino'));

        $qb = $this->db
            ->select(["DATE_FORMAT(MIN(data_abertura), '%d/%m/%Y') AS data_inicio"], false)
            ->select(["DATE_FORMAT(MAX(data_abertura), '%d/%m/%Y') AS data_termino"], false)
            ->select('SUM(numero_vagas) AS numero_vagas', false)
            ->select('COUNT(id) AS total_requisicoes', false)
            ->where('id_empresa', $this->session->userdata('empresa'));
        if ($status) {
            $qb->where_in('status', $status);
        }
        if ($dataTermino) {
            $qb->where('data_abertura <=', $dataTermino);
        }
        $requisicaoPessoal = $qb
            ->get('requisicoes_pessoal')
            ->row();

        $listaStatus = [
            'A,G,P,R' => 'Aguardando aprovação + Ativas + Fechadas parcialmente + Pendências na RP',
            'A' => 'Ativas',
            'S' => 'Suspensas',
            'C' => 'Canceladas',
            'G' => 'Aguardando aprovação',
            'F' => 'Fechadas',
            'P' => 'Fechadas parcialmente',
            'R' => 'Pendências na RP',
            'D' => 'Deletadas',
        ];

        $data = [
            'foto' => 'imagens/usuarios/' . $usuario->foto,
            'foto_descricao' => 'imagens/usuarios/' . $usuario->foto_descricao,
            'status' => $listaStatus[$this->input->get('status')] ?? 'Todos',
            'data_inicio' => dateFormat($dataInicio) ?: $requisicaoPessoal->data_inicio,
            'data_termino' => dateFormat($dataTermino) ?: $requisicaoPessoal->data_termino,
            'total_vagas' => $requisicaoPessoal->numero_vagas ?? 0,
            'total_requisicoes' => $requisicaoPessoal->total_requisicoes ?? 0,
            'query_string' => http_build_query($this->input->get()),
        ];

        $qb = $this->db
            ->join('requisicoes_pessoal_candidatos b', 'b.id_requisicao = a.id')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where("(b.status != 'E' OR b.status IS NULL)", null, false);
        if ($status) {
            $qb->where_in('a.status', $status);
        }
        if ($dataInicio) {
            $qb->where('a.data_abertura >=', $dataInicio);
        }
        if ($dataInicio) {
            $qb->where('a.data_abertura >=', $dataInicio);
        }
        if ($dataTermino) {
            $qb->where('a.data_abertura <=', $dataTermino);
        }
        $subQuery = $qb->get_compiled_select('requisicoes_pessoal a');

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

        return $data;
    }

    //--------------------------------------------------------------------

    public function pdf_consolidado()
    {
        $this->load->library('m_pdf');

        $stylesheet = '#table thead tr th { border-top: 4px solid #ddd; padding-top: 8px; } ';
        $stylesheet .= 'table.consolidado {  border: 1px solid #333; margin-bottom: 0px; } ';
        $stylesheet .= 'table.consolidado tbody tr td { font-size: 13px; padding: 4px; vertical-align: top; border: 1px solid #333;  } ';

        $this->m_pdf->pdf->setTopMargin(50);
        $this->m_pdf->pdf->AddPage('P');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->load->view('gestao_implantacoes_pdf_consolidado', $this->gerarRelatorioConsolidado(), true));

        $nome = 'Relatório Consolidado de Implantações';

        $this->m_pdf->pdf->Output($nome . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function processos($id)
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

        $this->load->view('gestao_implantacoes_processos', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list_processos()
    {
        $btn = '<button type="button" class="btn btn-sm btn-info" onclick="editProcesso(1)" title="Editar"><i class="glyphicon glyphicon-pencil"></i></button>
                <button type="button" class="btn btn-sm btn-danger" onclick="deleteProcesso(1)" title="Excluir"><i class="glyphicon glyphicon-trash"></i></button>
                <button type="button" class="btn btn-sm btn-info" onclick="visualizarProcesso(1)" title="Visualizar detalhes status">Detalhes</button>';

        $output = [
            'draw' => (int)$this->input->post('draw'),
            'recordsTotal' => 1,
            'recordsFiltered' => 1,
            'data' => [
                [
                    '1 - Reunião de alinhamento',
                    '14/07/2021',
                    '14/11/2021',
                    null,
                    'Ativa',
                    $btn
                ],
                [
                    '2 - Elaboração, entrega e recolhimento de assinatura do contrato',
                    '14/07/2021',
                    '14/11/2021',
                    100,
                    'Ativa',
                    $btn
                ],
                [
                    '3 - Definição de responsáveis pelas áreas de negócio',
                    '14/07/2021',
                    '14/11/2021',
                    80,
                    'Ativa',
                    $btn
                ],
                [
                    '4 - Apresentação do projeto em kick-off',
                    '14/07/2021',
                    '14/11/2021',
                    null,
                    'Ativa',
                    $btn
                ],
                [
                    '5 - Desenho de Workflow do ciclo de vida da informação',
                    '14/07/2021',
                    null,
                    25,
                    'Ativa',
                    $btn
                ],
                [
                    '6 - Mapeamento do ciclo de vida da informação',
                    '14/07/2021',
                    null,
                    10,
                    'Ativa',
                    $btn
                ],
                [
                    '7 - Validação da Base Legal',
                    null,
                    null,
                    null,
                    null,
                    $btn
                ]
            ],
        ];

        echo json_encode($output);
    }
}
