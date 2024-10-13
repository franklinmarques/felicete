<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Apontamento_colaboradores extends MY_Controller
{
    public function ajax_list()
    {
        parse_str($this->input->post('busca'), $busca);

        $sql = "SELECT c.nome,
                       b.depto,
                       b.area,
                       b.setor,
                       c.funcao,
                       c.id AS id_usuario,
                       CONCAT_WS('/', b.depto, b.area, b.setor) AS estrutura,
                       CONCAT_WS('/', c.cargo, c.funcao) AS cargo_funcao,
                       c.cargo, 
                       c.contrato
                FROM st_alocados a
                INNER JOIN st_alocacoes b ON 
                           b.id = a.id_alocacao 
                INNER JOIN usuarios c ON 
                           c.id = a.id_usuario 
                WHERE b.id_empresa = {$this->session->userdata('empresa')} AND 
                      DATE_FORMAT(b.data, '%Y-%m') = '{$busca['ano']}-{$busca['mes']}' AND 
                      b.depto = '{$busca['depto']}' AND 
                      b.area = '{$busca['area']}' AND 
                      b.setor = '{$busca['setor']}'";
        if ($busca['cargo']) {
            $sql .= " AND c.cargo = '{$busca['cargo']}'";
        }
        if ($busca['funcao']) {
            $sql .= " AND c.funcao = '{$busca['funcao']}'";
        }
        $sql .= ' GROUP BY a.id';

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->depto,
                $row->area,
                $row->setor,
                $row->funcao,
                '<a class="btn btn-sm btn-primary" href="' . site_url('st/colaboradores/editar_perfil/' . $row->id_usuario) . '" target="_blank" title="Abre a edição rápida em uma nova aba"><i class="glyphicon glyphicon-pencil"></i> <u>Edição rápida</u></a>
                 <a class="btn btn-sm btn-primary" href="' . site_url('funcionario/editar/' . $row->id_usuario) . '" target="_blank" title="Abre a edição completa em uma nova aba"><i class="glyphicon glyphicon-pencil"></i> <u>Edição completa</u></a>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }
}
