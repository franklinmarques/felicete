<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recrutamento_questoes extends MY_Controller
{
    public function index()
    {
        $this->gerenciar();
    }

    //--------------------------------------------------------------------

    public function gerenciar(string $id = null)
    {
        if (empty($id)) {
            $id = $this->uri->rsegment(3);
        }

        $data['id_usuario'] = $this->session->userdata('id');
        $data['id_empresa'] = $this->session->userdata('empresa');

        $recrutamento = $this->db
            ->get_where('recrutamento_modelos', ['id' => $id])
            ->row();

        $data['id_modelo'] = $recrutamento->id ?? null;
        $data['tipo'] = $recrutamento->tipo ?? null;
        $data['modelo'] = $recrutamento->nome ?? null;

        $this->load->view('recrutamento_questoes', $data);
    }

    //--------------------------------------------------------------------

    public function texto(string $id = null)
    {
        if (empty($id)) {
            $id = $this->uri->rsegment(3);
        }

        $data['id_usuario'] = $this->session->userdata('id');

        $data = $this->db
            ->select('a.id AS id_modelo, a.nome, a.tipo, b.id, b.pergunta')
            ->join('recrutamento_perguntas b', 'b.id_modelo = a.id', 'left')
            ->where('a.id', $id)
            ->where("(a.tipo = 'D' OR a.tipo = 'I')")
            ->get('recrutamento_modelos a')
            ->row();

        $this->load->view('recrutamento_texto', $data);
    }

    //--------------------------------------------------------------------

    public function eneagrama(string $id = null)
    {
        if (empty($id)) {
            $id = $this->uri->rsegment(3);
        }

        $data['id_usuario'] = $this->session->userdata('id');

        $data = $this->db
            ->select('a.id AS id_modelo, a.nome AS modelo, a.tipo, b.id, b.pergunta')
            ->join('recrutamento_perguntas b', 'b.id_modelo = a.id', 'left')
            ->where('a.id', $id)
            ->where('a.tipo', 'C')
            ->get('recrutamento_modelos a')
            ->row();

        $this->load->view('recrutamento_eneagrama', $data);
    }

    //--------------------------------------------------------------------

    public function jung(string $id = null)
    {
        if (empty($id)) {
            $id = $this->uri->rsegment(3);
        }

        $data['id_usuario'] = $this->session->userdata('id');

        $data = $this->db
            ->select('a.id AS id_modelo, a.nome AS modelo, a.tipo, b.id, b.pergunta')
            ->join('recrutamento_perguntas b', 'b.id_modelo = a.id', 'left')
            ->where('a.id', $id)
            ->where('a.tipo', 'J')
            ->get('recrutamento_modelos a')
            ->row();

        $this->load->view('recrutamento_jung', $data);
    }

    //--------------------------------------------------------------------

    public function lifo(string $id = null)
    {
        if (empty($id)) {
            $id = $this->uri->rsegment(3);
        }

        $data['id_usuario'] = $this->session->userdata('id');

        $data = $this->db
            ->select('a.id AS id_modelo, a.nome AS modelo, a.tipo, b.id, b.pergunta')
            ->join('recrutamento_perguntas b', 'b.id_modelo = a.id', 'left')
            ->where('a.id', $id)
            ->where('a.tipo', 'O')
            ->get('recrutamento_modelos a')
            ->row();

        $this->load->view('recrutamento_lifo', $data);
    }

    //--------------------------------------------------------------------

    public function entrevistas(string $id = null)
    {
        if (empty($id)) {
            $id = $this->uri->rsegment(3);
        }

        $empresa = $this->session->userdata('empresa');
        $data['id_usuario'] = $this->session->userdata('id');

        $rowsCargo = $this->db
            ->select('DISTINCT(cargo) AS nome', false)
            ->where('id_empresa', $empresa)
            ->where('CHAR_LENGTH(funcao) >', 0)
            ->order_by('cargo', 'asc')
            ->get('cargos')
            ->result();

        $data['cargo'] = ['' => 'selecione...'];
        foreach ($rowsCargo as $rowCargo) {
            $data['cargo'][$rowCargo->nome] = $rowCargo->nome;
        }

        $rowsFuncao = $this->db
            ->select('DISTINCT(funcao) AS nome', false)
            ->where('id_empresa', $empresa)
            ->where('CHAR_LENGTH(funcao) >', 0)
            ->order_by('funcao', 'asc')
            ->get('cargos')
            ->result();

        $data['funcao'] = ['' => 'selecione...'];
        foreach ($rowsFuncao as $rowFuncao) {
            $data['funcao'][$rowFuncao->nome] = $rowFuncao->nome;
        }

        $rowsCompetencia = $this->db
            ->select('a.id, a.nome')
            ->join('cargos b', 'b.id = a.id_cargo')
            ->where('a.id_empresa', $empresa)
            ->order_by('a.nome', 'asc')
            ->get('competencias a')
            ->result();

        $data['id_competencia'] = ['' => 'selecione...'];
        foreach ($rowsCompetencia as $rowCompetencia) {
            $data['id_competencia'][$rowCompetencia->id] = $rowCompetencia->nome;
        }

        $data['row'] = $this->db
            ->select('a.id AS id_modelo, a.nome AS modelo, a.tipo, b.id, b.pergunta')
            ->join('recrutamento_perguntas b', 'b.id_modelo = a.id', 'left')
            ->where('a.id', $id)
            ->where('a.tipo', 'E')
            ->get('recrutamento_modelos a')
            ->row();

        $this->load->view('recrutamento_entrevistas', $data);
    }

    //--------------------------------------------------------------------

    public function preferencias(string $id = null)
    {
        if (empty($id)) {
            $id = $this->uri->rsegment(3);
        }

        $data['id_usuario'] = $this->session->userdata('id');

        $data = $this->db
            ->select('a.id AS id_modelo, a.nome AS modelo, a.tipo, b.id, b.pergunta')
            ->join('recrutamento_perguntas b', 'b.id_modelo = a.id', 'left')
            ->where('a.id', $id)
            ->where('a.tipo', 'F')
            ->get('recrutamento_modelos a')
            ->row();

        $this->load->view('recrutamento_preferencias', $data);
    }

    //--------------------------------------------------------------------

    public function filtrar_competencias()
    {
        $empresa = $this->session->userdata('empresa');
        $cargo = $this->input->post('cargo');
        $funcao = $this->input->post('funcao');
        $idCompetencia = $this->input->post('id_competencia');

        $data = [
            'funcao' => ['' => 'selecione...'],
            'id_competencia' => ['' => 'selecione...'],
        ];

        $qb = $this->db
            ->select('DISTINCT(funcao) AS nome', false)
            ->where('id_empresa', $empresa)
            ->where('CHAR_LENGTH(funcao) >', 0);
        if ($cargo) {
            $qb->where('cargo', $cargo);
        }
        $rowsFuncao = $qb
            ->order_by('funcao', 'asc')
            ->get('cargos')
            ->result();

        $funcoes = ['' => 'selecione...'];
        foreach ($rowsFuncao as $rowFuncao) {
            $funcoes[$rowFuncao->nome] = $rowFuncao->nome;
        }

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('cargos b', 'b.id = a.id_cargo')
            ->where('a.id_empresa', $empresa);
        if ($cargo) {
            $qb->where('b.cargo', $cargo);
        }
        if ($funcao) {
            $qb->where('b.funcao', $funcao);
        }
        $rowsCompetencia = $qb
            ->order_by('a.nome', 'asc')
            ->get('competencias a')
            ->result();

        $competencias = ['' => 'selecione...'];
        foreach ($rowsCompetencia as $rowCompetencia) {
            $competencias[$rowCompetencia->id] = $rowCompetencia->nome;
        }

        $data['funcao'] = form_dropdown('funcao', $funcoes, $funcao, 'id="funcao" class="form-control filtro input-sm"');
        $data['id_competencia'] = form_dropdown('id_competencia', $competencias, $idCompetencia, 'id="id_competencia" class="form-control filtro input-sm"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $id = null)
    {
        if (empty($id)) {
            $id = $this->uri->rsegment(3);
        }

        $sql = "SELECT a.pergunta,
                       b.alternativa,
                       b.peso,
                       a.id
                FROM recrutamento_perguntas a
                LEFT JOIN recrutamento_alternativas b ON
                          b.id_pergunta = a.id
                WHERE a.id_modelo = '$id' 
                ORDER BY a.id, 
                         b.id";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->pergunta,
                $row->alternativa,
                $row->peso,
                '<button class="btn btn-sm btn-info" title="Editar" onclick="editPergunta(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" title="Excluir" onclick="deletePergunta(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_eneagrama(string $id = null)
    {
        if (empty($id)) {
            $id = $this->uri->rsegment(3);
        }

        $sql = "SELECT a.pergunta,
                       a.id,
                       a.tipo_eneagrama
                FROM recrutamento_perguntas a
                WHERE a.id_modelo = '$id' 
                ORDER BY a.id";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->pergunta,
                '<button class="btn btn-sm btn-info" title="Editar" onclick="editPergunta(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" title="Excluir" onclick="deletePergunta(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_jung(string $id = null)
    {
        $sql = $this->db
            ->select('b.pergunta, c.alternativa, c.peso, b.id')
            ->join('recrutamento_perguntas b', 'b.id_modelo = a.id')
            ->join('recrutamento_alternativas c', 'c.id_pergunta = b.id', 'left')
            ->where('a.id', $id)
            ->get_compiled_select('recrutamento_modelos a');

        $config = ['search' => ['pergunta', 'alternativa']];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->pergunta,
                $row->alternativa,
                $row->peso,
                '<button class="btn btn-sm btn-info" onclick="editPergunta(\'' . $row->id . '\')" title="Editar pergunta"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deletePergunta(\'' . $row->id . '\')" title="Excluir pergunta"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_lifo(string $id = null)
    {
        $sql = $this->db
            ->select('b.pergunta, c.alternativa, c.peso, b.id')
            ->join('recrutamento_perguntas b', 'b.id_modelo = a.id')
            ->join('recrutamento_alternativas c', 'c.id_pergunta = b.id', 'left')
            ->where('a.id', $id)
            ->get_compiled_select('recrutamento_modelos a');

        $config = ['search' => ['pergunta', 'alternativa']];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->pergunta,
                $row->alternativa,
                $row->peso,
                '<button class="btn btn-sm btn-info" onclick="editPergunta(\'' . $row->id . '\')" title="Editar pergunta"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deletePergunta(\'' . $row->id . '\')" title="Excluir pergunta"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_entrevistas(string $id = null)
    {
        if (empty($id)) {
            $id = $this->uri->rsegment(3);
        }

        $sql = "SELECT a.pergunta,
                       a.competencia,
                       a.id_modelo,
                       a.tipo_eneagrama, 
                FROM recrutamento_perguntas a
                WHERE a.id_modelo = '$id' 
                ORDER BY a.id";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->pergunta,
                $row->competencia,
                '<button class="btn btn-sm btn-info" title="Editar" onclick="editPergunta(\'' . $row->id_modelo . '\', \'' . $row->competencia . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" title="Excluir" onclick="deletePergunta(\'' . $row->id_modelo . '\', \'' . $row->competencia . '\')"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_resposta(string $id = null)
    {
        if (empty($id)) {
            $id = $this->uri->rsegment(3);
        }

        $sql = "SELECT a.alternativa,
                       a.peso,
                       a.id
                FROM recrutamento_alternativas a
                INNER JOIN recrutamento_modelos b ON
                           b.id = a.id_modelo
                WHERE a.id_modelo = '$id' AND
                      a.id_pergunta IS NULL 
                GROUP by a.id";

        $this->load->library('dataTables', ['limit' => [0, 6]]);
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->alternativa,
                $row->peso,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(string $id = null)
    {
        $data = $this->db
            ->where('id', $id)
            ->get('recrutamento_perguntas')
            ->row();

        $sql = "SELECT a.id,
                       a.alternativa,
                       a.peso
                FROM recrutamento_alternativas a
                INNER JOIN recrutamento_perguntas b ON
                           b.id = a.id_pergunta
                WHERE a.id_pergunta = '$data->id'";

        $data->alternativas = $this->db->query($sql)->result();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function edit_eneagrama(string $id = null)
    {
        $data = $this->db
            ->where('id', $id)
            ->get('recrutamento_perguntas')
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function edit_jung(string $id = null)
    {
        $data = $this->db
            ->where('id', $id)
            ->get('recrutamento_perguntas')
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function edit_lifo(string $id = null)
    {
        $data = $this->db
            ->where('id', $id)
            ->get('recrutamento_perguntas')
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function edit_entrevista()
    {
        $idModelo = $this->input->get('id_modelo');
        $competencia = $this->input->get('competencia');

        $data = $this->db
            ->select('id_modelo, tipo_resposta, id_competencia, competencia')
            ->select('NULL AS perguntas', false)
            ->where('id_modelo', $idModelo)
            ->where('competencia', $competencia)
            ->get('recrutamento_perguntas')
            ->row();

        $data->perguntas = [];

        $data->perguntas = $this->db
            ->select('id, pergunta')
            ->where('id_modelo', $idModelo)
            ->where('competencia', $competencia)
            ->get('recrutamento_perguntas')
            ->result();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_resposta(string $id = null)
    {
        $sql = "SELECT a.id,
                       a.alternativa,
                       a.peso
                FROM recrutamento_alternativas a
                INNER JOIN recrutamento_modelos b ON
                           b.id = a.id_modelo
                WHERE b.id = '$id'
                LIMIT 0, 6";

        $data = $this->db->query($sql)->result();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $modelo = $this->db
            ->where('id', $this->input->post('id_modelo'))
            ->get('recrutamento_modelos')
            ->row();

        if (empty($modelo)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo de testes de seleção não foi encontrado']));
        }

        $tipoResposta = $this->input->post('tipo_resposta');
        $data = [
            'id_modelo' => $modelo->id,
            'pergunta' => $this->input->post('pergunta'),
            'tipo_resposta' => strlen($tipoResposta) > 0 ? $tipoResposta : ($modelo->tipo === 'D' ? 'A' : 'U'),
            'justificativa' => $this->input->post('justificativa'),
            'valor_min' => $this->input->post('valor_min'),
            'valor_max' => $this->input->post('valor_max'),
        ];
        if (!in_array($data['tipo_resposta'], ['N', 'M'])) {
            $data['valor_min'] = null;
            $data['valor_max'] = null;
        }

        $this->db->trans_begin();

        $this->db->query($this->db->insert_string('recrutamento_perguntas', $data));

        $idPergunta = $this->db->insert_id();
        if (in_array($data['tipo_resposta'], ['U', 'M', 'V'])) {
            $alternativas = array_filter($this->input->post('alternativa'));
        } else {
            $alternativas = [];
        }

        $peso = $this->input->post('peso');

        foreach ($alternativas as $k => $alternativa) {
            $data = [
                'id_modelo' => $modelo->id,
                'id_pergunta' => $idPergunta,
                'alternativa' => $alternativa,
                'peso' => $peso[$k],
            ];

            $this->db->query($this->db->insert_string('recrutamento_alternativas', $data));
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();
        if ($status === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $modelo = $this->db
            ->where('id', $this->input->post('id_modelo'))
            ->get('recrutamento_modelos')
            ->row();

        if (empty($modelo)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo de testes de seleção não foi encontrado']));
        }

        $tipoResposta = $this->input->post('tipo_resposta');
        $data = [
            'id_modelo' => $modelo->id,
            'pergunta' => $this->input->post('pergunta'),
            'tipo_resposta' => strlen($tipoResposta) > 0 ? $tipoResposta : ($modelo->tipo === 'D' ? 'A' : 'U'),
            'justificativa' => $this->input->post('justificativa'),
            'valor_min' => $this->input->post('valor_min'),
            'valor_max' => $this->input->post('valor_max'),
        ];
        if (!in_array($data['tipo_resposta'], ['N', 'M'])) {
            $data['valor_min'] = null;
            $data['valor_max'] = null;
        }

        $this->db->trans_begin();

        $updateString = $this->db->update_string('recrutamento_perguntas', $data, ['id' => $this->input->post('id')]);
        $this->db->query($updateString);

        $idPergunta = $this->input->post('id');
        $idAlternativa = $this->input->post('id_alternativa');
        if (in_array($data['tipo_resposta'], ['U', 'M', 'V'])) {
            $alternativas = $this->input->post('alternativa');
        } else {
            $alternativas = array_pad([], 6, '');
        }

        $peso = $this->input->post('peso');

        foreach ($alternativas as $k => $alternativa) {
            $data = [
                'id_modelo' => $modelo->id,
                'id_pergunta' => $idPergunta,
                'alternativa' => $alternativa,
                'peso' => $peso[$k],
            ];
            if ($alternativa) {
                if ($idAlternativa[$k]) {
                    $updateString = $this->db->update_string('recrutamento_alternativas', $data, ['id' => $idAlternativa[$k]]);
                    $this->db->query($updateString);
                } else {
                    $insertString = $this->db->insert_string('recrutamento_alternativas', $data);
                    $this->db->query($insertString);
                }
            } elseif ($idAlternativa[$k]) {
                $this->db->query("DELETE FROM recrutamento_alternativas WHERE id = $idAlternativa[$k]");
            }
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();
        if ($status === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_resposta()
    {
        $idModelo = $this->input->post('id_modelo');

        if (empty($idModelo)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo de avaliação não foi encontrado']));
        }

        $idAlternativas = $this->input->post('id_alternativa');
        $alternativas = $this->input->post('alternativa');
        $peso = $this->input->post('peso');

        $this->db->trans_begin();

        foreach ($alternativas as $k => $alternativa) {
            $data = [
                'id_modelo' => $idModelo,
                'alternativa' => $alternativa,
                'peso' => $peso[$k],
            ];

            if ($alternativa) {
                if ($idAlternativas[$k]) {
                    $where = [
                        'id' => $idAlternativas[$k],
                        'id_modelo' => $idModelo,
                    ];

                    $updateString = $this->db->update_string('recrutamento_alternativas', $data, $where);
                    $this->db->query($updateString);
                } else {
                    $insertString = $this->db->insert_string('recrutamento_alternativas', $data);
                    $this->db->query($insertString);
                }
            } elseif ($idAlternativas[$k]) {
                $this->db->query("DELETE FROM recrutamento_alternativas WHERE id = $idAlternativas[$k]");
            }
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();
        if ($status === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function salvar_texto()
    {
        $data = $this->input->post();

        $this->db->trans_begin();

        if ($data['id']) {
            if ($data['pergunta']) {
                $sql = $this->db->update_string('recrutamento_perguntas', $data, ['id' => $data['id']]);
                $erro = 'Erro ao atualizar texto, tente novamente';
            } else {
                $sql = "DELETE FROM recrutamento_perguntas WHERE id = {$data['id']}";
                $erro = 'Erro ao limpar texto, tente novamente';
            }
            $this->db->query($sql);
        } elseif ($data['pergunta']) {
            $erro = 'Erro ao salvar texto, tente novamente';
            $this->db->query($this->db->insert_string('recrutamento_perguntas', $data));
        } else {
            $data['pergunta'] = null;
            $erro = 'O texto é obrigatório';
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === false or $data['pergunta'] === null) {
            $this->db->trans_rollback();
            exit(json_encode(['retorno' => 0, 'aviso' => $erro]));
        }

        $this->db->trans_commit();

        echo json_encode(['retorno' => 1, 'aviso' => 'Texto salvo com sucesso', 'redireciona' => 1, 'pagina' => site_url('recrutamento_modelos')]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete(string $id = null)
    {
        $sql = 'DELETE a FROM recrutamento_alternativas a
                INNER JOIN recrutamento_perguntas b ON
                           b.id = a.id_pergunta
                WHERE a.id_pergunta = ?';

        $this->db->trans_begin();

        $this->db->query($sql, $id);
        $this->db->query('DELETE FROM recrutamento_perguntas WHERE id = ?', $id);

        $this->db->trans_complete();

        $status = $this->db->trans_status();
        if ($status === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function add_eneagrama()
    {
        $modelo = $this->db
            ->where('id', $this->input->post('id_modelo'))
            ->get('recrutamento_modelos')
            ->row();

        if (empty($modelo)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo de testes de seleção não foi encontrado']));
        }

        $tipoEneagrama = $this->input->post('tipo_eneagrama');
        $data = [
            'id_modelo' => $modelo->id,
            'pergunta' => $this->input->post('pergunta'),
            'tipo_resposta' => 'U',
            'tipo_eneagrama' => ($tipoEneagrama ?: null),
        ];

        $this->db->trans_begin();

        $this->db->query($this->db->insert_string('recrutamento_perguntas', $data));

        $this->db->trans_complete();

        $status = $this->db->trans_status();
        if ($status === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function add_jung()
    {
        $modelo = $this->db
            ->where('id', $this->input->post('id_modelo'))
            ->get('recrutamento_modelos')
            ->row();

        if (empty($modelo)) {
            exit(json_encode(['erro' => 'O modelo de testes de seleção não foi encontrado']));
        }

        $data = [
            'id_modelo' => $modelo->id,
            'pergunta' => $this->input->post('pergunta'),
            'tipo_resposta' => 'U',
        ];

        $this->db->trans_begin();

        $this->db->insert('recrutamento_perguntas', $data);

        $idModelo = $data['id_modelo'];
        $idPergunta = $this->input->post('id');
        $alternativas = $this->input->post('alternativa');
        $peso = $this->input->post('peso');

        foreach ($alternativas as $k => $alternativa) {
            if (strlen($alternativa) > 0) {
                $data = [
                    'id_modelo' => $idModelo,
                    'id_pergunta' => $idPergunta,
                    'alternativa' => $alternativa,
                    'peso' => $peso[$k],
                ];

                $this->db->insert('recrutamento_alternativas', $data);
            }
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();
        if ($status) {
            $this->db->trans_commit();
        } else {
            $this->db->trans_rollback();
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function add_lifo()
    {
        $modelo = $this->db
            ->where('id', $this->input->post('id_modelo'))
            ->get('recrutamento_modelos')
            ->row();

        if (empty($modelo)) {
            exit(json_encode(['erro' => 'O modelo de testes de seleção não foi encontrado']));
        }

        $data = [
            'id_modelo' => $modelo->id,
            'pergunta' => $this->input->post('pergunta'),
            'tipo_resposta' => 'U',
        ];

        $this->db->trans_begin();

        $this->db->insert('recrutamento_perguntas', $data);

        $idModelo = $data['id_modelo'];
        $idPergunta = $this->input->post('id');
        $alternativas = $this->input->post('alternativa');
        $peso = $this->input->post('peso');

        foreach ($alternativas as $k => $alternativa) {
            if (strlen($alternativa) > 0) {
                $data = [
                    'id_modelo' => $idModelo,
                    'id_pergunta' => $idPergunta,
                    'alternativa' => $alternativa,
                    'peso' => $peso[$k],
                ];

                $this->db->insert('recrutamento_alternativas', $data);
            }
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();
        if ($status) {
            $this->db->trans_commit();
        } else {
            $this->db->trans_rollback();
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function update_eneagrama()
    {
        $modelo = $this->db
            ->where('id', $this->input->post('id_modelo'))
            ->get('recrutamento_modelos')
            ->row();

        if (empty($modelo)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo de testes de seleção não foi encontrado']));
        }

        $tipoEneagrama = $this->input->post('tipo_eneagrama');
        $data = [
            'id_modelo' => $modelo->id,
            'pergunta' => $this->input->post('pergunta'),
            'tipo_eneagrama' => $tipoEneagrama ?: null,
        ];

        $this->db->trans_begin();

        $updateString = $this->db->update_string('recrutamento_perguntas', $data, ['id' => $this->input->post('id')]);
        $this->db->query($updateString);

        $this->db->trans_complete();

        $status = $this->db->trans_status();
        if ($status === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function update_jung()
    {
        $modelo = $this->db
            ->where('id', $this->input->post('id_modelo'))
            ->get('recrutamento_modelos')
            ->row();

        if (empty($modelo)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo de testes de seleção não foi encontrado']));
        }

        $data = [
            'id_modelo' => $modelo->id,
            'pergunta' => $this->input->post('pergunta'),
        ];

        $this->db->trans_begin();

        $this->db->update('recrutamento_perguntas', $data, ['id' => $this->input->post('id')]);

        $idModelo = $data['id_modelo'];
        $idPergunta = $this->input->post('id');
        $idAlternativa = $this->input->post('id_alternativa');
        $alternativas = $this->input->post('alternativa');
        $peso = $this->input->post('peso');

        foreach ($alternativas as $k => $alternativa) {
            if (strlen($alternativa) > 0) {
                $data = [
                    'id_modelo' => $idModelo,
                    'id_pergunta' => $idPergunta,
                    'alternativa' => $alternativa,
                    'peso' => $peso[$k],
                ];

                if (isset($idAlternativa[$k])) {
                    $this->db->update('recrutamento_alternativas', $data, ['id' => $idAlternativa[$k]]);
                } else {
                    $this->db->insert('recrutamento_alternativas', $data);
                }
            } elseif (isset($idAlternativa[$k])) {
                $this->db->delete('recrutamento_alternativas', ['id' => $idAlternativa[$k]]);
            }
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();
        if ($status) {
            $this->db->trans_commit();
        } else {
            $this->db->trans_rollback();
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function update_lifo()
    {
        $modelo = $this->db
            ->where('id', $this->input->post('id_modelo'))
            ->get('recrutamento_modelos')
            ->row();

        if (empty($modelo)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo de testes de seleção não foi encontrado']));
        }

        $data = [
            'id_modelo' => $modelo->id,
            'pergunta' => $this->input->post('pergunta'),
        ];

        $this->db->trans_begin();

        $this->db->update('recrutamento_perguntas', $data, ['id' => $this->input->post('id')]);

        $idModelo = $data['id_modelo'];
        $idPergunta = $this->input->post('id');
        $idAlternativa = $this->input->post('id_alternativa');
        $alternativas = $this->input->post('alternativa');
        $peso = $this->input->post('peso');

        foreach ($alternativas as $k => $alternativa) {
            if (strlen($alternativa) > 0) {
                $data = [
                    'id_modelo' => $idModelo,
                    'id_pergunta' => $idPergunta,
                    'alternativa' => $alternativa,
                    'peso' => $peso[$k],
                ];

                if (isset($idAlternativa[$k])) {
                    $this->db->update('recrutamento_alternativas', $data, ['id' => $idAlternativa[$k]]);
                } else {
                    $this->db->insert('recrutamento_alternativas', $data);
                }
            } elseif (isset($idAlternativa[$k])) {
                $this->db->delete('recrutamento_alternativas', ['id' => $idAlternativa[$k]]);
            }
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();
        if ($status) {
            $this->db->trans_commit();
        } else {
            $this->db->trans_rollback();
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function delete_eneagrama(string $id = null)
    {
        $this->db->trans_begin();

        $this->db->query('DELETE FROM recrutamento_perguntas WHERE id = ?', $id);

        $this->db->trans_complete();

        $status = $this->db->trans_status();
        if ($status === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function delete_jung(string $id = null)
    {
        $this->db->trans_start();

        $this->db->delete('recrutamento_perguntas', ['id' => $id]);

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => 'Não foi possível excluir o registro.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function delete_lifo(string $id = null)
    {
        $this->db->trans_start();

        $this->db->delete('recrutamento_perguntas', ['id' => $id]);

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => 'Não foi possível excluir o registro.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function add_entrevista()
    {
        $modelo = $this->db
            ->where('id', $this->input->post('id_modelo'))
            ->get('recrutamento_modelos')
            ->row();

        if (empty($modelo)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo de testes de seleção não foi encontrado']));
        }

        $perguntas = $this->input->post('pergunta');
        $idCompetencia = $this->input->post('id_competencia');
        $competencia = $this->input->post('competencia');

        $data = [];
        foreach ($perguntas as $pergunta) {
            if (strlen($pergunta) > 0) {
                $data[] = [
                    'id_modelo' => $modelo->id,
                    'pergunta' => $pergunta,
                    'tipo_resposta' => 'A',
                    'id_competencia' => $idCompetencia ?? null,
                    'competencia' => $competencia ?? null,
                ];
            } else {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Todas as questões  devem ser preenchidas']));
            }
        }

        $this->db->trans_begin();

        $this->db->insert_batch('recrutamento_perguntas', $data);

        $this->db->trans_complete();

        $status = $this->db->trans_status();
        if ($status === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function update_entrevista()
    {
        $modelo = $this->db
            ->where('id', $this->input->post('id_modelo'))
            ->get('recrutamento_modelos')
            ->row();

        if (empty($modelo)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo de testes de seleção não foi encontrado']));
        }

        $id = $this->input->post('id');
        $perguntas = $this->input->post('pergunta');
        $idCompetencia = $this->input->post('id_competencia');
        $competencia = $this->input->post('competencia');

        $data = [];
        foreach ($perguntas as $k => $pergunta) {
            if (strlen($pergunta) > 0 or empty($id[$k])) {
                $data[] = [
                    'id' => $id[$k],
                    'pergunta' => $pergunta,
                    'id_competencia' => $idCompetencia ?? null,
                    'competencia' => $competencia ?? null,
                ];
            } else {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Todas as questões  devem ser preenchidas']));
            }
        }

        $this->db->trans_start();

        $this->db->update_batch('recrutamento_perguntas', $data, 'id');

        $this->db->trans_complete();

        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function delete_entrevista()
    {
        $idModelo = $this->input->post('id_modelo');
        $competencia = $this->input->post('competencia');

        $where = [
            'id_modelo' => $idModelo,
            'competencia' => $competencia,
        ];

        $this->db->trans_start();

        $this->db->delete('recrutamento_perguntas', $where);

        $this->db->trans_complete();

        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }
}
