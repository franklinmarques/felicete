<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Usuario_demissoes extends MY_Controller
{
    public function index()
    {
        $this->relatorio();
    }

    //--------------------------------------------------------------------

    public function ajax_edit(string $id = null)
    {
        $this->load->model('usuario_demissao_model', 'UsuarioDemissaoModel');

        $data = $this->UsuarioDemissaoModel->findOne($id);

        if (!empty($data->data_demissao)) {
            $data->data_demissao = date('d/m/Y', strtotime($data->data_demissao));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $this->load->library('entities');

        $data = $this->entities->create('UsuarioDemissao', $this->input->post());

        $this->load->model('usuario_demissao_model', 'UsuarioDemissaoModel');

        $this->UsuarioDemissaoModel->insert($data) or exit(json_encode(['retorno' => 0, 'aviso' => $this->UsuarioDemissaoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $this->load->library('entities');

        $data = $this->entities->create('UsuarioDemissao', $this->input->post());

        $this->load->model('usuario_demissao_model', 'UsuarioDemissaoModel');

        $this->UsuarioDemissaoModel->update($data->id, $data) or exit(json_encode(['retorno' => 0, 'aviso' => $this->UsuarioDemissaoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('usuario_demissao_model', 'UsuarioDemissaoModel');

        $this->UsuarioDemissaoModel->delete($this->input->post('id')) or exit(json_encode(['retorno' => 0, 'aviso' => $this->UsuarioDemissaoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function relatorio($pdf = false)
    {
        $idDepto = $this->input->get('depto');
        $idArea = $this->input->get('area');
        $idSetor = $this->input->get('setor');
        $dataInicial = $this->input->get('data_inicial');
        if ($dataInicial) {
            $dataInicial = date('Y-m-d', strtotime(str_replace('/', '-', $dataInicial)));
        }
        $dataFinal = $this->input->get('data_final');
        if ($dataFinal) {
            $dataFinal = date('Y-m-d', strtotime(str_replace('/', '-', $dataFinal)));
        }
        $tipoDemissao = $this->input->get('tipo_demissao');
        $tipoVinculo = $this->input->post('tipo_vinculo');

        $qb = $this->db
            ->select('a.nome, a.matricula, a.tipo_demissao, a.id')
            ->select(["CONCAT_WS('/', b.nome, c.nome, d.nome) AS estrutura"], false)
            ->select(["DATE_FORMAT(a.data_demissao,'%d/%m/%Y') AS data_demissao"], false)
            ->join('empresa_departamentos b', 'b.id = a.id_depto', 'left')
            ->join('empresa_areas c', 'c.id = a.id_area', 'left')
            ->join('empresa_setores d', 'd.id = a.id_setor', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->group_start()
            ->where('a.data_demissao IS NOT NULL')
            ->or_where_in('a.status', [4, 5])
            ->group_end();
        if ($idDepto) {
            $qb->where('b.id', $idDepto);
        }
        if ($idArea) {
            $qb->where('c.id', $idArea);
        }
        if ($idSetor) {
            $qb->where('d.id', $idSetor);
        }
        if ($tipoDemissao) {
            $qb->where('a.tipo_demissao', $tipoDemissao);
        }
        if ($tipoVinculo) {
            $qb->where('a.tipo_vinculo', $tipoVinculo);
        }
        if ($dataInicial and $dataFinal) {
            $qb->where("a.data_demissao BETWEEN '$dataInicial' AND '$dataFinal'");
        } elseif ($dataInicial) {
            $qb->where('a.data_demissao >=', $dataInicial);
        } elseif ($dataFinal) {
            $qb->where('a.data_demissao <=', $dataFinal);
        }
        $sql = $qb
            ->group_by('a.id')
            ->get_compiled_select('usuarios a');

        $this->load->library('dataTables', ['search' => ['nome']]);

        $output = $this->datatables->query($sql);

        $this->load->model('usuario_demissao_model', 'UsuarioDemissaoModel');

        $motivoDemissao = $this->UsuarioDemissaoModel::MOTIVOS_DEMISSAO;
        foreach ($output->data as $row) {
            $row->tipo_demissao = $motivoDemissao[$row->tipo_demissao] ?? null;
        }

        $data = [
            'foto' => 'imagens/usuarios/' . $this->session->userdata('foto'),
            'foto_descricao' => 'imagens/usuarios/' . $this->session->userdata('foto_descricao'),
            'funcionarios' => $output->data,
            'is_pdf' => $pdf,
        ];

        if ($pdf) {
            return $this->load->view('funcionarios_demissao_pdf', $data, true);
        }

        $this->load->model('empresa_departamento_model', 'EmpresaDepartamentoModel');

        $data['deptos'] = $this->EmpresaDepartamentoModel->findColumn('nome', 'id', 'Todos');

        $this->load->view('funcionarios_demissao_relatorio', $data);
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
            ->where('id_departamento', $idDepto)
            ->order_by('nome', 'asc')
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
            ->where('id_cargo', $idCargo)
            ->order_by('nome', 'asc')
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
        $idDepto = $this->input->post('depto');
        $idArea = $this->input->post('area');
        $idSetor = $this->input->post('setor');
        $dataInicial = $this->input->post('data_inicial');
        if ($dataInicial) {
            $dataInicial = date('Y-m-d', strtotime(str_replace('/', '-', $dataInicial)));
        }
        $dataFinal = $this->input->post('data_final');
        if ($dataFinal) {
            $dataFinal = date('Y-m-d', strtotime(str_replace('/', '-', $dataFinal)));
        }
        $tipoDemissao = $this->input->post('tipo_demissao');
        $tipoVinculo = $this->input->post('tipo_vinculo');

        $qb = $this->db
            ->select(["a.nome, a.matricula, CONCAT_WS('/', b.nome, c.nome, d.nome) AS estrutura"], false)
            ->select('a.data_demissao, a.tipo_demissao, a.id')
            ->select(["DATE_FORMAT(a.data_demissao,'%d/%m/%Y') AS data_demissao_de"], false)
            ->join('empresa_departamentos b', 'b.id = a.id_depto', 'left')
            ->join('empresa_areas c', 'c.id = a.id_area', 'left')
            ->join('empresa_setores d', 'd.id = a.id_setor', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->group_start()
            ->where('a.data_demissao IS NOT NULL')
            ->or_where_in('a.status', [4, 5])
            ->group_end();
        if ($idDepto) {
            $qb->where('b.id', $idDepto);
        }
        if ($idArea) {
            $qb->where('c.id', $idArea);
        }
        if ($idSetor) {
            $qb->where('d.id', $idSetor);
        }
        if ($tipoDemissao) {
            $qb->where('a.tipo_demissao', $tipoDemissao);
        }
        if ($tipoVinculo) {
            $qb->where('a.tipo_vinculo', $tipoVinculo);
        }
        if ($dataInicial and $dataFinal) {
            $qb->where("a.data_demissao BETWEEN '$dataInicial' AND '$dataFinal'");
        } elseif ($dataInicial) {
            $qb->where('a.data_demissao >=', $dataInicial);
        } elseif ($dataFinal) {
            $qb->where('a.data_demissao <=', $dataFinal);
        }
        $sql = $qb
            ->group_by('a.id')
            ->get_compiled_select('usuarios a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $this->load->model('usuario_demissao_model', 'UsuarioDemissaoModel');

        $motivoDemissao = $this->UsuarioDemissaoModel::MOTIVOS_DEMISSAO;

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->matricula,
                $row->estrutura,
                $row->data_demissao_de,
                $motivoDemissao[$row->tipo_demissao] ?? null,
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

        $this->m_pdf->pdf->Output('Relatório de Demissões.pdf', 'D');
    }
}
