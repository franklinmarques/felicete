<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Pilulas_conhecimento extends MY_Controller
{
    public function index()
    {
        $idEmpresa = $this->session->userdata('empresa');

        $areas = $this->db
            ->order_by('nome', 'asc')
            ->get('ead_pilulas_conhecimento_areas')
            ->result();

        $cursos = $this->db
            ->where('id_empresa', $idEmpresa)
            ->order_by('nome', 'asc')
            ->get('ead_cursos')
            ->result();

        $deptos = $this->db
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result();

        $usuarios = $this->db
            ->where('id_empresa', $idEmpresa)
            ->where('tipo', 'funcionario')
            ->where('status', 1)
            ->order_by('nome', 'asc')
            ->get('usuarios')
            ->result();

        $data = [
            'id_empresa' => $idEmpresa,
            'areas' => ['' => 'selecione...'] + array_column($areas, 'nome', 'id'),
            'cursos' => ['' => 'selecione...'] + array_column($cursos, 'nome', 'id'),
            'deptos' => ['' => 'Todos'] + array_column($deptos, 'nome', 'id'),
            'usuarios' => array_column($usuarios, 'nome', 'id'),
        ];

        $this->load->view('ead/pilulas_conhecimento', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $empresa = $this->session->userdata('empresa');

        $qb = $this->db
            ->select('c.nome AS area_conhecimento, b.nome AS curso')
            ->select("(CASE a.publico WHEN 1 THEN 'Aberto' ELSE 'Fechado' END) AS tipo", false)
            ->select("GROUP_CONCAT(e.nome ORDER BY e.nome SEPARATOR '<br>') AS usuarios, a.id", false)
            ->join('ead_cursos b', 'b.id = a.id_curso')
            ->join('ead_pilulas_conhecimento_areas c', 'c.id = a.id_pilula_conhecimento_area', 'left')
            ->join('ead_pilulas_conhecimento_colaboradores d', 'd.id_pilula_conhecimento = a.id', 'left')
            ->join('usuarios e', 'e.id = d.id_usuario', 'left');
        if ($empresa) {
            $qb->where('a.id_empresa', $empresa);
        }
        $query = $qb
            ->group_by('a.id')
            ->get('ead_pilulas_conhecimento a');

        $config = [
            'search' => ['area_conhecimento', 'curso', 'usuarios'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->area_conhecimento,
                $row->curso,
                $row->tipo,
                $row->usuarios,
                '<button class="btn btn-sm btn-info" onclick="editPilula(\'' . $row->id . '\')" title="Editar MIF"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deletePilula(\'' . $row->id . '\')" title="Excluir MIF"><i class="glyphicon glyphicon-trash"></i></button>',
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
            ->get_where('ead_pilulas_conhecimento', ['id' => $id])
            ->row();

        $usuarios = $this->db
            ->select('id_usuario')
            ->where('id_pilula_conhecimento', $id)
            ->get('ead_pilulas_conhecimento_colaboradores')
            ->result();

        $data->usuarios = array_column($usuarios, 'id_usuario');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function montar_estrutura()
    {
        $idDepto = $this->input->post('id_depto');
        $idArea = $this->input->post('id_area');
        $idSetor = $this->input->post('id_setor');
        if (empty($idDepto)) {
            $idArea = '';
        }
        if (empty($idArea)) {
            $idSetor = '';
        }
        $usuariosSelecionados = $this->input->post('usuarios_selecionados');
        if (empty($usuariosSelecionados)) {
            $usuariosSelecionados = [0];
        }
        $strUusuariosSelecionados = implode(',', $usuariosSelecionados);

        $areas = $this->db
            ->where('id_departamento', $idDepto)
            ->order_by('nome', 'asc')
            ->get('empresa_areas')
            ->result();

        $areas = ['' => 'Todas'] + array_column($areas, 'nome', 'id');

        $setores = $this->db
            ->where('id_area', $idArea)
            ->order_by('nome', 'asc')
            ->get('empresa_setores')
            ->result();

        $setores = ['' => 'Todos'] + array_column($setores, 'nome', 'id');

        $sql = "SELECT a.id, a.nome FROM usuarios a
                LEFT JOIN empresa_departamentos b ON b.id = a.id_depto
                LEFT JOIN empresa_areas c ON c.id = a.id_area
                LEFT JOIN empresa_setores d ON d.id = a.id_setor
                WHERE a.id_empresa = '{$this->session->userdata('empresa')}' AND 
                      a.tipo = 'funcionario' AND 
                      a.status = 1 AND
                      a.id NOT IN ($strUusuariosSelecionados) AND
                      ((a.id_depto = '$idDepto' OR CHAR_LENGTH('$idDepto') = 0) AND
                       (a.id_area = '$idArea' OR CHAR_LENGTH('$idArea') = 0) AND
                       (a.id_setor = '$idSetor' OR CHAR_LENGTH('$idSetor') = 0))
                UNION 
                SELECT e.id, e.nome FROM usuarios e
                WHERE e.id_empresa = '{$this->session->userdata('empresa')}' AND 
                      e.tipo = 'funcionario' AND 
                      e.status = 1 AND 
                      e.id IN ($strUusuariosSelecionados)
                ORDER BY nome ASC";
        $usuarios = array_column($this->db->query($sql)->result(), 'nome', 'id');

        $data = [
            'area' => form_dropdown('', $areas, $idArea),
            'setor' => form_dropdown('', $setores, $idSetor),
            'usuarios' => form_multiselect('', $usuarios, $usuariosSelecionados),
        ];

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();
        $usuarios = $data['id_usuario'] ?? [];
        unset($data['id_usuario']);

        $this->db->trans_start();

        $this->db->insert('ead_pilulas_conhecimento', $data);

        if (count($usuarios) > 0) {
            $idPilula = $this->db->insert_id();
            $data2 = [];

            foreach ($usuarios as $usuario) {
                $data2[] = [
                    'id_pilula_conhecimento' => $idPilula,
                    'id_usuario' => $usuario,
                ];
            }

            $this->db->insert_batch('ead_pilulas_conhecimento_colaboradores', $data2);
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->input->post();
        $usuarios = $data['id_usuario'] ?? [];
        $idPilula = $data['id'];
        unset($data['id'], $data['id_usuario']);

        $this->db->trans_start();

        $this->db->update('ead_pilulas_conhecimento', $data, ['id' => $idPilula]);

        $this->db
            ->where('id_pilula_conhecimento', $idPilula)
            ->where_not_in('id_usuario', $usuarios + [0])
            ->delete('ead_pilulas_conhecimento_colaboradores');

        $usuariosCadastrados = $this->db
            ->where('id_pilula_conhecimento', $idPilula)
            ->get('ead_pilulas_conhecimento_colaboradores')
            ->result();

        $usuariosCadastrados = array_column($usuariosCadastrados, 'id_usuario');

        $usuarios = array_diff($usuarios, $usuariosCadastrados);

        if (count($usuarios) > 0) {
            $data2 = [];

            foreach ($usuarios as $usuario) {
                $data2[] = [
                    'id_pilula_conhecimento' => $idPilula,
                    'id_usuario' => $usuario,
                ];
            }

            $this->db->insert_batch('ead_pilulas_conhecimento_colaboradores', $data2);
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $id = $this->input->post('id');

        $this->db->trans_start();
        $this->db->delete('ead_pilulas_conhecimento', ['id' => $id]);
        $this->db->trans_complete();
        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }
}
