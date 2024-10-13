<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Alunos extends MY_Controller
{
    public function index()
    {
        $this->gerenciar();
    }

    //--------------------------------------------------------------------

    public function gerenciar(string $idEscola = null)
    {
        $empresa = $this->session->userdata('empresa');
        $idUsuario = $this->session->userdata('id');

        $data = [];

        $qb = $this->db
            ->select('DISTINCT(a.depto) AS nome', false)
            ->join('cd_escolas b', 'b.id_diretoria = a.id', 'left')
            ->join('cd_supervisores c', 'c.id_escola = b.id', 'left')
            ->where('a.id_empresa', $empresa);
        $data['depto'] = [];
        if ($idEscola) {
            $qb->where('b.id', $idEscola);
        } elseif (in_array($this->session->userdata('nivel'), [4, 10, 11])) {
            $qb->where('c.id_supervisor', $idUsuario);
        } else {
            $data['depto'] = ['' => 'Todos'];
        }
        $deptos = $qb
            ->group_by('a.id')
            ->order_by('a.depto', 'asc')
            ->get('cd_diretorias a')
            ->result();
        foreach ($deptos as $depto) {
            $data['depto'][$depto->nome] = $depto->nome;
        }

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('cd_escolas b', 'b.id_diretoria = a.id', 'left')
            ->join('cd_supervisores c', 'c.id_escola = b.id', 'left')
            ->where('a.id_empresa', $empresa);
        $data['diretoria'] = [];
        $data['id_diretoria'] = [];
        if ($idEscola) {
            $qb->where('b.id', $idEscola);
        } elseif (in_array($this->session->userdata('nivel'), [4, 10, 11])) {
            $qb->where('c.id_supervisor', $idUsuario);
        } else {
            $data['diretoria'] = ['' => 'Todas'];
            $data['id_diretoria'] = ['' => 'selecione...'];
        }
        $diretoriasDisponiveis = $qb
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('cd_diretorias a')
            ->result();
        foreach ($diretoriasDisponiveis as $diretoriaDisponivel) {
            $data['diretoria'][$diretoriaDisponivel->id] = $diretoriaDisponivel->nome;
            $data['id_diretoria'][$diretoriaDisponivel->id] = $diretoriaDisponivel->nome;
        }

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('cd_diretorias b', 'b.id = a.id_diretoria')
            ->join('cd_supervisores c', 'c.id_escola = a.id', 'left')
            ->where('b.id_empresa', $empresa);
        $data['escola'] = [];
        $data['id_escola'] = [];
        if (in_array($this->session->userdata('nivel'), [4, 10, 11])) {
            $qb->where('c.id_supervisor', $idUsuario);
        }
        if ($idEscola) {
            $qb->where('a.id', $idEscola);
        } else {
            $data['escola'] = ['' => 'Todas'];
            $data['id_escola'] = ['' => 'selecione...'];
        }
        $escolasDisponiveis = $qb
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('cd_escolas a')
            ->result();
        foreach ($escolasDisponiveis as $escolaDisponivel) {
            $data['escola'][$escolaDisponivel->id] = $escolaDisponivel->nome;
            $data['id_escola'][$escolaDisponivel->id] = $escolaDisponivel->nome;
        }

        $qb = $this->db
            ->select('b.id, b.nome')
            ->join('usuarios b', 'b.id = a.id_supervisor')
            ->join('cd_escolas c', 'c.id = a.id_escola')
            ->join('cd_diretorias d', 'd.id = c.id_diretoria')
            ->where('b.id_empresa', $empresa);
        $data['supervisor'] = [];
        if (in_array($this->session->userdata('nivel'), [4, 10, 11])) {
            $qb->where('b.id', $idUsuario);
        }
        if ($idEscola) {
            $qb->where('c.id', $idEscola);
        } else {
            $data['supervisor'] = ['' => 'Todos'];
        }
        $supervisoresDisponiveis = $qb
            ->group_by('b.id')
            ->order_by('b.nome', 'asc')
            ->get('cd_supervisores a')
            ->result();
        foreach ($supervisoresDisponiveis as $supervisorDisponivel) {
            $data['supervisor'][$supervisorDisponivel->id] = $supervisorDisponivel->nome;
        }

        $this->load->view('cd/alunos', $data);
    }

    //--------------------------------------------------------------------

    public function atualizar_filtro()
    {
        $empresa = $this->session->userdata('empresa');
        $idUsuario = $this->session->userdata('id');
        $busca = $this->input->post('busca');
        $filtro = [];

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('cd_escolas b', 'b.id_diretoria = a.id', 'left')
            ->join('cd_supervisores c', 'c.id_escola = b.id', 'left')
            ->where('a.id_empresa', $empresa);
        if ($busca['depto']) {
            $qb->where('a.depto', $busca['depto']);
        }
        if (in_array($this->session->userdata('nivel'), [4, 10, 11])) {
            $qb->where('c.id_supervisor', $idUsuario);
        }
        $diretoriasDisponiveis = $qb
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('cd_diretorias a')
            ->result();
        $filtro['diretoria'] = ['' => 'Todas'];
        foreach ($diretoriasDisponiveis as $diretoriaDisponivel) {
            $filtro['diretoria'][$diretoriaDisponivel->id] = $diretoriaDisponivel->nome;
        }

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('cd_diretorias b', 'b.id = a.id_diretoria')
            ->join('cd_supervisores c', 'c.id_escola = a.id', 'left')
            ->where('b.id_empresa', $empresa);
        if ($busca['depto']) {
            $qb->where('b.depto', $busca['depto']);
        }
        if ($busca['diretoria']) {
            $qb->where('b.id', $busca['diretoria']);
        }
        if (in_array($this->session->userdata('nivel'), [4, 10, 11])) {
            $qb->where('c.id_supervisor', $idUsuario);
        }
        $escolasDisponiveis = $qb
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('cd_escolas a')
            ->result();
        $filtro['escola'] = ['' => 'Todas'];
        foreach ($escolasDisponiveis as $escolaDisponivel) {
            $filtro['escola'][$escolaDisponivel->id] = $escolaDisponivel->nome;
        }

        $qb = $this->db
            ->select('b.id, b.nome')
            ->join('usuarios b', 'b.id = a.id_supervisor')
            ->join('cd_escolas c', 'c.id = a.id_escola')
            ->join('cd_diretorias d', 'd.id = c.id_diretoria')
            ->where('b.id_empresa', $empresa);
        if ($busca['depto']) {
            $qb->where('d.depto', $busca['depto']);
        }
        if ($busca['diretoria']) {
            $qb->where('d.id', $busca['diretoria']);
        }
        if ($busca['escola']) {
            $qb->where('c.id', $busca['escola']);
        }
        if (in_array($this->session->userdata('nivel'), [4, 10, 11])) {
            $qb->where('b.id', $idUsuario);
        }
        $supervisoresDisponiveis = $qb
            ->group_by('b.id')
            ->order_by('b.nome', 'asc')
            ->get('cd_supervisores a')
            ->result();
        $filtro['supervisor'] = ['' => 'Todos'];
        foreach ($supervisoresDisponiveis as $supervisorDisponivel) {
            $filtro['supervisor'][$supervisorDisponivel->id] = $supervisorDisponivel->nome;
        }

        $data['diretoria'] = form_dropdown('diretoria', $filtro['diretoria'], $busca['diretoria'], 'onchange="atualizarFiltro()" class="form-control input-sm"');
        $data['escola'] = form_dropdown('escola', $filtro['escola'], $busca['escola'], 'onchange="atualizarFiltro()" class="form-control input-sm"');
        $data['supervisor'] = form_dropdown('supervisor', $filtro['supervisor'], $busca['supervisor'], 'onchange="atualizarFiltro()" class="form-control input-sm filtro"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        parse_str($this->input->post('busca'), $arrBusca);
        $busca = $arrBusca['busca'] ?? [];
        $idEscola = $this->input->post('id_escola');

        $periodoManha = $busca['periodo_manha'] ?? null;
        $periodoTarde = $busca['periodo_tarde'] ?? null;
        $periodoNoite = $busca['periodo_noite'] ?? null;

        $qb = $this->db
            ->select('c.nome AS diretoria, b.nome AS escola, a.nome AS aluno')
            ->select(["CONCAT(IF(a.periodo_manha, '1', '0'), IF(a.periodo_tarde, '2', '0'), IF(a.periodo_noite, '3', '0'))  AS periodos"], false)
            ->select('a.status, a.hipotese_diagnostica, a.id')
            ->select(["IF(a.periodo_manha, 'Manhã', NULL) AS manha"], false)
            ->select(["IF(a.periodo_tarde, 'Tarde', NULL) AS tarde"], false)
            ->select(["IF(a.periodo_noite, 'Noite', NULL) AS noite"], false)
            ->join('cd_escolas b', 'b.id = a.id_escola')
            ->join('cd_diretorias c', 'c.id = b.id_diretoria')
            ->join('cd_supervisores d', "d.id_escola = b.id AND 
                                (d.turno = IF(a.periodo_manha = 1, 'M', NULL) OR
                                 d.turno = IF(a.periodo_tarde = 1, 'T', NULL) OR
                                 d.turno = IF(a.periodo_noite = 1, 'N', NULL))", 'left', false)
            ->where('c.id_empresa', $this->session->userdata('empresa'));
        if ($idEscola) {
            $qb->where('b.id', $idEscola);
        }
        if (!empty($busca['depto'])) {
            $qb->where('c.depto', $busca['depto']);
        }
        if (!empty($busca['diretoria'])) {
            $qb->where('c.id', $busca['diretoria']);
        }
        if (!empty($busca['escola'])) {
            $qb->where('b.id', $busca['escola']);
        }
        if (!empty($busca['supervisor'])) {
            $qb->where('d.id_supervisor', $busca['supervisor']);
        }
        if ($periodoManha or $periodoTarde or $periodoNoite) {
            $qb->group_start();
            if ($periodoManha) {
                $qb->or_where('a.periodo_manha', $periodoManha);
            }
            if ($periodoTarde) {
                $qb->or_where('a.periodo_tarde', $periodoTarde);
            }
            if ($periodoNoite) {
                $qb->or_where('a.periodo_noite', $periodoNoite);
            }
            $qb->group_end();
        }
        $sql = $qb
            ->group_by('a.id')
            ->get_compiled_select('cd_alunos a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $this->load->model('cd_aluno_model', 'CdAlunoModel');
        $status = $this->CdAlunoModel::STATUS;

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->diretoria,
                $row->escola,
                $row->aluno,
                implode(' / ', array_filter([$row->manha, $row->tarde, $row->noite])),
                $status[$row->status] ?? null,
                $row->hipotese_diagnostica,
                '<button type="button" class="btn btn-sm btn-info" onclick="editAluno(\'' . $row->id . '\')" title="Editar"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button type="button" class="btn btn-sm btn-danger" onclick="deleteAluno(\'' . $row->id . '\')" title="Excluir"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $data = $this->db
            ->select('a.*, b.id_diretoria')
            ->select('b.periodo_manha AS escola_manha')
            ->select('b.periodo_tarde AS escola_tarde')
            ->select('b.periodo_noite AS escola_noite')
            ->join('cd_escolas b', 'b.id = a.id_escola')
            ->where('a.id', $this->input->post('id'))
            ->get('cd_alunos a')
            ->row();
        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function atualizar_escolas()
    {
        $idDiretoria = $this->input->post('id_diretoria');
        $idEscola = $this->input->post('id_escola');
        $rows = $this->db
            ->select('id, nome')
            ->get_where('cd_escolas', ['id_diretoria' => $idDiretoria])
            ->result();

        $escolas = ['' => 'selecione...'];
        foreach ($rows as $row) {
            $escolas[$row->id] = $row->nome;
        }

        $selected = array_key_exists($idEscola, $escolas) ? $idEscola : '';
        $data = form_dropdown('id_escola', $escolas, $selected, 'id="id_escola" class="form-control"');

        echo $data;
    }

    //--------------------------------------------------------------------

    public function atualizar_periodos()
    {
        $data = $this->db
            ->select('periodo_manha, periodo_tarde, periodo_noite')
            ->get_where('cd_escolas', ['id' => $this->input->post('id')])
            ->row();
        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();

        if (empty($data['nome'])) {
            exit('O nome do(a) aluno(a) é obrigatório');
        }
        if (empty($data['id_escola'])) {
            exit('O campo Unidade de Ensino é obrigatório');
        }
        if (empty($data['hipotese_diagnostica'])) {
            exit('O campo Hipótese Diagnóstica é obrigatório');
        }
        if (!isset($data['periodo_manha'])) {
            $data['periodo_manha'] = 0;
        }
        if (!isset($data['periodo_tarde'])) {
            $data['periodo_tarde'] = 0;
        }
        if (!isset($data['periodo_noite'])) {
            $data['periodo_noite'] = 0;
        }
        if (!($data['periodo_manha'] or $data['periodo_tarde'] or $data['periodo_noite'])) {
            exit('Nenhum período selecionado');
        }

        foreach ($data as $key => $value) {
            if ($value === '') {
                $data[$key] = null;
            }
        }
        if ($data['data_matricula']) {
            $data['data_matricula'] = date('d/m/Y', strtotime(str_replace('-', '/', $data['data_matricula'])));
        }
        if ($data['data_afastamento']) {
            $data['data_afastamento'] = date('d/m/Y', strtotime(str_replace('-', '/', $data['data_afastamento'])));
        }
        if ($data['data_desligamento']) {
            $data['data_desligamento'] = date('d/m/Y', strtotime(str_replace('-', '/', $data['data_desligamento'])));
        }

        $status = $this->db->insert('cd_alunos', $data);
        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->input->post();

        $erro = '';
        if (empty($data['nome'])) {
            $erro .= "O nome do(a) aluno(a) é obrigatório\n";
        }
        if (empty($data['hipotese_diagnostica'])) {
            $erro .= "O campo Hipótese Diagnóstica é obrigatório\n";
        }
        if (!(isset($data['periodo_manha']) or isset($data['periodo_tarde']) or isset($data['periodo_noite']))) {
            $erro .= "Nenhum período selecionado\n";
        }
        if ($erro) {
            exit($erro);
        }

        $periodos = [];
        if (!empty($data['periodo_manha'])) {
            $periodos[] = 'M';
        } else {
            $data['periodo_manha'] = null;
        }
        if (!empty($data['periodo_tarde'])) {
            $periodos[] = 'T';
        } else {
            $data['periodo_tarde'] = null;
        }
        if (!empty($data['periodo_noite'])) {
            $periodos[] = 'N';
        } else {
            $data['periodo_noite'] = null;
        }

        $id = $data['id'];
        unset($data['id']);
        foreach ($data as $key => $value) {
            if (empty($value)) {
                $data[$key] = null;
            }
        }
        $status = $this->db->update('cd_alunos', $data, ['id' => $id]);

        $matriculados = $this->db
            ->select('a.id, a.id_aluno, a.escola, a.id_alocacao, a.turno')
            ->join('cd_alocacoes b', "b.id = a.id_alocacao AND DATE_FORMAT(b.data, '%Y-%m') = '" . date('Y-m') . "'")
            ->where('a.id_aluno', $id)
            ->or_where('a.aluno', $data['nome'])
            ->limit(1)
            ->get('cd_matriculados a')
            ->result();

        foreach ($matriculados as $matriculado) {

            if (in_array($matriculado->turno, $periodos) and $status !== false) {
                $escola = $this->db
                    ->select('nome')
                    ->get_where('cd_escolas', ['id' => $data['id_escola']])
                    ->row();

                $data2 = [
                    'id_alocacao' => $matriculado->id_alocacao,
                    'id_aluno' => $id ?? $matriculado->id_aluno,
                    'aluno' => $data['nome'],
                    'escola' => $escola->nome ?? $matriculado->escola,
                    'status' => $data['status'],
                ];

                $status = $this->db->update('cd_matriculados a', $data2, ['a.id' => $matriculado->id]);
            }
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $status = $this->db->delete('cd_alunos', ['id' => $this->input->post('id')]);
        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function importar()
    {
        $this->load->view('cd/importar_alunos');
    }

    //--------------------------------------------------------------------

    public function importar_csv()
    {
        header('Content-type: text/json; charset=UTF-8');
        $this->load->helper(['date']);

        $empresa = $this->session->userdata('empresa');

        // Verifica se o arquivo foi enviado
        if (!(isset($_FILES) && !empty($_FILES)) or !empty($_FILES['arquivo']['error'])) {
            //Mensagem de erro
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro no envio do arquivo. Por favor, tente mais tarde', 'redireciona' => 0, 'pagina' => '']));
        }

        $config['upload_path'] = './arquivos/csv/';
        $config['file_name'] = utf8_decode($_FILES['arquivo']['name']);
        $config['allowed_types'] = '*';
        $config['overwrite'] = TRUE;

        //Upload do csv
        $this->load->library('upload', $config);
        if ($this->upload->do_upload('arquivo') == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
        }

        $html = '';
        $csv = $this->upload->data();

        //Importar o arquivo transferido para o banco de dados
        $handle = fopen($config['upload_path'] . $csv['file_name'], 'r');

        $x = 0;
        $validacao = true;
        $label = ['Aluno', 'Endereço', 'Número', 'Complemento', 'Município', 'Telefone',
            'Contato', 'E-mail', 'CEP', 'Nome responsável', 'Hipótese diagnóstica',
            'Observações', 'Escola', 'Data matrícula', 'Períodos'];
        $data = [];

        $this->db->trans_begin();

        while (($row = fgetcsv($handle, 1850, ';')) !== false) {
            $x++;

            if ($x == 1) {
                if (count(array_filter($row)) == 15) {
                    $label = $row;
                }
                continue;
            }

            $row = array_pad($row, 15, '');
            if (count(array_filter($row)) == 0) {
                $html .= "Linha $x: registro n&atilde;o encontrado.<br>";
                continue;
            }

            $data['nome'] = utf8_encode($row[0]);
            $data['endereco'] = utf8_encode($row[1]);
            $data['numero'] = utf8_encode($row[2]);
            $data['complemento'] = utf8_encode($row[3]);
            $data['municipio'] = utf8_encode($row[4]);

            $telefones = explode('/', $row[5]);
            foreach ($telefones as $k => $telefone) {
                $telefones[$k] = trim($telefone);
            }
            $data['telefone'] = utf8_encode(implode('/', $telefones));
            $data['contato'] = utf8_encode($row[6]);

            $data['email'] = utf8_encode($row[7]);
            $data['cep'] = utf8_encode($row[8]);
            $data['nome_responsavel'] = utf8_encode($row[9]);
            $data['hipotese_diagnostica'] = utf8_encode($row[10]);
            $data['observacoes'] = utf8_encode($row[11]);

            $escola = $this->db
                ->select('a.id')
                ->join('cd_diretorias b', 'b.id = a.id_diretoria')
                ->where('b.id_empresa', $empresa)
                ->where('a.nome', utf8_encode($row[12]))
                ->get('cd_escolas a')
                ->row();

            if (!isset($escola->id)) {
                $html .= "Linha $x: escola \"" . utf8_encode($row[12]) . "\" n&atilde;o encontrada.<br>";
                continue;
            }
            $data['id_escola'] = $escola->id;

            $data['data_matricula'] = utf8_encode($row[13]);
            $data['periodos'] = utf8_encode($row[14]);

            $_POST = $data;

            if ($this->validaCsv($label)) {
                $data['data_matricula'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_matricula'])));
                $data['periodo_manha'] = preg_match('/[MI]/i', $row[14]);
                $data['periodo_tarde'] = preg_match('/[TI]/i', $row[14]);
                $data['periodo_noite'] = preg_match('/[NI]/i', $row[14]);
                unset($data['periodos']);
                $data['status'] = 'A';

                //Inserir informação no banco
                if ($this->db->get_where('cd_alunos', ['nome' => $data['nome'], 'id_escola' => $data['id_escola']])->num_rows() == 0) {
                    $this->db->query($this->db->insert_string('cd_alunos', $data));
                }
            } else {
                $html .= $this->form_validation->error_string("Linha $x: ");
                $validacao = false;
            }
        }

        fclose($handle);

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        if (!($validacao and empty($html))) {
            //Mensagem de erro
            exit(json_encode(['retorno' => 0, 'aviso' => utf8_encode("Erro no registro de alguns arquivos: <br> $html"), 'redireciona' => 0, 'pagina' => '']));
        }

        //Mensagem de confirmação
        echo json_encode(['retorno' => 1, 'aviso' => 'Importação de alunos efetuada com sucesso', 'redireciona' => 1, 'pagina' => site_url('cd/alunos/importar')]);
    }

    //--------------------------------------------------------------------

    private function validaCsv(array $label): bool
    {
        $this->load->library('form_validation');
        $lang = [
            'required' => 'A coluna %s &eacute; obrigat&oacute;ria.',
            'integer' => 'A coluna %s deve conter um valor num&eacute;rico.',
            'max_length' => 'A coluna %s n&atilde;o deve conter mais de %s caracteres.',
            'valid_email' => 'A coluna %s deve conter um endereco de e-mail v&aacute;lido.',
            'is_unique' => 'A coluna %s contem dado j&aacute; cadastrado em outro aluno.',
            'is_date' => 'A coluna %s deve conter uma data v&aacue;lida.',
            'regex_match' => 'A coluna %s n&aacute;o est&aacute; no formato correto.',
        ];
        $this->form_validation->set_message($lang);

        $config = [
            [
                'field' => 'nome',
                'label' => $label[0],
                'rules' => 'required|max_length[255]',
            ],
            [
                'field' => 'endereco',
                'label' => $label[1],
                'rules' => 'max_length[255]',
            ],
            [
                'field' => 'numero',
                'label' => $label[2],
                'rules' => 'max_length[11]',
            ],
            [
                'field' => 'complemento',
                'label' => $label[3],
                'rules' => 'max_length[255]',
            ],
            [
                'field' => 'municipio',
                'label' => $label[4],
                'rules' => 'required|max_length[100]',
            ],
            [
                'field' => 'telefone',
                'label' => $label[5],
                'rules' => 'max_length[50]',
            ],
            [
                'field' => 'contato',
                'label' => $label[6],
                'rules' => 'max_length[255]',
            ],
            [
                'field' => 'email',
                'label' => $label[7],
                'rules' => 'valid_email|is_unique[cd_alunos.email]|max_length[255]',
            ],
            [
                'field' => 'cep',
                'label' => $label[8],
                'rules' => 'max_length[20]',
            ],
            [
                'field' => 'nome_responsavel',
                'label' => $label[9],
                'rules' => 'max_length[255]',
            ],
            [
                'field' => 'hipotese_diagnostica',
                'label' => $label[10],
                'rules' => 'required|max_length[255]',
            ],
            [
                'field' => 'id_escola',
                'label' => $label[12],
                'rules' => 'required|integer|max_length[11]',
            ],
            [
                'field' => 'data_matricula',
                'label' => $label[13],
                'rules' => 'is_date',
            ],
            [
                'field' => 'periodos',
                'label' => $label[14],
                'rules' => 'required',
            ]
        ];


        $this->form_validation->set_rules($config);

        return $this->form_validation->run();
    }
}
