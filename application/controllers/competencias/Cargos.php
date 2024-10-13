<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Cargos extends MY_Controller
{
    public function index()
    {
        $data['id_usuario'] = $this->session->userdata('id');
        $data['cargo'] = $this->getCargos();
        $data['funcao'] = $this->getFuncoes();

        $this->load->view('competencias/cargos', $data);
    }

    //--------------------------------------------------------------------

    private function getCargos(): array
    {
        $qb = $this->db
            ->select('DISTINCT(cargo) AS cargo');
        if ($this->session->userdata('tipo') != 'administrador') {
            $qb->where('id_empresa', $this->session->userdata('empresa'));
        }
        $rows = $qb
            ->where('CHAR_LENGTH(cargo) > 0')
            ->order_by('cargo', 'asc')
            ->get('usuarios')
            ->result_array();

        return ['' => 'selecione...'] + array_column($rows, 'cargo', 'cargo');
    }

    //--------------------------------------------------------------------

    private function getFuncoes(string $cargo = null): array
    {
        $qb = $this->db
            ->select('DISTINCT(funcao), cargo');
        if ($this->session->userdata('tipo') != 'administrador') {
            $qb->where('id_empresa', $this->session->userdata('empresa'));
        }
        if ($cargo) {
            $qb->where('cargo', $cargo);
        }
        $rows = $qb
            ->where('CHAR_LENGTH(funcao) > 0')
            ->order_by('funcao', 'asc')
            ->get('usuarios')
            ->result_array();

        return ['' => 'selecione...'] + array_column($rows, 'funcao', 'funcao');
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $id = null)
    {
        $NCTf = "round(
                    (select sum(round(( CAST(b.peso AS DECIMAL) / 100 ) * 
                        (select sum(( ( CAST(c.peso AS DECIMAL) / 100) * c.nivel ) * ( c.atitude / 100)) as rowdc 
                        from cargos_dimensoes c 
                        where c.cargo_competencia = b.id), 3)) as rowSomarCompetencias
                    from cargos_competencias b 
                    where b.tipo_competencia = 'T' and b.id_cargo = a.id), 3)";

        $NCCf = "round(
                    (select sum(round(( CAST(e.peso AS DECIMAL) / 100 ) * 
                        (select sum(( ( CAST(f.peso AS DECIMAL) / 100) * f.nivel ) * ( f.atitude / 100)) as rowdc 
                        from cargos_dimensoes f 
                        where f.cargo_competencia = e.id), 3)) as rowSomarCompetencias
                    from cargos_competencias e 
                    where e.tipo_competencia = 'C' and e.id_cargo = a.id), 3)";

        $IDcf = "round((($NCTf * (a.peso_competencias_tecnicas / 100)) + ($NCCf * (a.peso_competencias_comportamentais / 100))), 3)";

        $sql = "SELECT CONCAT_WS('/', trim(a.cargo), trim(a.funcao)) AS nome, 
                       $NCTf as NCTf,
                       a.peso_competencias_tecnicas, 
                       $NCCf as NCCf,
                       a.peso_competencias_comportamentais,
                       $IDcf as IDcf,
                       a.id
                FROM cargos a
                WHERE a.id_empresa = '$id'";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                str_replace('.', ',', round($row->NCTf, 3)),
                intval($row->peso_competencias_tecnicas),
                str_replace('.', ',', round($row->NCCf, 3)),
                intval($row->peso_competencias_comportamentais),
                str_replace('.', ',', round($row->IDcf, 3)),
                '<button class="btn btn-sm btn-info" title="Editar" onclick="editCargo(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteCargo(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                 <a class="btn btn-sm btn-primary" href="' . site_url('competencias/tipo/tecnica/' . $row->id) . '" title="Competências técnicas">CT</a>
                 <a class="btn btn-sm btn-primary" href="' . site_url('competencias/tipo/comportamental/' . $row->id) . '" title="Competências comportamentais">CC</a>
                 <a class="btn btn-sm btn-primary" href="' . site_url('competencias/cargos/mapeamento/' . $row->id) . '" title="Visualizar mapeamento de competências"><i class="glyphicon glyphicon-list-alt"></i> Visualizar</a>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_funcoes()
    {
        $cargo = $this->input->post('cargo');
        $options = $this->getFuncoes($cargo);
        $funcao = form_dropdown('funcao', $options, '', 'id="funcao" class="form-control"');

        echo json_encode(['funcao' => $funcao]);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $data = $this->db->get_where('cargos', ['id' => $this->input->post('id')])->row();
        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();
        if ($data['peso_competencias_tecnicas'] + $data['peso_competencias_comportamentais'] > 100) {
            exit('A soma dos pesos deve ser igual a 100');
        }
        $this->db->insert('cargos', $data);

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->input->post();
        if ($data['peso_competencias_tecnicas'] + $data['peso_competencias_comportamentais'] > 100) {
            exit('A soma dos pesos deve ser igual a 100');
        }
        $this->db->update('cargos', $data, ['id' => $data['id']]);

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->db->delete('cargos', ['id' => $this->input->post('id')]);

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function mapeamento(string $id = null, ?bool $pdf = false)
    {
        $data['empresa'] = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $NCTf = "round(
                    (select sum(round(( CAST(b.peso AS DECIMAL) / 100 ) * 
                        (select sum(( ( CAST(c.peso AS DECIMAL) / 100) * c.nivel ) * ( c.atitude / 100)) as rowdc 
                        from cargos_dimensoes c 
                        where c.cargo_competencia = b.id), 3)) as rowSomarCompetencias
                    from cargos_competencias b 
                    where b.tipo_competencia = 'T' and b.id_cargo = a.id), 3)";

        $NCCf = "round(
                    (select sum(round(( CAST(e.peso AS DECIMAL) / 100 ) * 
                        (select sum(( ( CAST(f.peso AS DECIMAL) / 100) * f.nivel ) * ( f.atitude / 100)) as rowdc 
                        from cargos_dimensoes f 
                        where f.cargo_competencia = e.id), 3)) as rowSomarCompetencias
                    from cargos_competencias e 
                    where e.tipo_competencia = 'C' and e.id_cargo = a.id), 3)";

        $IDcf = "round((($NCTf * ( a.peso_competencias_tecnicas / 100 )) + ($NCCf * (a.peso_competencias_comportamentais / 100 ))), 3)";

        $sql = "SELECT a.id, 
                       CONCAT_WS('/', a.cargo, a.funcao) AS cargo_funcao, 
                       $NCTf as NCTf,
                       a.peso_competencias_tecnicas, 
                       $NCCf as NCCf,
                       a.peso_competencias_comportamentais,
                       $IDcf as IDcf 
                FROM cargos a 
                WHERE a.id = '$id'";
        $cargo = $this->db->query($sql)->row();

        $data['cargo_funcao'] = $cargo->cargo_funcao;
        $data['nctf'] = round($cargo->NCTf, 3);
        $data['peso_ct'] = intval($cargo->peso_competencias_tecnicas);
        $data['nccf'] = round($cargo->NCCf, 3);
        $data['peso_cc'] = intval($cargo->peso_competencias_comportamentais);
        $data['idcf'] = round($cargo->IDcf, 3);

        $data['data_atual'] = date('d/m/Y');
        $data['is_pdf'] = $pdf;

        $sql2 = "SELECT a.id, 
                        a.nome, 
                        a.tipo_competencia 
                 FROM cargos_competencias a 
                 INNER JOIN cargos b ON 
                            b.id = a.id_cargo 
                 WHERE a.id_cargo = '$cargo->id'";
        $rows = $this->db->query($sql2)->result();
        $data['ct'] = [];
        $data['cc'] = [];

        foreach ($rows as $row) {
            $sql = "SELECT a.nome, 
                           a.peso, 
                           a.nivel, 
                           a.atitude, 
                           round((((CAST(a.peso AS DECIMAL) / 100) * a.nivel) * (a.atitude / 100)), 3) AS indice 
                    FROM cargos_dimensoes a 
                    INNER JOIN cargos_competencias b ON 
                               b.id = a.cargo_competencia 
                    WHERE a.cargo_competencia = '$row->id'";
            $dimensao = $this->db->query($sql)->result();

            if ($row->tipo_competencia == 'T') {
                $data['ct'][] = ['nome' => $row->nome, 'dimensao' => $dimensao];
            } elseif ($row->tipo_competencia == 'C') {
                $data['cc'][] = ['nome' => $row->nome, 'dimensao' => $dimensao];
            }
        }

        if ($pdf) {
            return $this->load->view('competencias/pdf_mapeamento', $data, true);
        }
        $this->load->view('competencias/mapeamento', $data);
    }

    //--------------------------------------------------------------------

    public function pdf_mapeamento(string $id = null)
    {
        $this->load->library('m_pdf');

        $stylesheet = 'table.cargo thead th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= 'table.cargo tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= 'table.cargo tbody td { font-size: 12px; padding: 5px; } ';
        $stylesheet .= 'table.cargo tbody td div { background-color: #d9edf7; } ';

        $stylesheet .= 'table.competencias thead th { font-size: 12px; padding: 5px; background-color: #f5f5f5; } ';
        $stylesheet .= 'table.competencias thead tr:nth-child(1) th { background-color: #dff0d8; } ';
        $stylesheet .= 'table.competencias tbody td { font-size: 12px; padding: 5px; text-align: right; } ';
        $stylesheet .= 'table.competencias tbody td:nth-child(1) { text-align: left; }';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->mapeamento($id, true));

        $this->db->select("CONCAT_WS('_-_', cargo, funcao) AS cargo_funcao", false);
        $cargo = $this->db->get_where('cargos', ['id' => $id])->row();

        $this->m_pdf->pdf->Output("MC - $cargo->cargo_funcao.pdf", 'D');
    }
}
