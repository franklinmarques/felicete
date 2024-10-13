<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Pesquisa_modelos extends MY_Controller
{
    public function index()
    {
        $data = [
            'id_empresa' => $this->session->userdata('empresa'),
            'tipo' => '',
            'nome' => 'Modelo de pesquisa',
        ];

        $this->load->view('pesquisa_modelos', $data);
    }

    //--------------------------------------------------------------------

    public function instrucoes()
    {
        $modelo = $this->db
            ->where('id', $this->uri->rsegment(3))
            ->get('pesquisa_modelos')
            ->row();

        if ($modelo->exclusao_bloqueada) {
            redirect(site_url('pesquisa_modelos'));
            exit;
        }

        $data = [
            'modelo' => $modelo->id,
            'nome' => $modelo->nome,
            'id_empresa' => $this->session->userdata('empresa'),
            'tipo' => '',
            'instrucoes' => $modelo->instrucoes,
        ];

        $this->load->view('pesquisa_instrucoes', $data);
    }

    //--------------------------------------------------------------------

    public function clima()
    {
        $data = [
            'id_empresa' => $this->session->userdata('empresa'),
            'tipo' => 'clima',
            'nome' => 'Modelo de pesquisa de Clima Organizacional',
        ];

        $this->load->view('pesquisa_modelos', $data);
    }

    //--------------------------------------------------------------------

    public function personalidade()
    {
        $data = [
            'id_empresa' => $this->session->userdata('empresa'),
            'tipo' => 'eneagrama',
            'nome' => 'Modelo de pesquisa de Avaliação de Personalidade',
        ];

        $this->load->view('pesquisa_modelos', $data);
    }

    //--------------------------------------------------------------------

    public function perfil()
    {
        $data = [
            'id_empresa' => $this->session->userdata('empresa'),
            'tipo' => 'perfil',
            'nome' => 'Modelo de pesquisa de Perfil Profissional',
        ];

        $this->load->view('pesquisa_modelos', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $id = null, string $tipo = null)
    {
        if (empty($id)) {
            $id = $this->session->userdata('empresa');
        }

        $sql = "SELECT a.nome, 
                       (CASE a.tipo 
                             WHEN 'C' THEN 'Pesquisa de Clima Organizacional' 
                             WHEN 'P' THEN 'Pesquisa de Perfil Profissional (uma única resposta)'
                             WHEN 'M' THEN 'Pesquisa de Perfil Profissional (múltiplas respostas)'
                             WHEN 'E' THEN 'Avaliação de Personalidade (Eneagrama)' 
                             WHEN 'Q' THEN 'Avaliação de Personalidade (Tipologia Junguiana)' 
                             WHEN 'O' THEN 'Avaliação de Personalidade (Orientações de Vida)' 
                             WHEN 'N' THEN 'Avaliação de Potencial (NineBox)'
                             ELSE '' END) AS nome_tipo,
                       a.id,
                       a.id_empresa AS empresa,
                       a.observacoes,
                       a.exclusao_bloqueada,
                       a.tipo
                FROM pesquisa_modelos a
                WHERE a.id_empresa = '$id'";
        if ($tipo) {
            $sql .= " AND a.tipo = '$tipo'";
        }

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $urlEstilo = '';
            switch ($row->tipo) {
                case 'C': # clima
                    $uri = 'pesquisa_questoes';
                    break;
                case 'E': # personalidade
                    $uri = 'pesquisa_personalidade';
                    break;
                case 'Q': # personalidade (jung)
                    $uri = 'pesquisa_jung';
                    $urlEstilo = 'pesquisa_jung/estilos';
                    break;
                case 'P': # perfil
                case 'M': # perfil múltiplo
                    $uri = 'pesquisa_alternativas';
                    break;
                case 'O': # orientações de vida
                    $uri = 'pesquisa_orientacoes';
                    $urlEstilo = 'pesquisa_lifo/estilos';
                    break;
                default:
                    $uri = 'pesquisa_questoes';
            }
            if (empty($row->exclusao_bloqueada)) {
                $acoes = '<button class="btn btn-sm btn-info" title="Editar" onclick="editPesquisa(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
			              <button class="btn btn-sm btn-danger" title="Excluir" onclick="deletePesquisa(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
			              <a class="btn btn-sm btn-primary" href="' . site_url('pesquisa_modelos/instrucoes/' . $row->id) . '" title="Editar instruções" ><i class="glyphicon glyphicon-pencil"></i> Editar instruções</a>
			              <a class="btn btn-sm btn-primary" href="' . site_url("$uri/gerenciar/$row->id") . '" title="Editar questões" ><i class="glyphicon glyphicon-list"></i> Editar questões</a>
			              <a class="btn btn-sm btn-primary ' . ($urlEstilo ? '' : 'disabled') . '" href="' . site_url($urlEstilo) . '" title="Editar questões" >Configurar estilos</a>';
            } else {
                $acoes = '<button class="btn btn-sm btn-info" title="Editar" onclick="editPesquisa(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
			              <button class="btn btn-sm btn-danger disabled" title="Excluir"><i class="glyphicon glyphicon-trash"></i></button>
			              <button class="btn btn-sm btn-primary disabled" title="Editar instruções" ><i class="glyphicon glyphicon-pencil"></i> Editar instruções</button>
			              <button class="btn btn-sm btn-primary disabled" title="Editar questões" ><i class="glyphicon glyphicon-list"></i> Editar questões</button>
			              <a class="btn btn-sm btn-primary ' . ($urlEstilo ? '' : 'disabled') . '" href="' . site_url($urlEstilo) . '" title="Editar questões" >Configurar estilos</a>';
            }

            $data[] = [
                $row->nome,
                $row->nome_tipo,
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
            ->get_where('pesquisa_modelos', ['id' => $id])
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = [
            'id_empresa' => $this->input->post('id_empresa'),
            'nome' => $this->input->post('nome'),
            'tipo' => $this->input->post('tipo'),
            'observacoes' => $this->input->post('observacoes'),
            'exclusao_bloqueada' => $this->input->post('exclusao_bloqueada'),
        ];

        if (empty($data['nome'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo não deve ficar sem nome']));
        }

        $status = $this->db->insert('pesquisa_modelos', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = [
            'id_empresa' => $this->input->post('id_empresa'),
            'nome' => $this->input->post('nome'),
            'tipo' => $this->input->post('tipo'),
            'observacoes' => $this->input->post('observacoes'),
            'exclusao_bloqueada' => $this->input->post('exclusao_bloqueada'),
        ];

        if (empty($data['nome'])) {
            die(json_encode(['retorno' => 0, 'aviso' => 'O modelo não deve ficar sem nome']));
        }

        $status = $this->db->update('pesquisa_modelos', $data, ['id' => $this->input->post('id')]);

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

        if (!$this->db->update('pesquisa_modelos', $data, ['id' => $this->input->post('id')])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao editar instruções, tente novamente']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Instruções editadas com sucesso', 'redireciona' => 1, 'pagina' => site_url('pesquisa_modelos')]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete(string $id = null)
    {
        $status = $this->db->delete('pesquisa_modelos', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function get_tipo()
    {
        $row = $this->db
            ->get_where('pesquisa_modelos', ['id' => $this->input->post('id')])
            ->row();

        $result = '';
        if ($row) {
            $result = $row->tipo;
        }

        echo $result;
    }
}
