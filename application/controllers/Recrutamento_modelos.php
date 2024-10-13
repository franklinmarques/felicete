<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recrutamento_modelos extends MY_Controller
{
    public function index()
    {
        $data = [
            'id_empresa' => $this->session->userdata('empresa'),
            'tipo' => '',
            'nome' => 'Modelo de recrutamento',
        ];

        $this->load->view('recrutamento_modelos', $data);
    }

    //--------------------------------------------------------------------

    public function instrucoes()
    {
        $modelo = $this->db
            ->where('id', $this->uri->rsegment(3))
            ->get('recrutamento_modelos')
            ->row();

        $data = [
            'modelo' => $modelo->id,
            'nome' => $modelo->nome,
            'id_empresa' => $this->session->userdata('empresa'),
            'tipo' => '',
            'instrucoes' => $modelo->nome,
        ];

        $this->load->view('recrutamento_instrucoes', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $id = null)
    {
        if (empty($id)) {
            $id = $this->session->userdata('empresa');
        }

        $sql = "SELECT a.nome, 
                       (CASE tipo 
                             WHEN 'M' THEN 'Matemática' 
                             WHEN 'R' THEN 'Raciocínio Lógico'
                             WHEN 'P' THEN 'Português'
                             WHEN 'C' THEN 'Personalidade - Eneagrama'
                             WHEN 'J' THEN 'Personalidade - Jung'
                             WHEN 'O' THEN 'Personalidade - Estilos LIFO'
                             WHEN 'L' THEN 'Liderança'
                             WHEN 'D' THEN 'Digitação'
                             WHEN 'I' THEN 'Interpretação'
                             WHEN 'T' THEN 'Conhecimento técnico'
                             WHEN 'A' THEN 'Conhecimento comportamental'
                             WHEN 'E' THEN 'Questões dissertativas'
                             WHEN 'F' THEN 'Preferência Cerebral & Perfil Comportamental'
                             ELSE '' END) AS tipo,
                       a.id,
                       a.id_empresa AS empresa,
                       a.observacoes
                FROM recrutamento_modelos a
                WHERE a.id_empresa = '$id'";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            switch ($row->tipo) {
                case 'Digitação':
                case 'Interpretação':
                    $acoes = '<button class="btn btn-sm btn-info" title="Editar" onclick="editTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
			              	  <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
			              	  <a class="btn btn-sm btn-primary" href="' . site_url('recrutamento_modelos/instrucoes/' . $row->id) . '" title="Editar instruções" ><i class="glyphicon glyphicon-pencil"></i> Instruções</a>
                          	  <a class="btn btn-sm btn-primary" href="' . site_url('recrutamento_questoes/texto/' . $row->id) . '" title="Editar texto" ><i class="glyphicon glyphicon-list"></i> Editar texto&emsp;&emsp;</a>
                          	  <a class="btn btn-sm btn-info" href="' . site_url('recrutamento_modelos/imprimir/q?id=' . $row->id) . '" title="Imprimir modelo de teste" target="_blank"><i class="glyphicon glyphicon-print"></i> Imprimir</a>';
                    break;
                case 'Personalidade - Eneagrama':
                    $acoes = '<button class="btn btn-sm btn-info" title="Editar" onclick="editTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
			              	  <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
			              	  <a class="btn btn-sm btn-primary" href="' . site_url('recrutamento_modelos/instrucoes/' . $row->id) . '" title="Editar instruções" ><i class="glyphicon glyphicon-pencil"></i> Iinstruções</a>
                          	  <a class="btn btn-sm btn-primary" href="' . site_url('recrutamento_questoes/eneagrama/' . $row->id) . '" title="Editar questões" ><i class="glyphicon glyphicon-list"></i> Editar questões</a>
                          	  <a class="btn btn-sm btn-info" href="' . site_url('recrutamento_modelos/imprimir/q?id=' . $row->id) . '" title="Imprimir modelo de teste" target="_blank"><i class="glyphicon glyphicon-print"></i> Imprimir</a>';
                    break;
                case 'Personalidade - Jung':
                    $acoes = '<button class="btn btn-sm btn-info" title="Editar" onclick="editTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
			              	  <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
			              	  <a class="btn btn-sm btn-primary" href="' . site_url('recrutamento_modelos/instrucoes/' . $row->id) . '" title="Editar instruções" ><i class="glyphicon glyphicon-pencil"></i> Iinstruções</a>
                          	  <a class="btn btn-sm btn-primary" href="' . site_url('recrutamento_questoes/jung/' . $row->id) . '" title="Editar questões" ><i class="glyphicon glyphicon-list"></i> Editar questões</a>
                          	  <a class="btn btn-sm btn-info" href="' . site_url('recrutamento_modelos/imprimir/q?id=' . $row->id) . '" title="Imprimir modelo de teste" target="_blank"><i class="glyphicon glyphicon-print"></i> Imprimir</a>';
                    break;
                case 'Personalidade - Estilos LIFO':
                    $acoes = '<button class="btn btn-sm btn-info" title="Editar" onclick="editTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
			              	  <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
			              	  <a class="btn btn-sm btn-primary" href="' . site_url('recrutamento_modelos/instrucoes/' . $row->id) . '" title="Editar instruções" ><i class="glyphicon glyphicon-pencil"></i> Iinstruções</a>
                          	  <a class="btn btn-sm btn-primary" href="' . site_url('recrutamento_questoes/lifo/' . $row->id) . '" title="Editar questões" ><i class="glyphicon glyphicon-list"></i> Editar questões</a>
                          	  <a class="btn btn-sm btn-info" href="' . site_url('recrutamento_modelos/imprimir/q?id=' . $row->id) . '" title="Imprimir modelo de teste" target="_blank"><i class="glyphicon glyphicon-print"></i> Imprimir</a>';
                    break;
                case 'Entrevista por competência':
                    $acoes = '<button class="btn btn-sm btn-info" title="Editar" onclick="editTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
			              	  <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
			              	  <a class="btn btn-sm btn-primary" href="' . site_url('recrutamento_modelos/instrucoes/' . $row->id) . '" title="Editar instruções" ><i class="glyphicon glyphicon-pencil"></i> Instruções</a>
                          	  <a class="btn btn-sm btn-primary" href="' . site_url('recrutamento_questoes/entrevistas/' . $row->id) . '" title="Editar questões" ><i class="glyphicon glyphicon-list"></i> Editar questões</a>
                          	  <a class="btn btn-sm btn-info" href="' . site_url('recrutamento_modelos/imprimir/q?id=' . $row->id) . '" title="Imprimir modelo de teste" target="_blank"><i class="glyphicon glyphicon-print"></i> Imprimir</a>';
                    break;
                case 'Preferência Cerebral & Perfil Comportamental':
                    $acoes = '<button class="btn btn-sm btn-info" title="Editar" onclick="editTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
			              	  <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
			              	  <a class="btn btn-sm btn-primary" href="' . site_url('recrutamento_modelos/instrucoes/' . $row->id) . '" title="Editar instruções" ><i class="glyphicon glyphicon-pencil"></i> Instruções</a>
                          	  <a class="btn btn-sm btn-primary" href="' . site_url('recrutamento_questoes/preferencias/' . $row->id) . '" title="Editar questões" ><i class="glyphicon glyphicon-list"></i> Editar questões</a>
                          	  <a class="btn btn-sm btn-info" href="' . site_url('recrutamento_modelos/imprimir/q?id=' . $row->id) . '" title="Imprimir modelo de teste" target="_blank"><i class="glyphicon glyphicon-print"></i> Imprimir</a>';
                    break;
                default:
                    $acoes = '<button class="btn btn-sm btn-info" title="Editar" onclick="editTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
			              	  <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
			              	  <a class="btn btn-sm btn-primary" href="' . site_url('recrutamento_modelos/instrucoes/' . $row->id) . '" title="Editar instruções" ><i class="glyphicon glyphicon-pencil"></i> Instruções</a>
                          	  <a class="btn btn-sm btn-primary" href="' . site_url('recrutamento_questoes/gerenciar/' . $row->id) . '" title="Editar questões" ><i class="glyphicon glyphicon-list"></i> Editar questões</a>
                          	  <a class="btn btn-sm btn-info" href="' . site_url('recrutamento_modelos/imprimir/q?id=' . $row->id) . '" title="Imprimir modelo de teste" target="_blank"><i class="glyphicon glyphicon-print"></i> Imprimir</a>';
            }

            $data[] = [
                $row->nome,
                $row->tipo,
                $acoes,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(string $id = null)
    {
        $data = $this->db
            ->get_where('recrutamento_modelos', ['id' => $id])
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $perguntas = $this->input->post('perguntas');
        $alternativas = $this->input->post('alternativas');
        $aleatorizacao = $perguntas && $alternativas ? 'T' : $perguntas . $alternativas;
        $data = [
            'id_empresa' => $this->input->post('id_empresa'),
            'nome' => $this->input->post('nome'),
            'tipo' => $this->input->post('tipo'),
            'observacoes' => $this->input->post('observacoes'),
            'aleatorizacao' => strlen($aleatorizacao) > 0 ? $aleatorizacao : null,
        ];

        if (empty($data['nome'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo não deve ficar sem nome']));
        }

        $status = $this->db->insert('recrutamento_modelos', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $perguntas = $this->input->post('perguntas');
        $alternativas = $this->input->post('alternativas');
        $aleatorizacao = $perguntas && $alternativas ? 'T' : $perguntas . $alternativas;
        $data = [
            'id_empresa' => $this->input->post('id_empresa'),
            'nome' => $this->input->post('nome'),
            'tipo' => $this->input->post('tipo'),
            'observacoes' => $this->input->post('observacoes'),
            'aleatorizacao' => strlen($aleatorizacao) > 0 ? $aleatorizacao : null,
        ];

        if (empty($data['nome'])) {
            die(json_encode(['retorno' => 0, 'aviso' => 'O modelo não deve ficar sem nome']));
        }

        $this->db->trans_begin();

        $update = $this->db->update_string('recrutamento_modelos', $data, ['id' => $this->input->post('id')]);
        $this->db->query($update);

        $update2 = '';
        if (empty($perguntas)) {
            $where = [
                'id_modelo' => $this->input->post('id'),
                'aleatorizacao !=' => 'A',
            ];

            $update2 = $this->db->update_string('recrutamento_testes', ['aleatorizacao' => null], $where);
        }
        if (empty($alternativas)) {
            $where = [
                'id_modelo' => $this->input->post('id'),
                'aleatorizacao !=' => 'P',
            ];

            $update2 = $this->db->update_string('recrutamento_testes', ['aleatorizacao' => null], $where);
        }

        if ($update2) {
            $this->db->query($update2);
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

    public function salvar_instrucoes()
    {
        if (empty($this->input->post('id'))) {
            die(json_encode(['retorno' => 0, 'aviso' => 'O modelo não foi encontrado']));
        }

        if (strlen($this->input->post('instrucoes')) > 0) {
            $data = ['instrucoes' => $this->input->post('instrucoes')];
        } else {
            $data = ['instrucoes' => null];
        }

        if (!$this->db->update('recrutamento_modelos', $data, ['id' => $this->input->post('id')])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao editar instruções, tente novamente']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Instruções editadas com sucesso', 'redireciona' => 1, 'pagina' => site_url('recrutamento_modelos')]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete(string $id = null)
    {
        $status = $this->db->delete('recrutamento_modelos', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function imprimir()
    {
        $id = $this->input->get('id');

        $empresa = $this->db
            ->select('id, foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $sql = "SELECT null AS id,
                       a.id AS id_modelo,
                       a.tipo,
                       null,
                       null,
                       a.aleatorizacao,
                       null AS data_envio,
                       a.nome,
                       a.tipo,
                       NULL AS instrucoes,
                       NULL AS minutos_duracao,
                       NULL AS titulo
                FROM recrutamento_modelos a
                INNER JOIN usuarios b ON
                           b.id = a.id_empresa
                WHERE b.id = '$empresa->id' AND 
                      a.id = '$id'";

        $data['teste'] = $this->db->query($sql)->row();

        if (empty($data['teste'])) {
            redirect(site_url('home'));
        }

        $tipo = $data['teste']->tipo;

        $this->db->trans_begin();

        $qb = $this->db
            ->select('id, pergunta, competencia')
            ->where('id_modelo', $data['teste']->id_modelo);
        if ($data['teste']->aleatorizacao === 'P' or $data['teste']->aleatorizacao === 'T') {
            $qb->order_by('rand()');
        } else {
            $qb->order_by('id', 'asc')
                ->order_by('competencia', 'asc');
        }
        $perguntas = $qb
            ->get('recrutamento_perguntas')
            ->result();

        $total = 0;

        foreach ($perguntas as $pergunta) {
            if ($tipo != 'C') {
                $sql = "SELECT a.id,
                           a.alternativa,
                           a.peso,
                           NULL AS resposta
                    FROM recrutamento_alternativas a
                    INNER JOIN recrutamento_perguntas b ON
                               b.id = a.id_pergunta
                    WHERE b.id = '$pergunta->id'";
            } else {
                $sql = "SELECT a.id,
                           a.alternativa,
                           a.peso,
                           NULL AS resposta
                    FROM recrutamento_alternativas a
                    INNER JOIN recrutamento_perguntas b ON
                               b.id_modelo = a.id_modelo
                    WHERE b.id = '$pergunta->id'";
            }
            if ($data['teste']->aleatorizacao === 'A' or $data['teste']->aleatorizacao === 'T') {
                $sql .= ' ORDER BY RAND()';
            }

            $rows = $this->db->query($sql)->result();

            $respostas = '';
            foreach ($rows as $row) {
                $respostas .= '<li><label style="font-weight: normal"> ' . $row->alternativa . '</label></li>';
            }
            $pergunta->alternativas = $respostas;
        }

        if ($tipo == 'E') {
            $competencia = null;
            $k = -1;
            $data['competencias'] = [];
            foreach ($perguntas as $pergunta) {
                if ($pergunta->competencia != $competencia) {
                    $competencia = $pergunta->competencia;
                    $k++;
                }
                $data['competencias'][$k][] = $pergunta;
            }
        }
        $data['empresa'] = $empresa;
        $data['perguntas'] = $perguntas;

        $data['teste']->total = round($total, 2);
        $data['tempo_restante'] = $data['teste']->minutos_duracao;

        $view = $this->load->view('recrutamento_exame_pdf', $data, true);

        $this->load->library('m_pdf');
        $this->m_pdf->pdf->setTopMargin(24);
        $this->m_pdf->pdf->AddPage('P');
        $this->m_pdf->pdf->writeHTML($view);

        $this->m_pdf->pdf->Output("Modelo de Teste de Seleção - {$data['teste']->nome}.pdf", 'D');
    }
}
