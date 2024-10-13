<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Cursos_disciplinas extends MY_Controller
{
    public function index()
    {
        $this->cursos();
    }

    //--------------------------------------------------------------------

    public function cursos()
    {
        $data = $this->input->get();
        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['indice'] = 0;

        $clientes = $this->db
            ->select('a.id, a.nome')
            ->order_by('a.nome', 'asc')
            ->get('ei_diretorias a')
            ->result();

        $data['clientes'] = array_column($clientes, 'nome', 'id');

        $this->load->view('ei/cursos_disciplinas', $data);
    }

    //--------------------------------------------------------------------

    public function disciplinas()
    {
        $data = $this->input->get();
        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['indice'] = 1;
        $this->load->view('ei/cursos_disciplinas', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_cursos()
    {
        $sql = "SELECT a2.nome AS diretoria,
                       CONCAT(a.id, ' - ', a.nome) AS nome,
                       CONCAT(c.codigo, ' - ', c.nome) AS escola,
                       a.id
                FROM ei_cursos a
                INNER JOIN ei_diretorias a2 ON 
                           a2.id = a.id_diretoria
                LEFT JOIN ei_escolas_cursos b ON 
                          b.id_curso = a.id
                LEFT JOIN ei_escolas c ON 
                          c.id = b.id_escola
                WHERE a.id_empresa = {$this->session->userdata('empresa')}
                ORDER BY a.nome ASC";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->diretoria,
                $row->nome,
                $row->escola,
                '<button class="btn btn-sm btn-info" onclick="editCurso(\'' . $row->id . '\')" title="Editar curso"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteCurso(\'' . $row->id . '\')" title="Excluir curso"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-primary" onclick="nextDisciplina(\'' . $row->id . '\')" title="Disciplinas"><i class="glyphicon glyphicon-list"></i> Disciplinas</button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_disciplinas()
    {
        $post = $this->input->post();

        $sql = "SELECT b.nome AS nome_curso,
                       a.nome,
                       a.qtde_semestres,
                       a.id
                FROM ei_cursos b
                LEFT JOIN ei_disciplinas a
                          ON b.id = a.id_curso
                WHERE b.id_empresa = {$this->session->userdata('empresa')}
                      AND (b.id = '{$post['id_curso']}' OR CHAR_LENGTH('{$post['id_curso']}') = 0)
                ORDER BY a.nome ASC";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            if ($row->id) {
                $data[] = [
                    $row->nome_curso,
                    $row->nome,
                    $row->qtde_semestres,
                    '<button class="btn btn-sm btn-info" onclick="editDisciplina(\'' . $row->id . '\')" title="Editar disciplina"><i class="glyphicon glyphicon-pencil"></i></button>
                     <button class="btn btn-sm btn-danger" onclick="deleteDisciplina(\'' . $row->id . '\')" title="Excluir disciplina"><i class="glyphicon glyphicon-trash"></i></button>',
                ];
            } else {
                $data[] = [
                    $row->nome_curso,
                    '<span class="text-muted">Nenhuma disciplina encontrada</span>',
                    null,
                    '<button class="btn btn-sm btn-info disabled" title="Editar disciplina"><i class="glyphicon glyphicon-pencil"></i></button>
                     <button class="btn btn-sm btn-danger disabled" title="Excluir disciplina"><i class="glyphicon glyphicon-trash"></i></button>',
                ];
            }
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function atualizar_escolas()
    {
        $id = $this->input->post('id');

        $escolas = $this->db
            ->select("a.id, CONCAT(a.codigo, ' - ', a.nome) AS nome", false)
            ->join('ei_diretorias b', 'b.id = a.id_diretoria', 'left')
            ->where('b.id', $id)
            ->order_by('a.codigo', 'asc')
            ->order_by('a.nome', 'asc')
            ->get('ei_escolas a')
            ->result();

        $escolas = array_column($escolas, 'nome', 'id');

        $data['escolas'] = form_multiselect('id_escola[]', $escolas, [], 'id="id_escola" class="demo2" size="8"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_curso()
    {
        $id = $this->input->post('id');

        $data = $this->db
            ->get_where('ei_cursos', ['id' => $id])
            ->row();

        $escolas = $this->db
            ->select('id, nome')
            ->where('id_diretoria', $data->id_diretoria)
            ->get('ei_escolas')
            ->result();

        $escolas = array_column($escolas, 'nome', 'id');

        $idEscolas = $this->db
            ->select('id_escola')
            ->where('id_curso', $id)
            ->get('ei_escolas_cursos')
            ->result_array();

        $escolasVinculadas = array_column($idEscolas, 'id_escola');

        $data->escolas = form_multiselect('id_escola[]', $escolas, $escolasVinculadas, 'id="id_escola" class="demo2" size="8"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_disciplina()
    {
        $data = $this->db
            ->get_where('ei_disciplinas', ['id' => $this->input->post('id')])
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add_curso()
    {
        $data = $this->input->post();

        $cursosExistentes = $this->db
            ->where('id_empresa', $data['id_empresa'])
            ->where('id_diretoria', $data['id_diretoria'])
            ->where('nome', $data['nome'])
            ->get('ei_cursos')
            ->num_rows();
        if ($cursosExistentes > 0) {
            exit(json_encode(['erro' => 'O nome do curso já é utilizado em outro registro do mesmo cliente.']));
        }

        $qtdeCursos = $this->db
            ->where('id_diretoria', $data['id_diretoria'])
            ->where('nome', $data['nome'])
            ->get('ei_cursos')
            ->num_rows();

        if ($qtdeCursos) {
            exit(json_encode(['erro' => "Este curso já existe e se encontra cadastrado em outras unidades. \nPara cadastrá-lo em uma nova unidade, basta editar o curso e relacionar a nova unidade desejada."]));
        }

        $idEscolas = $this->input->post('id_escola');
        if (empty($idEscolas)) {
            $idEscolas = [];
        }
        unset($data['id_escola']);
        $status = $this->db->insert('ei_cursos', $data);

        if ($status) {
            $idCurso = $this->db->insert_id();
            $data2 = [];
            foreach ($idEscolas as $idEscola) {
                $data2[] = ['id_escola' => $idEscola, 'id_curso' => $idCurso];
            }
            if ($data2) {
                $this->db->insert_batch('ei_escolas_cursos', $data2);
            }
        }

        echo json_encode(['status' => $status]);
    }

    //--------------------------------------------------------------------

    public function ajax_add_disciplina()
    {
        $data = $this->input->post();
        if (strlen($data['qtde_semestres']) == 0) {
            $data['qtde_semestres'] = null;
        }
        $status = $this->db->insert('ei_disciplinas', $data);
        echo json_encode(['status' => $status]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_curso()
    {
        $data = $this->input->post();
        $id = $this->input->post('id');
        $idEscolas = $this->input->post('id_escola');
        if (empty($idEscolas)) {
            $idEscolas = [];
        }

        $cursosExistentes = $this->db
            ->where('id_empresa', $this->input->post('id_empresa'))
            ->where('id_diretoria', $this->input->post('id_diretoria'))
            ->where('nome', $this->input->post('nome'))
            ->where('id !=', $id)
            ->get('ei_cursos')
            ->num_rows();
        if ($cursosExistentes > 0) {
            exit(json_encode(['erro' => 'O nome do curso já é utilizado em outro registro do mesmo cliente.']));
        }

        unset($data['id'], $data['id_escola']);

        $escolasCursos = $this->db
            ->select('id, id_escola')
            ->where('id_curso', $id)
            ->get('ei_escolas_cursos')
            ->result();

        $escolasCursos = array_column($escolasCursos, 'id_escola', 'id');

        $this->db->trans_start();
        $this->db->update('ei_cursos', $data, ['id' => $id]);

        foreach ($escolasCursos as $idEscolaCurso => $escolaCurso) {
            if (!in_array($escolaCurso, $idEscolas)) {
                $this->db->delete('ei_escolas_cursos', ['id' => $idEscolaCurso]);
            }
        }
        foreach ($idEscolas as $idEscola) {
            $data2 = ['id_curso' => $id, 'id_escola' => $idEscola];
            $where = array_search($idEscola, $escolasCursos);

            if ($where !== false) {
                $this->db->update('ei_escolas_cursos', $data2, ['id' => $where]);
            } else {
                $this->db->insert('ei_escolas_cursos', $data2);
            }
        }

        $this->db->trans_complete();
        $status = $this->db->trans_status();

        echo json_encode(['status' => $status]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_disciplina()
    {
        $data = $this->input->post();
        if (strlen($data['qtde_semestres']) == 0) {
            $data['qtde_semestres'] = null;
        }
        $id = $this->input->post('id');
        unset($data['id']);
        $status = $this->db->update('ei_disciplinas', $data, ['id' => $id]);

        echo json_encode(['status' => $status]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_curso()
    {
        $status = $this->db->delete('ei_cursos', ['id' => $this->input->post('id')]);
        echo json_encode(['status' => $status]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_disciplina()
    {
        $status = $this->db->delete('ei_disciplinas', ['id' => $this->input->post('id')]);
        echo json_encode(['status' => $status]);
    }

    //--------------------------------------------------------------------

    /*
    * --------------------------------------------------------------------------
    * Callbacks
    * --------------------------------------------------------------------------
    */

    //--------------------------------------------------------------------

    public function pdf_curso()
    {
        $empresa = $this->session->userdata('empresa');
        $this->load->library('m_pdf');

        $stylesheet = 'table { font-size: 12px; } ';
        $stylesheet .= 'table tr th, table tr td { border: 1px solid #fff; } ';
        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);

        $usuario = $this->db
            ->select('foto, foto_descricao')
            ->get_where('usuarios', ['id' => $empresa])
            ->row();

        $order = $this->input->get('order');
        $search = $this->input->get('search');

        $qb = $this->db
            ->select("CONCAT(a.id, ' - ', a.nome) AS nome", false)
            ->select('a2.nome AS diretoria', false)
            ->select("CONCAT(c.codigo, ' - ', c.nome) AS escola", false)
            ->join('ei_diretorias a2', 'a2.id = a.id_diretoria')
            ->join('ei_escolas_cursos b', 'b.id_curso = a.id', 'left')
            ->join('ei_escolas c', 'c.id = b.id_escola', 'left')
            ->where('a.id_empresa', $empresa);
        if ($search) {
            $qb->group_start()
                ->like('a.id', $search)
                ->or_like('a.nome', $search)
                ->or_like('a2.nome', $search)
                ->or_like('c.codigo', $search)
                ->or_like('c.nome', $search)
                ->group_end();
        }
        $subquery = $qb->get_compiled_select('ei_cursos a');

        $sql = "SELECT s.diretoria,
                       s.nome,
                       s.escola
                FROM ($subquery) s";
        $orderBy = [];
        foreach ($order as $value) {
            $orderBy[] = $value[0] . ' ' . strtoupper($value[1]);
        }
        if ($orderBy) {
            $sql .= ' ORDER BY ' . implode(', ', $orderBy);
        }

        $data = $this->db->query($sql)->result_array();

        $cabecalho = '<table style="width: 100%;">
            <thead>
            <tr>
                <td>
                    <img src="' . base_url('imagens/usuarios/' . $usuario->foto) . '" alt=""
                         style="height: auto; width: auto; max-height: 60px; max-width:94px; float: left; vertical-align: middle; padding: 0 10px 5px 0;">
                </td>
                <td style="vertical-align: top; width: 100%;">
                    <p>
                        <img src="' . base_url('imagens/usuarios/' . $usuario->foto_descricao) . '" alt=""
                             style="height: auto; width: auto; max-height: 92px; max-width: 508px; float: left; vertical-align: middle; padding: 0 10px 5px 5px;">
                    </p>
                </td>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td colspan="2" style="text-align: center; border-top: 5px solid #ddd; border-bottom: 2px solid #ddd; padding:5px 5px 12px;">
                    <h1 style="font-weight: bold;">LISTA DE CURSOS</h1>
                </td>
            </tr>
            </tbody>
        </table>
        <br><br>';

        $table = [['Área/cliente', 'Curso', 'Unidade de ensino']];
        foreach ($data as $row) {
            $table[] = $row;
        }
        $this->load->library('table');

        $html = $cabecalho . $this->table->generate($table);

        $this->m_pdf->pdf->writeHTML($html);

        $this->m_pdf->pdf->Output('EI_cursos.pdf', 'D');
    }
}
