<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Usuario_afastamentos extends MY_Controller
{
    public function index()
    {
        $this->relatorio();
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $idUsuario = null)
    {
        $post = $this->input->post();

        $sql = "SELECT s.matricula,
                       s.data_afastamento,
                       s.motivo_afastamento,
                       s.data_pericia_medica,
                       s.data_limite_beneficio,
                       s.data_retorno,
                       s.historico_afastamento,
                       s.id,
                       s.data_afastamento_de,
                       s.data_pericia_medica_de,
                       s.data_limite_beneficio_de,
                       s.data_retorno_de
                FROM (SELECT a.id, 
                             a.data_afastamento,
                             CASE a.motivo_afastamento
                                  WHEN 1 THEN 'Afastado (auxilio doença - INSS)'
                                  WHEN 2 THEN 'Afastado (maternidade)'
                                  WHEN 3 THEN 'Afastado (acidente)'
                                  WHEN 4 THEN 'Afastado (aposentadoria/invalidez)'
                                  WHEN 5 THEN 'Afastado (auxílio doença - atestado)'
                                  END AS motivo_afastamento,
                             a.data_pericia_medica,
                             a.data_limite_beneficio,
                             a.data_retorno,
                             a.historico_afastamento,
                             DATE_FORMAT(a.data_afastamento,'%d/%m/%Y') AS data_afastamento_de,
                             DATE_FORMAT(a.data_pericia_medica,'%d/%m/%Y') AS data_pericia_medica_de,
                             DATE_FORMAT(a.data_limite_beneficio,'%d/%m/%Y') AS data_limite_beneficio_de,
                             DATE_FORMAT(a.data_retorno,'%d/%m/%Y') AS data_retorno_de,
                             b.matricula
                      FROM usuarios_afastamentos a
                      INNER JOIN usuarios b
                                 ON b.id = a.id_usuario
                                 AND b.id_empresa = a.id_empresa
                      WHERE b.id = '$idUsuario'";
        if (!empty($post['status'])) {
            $sql .= ' AND b.status IN (6, 7, 8, 9, 11)
                      AND (a.data_retorno > NOW() OR a.data_retorno IS NULL)';
        }
        if (!empty($post['status2'])) {
            $sql .= ' AND CHAR_LENGTH(a.data_retorno) = 0';
        }
        $sql .= ') s';

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->matricula,
                $row->data_afastamento_de,
                $row->motivo_afastamento,
                $row->data_pericia_medica_de,
                $row->data_limite_beneficio_de,
                $row->data_retorno_de,
                $row->historico_afastamento,
                '<button type="button" class="btn btn-sm btn-primary" onclick="editAfastamento(\'' . $row->id . '\')" title="Editar"><i class="glyphicon glyphicon-pencil"></i> </button>
                 <button type="button" class="btn btn-sm btn-danger" onclick="deleteAfastamento(\'' . $row->id . '\')" title="Excluir"><i class="glyphicon glyphicon-trash"></i> </button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(string $id = null)
    {
        $this->load->model('usuario_afastamento_model', 'UsuarioAfastamentoModel');

        $data = $this->UsuarioAfastamentoModel->findOne($id);

        if (!empty($data->data_afastamento)) {
            $data->data_afastamento = date('d/m/Y', strtotime($data->data_afastamento));
        }
        if (!empty($data->data_pericia_medica)) {
            $data->data_pericia_medica = date('d/m/Y', strtotime($data->data_pericia_medica));
        }
        if (!empty($data->data_limite_beneficio)) {
            $data->data_limite_beneficio = date('d/m/Y', strtotime($data->data_limite_beneficio));
        }
        if (!empty($data->data_retorno)) {
            $data->data_retorno = date('d/m/Y', strtotime($data->data_retorno));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $this->load->library('entities');

        $data = $this->entities->create('UsuarioAfastamento', $this->input->post());

        $this->load->model('usuario_afastamento_model', 'UsuarioAfastamentoModel');

        $this->UsuarioAfastamentoModel->insert($data) or exit(json_encode(['retorno' => 0, 'aviso' => $this->UsuarioAfastamentoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $this->load->library('entities');

        $data = $this->entities->create('UsuarioAfastamento', $this->input->post());

        $this->load->model('usuario_afastamento_model', 'UsuarioAfastamentoModel');

        $this->UsuarioAfastamentoModel->update($data->id, $data) or exit(json_encode(['retorno' => 0, 'aviso' => $this->UsuarioAfastamentoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('usuario_afastamento_model', 'UsuarioAfastamentoModel');

        $this->UsuarioAfastamentoModel->delete($this->input->post('id')) or exit(json_encode(['retorno' => 0, 'aviso' => $this->UsuarioAfastamentoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function relatorio($pdf = false)
    {
        $empresa = $this->session->userdata('empresa');

        $data['foto'] = 'imagens/usuarios/' . $this->session->userdata('foto');
        $data['foto_descricao'] = 'imagens/usuarios/' . $this->session->userdata('foto_descricao');
        $data['is_pdf'] = $pdf;

        if ($pdf) {
            $motivoAfastamento = $this->input->get('motivo_afastamento');
            $dataInicio = strToDate($this->input->get('data_inicio'));
            $dataTermino = strToDate($this->input->get('data_termino'));
            $depto = $this->input->get('depto');
            $area = $this->input->get('area');
            $setor = $this->input->get('setor');
            $status = $this->input->get('status');
            $status2 = $this->input->get('status2');

            $qb = $this->db
                ->select('b.id, b.nome, b.matricula', false)
                ->select("CASE a.motivo_afastamento
                                WHEN 1 THEN 'Afastado (auxilio doença - INSS)'
                                WHEN 2 THEN 'Afastado (maternidade)'
                                WHEN 3 THEN 'Afastado (acidente)'
                                WHEN 4 THEN 'Afastado (aposentadoria/invalidez)'
                                WHEN 5 THEN 'Afastado (auxílio doença - atestado)'
                                END AS motivo_afastamento", false)
                ->select("DATE_FORMAT(a.data_afastamento, '%d/%m/%Y') AS data_afastamento", false)
                ->select("IF(a.data_pericia_medica, DATE_FORMAT(a.data_pericia_medica, '%d/%m/%Y'), NULL) AS data_pericia_medica", false)
                ->select("IF(a.data_limite_beneficio, DATE_FORMAT(a.data_limite_beneficio, '%d/%m/%Y'), NULL) AS data_limite_beneficio", false)
                ->select("IF(a.data_retorno, DATE_FORMAT(a.data_retorno, '%d/%m/%Y'), NULL) AS data_retorno", false)
                ->join('usuarios b', 'b.id = a.id_usuario')
                ->join('empresa_departamentos c', 'c.id = b.id_depto OR c.nome = b.depto', 'left')
                ->join('empresa_areas d', 'd.id = b.id_area OR d.nome = b.area', 'left')
                ->join('empresa_setores e', 'e.id = b.id_setor OR e.nome = b.setor', 'left')
                ->where('b.id_empresa', $empresa);
            if ($motivoAfastamento) {
                $qb->where('a.motivo_afastamento', $motivoAfastamento);
            }
            if ($dataInicio) {
                $qb->where('a.data_afastamento >=', $dataInicio);
            }
            if ($dataTermino) {
                $qb->where('a.data_afastamento <=', $dataTermino);
            }
            if ($depto) {
                $qb->where('c.id', $depto);
            }
            if ($area) {
                $qb->where('d.id', $area);
            }
            if ($setor) {
                $qb->where('e.id', $setor);
            }
            if ($status) {
                $qb->where_in('b.status', [6, 7, 8, 9, 11])
                    ->group_start()
                    ->where('a.data_retorno', date('Y-m-d'))
                    ->or_where('a.data_retorno', null)
                    ->group_end();
            }
            if ($status2) {
                $qb->where('a.data_retorno', null);
            }
            $data['funcionarios'] = $qb
                ->group_by(['a.id', 'b.id'])
                ->order_by('b.nome', 'asc')
                ->get('usuarios_afastamentos a')
                ->result();

            return $this->load->view('funcionarios_afastamento_pdf', $data, true);
        }

        $deptos = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result();

        $data['depto'] = ['' => 'Todos'] + array_column($deptos, 'nome', 'id');
        $data['area'] = ['' => 'Todas'];
        $data['setor'] = ['' => 'Todos'];

        $this->load->view('funcionarios_afastamento_relatorio', $data);
    }

    //--------------------------------------------------------------------

    public function filtrar_estrutura()
    {
        $depto = $this->input->post('depto');
        $area = $this->input->post('area');
        $setor = $this->input->post('setor');

        $rowAreas = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_departamentos b', 'b.id = a.id_departamento')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('b.id', $depto)
            ->order_by('a.nome', 'asc')
            ->get('empresa_areas a')
            ->result();

        $areas = array_column($rowAreas, 'nome', 'id');

        $rowSetores = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->join('empresa_departamentos c', 'c.id = b.id_departamento')
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->where('c.id', $depto)
            ->where('b.id', $area)
            ->order_by('a.nome', 'asc')
            ->get('empresa_setores a')
            ->result();

        $setores = array_column($rowSetores, 'nome', 'id');

        $data['area'] = form_dropdown('', ['' => 'Todas'] + $areas, $area);
        $data['setor'] = form_dropdown('', ['' => 'Todos'] + $setores, $setor);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_relatorio()
    {
        $post = $this->input->post();

        $dataInicio = strToDate($post['data_inicio'] ?? null);
        $dataTermino = strToDate($post['data_termino'] ?? null);

        $sql = "SELECT s.nome,
                       s.matricula,
                       s.data_afastamento,
                       s.motivo_afastamento,
                       s.data_pericia_medica,
                       s.data_limite_beneficio,
                       s.data_retorno,
                       s.id_usuario,
                       s.data_afastamento_de,
                       s.data_pericia_medica_de,
                       s.data_limite_beneficio_de,
                       s.data_retorno_de,
                       s.id
                FROM (SELECT a.id,
                             a.id_usuario,
                             b.nome,
                             b.matricula,
                             a.data_afastamento,
                             CASE a.motivo_afastamento
                                  WHEN 1 THEN 'Afastado (auxilio doença - INSS)'
                                  WHEN 2 THEN 'Afastado (maternidade)'
                                  WHEN 3 THEN 'Afastado (acidente)'
                                  WHEN 4 THEN 'Afastado (aposentadoria/invalidez)'
                                  WHEN 5 THEN 'Afastado (auxílio doença - atestado)'
                                  END AS motivo_afastamento,
                             a.data_pericia_medica,
                             a.data_limite_beneficio,
                             a.data_retorno,
                             DATE_FORMAT(a.data_afastamento,'%d/%m/%Y') AS data_afastamento_de,
                             IF(a.data_pericia_medica, DATE_FORMAT(a.data_pericia_medica,'%d/%m/%Y'), NULL) AS data_pericia_medica_de,
                             IF(a.data_limite_beneficio, DATE_FORMAT(a.data_limite_beneficio,'%d/%m/%Y'), NULL) AS data_limite_beneficio_de,
                             IF(a.data_retorno, DATE_FORMAT(a.data_retorno,'%d/%m/%Y'), NULL) AS data_retorno_de
                      FROM usuarios_afastamentos a
                      INNER JOIN usuarios b
                                 ON b.id = a.id_usuario
                                 AND b.id_empresa = a.id_empresa
                      LEFT JOIN empresa_departamentos c ON c.id = b.id_depto OR c.nome = b.depto
                      LEFT JOIN empresa_areas d ON d.id = b.id_area OR d.nome = b.area
                      LEFT JOIN empresa_setores e ON e.id = b.id_setor OR e.nome = b.setor
                      WHERE b.id_empresa = {$this->session->userdata('empresa')}";

        $this->load->model('usuario_afastamento_model', 'UsuarioAfastamentoModel');

        if (!empty($post['status'])) {
            if (!empty($post['motivo_afastamento'])) {
                $statusUsuario = $this->UsuarioAfastamentoModel->statusUsuario($post['motivo_afastamento']);
                $sql .= " AND b.status = '$statusUsuario'";
            } else {
                $statusUsuario = implode(',', $this->UsuarioAfastamentoModel->statusUsuario() + [0]);
                $sql .= " AND b.status IN ($statusUsuario)";
            }
        }
        if (!empty($post['status2'])) {
            $sql .= ' AND a.data_retorno IS NULL';
        }
        if (!empty($post['depto'])) {
            $sql .= " AND c.id = '{$post['depto']}'";
        }
        if (!empty($post['area'])) {
            $sql .= " AND d.id = '{$post['area']}'";
        }
        if (!empty($post['setor'])) {
            $sql .= " AND e.id = '{$post['setor']}'";
        }
        if (!empty($post['motivo_afastamento'])) {
            $sql .= " AND a.motivo_afastamento = '{$post['motivo_afastamento']}'";
        }
        if (!empty($dataInicio)) {
            $sql .= " AND a.data_afastamento >= '$dataInicio'";
        }
        if (!empty($dataTermino)) {
            $sql .= " AND a.data_afastamento <= '$dataTermino'";
        }
        $sql .= ' GROUP BY a.id 
                ORDER BY b.nome ASC) s';

        $recordsTotal = $this->db->query($sql)->result_array();
        $recordsTotal = count(array_unique(array_column($recordsTotal, 'nome')));

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);
        $output->recordsTotal = $recordsTotal;
        $output->recordsFiltered = count(array_unique(array_column($output->data, 'nome')));

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->matricula,
                $row->data_afastamento_de,
                $row->motivo_afastamento,
                $row->data_pericia_medica_de,
                $row->data_limite_beneficio_de,
                $row->data_retorno_de,
                '<a class="btn btn-success btn-sm"
                        href="' . site_url('funcionario/editar/' . $row->id_usuario) . '"
                        title="Prontuário de colaborador">
                    <i class="glyphicon glyphicon-plus"></i> Prontuário
                 </a>
                 <button class="btn btn-danger btn-sm" 
                        onclick="deleteProntuario(\'' . $row->id_usuario . '\')"
                        title="Excluir prontuário">
                    <i class="glyphicon glyphicon-trash"></i>
                 </button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function limpar()
    {
        $this->load->model('usuario_afastamento_model', 'UsuarioAfastamentoModel');

        $this->UsuarioAfastamentoModel->where('id_usuario', $this->input->post('id_usuario'))->delete() or exit(json_encode(['retorno' => 0, 'aviso' => $this->UsuarioAfastamentoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function pdf()
    {
        $this->load->library('m_pdf');

        $stylesheet = 'table.afastamento tr { border-width: 3px; border-color: #ddd; } ';
        $stylesheet .= 'table.funcionarios tr th, table.funcionarios tr td { font-size: 11px; padding: 5px; } ';
        $stylesheet .= 'table.funcionarios thead tr th { background-color: #f5f5f5; } ';
        $stylesheet .= 'table.funcionarios thead tr th.text-center { width: auto; } ';
        $stylesheet .= 'table.funcionarios tbody tr th { background-color: #dff0d8; } ';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->relatorio(true));

        $this->m_pdf->pdf->Output('Relatório de Afastamentos.pdf', 'D');
    }
}
