<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Contas_mensais extends MY_Controller
{
    public function index()
    {
        $data = $this->getItensDespesas();
        $data['id_empresa'] = $this->session->userdata('empresa');

        $rows = $this->db
            ->select('DISTINCT(tipo)', false)
            ->where('ativo', 1)
            ->where('tipo IS NOT NULL')
            ->get('facilities_itens')
            ->result();

        $data['tipos'] = ['' => 'digite ou selecione...'] + array_column($rows, 'tipo', 'tipo');

        $this->load->view('facilities/contas_mensais', $data);
    }

    //--------------------------------------------------------------------

    private function getItensDespesas(array $where = []): array
    {
        $empresas = $this->db
            ->select('id, nome')
            ->order_by('nome', 'asc')
            ->get('facilities_contas_empresas')
            ->result();

        $qb = $this->db
            ->select('id, nome')
            ->order_by('nome', 'asc');
        if (!empty($where['id_conta_empresa'])) {
            $qb->where('id_conta_empresa', $where['id_conta_empresa']);
        }
        $unidades = $qb
            ->get('facilities_contas_unidades')
            ->result();

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('facilities_contas_unidades b', 'b.id = a.id_unidade')
            ->order_by('a.nome', 'asc');
        if (!empty($where['id_conta_empresa'])) {
            $qb->where('b.id_conta_empresa', $where['id_conta_empresa']);
        }
        if (!empty($where['id_unidade'])) {
            $qb->where('a.id_unidade', $where['id_unidade']);
        }
        $itens = $qb
            ->get('facilities_contas_itens a')
            ->result();

        $data['empresas'] = ['' => 'selecione...'] + array_column($empresas, 'nome', 'id');
        $data['unidades'] = ['' => 'selecione...'] + array_column($unidades, 'nome', 'id');
        $data['itens'] = ['' => 'selecione...'] + array_column($itens, 'nome', 'id');

        return $data;
    }

    //--------------------------------------------------------------------

    public function atualizar_itens_despesas()
    {
        $where = $this->input->post();

        $itensDespesas = $this->getItensDespesas($where);

        $data['empresas'] = form_dropdown('', $itensDespesas['empresas'], $where['id_conta_empresa']);
        $data['unidades'] = form_dropdown('', $itensDespesas['unidades'], $where['id_unidade']);
        $data['itens'] = form_dropdown('', $itensDespesas['itens'], $where['id_item']);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $mes = $this->input->post('mes');
        $ano = $this->input->post('ano');

        $qb = $this->db
            ->select('a.nome AS empresa, b.nome AS unidade, c.nome AS item')
            ->select("CONCAT(d.mes, '/', d.ano) AS mes_ano", false)
            ->select('NULL AS consumo, d.valor, d.data_vencimento, d.id', false)
            ->select("FORMAT(d.valor, 2, 'de_DE') AS valor_de", false)
            ->select("DATE_FORMAT(d.data_vencimento, '%d/%m/%Y') AS data_vencimento_de", false)
            ->join('facilities_contas_unidades b', 'b.id_conta_empresa = a.id')
            ->join('facilities_contas_itens c', 'c.id_unidade = b.id')
            ->join('facilities_contas_despesas d', 'd.id_item = c.id');
        if ($mes) {
            $qb->where('d.mes', $mes);
        }
        if ($ano) {
            $qb->where('d.ano', $ano);
        }
        $query = $qb
            ->get('facilities_contas_empresas a');

        $options = [
            'search' => ['empresa', 'unidade', 'item'],
        ];

        $this->load->library('dataTables', $options);

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->empresa,
                $row->unidade,
                $row->item,
                $row->mes_ano,
                $row->consumo,
                $row->valor_de,
                $row->data_vencimento_de,
                '<button class="btn btn-sm btn-info" onclick="editDespesa(\'' . $row->id . '\')" title="Editar ativo"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteDespesa(\'' . $row->id . '\')" title="Excluir ativo"><i class="glyphicon glyphicon-trash"></i></button>',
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
            ->select('a.id, a.id_item, a.nome, a.mes, a.ano')
            ->select("FORMAT(a.valor, 2, 'de_DE') AS valor", false)
            ->select("DATE_FORMAT(a.data_vencimento, '%d/%m/%Y') AS data_vencimento", false)
            ->select('b.id_unidade, c.id_conta_empresa', false)
            ->join('facilities_contas_itens b', 'b.id = a.id_item')
            ->join('facilities_contas_unidades c', 'c.id = b.id_unidade')
            ->where('a.id', $id)
            ->get('facilities_contas_despesas a')
            ->row();

        $where = [
            'id_conta_empresa' => $data->id_conta_empresa,
            'id_unidade' => $data->id_unidade,
        ];

        $itensDespesas = $this->getItensDespesas($where);

        $data->empresas = form_dropdown('', $itensDespesas['empresas'], $where['id_conta_empresa']);
        $data->unidades = form_dropdown('', $itensDespesas['unidades'], $where['id_unidade']);
        $data->itens = form_dropdown('', $itensDespesas['itens'], $data->id_item);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->setData();

        $status = $this->db->insert('facilities_contas_despesas', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $id = $this->input->post('id');

        $data = $this->setData();

        $status = $this->db->update('facilities_contas_despesas', $data, ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $id = $this->input->post('id');
        $status = $this->db->delete('facilities_contas_despesas', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    protected function setData()
    {
        $data = $this->input->post();

        if (empty($data['id_item'])) {
            exit(json_encode(['erro' => 'O item de despesa é obrigatório']));
        }

        if (strlen($data['valor']) == 0) {
            exit(json_encode(['erro' => 'O valor é obrigatório']));
        } else {
            $data['valor'] = str_replace(['.', ','], ['', '.'], $data['valor']);
        }

        if (strlen($data['data_vencimento']) == 0) {
            exit(json_encode(['erro' => 'O vencimento é obrigatório']));
        }

        if (empty($data['mes'])) {
            exit(json_encode(['erro' => 'O mês é obrigatório']));
        }

        if (strlen($data['ano']) == 0) {
            exit(json_encode(['erro' => 'O ano é obrigatório']));
        }

        if (strlen($data['data_vencimento']) > 0) {

            $dataVencimento = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_vencimento'])));
            if ($data['data_vencimento'] != preg_replace('/(\d+)-(\d+)-(\d+)/', '$3/$2/$1', $dataVencimento)) {
                exit(json_encode(['erro' => 'O vencimento é inválido.']));
            }

            $data['data_vencimento'] = $dataVencimento;
        } else {
            exit(json_encode(['erro' => 'O vencimento é obrigatório.']));
        }

        unset($data['id']);

        return $data;
    }
}
