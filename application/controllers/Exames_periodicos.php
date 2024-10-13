<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Exames_periodicos extends MY_Controller
{
    public function index()
    {
        $this->relatorio();
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $idUsuario = null)
    {
        $sql = "SELECT a.data_programada,
                       a.data_realizacao,
                       a.data_entrega_copia,
                       a.data_entrega,
                       a.local_exame,
                       a.observacoes,
                       a.id,
                       DATE_FORMAT(a.data_programada,'%d/%m/%Y') AS data_programada_de,
                       DATE_FORMAT(a.data_realizacao,'%d/%m/%Y') AS data_realizacao_de,
                       DATE_FORMAT(a.data_entrega_copia,'%d/%m/%Y') AS data_entrega_copia_de,
                       DATE_FORMAT(a.data_entrega,'%d/%m/%Y') AS data_entrega_de,
                       b.matricula
                FROM usuarios_exames_periodicos a
                INNER JOIN usuarios b
                            ON b.id = a.id_usuario
                WHERE b.id = '$idUsuario'";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->data_programada_de,
                $row->data_realizacao_de,
                $row->data_entrega_copia_de,
                $row->data_entrega_de,
                $row->local_exame,
                $row->observacoes,
                '<button type="button" class="btn btn-sm btn-primary" onclick="editExame(\'' . $row->id . '\')" title="Editar"><i class="glyphicon glyphicon-pencil"></i> </button>
                 <button type="button" class="btn btn-sm btn-danger" onclick="deleteExame(\'' . $row->id . '\')" title="Excluir"><i class="glyphicon glyphicon-trash"></i> </button>
                 <button class="btn btn-warning btn-sm" onclick="enviarEmailExame(\'' . $row->id . '\')" title="Enviar e-mail de convocação"><i class="glyphicon glyphicon-envelope"></i></button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(string $id = null)
    {
        $this->load->model('usuario_exame_periodico_model', 'UsuarioExamePeriodicoModel');

        $data = $this->UsuarioExamePeriodicoModel->findOne($id);

        if (!empty($data->data_programada)) {
            $data->data_programada = date('d/m/Y', strtotime($data->data_programada));
        }
        if (!empty($data->data_realizacao)) {
            $data->data_realizacao = date('d/m/Y', strtotime($data->data_realizacao));
        }
        if (!empty($data->data_entrega)) {
            $data->data_entrega = date('d/m/Y', strtotime($data->data_entrega));
        }
        if (!empty($data->data_entrega_copia)) {
            $data->data_entrega_copia = date('d/m/Y', strtotime($data->data_entrega_copia));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $this->load->library('entities');

        $data = $this->entities->create('UsuarioExamePeriodico', $this->input->post());

        $this->load->model('usuario_exame_periodico_model', 'UsuarioExamePeriodicoModel');

        $this->UsuarioExamePeriodicoModel->insert($data) or exit(json_encode(['retorno' => 0, 'aviso' => $this->UsuarioExamePeriodicoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $this->load->library('entities');

        $data = $this->entities->create('UsuarioExamePeriodico', $this->input->post());

        $this->load->model('usuario_exame_periodico_model', 'UsuarioExamePeriodicoModel');

        $this->UsuarioExamePeriodicoModel->update($data->id, $data) or exit(json_encode(['retorno' => 0, 'aviso' => $this->UsuarioExamePeriodicoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('usuario_exame_periodico_model', 'UsuarioExamePeriodicoModel');

        $this->UsuarioExamePeriodicoModel->delete($this->input->post('id')) or exit(json_encode(['retorno' => 0, 'aviso' => $this->UsuarioExamePeriodicoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function limpar()
    {
        $idUsuario = $this->input->post('id_usuario');

        $this->load->model('usuario_exame_periodico_model', 'UsuarioExamePeriodicoModel');

        $this->UsuarioExamePeriodicoModel->where(['id_usuario' => $idUsuario])->delete() or exit(json_encode(['retorno' => 0, 'aviso' => $this->UsuarioExamePeriodicoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function relatorio($pdf = false)
    {
        $empresa = $this->session->userdata('empresa');
        $realizados = $this->input->get('realizados');
        $idDepto = $this->input->get('id_depto');
        $idArea = $this->input->get('id_area');
        $mes = $this->input->get('mes');
        $ano = $this->input->get('ano');
        if (empty($ano)) {
            $ano = date('Y');
        }
        $tipoVinculo = $this->input->get('tipo_vinculo');
        $status = $this->input->get('status');

        $data['foto'] = 'imagens/usuarios/' . $this->session->userdata('foto');
        $data['foto_descricao'] = 'imagens/usuarios/' . $this->session->userdata('foto_descricao');

        $qb = $this->db
            ->select('b.id, b.nome, b.cpf, b.funcao, a.local_exame, b.municipio, b.matricula', false)
            ->select("CASE b.status 
                                  WHEN 1 THEN 'Ativo'
                                  WHEN 2 THEN 'Inativo'
                                  WHEN 3 THEN 'Em experiência'
                                  WHEN 4 THEN 'Em desligamento'
                                  WHEN 5 THEN 'Desligado'
                                  WHEN 6 THEN 'Afastado (maternidade)'
                                  WHEN 7 THEN 'Afastado (aposentadoria/invalidez)'
                                  WHEN 8 THEN 'Afastado (doença)'
                                  WHEN 9 THEN 'Afastado (acidente)'
                                  ELSE 'Indefinido' END AS status", false)
            ->select("CONCAT_WS('/', b.depto, b.area, b.setor) AS estrutura", false)
            ->select("DATE_FORMAT(a.data_programada, '%d/%m/%Y') AS data_programada", false)
            ->select("DATE_FORMAT(a.data_realizacao, '%d/%m/%Y') AS data_realizacao", false)
            ->select("DATE_FORMAT(a.data_entrega_copia, '%d/%m/%Y') AS data_entrega_copia", false)
            ->select("DATE_FORMAT(a.data_entrega, '%d/%m/%Y') AS data_entrega", false)
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->join('empresa_departamentos c', 'c.id = b.id_depto OR c.nome = b.depto', 'left')
            ->join('empresa_areas d', 'd.id = b.id_area OR d.nome = b.area', 'left')
            ->join('usuarios_exames_periodicos e', 'e.id_usuario = a.id_usuario AND YEAR(e.data_programada) > YEAR(a.data_realizacao)', 'left')
            ->where('b.id_empresa', $empresa);
        if ($realizados === '0') {
            $qb->where('a.data_realizacao', null);
        } elseif ($realizados === '1') {
            $qb->where('a.data_realizacao IS NOT NULL');
        } elseif ($realizados === '2') {
            $qb->where("YEAR(a.data_realizacao) = '$ano' AND e.id IS NULL");
        } elseif ($realizados === '3') {
            $qb->where('a.data_entrega', null);
        }
        if ($idDepto) {
            $qb->where('c.id', $idDepto);
        }
        if ($idArea) {
            $qb->where('d.id', $idArea);
        }
        if ($mes) {
            $qb->where("DATE_FORMAT(a.data_programada, '%m') =", $mes);
        }
        if ($ano) {
            $qb->where("DATE_FORMAT(a.data_programada, '%Y') =", $ano);
        }
        if ($tipoVinculo) {
            $qb->where('b.tipo_vinculo', $tipoVinculo);
        }
        if (strlen($status) > 0) {
            if ($status < 0) {
                $qb->where('(b.status < 1 OR b.status > 9)', null, false);
            } else {
                $qb->where('b.status', $status);
            }
        }
        $data['funcionarios'] = $qb
            ->group_by('a.id')
            ->order_by('b.nome', 'asc')
            ->get('usuarios_exames_periodicos a')
            ->result();

        $data['is_pdf'] = $pdf;

        $deptos = $this->db
            ->select('id, nome')
            ->where('id_empresa', $empresa)
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result();

        $data['deptos'] = ['' => 'Todos'] + array_column($deptos, 'nome', 'id');
        $data['areas'] = ['' => 'Todas'];

        if ($pdf) {
            return $this->load->view('funcionarios_exame_pdf', $data, true);
        }

        $this->load->view('funcionarios_exame_relatorio', $data);
    }

    //--------------------------------------------------------------------

    public function filtrar_estrutura()
    {
        $rowAreas = $this->db
            ->select('id, nome')
            ->where('id_departamento', $this->input->post('id_depto'))
            ->order_by('nome', 'asc')
            ->get('empresa_areas')
            ->result();

        $areas = ['' => 'Todas'] + array_column($rowAreas, 'nome', 'id');

        $data['areas'] = form_dropdown('', $areas, $this->input->post('id_area'));

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_relatorio()
    {
        $post = $this->input->post();

        if ($post['draw'] === '1') {
            $post['tipo_vinculo'] = '01';
            $post['status'] = 1;
            $post['mes'] = '';
        }
        if (!empty($post['ano']) == false) {
            $post['ano'] = date('Y');
        }

        $qb = $this->db
            ->select('b.id, b.nome, b.cpf, b.funcao, a.local_exame, b.municipio, b.matricula')
            ->select(["IF(b.status > 0 AND b.status < 10, b.status, '-1') AS status"], false)
            ->select(["CONCAT_WS('/', b.depto, b.area, b.setor) AS estrutura"], false)
            ->select(["DATE_FORMAT(a.data_programada,'%d/%m/%Y') AS data_programada_de"], false)
            ->select(["DATE_FORMAT(a.data_realizacao,'%d/%m/%Y') AS data_realizacao_de"], false)
            ->select(["DATE_FORMAT(a.data_entrega_copia,'%d/%m/%Y') AS data_entrega_copia_de"], false)
            ->select(["DATE_FORMAT(a.data_entrega,'%d/%m/%Y') AS data_entrega_de"], false)
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->join('empresa_departamentos c', 'c.id = b.id_depto OR c.nome = b.depto', 'left')
            ->join('empresa_areas d', 'd.id = b.id_area OR d.nome = b.area', 'left')
            ->join('usuarios_exames_periodicos e', 'e.id_usuario = a.id_usuario AND YEAR(e.data_programada) > YEAR(a.data_realizacao)', 'left')
            ->where('b.id_empresa', $this->session->userdata('empresa'));
        if (!empty($post['id_depto'])) {
            $qb->where('c.id', $post['id_depto']);
        }
        if (!empty($post['id_area'])) {
            $qb->where('d.id', $post['id_area']);
        }
        if ($post['realizados'] === '0') {
            $qb->where('a.data_realizacao', null);
        } elseif ($post['realizados'] === '1') {
            if (!empty($post['mes'])) {
                $qb->where('MONTH(a.data_realizacao)', $post['mes']);
            }
            if (!empty($post['ano']) and $post['realizados'] !== '2') {
                $qb->where('YEAR(a.data_realizacao)', $post['ano']);
            }
            $qb->where('a.data_realizacao IS NOT NULL');
        } elseif ($post['realizados'] === '2') {
            $qb->where("YEAR(a.data_realizacao) = '{$post['ano']}' AND e.id IS NULL");
        } elseif ($post['realizados'] === '3') {
            $qb->where('a.data_entrega', null);
        }
        if (!empty($post['mes']) and $post['realizados'] !== '1') {
            $qb->where('MONTH(a.data_programada)', $post['mes']);
        }
        if (!empty($post['ano']) and $post['realizados'] !== '1' and $post['realizados'] !== '2') {
            $qb->where('YEAR(a.data_programada)', $post['ano']);
        }
        if (!empty($post['tipo_vinculo'])) {
            $qb->where('b.tipo_vinculo', $post['tipo_vinculo']);
        }
        if (!empty($post['status'])) {
            if ($post['status'] < 0) {
                $qb->where('(b.status < 1 OR b.status > 9)');
            } else {
                $qb->where('b.status', $post['status']);
            }
        }
        $query = $qb
            ->group_by('a.id')
            ->order_by('b.nome', 'asc')
            ->get('usuarios_exames_periodicos a');

        $config = ['search' => ['nome']];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $nomeStatus = [
            '1' => 'Ativo',
            '2' => 'Inativo',
            '3' => 'Em experiência',
            '4' => 'Em desligamento',
            '5' => 'Desligado',
            '6' => 'Afastado (maternidade)',
            '7' => 'Afastado (aposentadoria/invalidez)',
            '8' => 'Afastado (doença)',
            '9' => 'Afastado (acidente)',
        ];

        if ($output->draw === 1) {
            $meses = [
                '' => 'Todos',
                '01' => 'Janeiro',
                '02' => 'Fevereiro',
                '03' => 'Março',
                '04' => 'Abril',
                '05' => 'Maio',
                '06' => 'Junho',
                '07' => 'Julho',
                '08' => 'Agosto',
                '09' => 'Setembro',
                '10' => 'Outubro',
                '11' => 'Novembro',
                '12' => 'Dezembro',
            ];
            $output->mes = form_dropdown('mes', $meses, '', 'class="form-control input-sm" onchange="buscar()"');

            $examePeriodico = $this->db
                ->select("DATE_FORMAT(data_programada, '%Y') AS ano", false)
                ->order_by('data_programada', 'asc')
                ->get('usuarios_exames_periodicos')
                ->result();

            $anos = ['' => 'Todos'];
            foreach ($examePeriodico as $dataProgramada) {
                $anos[$dataProgramada->ano] = $dataProgramada->ano;
            }
            $output->ano = form_dropdown('ano', $anos, $post['ano'], 'class="form-control input-sm" onchange="buscar()"');
            $tipoVinculo = [
                '' => 'Todos',
                '01' => 'CLT',
                '02' => 'MEI',
                '03' => 'PJ',
            ];
            $output->tipo_vinculo = form_dropdown('tipo_vinculo', $tipoVinculo, $post['tipo_vinculo'] ?? '', 'class="form-control input-sm" onchange="buscar()"');

            $arrStatus = [
                '' => 'Todos',
                '1' => 'Ativos',
                '2' => 'Inativos',
                '3' => 'Em experiência',
                '4' => 'Em desligamento',
                '5' => 'Desligados',
                '6' => 'Afastados (maternidade)',
                '7' => 'Afastados (aposentadoria)',
                '8' => 'Afastados (doença)',
                '9' => 'Afastados (acidente)',
                '-1' => 'Indefinidos',
            ];

            $status = array_intersect_key($arrStatus, ['' => 'Todos'] + array_column($output->data, 'status', 'status'));

            $output->status = form_dropdown('status', $status, $post['status'] ?? '', 'class="form-control input-sm" onchange="buscar()"');
        } else {
            $output->mes = '';
            $output->ano = '';
            $output->tipo_vinculo = '';
            $output->status = '';
        }

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->cpf,
                $row->funcao,
                $row->local_exame,
                $row->municipio,
                $row->matricula,
                $nomeStatus[$row->status] ?? 'Indefinido',
                $row->estrutura,
                $row->data_programada_de,
                $row->data_realizacao_de,
                $row->data_entrega_copia_de,
                $row->data_entrega_de,
                '<a class="btn btn-success btn-sm" href="' . site_url('funcionario/editar/' . $row->id) . '" title="Prontuário de colaborador">
                      <i class="glyphicon glyphicon-plus"></i> Prontuário
                 </a>
                 <button class="btn btn-warning btn-sm" onclick="enviarEmail(\'' . $row->id . '\', \'' . $row->nome . '\')" title="Enviar e-mail de convocação">
                      <i class="glyphicon glyphicon-envelope"></i>
                 </button>
                 <button class="btn btn-danger btn-sm" onclick="deleteProntuario(\'' . $row->id . '\')" title="Excluir prontuário">
                      <i class="glyphicon glyphicon-trash"></i>
                 </button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_relatorio1()
    {
        $post = $this->input->post();

        if ($post['draw'] === '1') {
            $post['tipo_vinculo'] = '01';
            $post['status'] = 1;
            $post['ano'] = date('Y');
        }

        $sql = "SELECT b.nome,
                       b.cpf,
                       b.funcao,
                       a.local_exame,
                       b.municipio,
                       b.matricula,
                       IF(b.status > 0 AND b.status < 10, b.status, '-1') AS status,
                       CONCAT_WS('/', b.depto, b.area, b.setor) AS estrutura,
                       a.data_programada,
                       a.data_realizacao,
                       a.data_entrega_copia,
                       a.data_entrega,
                       b.id,
                       CASE b.status 
                            WHEN 1 THEN 'Ativo'
                            WHEN 2 THEN 'Inativo'
                            WHEN 3 THEN 'Em experiência'
                            WHEN 4 THEN 'Em desligamento'
                            WHEN 5 THEN 'Desligado'
                            WHEN 6 THEN 'Afastado (maternidade)'
                            WHEN 7 THEN 'Afastado (aposentadoria/invalidez)'
                            WHEN 8 THEN 'Afastado (doença)'
                            WHEN 9 THEN 'Afastado (acidente)'
                            ELSE 'Indefinido' END AS nome_status,
                       DATE_FORMAT(a.data_programada,'%d/%m/%Y') AS data_programada_de,
                       DATE_FORMAT(a.data_realizacao,'%d/%m/%Y') AS data_realizacao_de,
                       DATE_FORMAT(a.data_entrega_copia,'%d/%m/%Y') AS data_entrega_copia_de,
                       DATE_FORMAT(a.data_entrega,'%d/%m/%Y') AS data_entrega_de
                FROM usuarios_exames_periodicos a
                INNER JOIN usuarios b
                           ON b.id = a.id_usuario
                LEFT JOIN empresa_departamentos c ON c.id = b.id_depto OR c.nome = b.depto
                LEFT JOIN empresa_areas d ON d.id = b.id_area OR d.nome = b.area
                WHERE b.id_empresa = {$this->session->userdata('empresa')}";
        if (!empty($post['id_depto'])) {
            $sql .= " AND c.id = '{$post['id_depto']}'";
        }
        if (!empty($post['id_area'])) {
            $sql .= " AND d.id = '{$post['id_area']}'";
        }
        if ($post['realizados'] === '0') {
            $sql .= ' AND a.data_realizacao IS NULL';
        } elseif ($post['realizados'] === '1') {
            $sql .= ' AND a.data_realizacao IS NOT NULL';
        } elseif ($post['realizados'] === '2') {
            $sql .= ' AND a.data_programada IS NULL';
        }
        if (!empty($post['mes'])) {
            $sql .= " AND DATE_FORMAT(a.data_programada, '%m') = '{$post['mes']}'";
        }
        if (!empty($post['ano'])) {
            $sql .= " AND DATE_FORMAT(a.data_programada, '%Y') = '{$post['ano']}'";
        }
        if (!empty($post['tipo_vinculo'])) {
            $sql .= " AND b.tipo_vinculo = '{$post['tipo_vinculo']}'";
        }
        if (!empty($post['status'])) {
            if ($post['status'] < 0) {
                $sql .= ' AND (b.status < 1 OR b.status > 9)';
            } else {
                $sql .= " AND b.status = '{$post['status']}'";
            }
        }

        $this->load->library('dataTables', ['search' => ['codigo', 'nome']]);
        $output = $this->datatables->query($sql);

        if ($output->draw === 1) {
            $meses = [
                '' => 'Todos',
                '01' => 'Janeiro',
                '02' => 'Fevereiro',
                '03' => 'Março',
                '04' => 'Abril',
                '05' => 'Maio',
                '06' => 'Junho',
                '07' => 'Julho',
                '08' => 'Agosto',
                '09' => 'Setembro',
                '10' => 'Outubro',
                '11' => 'Novembro',
                '12' => 'Dezembro',
            ];
            $output->mes = form_dropdown('mes', $meses, '', 'class="form-control input-sm" onchange="buscar()"');

            $examePeriodico = $this->db
                ->select("DATE_FORMAT(data_programada, '%Y') AS ano", false)
                ->order_by('data_programada', 'asc')
                ->get('usuarios_exames_periodicos')
                ->result();

            $anos = ['' => 'Todos'];
            foreach ($examePeriodico as $dataProgramada) {
                $anos[$dataProgramada->ano] = $dataProgramada->ano;
            }
            $output->ano = form_dropdown('ano', $anos, $post['ano'], 'class="form-control input-sm" onchange="buscar()"');
            $tipoVinculo = [
                '' => 'Todos',
                '01' => 'CLT',
                '02' => 'MEI',
                '03' => 'PJ',
            ];
            $output->tipo_vinculo = form_dropdown('tipo_vinculo', $tipoVinculo, $post['tipo_vinculo'] ?? '', 'class="form-control input-sm" onchange="buscar()"');
            $arrStatus = [
                '' => 'Todos',
                '1' => 'Ativos',
                '2' => 'Inativos',
                '3' => 'Em experiência',
                '4' => 'Em desligamento',
                '5' => 'Desligados',
                '6' => 'Afastados (maternidade)',
                '7' => 'Afastados (aposentadoria)',
                '8' => 'Afastados (doença)',
                '9' => 'Afastados (acidente)',
                '-1' => 'Indefinidos',
            ];
            $status = array_intersect_key($arrStatus, ['' => 'Todos'] + array_column($output->data, 'nome_status', 'status'));

            $output->status = form_dropdown('status', $status, $post['status'] ?? '', 'class="form-control input-sm" onchange="buscar()"');
        }

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->cpf,
                $row->funcao,
                $row->local_exame,
                $row->municipio,
                $row->matricula,
                $row->nome_status,
                $row->estrutura,
                $row->data_programada_de,
                $row->data_realizacao_de,
                $row->data_entrega_copia_de,
                $row->data_entrega_de,
                '<a class="btn btn-success btn-sm"
                    href="' . site_url('funcionario/editar/' . $row->id) . '"
                    title="Prontuário de colaborador">
                    <i class="glyphicon glyphicon-plus"></i> Prontuário
                </a>
                <button class="btn btn-warning btn-sm" onclick="enviarEmail(\'' . $row->id . '\', \'' . $row->nome . '\')"
                    title="Enviar e-mail de convocação">
                    <i class="glyphicon glyphicon-envelope"></i>
                </button>
                <button class="btn btn-danger btn-sm" 
                    onclick="deleteProntuario(\'' . $row->id . '\')"
                    title="Excluir prontuário">
                        <i class="glyphicon glyphicon-trash"></i>
                </button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function pdf()
    {
        $this->load->library('m_pdf');

        $stylesheet = 'table.exame tr { border-width: 3px; border-color: #ddd; } ';

        $stylesheet .= 'table.funcionarios tr th, table.funcionarios tr td { font-size: 11px; padding: 5px; } ';
        $stylesheet .= 'table.funcionarios thead tr th { background-color: #f5f5f5; } ';
        $stylesheet .= 'table.funcionarios thead tr th.text-center { width: auto; } ';
        $stylesheet .= 'table.funcionarios tbody tr th { background-color: #dff0d8; } ';

        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->relatorio(true));


        $this->m_pdf->pdf->Output('Relatório de Exames Periódicos.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function enviar_email(?bool $retorno = true)
    {
        $id = $this->input->post('id');
        $idUsuario = $this->input->post('id_usuario');
        $realizados = $this->input->post('realizados');
        $mes = $this->input->post('mes');
        $ano = $this->input->post('ano');
        $tipoVinculo = $this->input->post('tipo_vinculo');
        $status = $this->input->post('status');
        $mensagem = $this->input->post('mensagem');

        $this->load->helper(['date']);

        $email['titulo'] = 'E-mail de convocação para Exame Periódico';
        $email['id_remetente'] = $this->session->userdata('id');
        $email['data_cadastro'] = mdate('%Y-%m-%d %H:%i:%s');

        $qb = $this->db
            ->select('a.id_usuario, b.nome, b.email, a.data_programada')
            ->select("DATE_FORMAT(a.data_programada, '%d/%m/%Y') AS data_programada", false)
            ->join('usuarios b', 'b.id = a.id_usuario');
        if ($id) {
            $qb->where('a.id', $id);
        }
        if ($idUsuario) {
            $qb->where('a.id_usuario', $idUsuario);
        }
        if ($realizados === '0') {
            $qb->where('a.data_realizacao', null);
        } elseif ($realizados === '1') {
            $qb->where('a.data_realizacao !=', null);
        }
        if ($mes) {
            $qb->where("DATE_FORMAT(a.data_programada, '%m') =", $mes);
        }
        if ($ano) {
            $qb->where("DATE_FORMAT(a.data_programada, '%Y') =", $ano);
        }
        if ($tipoVinculo) {
            $qb->where('b.tipo_vinculo', $tipoVinculo);
        }
        if (strlen($status) > 0) {
            if ($status < 0) {
                $qb->where('(b.status < 1 OR b.status > 9)', null, false);
            } else {
                $qb->where('b.status', $status);
            }
        }
        $destinatarios = $qb
            ->get('usuarios_exames_periodicos a')
            ->result();

        $remetente = $this->db
            ->select('a.nome, a.email, IFNULL(b.email, a.email) AS email_empresa', false)
            ->join('usuarios b', 'b.id = a.id_empresa', 'left')
            ->where('a.id', $this->session->userdata('id'))
            ->get('usuarios a')
            ->row();

        $this->load->library('email');

        foreach ($destinatarios as $destinatario) {
            if ($mensagem) {
                $email['mensagem'] = $mensagem;
            } else {
                $email['mensagem'] = "Caro colaborador, você está convocado para realizar exame médico periódico na data de: $destinatario->data_programada. Favor verificar com o Departamento de Gestão de Pessoas";
            }

            $this->email->from($remetente->email, $remetente->nome);
            $this->email->to($destinatario->email);

            $this->email->subject($email['titulo']);
            $this->email->message($email['mensagem']);

            if ($this->email->send()) {
                $email['id_destinatario'] = $destinatario->id_usuario;
                $this->db->query($this->db->insert_string('mensagens_recebidas', $email));
                $this->db->query($this->db->insert_string('mensagens_enviadas', $email));
            } else {
                $status = false;
            }

            $this->email->clear();
        }

        if ($retorno) {
            echo json_encode(['status' => $status]);
        }
    }
}
