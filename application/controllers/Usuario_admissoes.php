<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Usuario_admissoes extends MY_Controller
{
    public function index()
    {
        $this->relatorio();
    }

    //--------------------------------------------------------------------

    public function relatorio($pdf = false)
    {
        $status = $this->input->get('status');
        $tipoVinculo = $this->input->get('tipo_vinculo');
        $idDepto = $this->input->get('depto');
        $idArea = $this->input->get('area');
        $idSetor = $this->input->get('setor');
        $idCargo = $this->input->get('cargo');
        $idFuncao = $this->input->get('funcao');
        $dataInicial = $this->input->get('data_inicial');
        if ($dataInicial) {
            $dataInicial = date('Y-m-d', strtotime(str_replace('/', '-', $dataInicial)));
        }
        $dataFinal = $this->input->get('data_final');
        if ($dataFinal) {
            $dataFinal = date('Y-m-d', strtotime(str_replace('/', '-', $dataFinal)));
        }

        $qb = $this->db
            ->select('a.nome, a.matricula, a.status, a.data_admissao, a.tipo_vinculo')
            ->select(["CONCAT_WS('/', b.nome, c.nome, d.nome) AS estrutura"], false)
            ->select(["CONCAT_WS('/', e.nome, f.nome) AS cargo_funcao"], false)
            ->select(["a.id, DATE_FORMAT(a.data_admissao,'%d/%m/%Y') AS data_admissao_de"], false)
            ->join('empresa_departamentos b', 'b.id = a.id_depto', 'left')
            ->join('empresa_areas c', 'c.id = a.id_area', 'left')
            ->join('empresa_setores d', 'd.id = a.id_setor', 'left')
            ->join('empresa_cargos e', 'e.id = a.id_cargo', 'left')
            ->join('empresa_funcoes f', 'f.id = a.id_funcao', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if ($status) {
            $qb->where('a.status', $status);
        }
        if ($tipoVinculo) {
            $qb->where('a.tipo_vinculo', $tipoVinculo);
        }
        if ($idDepto) {
            $qb->where('b.id', $idDepto);
        }
        if ($idArea) {
            $qb->where('c.id', $idArea);
        }
        if ($idSetor) {
            $qb->where('d.id', $idSetor);
        }
        if ($idCargo) {
            $qb->where('e.id', $idCargo);
        }
        if ($idFuncao) {
            $qb->where('f.id', $idFuncao);
        }
        if ($dataInicial and $dataFinal) {
            $qb->where("a.data_admissao BETWEEN '$dataInicial' AND '$dataFinal'");
        } elseif ($dataInicial) {
            $qb->where('a.data_admissao >=', $dataInicial);
        } elseif ($dataFinal) {
            $qb->where('a.data_admissao <=', $dataFinal);
        }
        $sql = $qb
            ->group_by('a.id')
            ->get_compiled_select('usuarios a');

        $this->load->library('dataTables', ['search' => ['nome']]);

        $output = $this->datatables->query($sql);

        $this->load->model('usuario_model', 'UsuarioModel');

        $status = $this->UsuarioModel::STATUS;
        $tipoVinculo = $this->UsuarioModel::TIPOS_VINCULO;
        foreach ($output->data as $row) {
            $row->status = $status[$row->status] ?? null;
            $row->tipo_vinculo = $tipoVinculo[$row->tipo_vinculo] ?? null;
        }

        $data = [
            'foto' => 'imagens/usuarios/' . $this->session->userdata('foto'),
            'foto_descricao' => 'imagens/usuarios/' . $this->session->userdata('foto_descricao'),
            'funcionarios' => $output->data,
            'is_pdf' => $pdf,
        ];

        if ($pdf) {
            return $this->load->view('funcionarios_admissao_pdf', $data, true);
        }

        $this->load->model('empresa_departamento_model', 'EmpresaDepartamentoModel');
        $this->load->model('empresa_cargo_model', 'EmpresaCargoModel');

        $data['status'] = ['' => 'Todos'] + $status;
        $data['tipoVinculo'] = ['' => 'Todos'] + $tipoVinculo;
        $data['deptos'] = $this->EmpresaDepartamentoModel->findColumn('nome', 'id', 'Todos');
        $data['cargos'] = $this->EmpresaCargoModel->findColumn('nome', 'id', 'Todos');

        $this->load->view('funcionarios_admissao_relatorio', $data);
    }

    //--------------------------------------------------------------------

    public function filtrar()
    {
        $idDepto = $this->input->post('depto');
        $idArea = $this->input->post('area');
        $idSetor = $this->input->post('setor');
        $idCargo = $this->input->post('cargo');
        $idFuncao = $this->input->post('funcao');

        $this->load->model('empresa_area_model', 'EmpresaAreaModel');
        $this->load->model('empresa_funcao_model', 'EmpresaFuncaoModel');

        $areas = $this->EmpresaAreaModel
            ->where('id_departamento', $idDepto)->order_by('nome', 'asc')
            ->findAll();

        $setores = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->where('b.id_departamento', $idDepto)
            ->where('a.id_area', $idArea)
            ->order_by('a.nome', 'asc')
            ->get('empresa_setores a')
            ->result();

        $funcoes = $this->EmpresaFuncaoModel
            ->where('id_cargo', $idCargo)->order_by('nome', 'asc')
            ->findAll();

        $colunasAreas = ['' => 'Todas'] + array_column($areas, 'nome', 'id');
        $colunasSetores = ['' => 'Todos'] + array_column($setores, 'nome', 'id');
        $colunasFuncoes = ['' => 'Todas'] + array_column($funcoes, 'nome', 'id');

        $data = [
            'areas' => form_dropdown('', $colunasAreas, $idArea),
            'setores' => form_dropdown('', $colunasSetores, $idSetor),
            'funcoes' => form_dropdown('', $colunasFuncoes, $idFuncao),
        ];

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_relatorio()
    {
        $status = $this->input->post('status');
        $tipoVinculo = $this->input->post('tipo_vinculo');
        $idDepto = $this->input->post('depto');
        $idArea = $this->input->post('area');
        $idSetor = $this->input->post('setor');
        $idCargo = $this->input->post('cargo');
        $idFuncao = $this->input->post('funcao');
        $dataInicial = $this->input->post('data_inicial');
        if ($dataInicial) {
            $dataInicial = date('Y-m-d', strtotime(str_replace('/', '-', $dataInicial)));
        }
        $dataFinal = $this->input->post('data_final');
        if ($dataFinal) {
            $dataFinal = date('Y-m-d', strtotime(str_replace('/', '-', $dataFinal)));
        }

        $qb = $this->db
            ->select('a.nome, a.matricula, a.status, a.data_admissao, a.tipo_vinculo')
            ->select(["CONCAT_WS('/', b.nome, c.nome, d.nome) AS estrutura"], false)
            ->select(["CONCAT_WS('/', e.nome, f.nome) AS cargo_funcao"], false)
            ->select(["a.id, DATE_FORMAT(a.data_admissao,'%d/%m/%Y') AS data_admissao_de"], false)
            ->join('empresa_departamentos b', 'b.id = a.id_depto', 'left')
            ->join('empresa_areas c', 'c.id = a.id_area', 'left')
            ->join('empresa_setores d', 'd.id = a.id_setor', 'left')
            ->join('empresa_cargos e', 'e.id = a.id_cargo', 'left')
            ->join('empresa_funcoes f', 'f.id = a.id_funcao', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if ($status) {
            $qb->where('a.status', $status);
        }
        if ($tipoVinculo) {
            $qb->where('a.tipo_vinculo', $tipoVinculo);
        }
        if ($idDepto) {
            $qb->where('b.id', $idDepto);
        }
        if ($idArea) {
            $qb->where('c.id', $idArea);
        }
        if ($idSetor) {
            $qb->where('d.id', $idSetor);
        }
        if ($idCargo) {
            $qb->where('e.id', $idCargo);
        }
        if ($idFuncao) {
            $qb->where('f.id', $idFuncao);
        }
        if ($dataInicial and $dataFinal) {
            $qb->where("a.data_admissao BETWEEN '$dataInicial' AND '$dataFinal'");
        } elseif ($dataInicial) {
            $qb->where('a.data_admissao >=', $dataInicial);
        } elseif ($dataFinal) {
            $qb->where('a.data_admissao <=', $dataFinal);
        }
        $sql = $qb
            ->group_by('a.id')
            ->get_compiled_select('usuarios a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $this->load->model('usuario_model', 'UsuarioModel');

        $status = $this->UsuarioModel::STATUS;
        $tipoVinculo = $this->UsuarioModel::TIPOS_VINCULO;

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->matricula,
                $status[$row->status] ?? null,
                $row->data_admissao_de,
                $tipoVinculo[$row->tipo_vinculo] ?? null,
                $row->estrutura,
                $row->cargo_funcao,
                '<a class="btn btn-primary btn-sm" href="' . site_url('funcionario/editar/' . $row->id) . '"
                               title="Prontuário de colaborador">
                     <i class="glyphicon glyphicon-plus"></i> Prontuário
                 </a>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function limpar()
    {
        $this->load->model('usuario_demissao_model', 'UsuarioDemissaoModel');

        $this->UsuarioDemissaoModel->where('id_usuario', $this->input->post('id_usuario'))->delete() or exit(json_encode(['retorno' => 0, 'aviso' => $this->UsuarioDemissaoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function pdf()
    {
        $this->load->library('m_pdf');

        $stylesheet = 'table.demissao tr { border-width: 3px; border-color: #ddd; } ';
        $stylesheet .= 'table.funcionarios tr th, table.funcionarios tr td { font-size: 11px; padding: 5px; } ';
        $stylesheet .= 'table.funcionarios thead tr th { background-color: #f5f5f5; } ';
        $stylesheet .= 'table.funcionarios thead tr th.text-center { width: auto; } ';
        $stylesheet .= 'table.funcionarios tbody tr th { background-color: #dff0d8; } ';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->relatorio(true));

        $this->m_pdf->pdf->Output('Relatório de Admissões.pdf', 'D');
    }
}
