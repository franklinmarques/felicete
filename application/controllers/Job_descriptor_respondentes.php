<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Job_descriptor_respondentes extends MY_Controller
{
    public function index()
    {
        $data['id_empresa'] = $this->session->userdata('empresa');

        $usuarios = $this->db
            ->select('id, nome')
            ->where('id_empresa', $data['id_empresa'])
            ->where('tipo', 'funcionario')
            ->order_by('nome', 'asc')
            ->get('usuarios')
            ->result();

        $data['respondentes'] = [];
        foreach ($usuarios as $usuario) {
            $data['respondentes'][$usuario->id] = $usuario->nome;
        }

        $this->load->view('job_descriptor_respondentes', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $sql = "SELECT a.nome AS cargo,
                       b.nome AS funcao,
                       c.versao,
                       c.id,
                       c.versao_homologada,
                       c.data,
                       a.id AS id_cargo,
                       b.id AS id_funcao
                FROM empresa_cargos a
                INNER JOIN empresa_funcoes b
                            ON b.id_cargo = a.id
                LEFT JOIN job_descriptor c
                        ON c.id_cargo = a.id
                        AND c.id_funcao = b.id
                LEFT JOIN job_descriptor_respondentes d 
                        ON d.id_descritor = c.id
                WHERE a.id_empresa = {$this->session->userdata('empresa')}
                    AND d.id_usuario = {$this->session->userdata('id')}
                ORDER BY a.nome ASC, b.nome ASC";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            if ($row->versao_homologada) {
                $acoes = '<button class="btn btn-sm btn-info" disabled title="Preencher descritivos"><i class="glyphicon glyphicon-pencil"></i> Preencher descritivos</button>
                          <a class="btn btn-sm btn-primary" href="' . site_url('job_descriptor_respondentes/relatorio/' . $row->id) . '" title="Visualizar"><i class="glyphicon glyphicon-list-alt"></i> Visualizar</a>';
            } else {
                $acoes = '<button class="btn btn-sm btn-info" onclick="editDescritivo(\'' . $row->id . '\')" title="Preencher descritivos"><i class="glyphicon glyphicon-pencil"></i> Preencher descritivos</button>
                          <a class="btn btn-sm btn-primary" href="' . site_url('job_descriptor_respondentes/relatorio/' . $row->id) . '" title="Visualizar"><i class="glyphicon glyphicon-list-alt"></i> Visualizar</a>';
            }
            $data[] = [
                $row->cargo,
                $row->funcao,
                $row->versao,
                $acoes,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $idDescritor = $this->input->post('id_descritor');
        $idRespondente = $this->session->userdata('id');

        $data = $this->db
            ->select('c.nome AS nome_cargo, d.nome AS funcao, b.versao')
            ->select("IFNULL(b.campo_livre1, 'Campo livre n&ordm; 1') AS id_campo_livre1", false)
            ->select("IFNULL(b.campo_livre2, 'Campo livre n&ordm; 2') AS id_campo_livre2", false)
            ->select("IFNULL(b.campo_livre3, 'Campo livre n&ordm; 3') AS id_campo_livre3", false)
            ->select("IFNULL(b.campo_livre4, 'Campo livre n&ordm; 4') AS id_campo_livre4", false)
            ->select("IFNULL(b.campo_livre5, 'Campo livre n&ordm; 5') AS id_campo_livre5", false)
            ->select('NULL AS estruturas, NULL AS descritivos', false)
            ->join('job_descriptor b', 'b.id = a.id_descritor')
            ->join('empresa_cargos c', 'c.id = b.id_cargo')
            ->join('empresa_funcoes d', 'd.id = b.id_funcao')
            ->where('a.id_descritor', $idDescritor)
            ->where('a.id_usuario', $idRespondente)
            ->get('job_descriptor_respondentes a')
            ->row_array();

        $descritivos = $this->db
            ->where('id_descritor', $idDescritor)
            ->where('id_usuario', $idRespondente)
            ->get('job_descriptor_respondentes')
            ->row_array();

        $estruturas = $this->db
            ->get_where('job_descriptor', ['id' => $idDescritor])
            ->row_array();

        unset($descritivos['id_descritor'], $descritivos['id_usuario']);
        $data['descritivos'] = $descritivos;
        $data['estruturas'] = array_intersect_key($estruturas, $descritivos);

        foreach ($data['estruturas'] as $estrutura => $valor) {
            if (preg_match('/campo_livre/', $estrutura)) {
                $data['estruturas'][$estrutura] = strlen($valor) > 0 ? '1' : '0';
            }
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $data = $this->input->post();
        $id = $data['id'];
        unset($data['id']);

        foreach ($data as $field => $value) {
            if (strlen($value) == 0) {
                $data[$field] = null;
            }
        }

        $data['id_usuario'] = $this->session->userdata('id');
        $status = $this->db->update('job_descriptor_respondentes', $data, ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function relatorio()
    {
        $this->ajax_relatorio();
    }

    //--------------------------------------------------------------------

    public function ajax_relatorio(?bool $pdf = false)
    {
        $id = $this->uri->rsegment(3, 0);
        if ($pdf !== true) {
            $pdf = false;
        }

        $data = ['is_pdf' => $pdf];

        $data['empresa'] = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $data['jobDescriptor'] = $this->db
            ->select('a.*, c.nome AS cargo, d.nome AS funcao', false)
            ->select(["IFNULL(CONCAT(c.familia_cbo, '-', d.ocupacao_cbo), '--') AS cbo"], false)
            ->join('empresa_cargos c', 'c.id = a.id_cargo')
            ->join('empresa_funcoes d', 'd.id = a.id_funcao')
            ->where('a.id', $id)
            ->get('job_descriptor a')
            ->row();

        $respondente = $this->db
            ->select('a.*, b.nome')
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->where('a.id_descritor', $id)
            ->where('a.id_usuario', $this->session->userdata('id'))
            ->order_by('b.nome', 'asc')
            ->get('job_descriptor_respondentes a')
            ->row();

        $data['usuarios'] = $respondente->nome;

        $data['estruturas'] = [
            'sumario' => 'Descrição sumária',
            'formacao_experiencia' => 'Formação e experiência',
            'condicoes_gerais_exercicio' => 'Condições gerais de exercício',
            'codigo_internacional_ciuo88' => 'Código Internacional CIUO88',
            'notas' => 'Notas',
            'recursos_trabalho' => 'Recursos de trabalho',
            'atividades' => 'Atribuições e atividades',
            'responsabilidades' => 'Responsabilidades',
            'conhecimentos_habilidades' => 'Conhecimentos e habilidades',
            'habilidades_basicas' => 'Conhecimentos e habilidades - Básicas',
            'habilidades_intermediarias' => 'Conhecimentos e habilidades - Intermediárias',
            'habilidades_avancadas' => 'Conhecimentos e habilidades - Avançadas',
            'ambiente_trabalho' => 'Especificações gerais - Ambiente de trabalho',
            'condicoes_trabalho' => 'Especificações gerais - Condições de trabalho',
            'esforcos_fisicos' => 'Especificações gerais - Esforços físicos',
            'grau_autonomia' => 'Especificações gerais - Grau de autonomia',
            'grau_complexidade' => 'Especificações gerais - Grau de complexidade',
            'grau_iniciativa' => 'Especificações gerais - Grau de iniciativa',
            'competencias_tecnicas' => 'Competências Técnicas',
            'competencias_comportamentais' => 'Competências Comportamentais',
            'tempo_experiencia' => 'Tempo de experiência no cargo/função',
            'formacao_minima' => 'Formação/escolaridade mínima',
            'formacao_plena' => 'Formação/escolaridade para exercício pleno',
            'esforcos_mentais' => 'Esforços mentais',
            'grau_pressao' => 'Grau de pressão/estresse',
            'campo_livre1' => $data['jobDescriptor']->campo_livre1,
            'campo_livre2' => $data['jobDescriptor']->campo_livre2,
            'campo_livre3' => $data['jobDescriptor']->campo_livre3,
            'campo_livre4' => $data['jobDescriptor']->campo_livre4,
            'campo_livre5' => $data['jobDescriptor']->campo_livre5,
        ];

        $estruturas = array_intersect_key(array_filter((array)$data['jobDescriptor'], function ($v, $k) {
            $matches = preg_match('/campo_livre/', $k);
            return ($matches and strlen($v) > 0 or !$matches and $v === '1');
        }, ARRAY_FILTER_USE_BOTH), $data['estruturas']);

        $data['estruturas'] = array_intersect_key($data['estruturas'], $estruturas);
        $data['consolidado'] = [];

        $consolidados = $this->db
            ->get_where('job_descriptor_consolidados', ['id_descritor' => $id])
            ->row_array();

        $data['id_consolidado'] = $consolidados['id_descritor'] ?? null;

        foreach (array_keys($estruturas) as $estrutura) {
            $data['consolidado'][$estrutura] = $consolidados[$estrutura] ?? null;
            $data['respondentes'][$estrutura][$respondente->id] = $respondente->$estrutura;
        }
        if ($pdf) {
            return $this->load->view('job_descriptor_relatorio', $data, true);
        }

        $this->load->view('job_descriptor_relatorio', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_add_consolidado()
    {
        $campos = array_diff($this->db->list_fields('job_descriptor_respondentes'), ['id', 'id_descritor', 'id_usuario']);

        $data = ['id_descritor' => $this->input->post('id_descritor')];

        $qb = $this->db;
        foreach ($campos as $campo) {
            $qb->select('b.' . $campo);
        }
        $rows = $qb
            ->join('job_descriptor_respondentes b', 'b.id_descritor = a.id', 'left')
            ->where('a.id', $data['id_descritor'])
            ->group_by(['a.id', 'b.id'])
            ->get('job_descriptor a')
            ->result_array();

        if (empty($rows)) {
            exit(json_encode(['erro' => 'Não foi possível criar consolidado']));
        }

        foreach ($campos as $campo) {
            foreach ($rows as $k => $row) {
                $data[$campo][$k] = $row[$campo];
            }

            $strCampo = implode(chr(10), array_filter($data[$campo]));
            $data[$campo] = strlen($strCampo) > 0 ? $strCampo : null;
        }

        $status = $this->db->insert('job_descriptor_consolidados', $data);

        $retorno = $this->db
            ->select(implode(', ', $campos))
            ->where('id_descritor', $data['id_descritor'])
            ->get('job_descriptor_consolidados')
            ->row_array();

        foreach ($retorno as $k => $valor) {
            $retorno[$k] = nl2br($valor);
        }

        echo json_encode(['status' => $status !== false, 'retorno' => $retorno]);
    }

    //--------------------------------------------------------------------

    public function ajax_restaurar_consolidado()
    {
        $campos = array_diff($this->db->list_fields('job_descriptor_respondentes'), ['id', 'id_descritor', 'id_usuario']);

        $idDescritor = $this->input->post('id_descritor');

        $data = [];

        $rows = $this->db
            ->select(implode(', ', $campos))
            ->where('id_descritor', $idDescritor)
            ->group_by('id')
            ->get('job_descriptor_respondentes')
            ->result_array();

        if (empty($rows)) {
            exit(json_encode(['erro' => 'Não foi possível criar consolidado']));
        }

        foreach ($campos as $campo) {
            foreach ($rows as $k => $row) {
                $data[$campo][$k] = $row[$campo];
            }

            $data[$campo] = implode(chr(10), $data[$campo]);
        }

        $status = $this->db->update('job_descriptor_consolidados', $data, ['id_descritor' => $idDescritor]);

        $retorno = $this->db
            ->select(implode(', ', $campos))
            ->where('id_descritor', $idDescritor)
            ->get('job_descriptor_consolidados')
            ->row_array();

        foreach ($retorno as $k => $valor) {
            $retorno[$k] = nl2br($valor);
        }

        echo json_encode(['status' => $status !== false, 'retorno' => $retorno]);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_consolidado()
    {
        $data = $this->db
            ->where('id_descritor', $this->input->post('id_descritor'))
            ->get('job_descriptor_consolidados')
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_update_consolidado()
    {
        $data = $this->input->post();
        $idDescritor = $this->input->post('id_descritor');

        $status = $this->db->update('job_descriptor_consolidados', $data, ['id_descritor' => $idDescritor]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_consolidado()
    {
        $idDescritor = $this->input->post('id_descritor');

        $status = $this->db->delete('job_descriptor_consolidados', ['id_descritor' => $idDescritor]);

        echo json_encode(['status' => $status !== false]);
    }
}
