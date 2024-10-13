<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Apontamento extends MY_Controller
{
    public function index()
    {
        $idEmpresa = $this->session->userdata('empresa');

        $deptos = $this->db
            ->select('id, nome')
            ->where('id_empresa', $idEmpresa)
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result();

        $data = [
            'id_empresa' => $idEmpresa,
            'depto_atual' => '',
            'area_atual' => '',
            'setor_atual' => '',
            'deptos' => ['' => 'selecione...'] + array_column($deptos, 'nome', 'id'),
            'areas' => ['' => 'selecione...'],
            'setores' => ['' => 'selecione...'],
            'meses' => [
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
            ],
        ];

        $this->load->view('emtu/apontamento', $data);
    }

    //--------------------------------------------------------------------

    public function filtrar()
    {
        $depto = $this->input->post('depto');
        $area = $this->input->post('area');
        $setor = $this->input->post('setor');

        $rowAreas = $this->db
            ->select('id, nome')
            ->where('id_departamento', $depto)
            ->order_by('nome', 'asc')
            ->get('empresa_areas')
            ->result();

        $areas = ['' => 'selecione...'] + array_column($rowAreas, 'nome', 'id');

        $rowSetores = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->where('a.id_area', $area)
            ->where('b.id_departamento', $depto)
            ->order_by('a.nome', 'asc')
            ->get('empresa_setores a')
            ->result();

        $setores = ['' => 'selecione...'] + array_column($rowSetores, 'nome', 'id');

        $data = [
            'areas' => form_dropdown('', $areas, $area),
            'setores' => form_dropdown('', $setores, $setor),
        ];

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function alocar_mes()
    {
        $this->load->model('emtu_alocacao_model', 'EmtuAlocacaoModel');
        $data = $this->EmtuAlocacaoModel->fill($this->input->post());

        $this->EmtuAlocacaoModel->save($data) or exit(json_encode(['erro' => $this->EmtuAlocacaoModel->error()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function desalocar_mes()
    {
        $this->load->model('emtu_alocacao_model', 'EmtuAlocacaoModel');
        $this->EmtuAlocacaoModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->EmtuAlocacaoModel->error()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function listar_eventos()
    {
        parse_str($this->input->post('busca'), $busca);

        $this->load->model('emtu_alocacao_model', 'EmtuAlocacaoModel');
        $alocacao = $this->EmtuAlocacaoModel->where($busca)->first();

        $query = $this->db
            ->where('id_alocacao', $alocacao->id ?? null)
            ->get('emtu_alocados');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $cols = [
                $row->nome_usuario,
                null,
            ];
            for ($i = 1; $i <= 31; $i++) {
                $cols[] = $evento[$row->id][$i] ?? '';
            }
            $cols[] = $row->id;
            $data[] = $cols;
        }

        $output->data = $data;

        $this->load->library('Calendar');
        $diasSemana = $this->calendar->get_day_names('long');
        $semana = [];
        for ($i = 1; $i <= 7; $i++) {
            $semana[$i] = $diasSemana[date('w', mktime(0, 0, 0, $busca['mes'], $i, $busca['ano']))];
        }
        $output->calendar = [
            'mes' => $busca['mes'],
            'ano' => $busca['ano'],
            'mes_ano' => $this->calendar->get_month_name($busca['mes']) . ' ' . $busca['ano'],
            'qtde_dias' => date('t', mktime(0, 0, 0, $busca['mes'], 1, $busca['ano'])),
            'semana' => $semana,
        ];

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function listar_eventos_consolidados()
    {
        parse_str($this->input->post('busca'), $busca);

        $this->load->model('emtu_alocacao_model', 'EmtuAlocacaoModel');
        $alocacao = $this->EmtuAlocacaoModel->where($busca)->first();

        $query = $this->db
            ->where('id_alocacao', $alocacao->id ?? null)
            ->get('emtu_alocados');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $cols = [
                $row->nome_usuario,
                null,
            ];
            for ($i = 1; $i <= 31; $i++) {
                $cols[] = $evento[$row->id][$i] ?? '';
            }
            $cols[] = $row->id;
            $data[] = $cols;
        }

        $output->data = $data;

        $this->load->library('Calendar');
        $diasSemana = $this->calendar->get_day_names('long');
        $semana = [];
        for ($i = 1; $i <= 7; $i++) {
            $semana[$i] = $diasSemana[date('w', mktime(0, 0, 0, $busca['mes'], $i, $busca['ano']))];
        }
        $output->calendar = [
            'mes' => $busca['mes'],
            'ano' => $busca['ano'],
            'mes_ano' => $this->calendar->get_month_name($busca['mes']) . ' ' . $busca['ano'],
            'qtde_dias' => date('t', mktime(0, 0, 0, $busca['mes'], 1, $busca['ano'])),
            'semana' => $semana,
        ];

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function editar_evento()
    {
        $this->load->model('emtu_apontamento_model', 'EmtuApontamentoModel');
        $data = $this->EmtuApontamentoModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->EmtuApontamentoModel->error()]));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function salvar_evento()
    {
        $this->load->model('emtu_apontamento_model', 'EmtuApontamentoModel');
        $data = $this->EmtuApontamentoModel->fill($this->input->post());

        $this->EmtuApontamentoModel->save($data) or exit(json_encode(['erro' => $this->EmtuApontamentoModel->error()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir_evento()
    {
        $this->load->model('emtu_apontamento_model', 'EmtuApontamentoModel');
        $this->EmtuApontamentoModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->EmtuApontamentoModel->error()]));

        echo json_encode(['status' => true]);
    }
}
