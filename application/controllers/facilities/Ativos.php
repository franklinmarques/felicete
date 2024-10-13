<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ativos extends MY_Controller
{
    public function index()
    {
        $data['idSala'] = null;
        $data['id_empresa'] = $this->session->userdata('empresa');

        $sala = $this->db
            ->select('sala AS nome')
            ->where('id', $data['idSala'])
            ->get('facilities_salas')
            ->row();

        $data['nomeSala'] = $sala->nome ?? '';

        $rows = $this->db
            ->select('DISTINCT(tipo)', false)
            ->where('ativo', 1)
            ->where('tipo IS NOT NULL')
            ->get('facilities_itens')
            ->result();

        $data['tipos'] = ['' => 'digite ou selecione...'] + array_column($rows, 'tipo', 'tipo');

        $tipos = $this->db
            ->select('a.id, a.nome')
            ->join('facilities_empresas b', 'b.id = a.id_facility_empresa')
            ->where('b.id_empresa', $data['id_empresa'])
            ->where('a.ativo', '1')
            ->order_by('a.nome', 'asc')
            ->get('facilities_empresas_itens a')
            ->result();

        $data['tipoItem'] = ['' => 'selecione...'] + array_column($tipos, 'nome', 'nome');

        $this->load->view('facilities/ativos', $data);
    }

    //--------------------------------------------------------------------

    public function gerenciar()
    {
        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['idSala'] = $this->uri->rsegment(3);

        $sala = $this->db
            ->select('sala AS nome')
            ->where('id', $data['idSala'])
            ->get('facilities_salas')
            ->row();

        $data['nomeSala'] = $sala->nome ?? '';

        $rows = $this->db
            ->select('DISTINCT(tipo)', false)
            ->where('tipo IS NOT NULL')
            ->where('ativo', 1)
            ->get('facilities_itens')
            ->result();

        $data['tipos'] = ['' => 'digite ou selecione...'] + array_column($rows, 'tipo', 'tipo');

        $tipos = $this->db
            ->select('a.id, a.nome')
            ->join('facilities_empresas b', 'b.id = a.id_facility_empresa')
            ->where('b.id_empresa', $data['id_empresa'])
            ->where('a.ativo', '1')
            ->order_by('a.nome', 'asc')
            ->get('facilities_empresas_itens a')
            ->result();

        $data['tipoItem'] = ['' => 'selecione...'] + array_column($tipos, 'nome', 'nome');

        $this->load->view('facilities/ativos', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $idSala = $this->uri->rsegment(3);

        $qb = $this->db
            ->select('e.nome AS empresa, d.nome AS unidade')
            ->select('c.andar, b.sala, a.nome, a.id')
            ->join('facilities_salas b', 'b.id = a.id_sala')
            ->join('facilities_andares c', 'c.id = b.id_andar')
            ->join('facilities_unidades d', 'd.id = c.id_unidade')
            ->join('facilities_empresas e', 'e.id = d.id_empresa')
            ->where('a.ativo', 1);
        if ($idSala) {
            $qb->where('a.id_sala', $idSala);
        }
        $sql = $qb->get_compiled_select('facilities_itens a');

        $config = ['search' => ['empresa', 'unidade', 'andar', 'sala', 'nome']];
        $this->load->library('dataTables', $config);
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->empresa,
                $row->unidade,
                $row->andar,
                $row->sala,
                $row->nome,
                '<button class="btn btn-sm btn-info" onclick="editAtivo(\'' . $row->id . '\')" title="Editar ativo"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteAtivo(\'' . $row->id . '\')" title="Excluir ativo"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-primary" onclick="vistorias(\'' . $row->id . '\')" title="Gerenciar vistorias do item">Vistorias</button>
                 <button class="btn btn-sm btn-primary" onclick="manutencao(\'' . $row->id . '\')" title="Gerenciar manutenção periódica do item">Manutenção</button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $id = $this->input->post('id');

        $data = $this->db
            ->where('id', $id)
            ->where('ativo', 1)
            ->get('facilities_itens')
            ->row();

        if ($data->data_entrada_operacao) {
            $data->data_entrada_operacao = date('d/m/Y', strtotime($data->data_entrada_operacao));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();
        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'O nome do ativo é obrigatório']));
        }
        if ($data['data_entrada_operacao']) {
            $dataEntregaOperacao = explode('/', $data['data_entrada_operacao']);
            $dia = $dataEntregaOperacao[0] ?? 0;
            $mes = $dataEntregaOperacao[1] ?? 0;
            $ano = $dataEntregaOperacao[2] ?? 0;
            if (checkdate($mes, $dia, $ano) == false) {
                exit(json_encode(['erro' => 'A data de entrada de operação é inválida']));
            }
            $data['data_entrada_operacao'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_entrada_operacao'])));

        }

        unset($data['id']);
        foreach ($data as $k => $row) {
            if (strlen($row) == 0) {
                $data[$k] = null;
            }
        }
        $status = $this->db->insert('facilities_itens', $data);

        $id = $this->db->insert_id();
        $this->addVistoriasManutencoes($id, $data['tipo']);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->input->post();
        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'O nome do ativo é obrigatório']));
        }
        if ($data['data_entrada_operacao']) {
            $dataEntregaOperacao = explode('/', $data['data_entrada_operacao']);
            $dia = $dataEntregaOperacao[0] ?? 0;
            $mes = $dataEntregaOperacao[1] ?? 0;
            $ano = $dataEntregaOperacao[2] ?? 0;
            if (checkdate($mes, $dia, $ano) == false) {
                exit(json_encode(['erro' => 'A data de entrada de operação é inválida']));
            }
            $data['data_entrada_operacao'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_entrada_operacao'])));
        }

        if (!empty($data['mes_vistoria_jan']) == false) {
            $data['mes_vistoria_jan'] = null;
        }
        if (!empty($data['mes_vistoria_fev']) == false) {
            $data['mes_vistoria_fev'] = null;
        }
        if (!empty($data['mes_vistoria_mar']) == false) {
            $data['mes_vistoria_mar'] = null;
        }
        if (!empty($data['mes_vistoria_abr']) == false) {
            $data['mes_vistoria_abr'] = null;
        }
        if (!empty($data['mes_vistoria_mai']) == false) {
            $data['mes_vistoria_mai'] = null;
        }
        if (!empty($data['mes_vistoria_jun']) == false) {
            $data['mes_vistoria_jun'] = null;
        }
        if (!empty($data['mes_vistoria_jul']) == false) {
            $data['mes_vistoria_jul'] = null;
        }
        if (!empty($data['mes_vistoria_ago']) == false) {
            $data['mes_vistoria_ago'] = null;
        }
        if (!empty($data['mes_vistoria_set']) == false) {
            $data['mes_vistoria_set'] = null;
        }
        if (!empty($data['mes_vistoria_out']) == false) {
            $data['mes_vistoria_out'] = null;
        }
        if (!empty($data['mes_vistoria_nov']) == false) {
            $data['mes_vistoria_nov'] = null;
        }
        if (!empty($data['mes_vistoria_dez']) == false) {
            $data['mes_vistoria_dez'] = null;
        }

        if (!empty($data['mes_manutencao_jan']) == false) {
            $data['mes_manutencao_jan'] = null;
        }
        if (!empty($data['mes_manutencao_fev']) == false) {
            $data['mes_manutencao_fev'] = null;
        }
        if (!empty($data['mes_manutencao_mar']) == false) {
            $data['mes_manutencao_mar'] = null;
        }
        if (!empty($data['mes_manutencao_abr']) == false) {
            $data['mes_manutencao_abr'] = null;
        }
        if (!empty($data['mes_manutencao_mai']) == false) {
            $data['mes_manutencao_mai'] = null;
        }
        if (!empty($data['mes_manutencao_jun']) == false) {
            $data['mes_manutencao_jun'] = null;
        }
        if (!empty($data['mes_manutencao_jul']) == false) {
            $data['mes_manutencao_jul'] = null;
        }
        if (!empty($data['mes_manutencao_ago']) == false) {
            $data['mes_manutencao_ago'] = null;
        }
        if (!empty($data['mes_manutencao_set']) == false) {
            $data['mes_manutencao_set'] = null;
        }
        if (!empty($data['mes_manutencao_out']) == false) {
            $data['mes_manutencao_out'] = null;
        }
        if (!empty($data['mes_manutencao_nov']) == false) {
            $data['mes_manutencao_nov'] = null;
        }
        if (!empty($data['mes_manutencao_dez']) == false) {
            $data['mes_manutencao_dez'] = null;
        }

        $id = $data['id'];
        unset($data['id']);
        foreach ($data as $k => $row) {
            if (strlen($row) == 0) {
                $data[$k] = null;
            }
        }
        $status = $this->db->update('facilities_itens', $data, ['id' => $id]);

        $this->addVistoriasManutencoes($id, $data['tipo']);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $status = $this->db->delete('facilities_itens', ['id' => $this->input->post('id')]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    private function addVistoriasManutencoes(?int $id, ?string $tipo): void
    {
        $vistorias = $this->db
            ->select("'$id' AS id_item, a.nome", false)
            ->join('facilities_empresas_itens b', 'b.id = a.id_item')
            ->where('b.nome', $tipo)
            ->where('a.tipo', 'V')
            ->where("a.nome NOT IN (SELECT x.nome FROM facilities_vistorias x WHERE x.id_item = '$id')", null, false)
            ->order_by('a.nome', 'asc')
            ->get('facilities_empresas_revisoes a')
            ->result_array();

        if ($vistorias) {
            $this->db->insert_batch('facilities_vistorias', $vistorias);
        }

        $manutencao = $this->db
            ->select("'$id' AS id_item, a.nome", false)
            ->join('facilities_empresas_itens b', 'b.id = a.id_item')
            ->where('b.nome', $tipo)
            ->where('a.tipo', 'M')
            ->where("a.nome NOT IN (SELECT x.nome FROM facilities_manutencoes x WHERE x.id_item = '$id')", null, false)
            ->order_by('a.nome', 'asc')
            ->get('facilities_empresas_revisoes a')
            ->result_array();

        if ($manutencao) {
            $this->db->insert_batch('facilities_manutencoes', $manutencao);
        }
    }
}
