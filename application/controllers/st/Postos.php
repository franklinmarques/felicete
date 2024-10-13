<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Postos extends MY_Controller
{
    public function index()
    {
        $empresa = $this->session->userdata('empresa');
        $arrSql = ['depto', 'area', 'setor', 'cargo', 'funcao', 'contrato'];

        $data = array_combine($arrSql, array_pad([], count($arrSql), []));

        foreach ($arrSql as $field) {
            $sql = "SELECT DISTINCT(TRIM($field)) AS $field 
                    FROM usuarios 
                    WHERE id_empresa = '$empresa' AND NOT
                          ($field IS NULL OR $field = '') 
                    ORDER BY $field ASC";
            $rows = $this->db->query($sql)->result_array();
            $data[$field] = ['' => 'Todos'];
            foreach ($rows as $row) {
                $data[$field][$row[$field]] = $row[$field];
            }
        }
        $data['cargo'][''] = 'selecione...';
        $data['funcao'][''] = 'selecione...';

        $usuarios = $this->db
            ->select('id, nome')
            ->where('id_empresa', $empresa)
            ->where('status', '1')
            ->order_by('nome', 'asc')
            ->get('usuarios')
            ->result();

        $data['usuarios'] = ['' => 'selecione...'];
        foreach ($usuarios as $usuario) {
            $data['usuarios'][$usuario->id] = $usuario->nome;
        }

        $this->load->view('st/postos', $data);
    }

    //--------------------------------------------------------------------

    public function atualizar_filtro()
    {
        $depto = $this->input->post('depto');
        $area = $this->input->post('area');
        $setor = $this->input->post('setor');
        $cargo = $this->input->post('cargo');
        $funcao = $this->input->post('funcao');

        $filtro = $this->get_filtros_usuarios($depto, $area, $setor, $cargo, $funcao);
        if ($this->session->userdata('tipo') == 'funcionario' and in_array($this->session->userdata('nivel'), [9, 10, 11])) {
            if (!in_array($this->session->userdata('nivel'), [9, 10])) {
                unset($filtro['area'][''], $filtro['setor']['']);
            }
            unset($filtro['depto']['']);
        }

        $data = [
            'area' => form_dropdown('area', $filtro['area'], $area, 'onchange="atualizarFiltro()" class="form-control input-sm"'),
            'setor' => form_dropdown('setor', $filtro['setor'], $setor, 'onchange="atualizarFiltro()" class="form-control input-sm"'),
            'cargo' => form_dropdown('cargo', $filtro['cargo'], $cargo, 'onchange="atualizarFiltro()" class="form-control input-sm"'),
            'funcao' => form_dropdown('funcao', $filtro['funcao'], $funcao, 'onchange="atualizarFiltro()" class="form-control input-sm"'),
        ];

        $qb = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'));
        if ($depto) {
            $qb->where('depto', $depto);
        }
        if ($area) {
            $qb->where('area', $area);
        }
        if ($setor) {
            $qb->where('setor', $setor);
        }
        if ($cargo) {
            $qb->where('cargo', $cargo);
        }
        if ($funcao) {
            $qb->where('funcao', $funcao);
        }
        $usuarios = $qb
            ->order_by('nome', 'asc')
            ->get('usuarios')
            ->result();

        $options = ['' => 'selecione...'];
        foreach ($usuarios as $usuario) {
            $options[$usuario->id] = $usuario->nome;
        }
        $data['id_usuario'] = form_dropdown('id_usuario', $options, '', 'class="form-control"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function novo()
    {
        $empresa = $this->session->userdata('empresa');
        $post = $this->input->post();
        $mes = empty($post['mes']) ? date('m') : $post['mes'];
        $ano = empty($post['ano']) ? date('Y') : $post['ano'];

        $numRows = $this->db
            ->where('id_empresa', $empresa)
            ->where('data', date('Y-m-t', mktime(0, 0, 0, $mes, 1, $ano)))
            ->where('depto', $post['depto'])
            ->where('area', $post['area'])
            ->where('setor', $post['setor'])
            ->get('st_alocacoes')
            ->num_rows();

        if ($numRows) {
            exit;
        }

        $data = [
            'id_empresa' => $empresa,
            'data' => date('Y-m-t', mktime(0, 0, 0, $mes, 1, $ano)),
            'depto' => $post['depto'],
            'area' => $post['area'],
            'setor' => $post['setor'],
        ];
        $this->db->trans_start();

        $this->db->insert('st_alocacoes', $data);
        $idAlocacao = $this->db->insert_id();

        $data2 = $this->db
            ->select("'$idAlocacao' AS id_alocacao, a.id AS id_usuario", false)
            ->select("'I' AS tipo_horario, 'P' AS nivel", false)
            ->where('a.depto', $post['depto'])
            ->where('a.area', $post['area'])
            ->where('a.setor', $post['setor'])
            ->get('usuarios a, (SELECT @rownum:=0) b')
            ->result_array();

        $this->db->insert_batch('st_alocados', $data2);

        $this->db->trans_complete();
        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_posto()
    {
        $idUsuario = $this->input->post('id_usuario');

        $row = $this->db
            ->select('matricula, login, horario_entrada, horario_saida')
            ->select('total_dias_mensais, total_horas_diarias, valor_posto, valor_dia, valor_hora')
            ->where('id_usuario', $idUsuario)
            ->order_by('data', 'desc')
            ->limit(1)
            ->get('st_postos')
            ->row();

        echo json_encode($row);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        parse_str($this->input->post('busca'), $busca);

        $sql = "SELECT c.nome,
                       a.data,
                       a.valor_posto,
                       a.total_dias_mensais,
                       a.total_horas_diarias,
                       a.valor_dia,
                       a.valor_hora,
                       a.id, 
                       DATE_FORMAT(a.data, '%m') AS mes,
                       DATE_FORMAT(a.data, '/%Y') AS ano
                FROM st_postos a
                INNER JOIN usuarios c ON 
                           c.id = a.id_usuario 
                WHERE c.id_empresa = {$this->session->userdata('empresa')}";
        if (!empty($busca['depto'])) {
            $sql .= " AND a.depto = '{$busca['depto']}'";
        }
        if (!empty($busca['area'])) {
            $sql .= " AND a.area = '{$busca['area']}'";
        }
        if (!empty($busca['setor'])) {
            $sql .= " AND c.setor = '{$busca['setor']}'";
        }
        if (!empty($busca['cargo'])) {
            $sql .= " AND c.cargo = '{$busca['cargo']}'";
        }
        if (!empty($busca['funcao'])) {
            $sql .= " AND c.funcao = '{$busca['funcao']}'";
        }
        if (!empty($busca['contrato'])) {
            $sql .= " AND a.contrato = '{$busca['contrato']}'";
        }
        if (!empty($busca['busca_mes'])) {
            $sql .= " AND DATE_FORMAT(a.data, '%m') = '{$busca['busca_mes']}'";
        }
        if (!empty($busca['busca_ano'])) {
            $sql .= " AND DATE_FORMAT(a.data, '%Y') = '{$busca['busca_ano']}'";
        }

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $this->load->library('Calendar');
        $this->calendar->month_type = 'short';

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $this->calendar->get_month_name($row->mes) . $row->ano,
                number_format($row->valor_posto, 2, ',', '.'),
                $row->total_dias_mensais,
                $row->total_horas_diarias,
                number_format($row->valor_dia, 2, ',', '.'),
                number_format($row->valor_hora, 2, ',', '.'),
                '<button type="button" class="btn btn-sm btn-info" onclick="editPosto(\'' . $row->id . '\')" title="Editar"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button type="button" class="btn btn-sm btn-danger" onclick="deletePosto(\'' . $row->id . '\')" title="Excluir"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_colaboradores()
    {
        parse_str($this->input->post('busca'), $busca);

        $qb = $this->db->select('a.id, b.nome')
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->join('st_alocacoes c', 'c.id = a.id_alocacao')
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->where("DATE_FORMAT(c.data, '%Y-%m') =", "{$busca['ano']}-{$busca['mes']}");
        if ($this->session->userdata('tipo') == 'funcionario' and in_array($this->session->userdata('nivel'), [9, 10, 11])) {
            $qb->where('c.depto', $busca['depto']);
        }
        $rows = $qb
            ->order_by('b.nome', 'asc')
            ->get('st_alocados a')
            ->result();

        $options = ['' => 'selecione...'];
        foreach ($rows as $row) {
            $options[$row->id] = $row->nome;
        }

        $data['id_bck'] = form_dropdown('id_bck', $options, '', 'class="form-control"');
        $data['id_usuario_sub1'] = form_dropdown('id_usuario_sub1', $options, '', 'class="form-control"');
        $data['id_usuario_sub2'] = form_dropdown('id_usuario_sub2', $options, '', 'class="form-control"');
        $data['id_usuario_alocado_bck'] = form_dropdown('id_usuario_alocado_bck', $options, '', 'class="form-control"');
        $data['id_usuario_alocado_bck2'] = form_dropdown('id_usuario_alocado_bck2', $options, '', 'class="form-control"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function editar_perfil()
    {
        $funcionario = $this->db
            ->where('id', $this->uri->rsegment(3, 0))
            ->where_in('tipo', ['funcionario', 'selecionador'])
            ->order_by('nome', 'asc')
            ->get('usuarios')
            ->row();

        if (empty($funcionario)) {
            redirect(site_url('home/funcinarios'));
        }

        if ($funcionario->id_empresa != $this->session->userdata('id')) {
            redirect(site_url('home/funcinarios'));
        }
        if (!$funcionario->hash_acesso) {
            $funcionario->hash_acesso = 'null';
        }

        $dataFormatada = date('d/m/Y', strtotime(str_replace('-', '/', $funcionario->data_admissao)));
        $funcionario->data_admissao = $dataFormatada;
        $data['row'] = $funcionario;
        $data['nivel_acesso'] = [
            '1' => 'Administrador',
            '7' => 'Presidente',
            '8' => 'Gerente',
            '9' => 'Coordenador',
            '10' => 'Supervisor',
            '11' => 'Encarregado',
            '12' => 'Líder',
            '4' => 'Colaborador',
            '13' => 'Cuidador Comunitário',
            '3' => 'Gestor',
            '2' => 'Multiplicador',
            '6' => 'Selecionador',
            '5' => 'Cliente',
        ];
        $data['status'] = [
            '1' => 'Ativo',
            '2' => 'Inativo',
            '3' => 'Em experiência',
            '4' => 'Em desligamento',
            '5' => 'Desligado',
            '6' => 'Afastado (maternidade)',
            '7' => 'Afastado (aposentadoria)',
            '8' => 'Afastado (doença)',
            '9' => 'Afastado (acidente)',
        ];

        $deptos = $this->db
            ->select('DISTINCT(depto) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('CHAR_LENGTH(depto) >', 0)
            ->order_by('depto', 'asc')
            ->get('usuarios')
            ->result();

        $data['depto'] = ['' => 'digite ou selecione...'];
        foreach ($deptos as $depto) {
            $data['depto'][$depto->nome] = $depto->nome;
        }

        $areas = $this->db
            ->select('DISTINCT(area) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('depto', $funcionario->depto)
            ->where('CHAR_LENGTH(area) >', 0)
            ->order_by('area', 'asc')
            ->get('usuarios')
            ->result();

        $data['area'] = ['' => 'digite ou selecione...'];
        foreach ($areas as $area) {
            $data['area'][$area->nome] = $area->nome;
        }

        $setores = $this->db
            ->select('DISTINCT(setor) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('depto', $funcionario->depto)
            ->where('area', $funcionario->area)
            ->where('CHAR_LENGTH(setor) >', 0)
            ->order_by('setor', 'asc')
            ->get('usuarios')
            ->result();

        $data['setor'] = ['' => 'digite ou selecione...'];
        foreach ($setores as $setor) {
            $data['setor'][$setor->nome] = $setor->nome;
        }

        $contratos = $this->db
            ->select('DISTINCT(contrato) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('CHAR_LENGTH(contrato) >', 0)
            ->order_by('contrato', 'asc')
            ->get('usuarios')
            ->result();

        $data['contrato'] = ['' => 'digite ou selecione...'];
        foreach ($contratos as $contrato) {
            $data['contrato'][$contrato->nome] = $contrato->nome;
        }

        $centroCustos = $this->db
            ->select('DISTINCT(centro_custo) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('CHAR_LENGTH(centro_custo) >', 0)
            ->order_by('centro_custo', 'asc')
            ->get('usuarios')
            ->result();

        $data['centro_custo'] = ['' => 'digite ou selecione...'];
        foreach ($centroCustos as $centroCusto) {
            $data['centro_custo'][$centroCusto->nome] = $centroCusto->nome;
        }

        $cargos = $this->db
            ->select('DISTINCT(cargo) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('CHAR_LENGTH(cargo) >', 0)
            ->order_by('cargo', 'asc')
            ->get('usuarios')
            ->result();

        $data['contrato'] = ['' => 'digite ou selecione...'];
        foreach ($cargos as $cargo) {
            $data['cargo'][$cargo->nome] = $cargo->nome;
        }

        $funcoes = $this->db
            ->select('DISTINCT(funcao) AS nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('cargo', $funcionario->cargo)
            ->where('CHAR_LENGTH(funcao) >', 0)
            ->order_by('funcao', 'asc')
            ->get('usuarios')
            ->result();

        $data['funcao'] = ['' => 'digite ou selecione...'];
        foreach ($funcoes as $funcao) {
            $data['funcao'][$funcao->nome] = $funcao->nome;
        }

        $this->load->view('st/coladorador', $data);
    }

    //--------------------------------------------------------------------

    public function save_perfil()
    {
        header('Content-type: text/json');
        $this->load->helper(['date']);

        $funcionario = $this->db
            ->where('id', $this->uri->rsegment(3, 0))
            ->where_in('tipo', ['funcionario', 'selecionador'])
            ->order_by('nome', 'asc')
            ->get('usuarios')
            ->row();

        if ($funcionario->id_empresa != $this->session->userdata('id')) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Você não tem acesso a essa página!']));
        }
        if (isset($funcionario->foto)) {
            $funcionario->foto = utf8_decode($funcionario->foto);
        }

        $data = [
            'area' => $this->input->post('area'),
            'setor' => $this->input->post('setor'),
            'contrato' => $this->input->post('contrato'),
            'telefone' => $this->input->post('telefone'),
            'email' => $this->input->post('email'),
            'dataeditado' => mdate('%Y-%m-%d %H:%i:%s'),
            'status' => $this->input->post('status'),
        ];

        $senha = $this->input->post('senha');
        $confirmarSenha = $this->input->post('confirmar_senha');
        if ($senha != '') {
            if (empty($senha)) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Senha" não pode ficar em branco']));
            }

            if ($senha != $confirmarSenha) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'O campo "Senha" não confere com o "Confirmar Senha"']));
            }

            $data['senha'] = $this->usuarios->setPassword($senha);
        }

        if (!empty($_FILES['logo'])) {
            $config['upload_path'] = './imagens/usuarios/';
            $config['allowed_types'] = 'gif|jpg|png';
            $config['file_name'] = utf8_decode($_FILES['logo']['name']);

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('logo')) {
                $foto = $this->upload->data();
                $data['foto'] = utf8_encode($foto['file_name']);
                if ($funcionario->foto != 'avatar.jpg' && file_exists('./imagens/usuarios/' . $funcionario->foto) && $funcionario->foto != $foto['file_name']) {
                    @unlink('./imagens/usuarios/' . $funcionario->foto);
                }
            } else {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
            }
        }

        if (!$this->db->where('id', $funcionario->id)->update('usuarios', $data)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao editar funcionário, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Funcionário editado com sucesso', 'redireciona' => 1, 'pagina' => site_url('apontamento')]);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $data = $this->db
            ->select('a.id, a.id_usuario, a.matricula, a.login')
            ->select('a.total_dias_mensais, a.total_horas_diarias')
            ->select('a.valor_posto, a.valor_dia, a.valor_hora')
            ->select("IFNULL(DATE_FORMAT(a.horario_entrada, '%H:%i'), '') AS horario_entrada", false)
            ->select("IFNULL(DATE_FORMAT(a.horario_saida, '%H:%i'), '') AS horario_saida", false)
            ->select("DATE_FORMAT(a.data, '%m') AS mes", false)
            ->select("DATE_FORMAT(a.data, '%Y') AS ano", false)
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('a.id', $this->input->post('id'))
            ->get('st_postos a')
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $post = $this->input->post();
        $post['data'] = date('Y-m-d', strtotime($post['ano'] . '-' . $post['mes']));
        if (!empty($post['horario_entrada'])) {
            $post['horario_entrada'] = date('H:i', strtotime($post['horario_entrada']));
        } else {
            $post['horario_entrada'] = null;
        }
        if (!empty($post['horario_saida'])) {
            $post['horario_saida'] = date('H:i', strtotime($post['horario_saida']));
        } else {
            $post['horario_saida'] = null;
        }
        if (strlen($post['matricula']) == 0) {
            $post['matricula'] = null;
        }
        if (strlen($post['login']) == 0) {
            $post['login'] = null;
        }
        unset($post['id'], $post['mes'], $post['ano']);

        $row = $this->db
            ->select('depto, area, setor, cargo, funcao, contrato')
            ->where('id', $post['id_usuario'])
            ->get('usuarios')
            ->row_array();

        $data = array_merge($post, $row);
        $sql = "SELECT s.* 
                FROM (SELECT a.* 
                      FROM st_postos a 
                      WHERE a.id_usuario = '{$data['id_usuario']}' 
                      ORDER BY a.data DESC 
                      LIMIT 1) s 
                WHERE s.data = '{$data['data']}' OR 
                      (s.depto = '{$data['depto']}' AND 
                       s.area = '{$data['area']}' AND 
                       s.setor = '{$data['setor']}' AND 
                       s.cargo = '{$data['cargo']}' AND 
                       s.funcao = '{$data['funcao']}' AND 
                       s.contrato = '{$data['contrato']}' AND 
                       s.matricula = '{$data['matricula']}' AND 
                       s.login = '{$data['login']}' AND 
                       s.horario_entrada = '{$data['horario_entrada']}' AND 
                       s.horario_saida = '{$data['horario_saida']}' AND 
                       s.total_dias_mensais = '{$data['total_dias_mensais']}' AND 
                       s.total_horas_diarias = '{$data['total_horas_diarias']}' AND 
                       s.valor_posto = '{$data['valor_posto']}' AND 
                       s.valor_dia = '{$data['valor_dia']}' AND 
                       s.valor_hora = '{$data['valor_hora']}')";
        $count = $this->db->query($sql)->num_rows();

        if ($count == 0) {
            $status = $this->db->insert('st_postos', $data);
        } else {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Os dados salvos são idênticos aos do posto anterior.']));
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $post = $this->input->post();
        if (strlen($post['matricula']) == 0) {
            $post['matricula'] = null;
        }
        if (strlen($post['login']) == 0) {
            $post['login'] = null;
        }
        if (!empty($post['horario_entrada'])) {
            $post['horario_entrada'] = date('H:i', strtotime($post['horario_entrada']));
        } else {
            $post['horario_entrada'] = null;
        }
        if (!empty($post['horario_saida'])) {
            $post['horario_saida'] = date('H:i', strtotime($post['horario_saida']));
        } else {
            $post['horario_saida'] = null;
        }
        $id = $post['id'];
        $post['data'] = date('Y-m-d', strtotime($post['ano'] . '-' . $post['mes']));
        unset($post['id'], $post['mes'], $post['ano']);

        $row = $this->db
            ->select('depto, area, setor, cargo, funcao, contrato')
            ->where('id', $post['id_usuario'])
            ->get('usuarios')
            ->row_array();

        $data = array_merge($post, $row);

        $status = $this->db->update('st_postos', $data, ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $status = $this->db->delete('st_postos', ['id' => $this->input->post('id')]);

        echo json_encode(['status' => $status !== false]);
    }
}
