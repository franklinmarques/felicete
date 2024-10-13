<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recursos_apoio_sp extends MY_Controller
{
    public function index()
    {
        $empresa = $this->session->userdata('empresa');

        $arrDeptos = $this->db
            ->select('id, nome')
            ->where('id_empresa', $empresa)
            ->where('nome', 'ICOM')
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result();

        $deptos = array_column($arrDeptos, 'nome', 'id');

        if (count($deptos) === 1) {
            $arrAreas = $this->db
                ->select('a.id, a.nome')
                ->join('empresa_departamentos b', 'b.id = a.id_departamento')
                ->where_in('b.id', array_column($arrDeptos, 'id'))
                ->order_by('a.nome', 'asc')
                ->get('empresa_areas a')
                ->result();

            $areas = ['' => 'selecione...'] + array_column($arrAreas, 'nome', 'id');
        } else {
            $arrAreas = [];
            $areas = ['' => 'selecione...'];
        }

        if (count($deptos) === 1 and count($areas) > 1) {
            $arrSetores = $this->db
                ->select('a.id, a.nome')
                ->join('empresa_areas b', 'b.id = a.id_area')
                ->join('empresa_departamentos c', 'c.id = b.id_departamento')
                ->where_in('b.id', array_column($arrAreas, 'id'))
                ->where_in('c.id', array_column($arrDeptos, 'id'))
                ->order_by('a.nome', 'asc')
                ->get('empresa_setores a')
                ->result();

            $setores = ['' => 'selecione...'] + array_column($arrSetores, 'nome', 'id');
        } else {
            $setores = ['' => 'selecione...'];
        }

        $this->load->model('icom_alocado_model', 'IcomAlocadoModel');

        $nivelPerformance = [];
        foreach ($this->IcomAlocadoModel::NIVEIS_PERFORMANCE as $k => $nivel) {
            $nivelPerformance[] = '<strong>' . $k . '</strong> - ' . $nivel;
        }

        $areaAtual = $this->db
            ->select('id, ')
            ->where('nome', 'ICOM')
            ->get('empresa_areas')
            ->row();

        $setorAtual = $this->db
            ->select('id')
            ->where('nome', 'ICOM')
            ->get('empresa_setores')
            ->row();

        $rowSupervisores = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_setores b', 'b.id = a.id_setor OR b.nome = a.setor')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('a.status', 1)
            ->where('a.nivel_acesso', 10)
            ->where('b.id', $setorAtual->id ?? '')
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        $this->load->model('Icom_apontamento_model', 'IcomApontamentoModel');

        $supervisores = ['' => 'Todos'] + array_column($rowSupervisores, 'nome', 'id');

        $data = [
            'id_empresa' => $empresa,
            'tipo_evento' => ['' => 'selecione...'] + $this->IcomApontamentoModel::TIPOS_EVENTO,
            'nivel_performance' => implode('; ', $nivelPerformance),
            'deptos' => count($deptos) === 1 ? $deptos : ['' => 'selecione...'] + $deptos,
            'areas' => $areas,
            'setores' => $setores,
            'supervisores' => $supervisores,
            'depto_atual' => count($deptos) === 1 ? array_keys($deptos)[0] : '',
            'area_atual' => $areaAtual->id ?? '',
            'setor_atual' => $setorAtual->id ?? '',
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

        $this->load->model('icom_sp_item_model', 'IcomSpItemModel');
        $this->load->model('icom_sp_ligacao_sac_model', 'IcomSpLigacaoSacModel');

        $tipos = $this->IcomSpItemModel::TIPOS;

        $data['atendimentos'] = ['' => 'selecione...'] + $this->IcomSpLigacaoSacModel::TIPOS_ATENDIMENTO;
        $data['tipos_revezamento'] = array_intersect_key($tipos, array_flip([11]));
        $data['tipos_escala'] = array_intersect_key($tipos, array_flip([2, 3, 4, 5, 6, 7]));
        $data['tipos_pausa'] = array_intersect_key($tipos, array_flip([8, 9, 10]));
        $data['tipos_escalonamento'] = array_intersect_key($tipos, array_flip([12]));
        $data['tipos_script'] = $tipos;
        $data['tipos_manual'] = array_intersect_key($tipos, array_flip([1]));

        $estados = $this->db
            ->select('cod_uf, estado')
            ->order_by('estado', 'asc')
            ->get('estados')
            ->result_array();

        $data['estados'] = ['' => 'selecione...'] + array_column($estados, 'estado', 'cod_uf');
        $data['estados2'] = ['' => 'Todos'] + array_column($estados, 'estado', 'cod_uf');

        $this->load->view('icom/recursos_apoio_sp', $data);
    }

    //--------------------------------------------------------------------

    public function import()
    {
        $handle = fopen('arquivos/EMPRESAS_ATENDIDAS_CSV.csv', 'r');

        $label = [
            'data' => 'DATA',
            'nome_responsavel' => 'RESPONSÁVEL',
            'email' => 'EMAIL',
            'nome_empresa' => 'EMPRESA',
            'telefone' => 'TELEFONE',
            'motivo_ligacao' => 'MOTIVO DA LIGAÇÃO',
            'agente_comercial' => 'COMERCIAL',
            'possui_interesse' => 'INTERESSE?',
        ];

        $ordemColunas = array_flip(array_keys($label));

        $this->db->trans_start();

        $x = 0;
        while (($row = fgetcsv($handle, 1850, ';')) !== false) {
            $x++;
            if ($x == 1) {
                if (count(array_filter($row)) == count($label)) {
                    $label = array_combine(array_keys($label), array_filter($row));
                }
                continue;
            }

            $row = array_pad($row, count($label), '');

            $data = [];
            foreach ($ordemColunas as $coluna => $ordem) {
                $data[$coluna] = utf8_encode($row[$ordem]);
            }
            $data['id_empresa'] = 78;
            $data['data'] = date('Y-m-d', strtotime(str_replace('/', '-', trim($data['data']))));
            $data['possui_interesse'] = intval($data['possui_interesse'] === '1');

            $this->db->insert('icom_sp_contatos', $data);
        }

        fclose($handle);

        $this->db->trans_complete();

        echo $this->db->trans_status() === true ? 'Deu certo' : 'Deu errado';
    }
}
