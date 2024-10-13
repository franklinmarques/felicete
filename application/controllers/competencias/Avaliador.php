<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Avaliador extends MY_Controller
{
    public function index()
    {
        $data['id_usuario'] = $this->session->userdata('id');

        $this->load->view('competencias/avaliador_avaliacao', $data);
    }

    //--------------------------------------------------------------------

    public function avaliados()
    {
        $data['id_avaliacao'] = $this->uri->rsegment(3);
        $data['id_usuario'] = $this->session->userdata('id');

        $this->load->view('competencias/avaliador_avaliados', $data);
    }

    //--------------------------------------------------------------------

    public function tipo()
    {
        $data['id_usuario'] = $this->session->userdata('id');
        $data['id_avaliado'] = $this->uri->rsegment(3);
        $data['tipo_competencia'] = $this->uri->rsegment(4);
        $stringCompetencia = ($data['tipo_competencia'] == 1) ? 'técnica' : 'comportamental';

        $data['stringCompetencia'] = $stringCompetencia;

        $this->load->view('competencias/avaliador_tipo', $data);
    }

    //--------------------------------------------------------------------

    public function dimensao()
    {
        $variaveis['id_avaliado'] = $this->uri->rsegment(3, 0);
        $variaveis['id_competencia'] = $this->uri->rsegment(4, 0);

        $row = $this->db
            ->select('id')
            ->where('id_avaliado', $variaveis['id_avaliado'])
            ->where('id_usuario', $this->session->userdata('id'))
            ->get('competencias_avaliadores')
            ->row();

        $variaveis['id_avaliador'] = $row->id;

        $row2 = $this->db
            ->select('a.nome AS competencia, b.cargo', false)
            ->join('cargos b', 'b.id = a.id_cargo')
            ->where('a.id', $variaveis['id_competencia'])
            ->get('cargos_competencias a')
            ->row();

        $variaveis['nome_cargo'] = $row2->cargo;
        $variaveis['nome_competencia'] = $row2->competencia;

        $this->load->view('competencias/avaliador_dimensao', $variaveis);
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $id = null)
    {
        $sql = "SELECT a.nome, 
                       CONCAT_WS('/', b.cargo, b.funcao) AS cargo_funcao, 
                       CONCAT(a.data_inicio, a.data_termino) AS datas,
                       c.id_competencia,
                       DATE_FORMAT(a.data_inicio, '%d/%m/%Y') AS data_inicio_de,
                       DATE_FORMAT(a.data_termino, '%d/%m/%Y') AS data_termino_de
                FROM competencias a 
                INNER JOIN cargos b ON 
                           b.id = a.id_cargo 
                INNER JOIN competencias_avaliados c ON 
                           c.id_competencia = a.id 
                INNER JOIN competencias_avaliadores d ON 
                           d.id_avaliado = c.id 
                WHERE d.id_usuario = '$id' AND
                      NOW() BETWEEN a.data_inicio AND a.data_termino
                GROUP BY a.id";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $realizarAvaliacao = $this->agent->is_mobile() ? '' : ' Realizar avaliação';

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->cargo_funcao,
                implode(' a ', array_filter([$row->data_inicio_de, $row->data_termino_de])),
                '<a class="btn btn-sm btn-success" href="' . site_url('competencias/avaliador/avaliados/' . $row->id_competencia) . '" title="Realizar avaliacao de competências" ><i class="glyphicon glyphicon-plus"></i>' . $realizarAvaliacao . '</a>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_avaliados(string $idCompetencia = null, string $idUsuario = null)
    {
        $sql = "SELECT d.nome, 
                       CONCAT_WS('/', d.cargo, d.funcao) AS cargo_funcao,
                       c.id 
                FROM competencias_avaliadores a 
                INNER JOIN usuarios b ON 
                           b.id = a.id_usuario 
                INNER JOIN competencias_avaliados c ON 
                           c.id = a.id_avaliado 
                INNER JOIN usuarios d ON 
                           d.id = c.id_usuario 
                INNER JOIN competencias e ON 
                           e.id = c.id_competencia
                WHERE b.id = '$idUsuario' AND 
                      e.id = '$idCompetencia' AND
                      NOW() BETWEEN e.data_inicio AND e.data_termino";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $compTecnicas = $this->agent->is_mobile() ? 'Ct' : 'C. Técnicas';
        $compComportamentais = $this->agent->is_mobile() ? 'Cc' : 'C. Comportamentais';

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->cargo_funcao,
                '<a class="btn btn-sm btn-primary" href="' . site_url('competencias/avaliador/tipo/' . $row->id . '/1') . '" title="Competências técnicas" ><i class="glyphicon glyphicon-check"></i> ' . $compTecnicas . '</a>
                 <a class="btn btn-sm btn-primary" href="' . site_url('competencias/avaliador/tipo/' . $row->id . '/2') . '" title="Competências comportamentais" ><i class="glyphicon glyphicon-check"></i> ' . $compComportamentais . '</a>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_tipo(string $idUsuario = null, string $idAvaliado = null, string $tipoCompetencia = '')
    {
        $tipo = $tipoCompetencia === '1' ? 'T' : ($tipoCompetencia === '2' ? 'C' : '');

        $sql = "SELECT a.nome, 
                       (CASE WHEN g.id IS NOT NULL 
                             THEN 'Avaliado' 
                             ELSE 'Avaliar' END) AS status,
                       a.id
                FROM cargos_competencias a 
                INNER JOIN cargos_dimensoes b ON 
                           b.cargo_competencia = a.id 
                INNER JOIN cargos c ON 
                           c.id = a.id_cargo
                INNER JOIN competencias d ON 
                           d.id_cargo = c.id
                INNER JOIN competencias_avaliados e ON 
                           e.id_competencia = d.id
                INNER JOIN competencias_avaliadores f ON
                           f.id_avaliado = e.id
                LEFT JOIN competencias_resultados g ON 
                          g.cargo_dimensao = b.id AND 
                          g.id_avaliador = f.id
                WHERE a.tipo_competencia = '$tipo' AND
                      NOW() BETWEEN d.data_inicio AND d.data_termino AND 
                      f.id_avaliado = '$idAvaliado' AND 
                      f.id_usuario = '$idUsuario'
                GROUP BY a.id";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $avaliarDimensao = $this->agent->is_mobile() ? '' : ' Avaliar dimensão';

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->status,
                '<a class="btn btn-sm btn-primary" href="' . site_url('competencias/avaliador/dimensao/' . $idAvaliado . '/' . $row->id) . '" title="Avaliar Dimensao"><i class="glyphicon glyphicon-check"></i> ' . $avaliarDimensao . '</a>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_dimensao(string $idAvaliador = null, string $idCompetencia = null)
    {
        $sql = "SELECT a.nome, 
                       a.peso,
                       g.nivel, 
                       g.atitude, 
                       (((CAST(a.peso AS DECIMAL) / 100) * g.nivel) * (g.atitude / 100)) AS indice,
                       g.id, 
                       a.id AS cargo_dimensao
                FROM cargos_dimensoes a 
                INNER JOIN cargos_competencias b ON 
                           b.id = a.cargo_competencia 
                INNER JOIN cargos c ON 
                           c.id = b.id_cargo
                INNER JOIN competencias d ON 
                           d.id_cargo = c.id
                INNER JOIN competencias_avaliados e ON 
                           e.id_competencia = d.id
                INNER JOIN competencias_avaliadores f ON
                           f.id_avaliado = e.id
                LEFT JOIN competencias_resultados g ON 
                          g.cargo_dimensao = a.id AND 
                          g.id_avaliador = f.id
                WHERE b.id = '$idCompetencia' AND 
                      NOW() BETWEEN d.data_inicio AND d.data_termino AND
                      f.id = '$idAvaliador'";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            if ($row->id) {
                $btn = '<button class="btn btn-sm btn-success btn-block" title="Reavaliar" onclick="editAvaliadorDimensao(\'' . $row->cargo_dimensao . '\', \'' . $row->id . '\')"><i class="glyphicon glyphicon-check"></i></button>';
            } else {
                $btn = '<button class="btn btn-sm btn-primary btn-block" title="Realizar avaliação" onclick="editAvaliadorDimensao(\'' . $row->cargo_dimensao . '\')"><i class="glyphicon glyphicon-edit"></i></button>';
            }
            $data[] = [
                $row->nome,
                $row->peso,
                $row->nivel,
                $row->atitude,
                $row->indice ? round($row->indice, 3) : $row->indice,
                $btn,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $id = $this->input->post('id');
        $cargoDimensao = $this->input->post('cargo_dimensao');

        $qb = $this->db
            ->select('a.id AS cargo_dimensao, a.nome, b.id, b.nivel, b.atitude');
        if ($id) {
            $qb->join('competencias_resultados b', "b.cargo_dimensao = a.id and b.id = '$id'", 'left');
        } else {
            $qb->join('competencias_resultados b', 'b.cargo_dimensao = a.id and b.id is null', 'left');
        }
        $data = $qb
            ->where('a.id', $cargoDimensao)
            ->get('cargos_dimensoes a')
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $data = $this->input->post();
        if ($data['nivel'] === '') {
            $data['nivel'] = null;
        }
        if ($data['atitude'] === '') {
            $data['atitude'] = null;
        }
        if ($data['id']) {
            $this->db->update('competencias_resultados', $data, ['id' => $data['id']]);
        } else {
            $this->db->insert('competencias_resultados', $data);
        }

        echo json_encode(['status' => true]);
    }
}
