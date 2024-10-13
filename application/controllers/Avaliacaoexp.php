<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Avaliacaoexp extends MY_Controller
{
    public function index()
    {
        $data = [
            'id_empresa' => $this->session->userdata('empresa'),
        ];

        $modelos = $this->db
            ->select('id, nome')
            ->where('id_empresa', $data['id_empresa'])
            ->where_in('tipo', ['A', 'D', 'M'])
            ->get('avaliacao_exp_modelos')
            ->result();

        $data['modelos'] = ['' => 'selecione...'] + array_column($modelos, 'nome', 'id');
        $data['titulo'] = 'Avaliação Periódica de Desempenho';

        $this->load->view('avaliacaoexp', $data);
    }

    //--------------------------------------------------------------------

    public function avaliado()
    {
        $avaliado = $this->db
            ->select('id, nome')
            ->where('id', $this->uri->rsegment(3))
            ->get('usuarios')
            ->row();

        $empresa = $this->session->userdata('empresa');
        $arrSql = ['depto', 'area', 'setor', 'cargo', 'funcao'];

        $data = array_combine($arrSql, array_pad([], count($arrSql), []));

        foreach ($arrSql as $field) {
            $rows = $this->db
                ->select("DISTINCT(TRIM($field)) AS $field", false)
                ->where("id_empresa = '$empresa' AND NOT ($field IS NULL OR $field = '')", null, false)
                ->get('usuarios')
                ->result_array();

            $data[$field] = ['' => 'Todos'];
            foreach ($rows as $row) {
                $data[$field][$row[$field]] = $row[$field];
            }
        }

        $data['titulo'] = 'Avaliação por Período de Experiência';
        $data['id_avaliado'] = '';
        $data['avaliado'] = '';
        if ($avaliado) {
            $data['id_avaliado'] = $avaliado->id;
            $data['titulo'] = "Avaliações Colaborador - $avaliado->nome";
        }
        $data['id_empresa'] = $empresa;
        $data['id_avaliacao'] = '';
        $data['tipo'] = '2';
        $data['data_inicio'] = '';
        $data['data_termino'] = '';

        $modelos = $this->db
            ->get_where('avaliacao_exp_modelos', ['tipo' => 'P'])
            ->result();

        $data['id_modelo'] = ['' => 'selecione...'];
        foreach ($modelos as $modelo) {
            $data['id_modelo'][$modelo->id] = $modelo->nome;
        }

        $avaliadores = $this->db
            ->select('nome, id')
            ->where('id_empresa', $empresa)
            ->order_by('nome', 'asc')
            ->get('usuarios')
            ->result();

        $data['colaboradores'] = ['' => 'selecione...'];
        foreach ($avaliadores as $avaliador) {
            $data['colaboradores'][$avaliador->id] = $avaliador->nome;
        }

        $this->load->view('avaliacaoexp_avaliados', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $id = null)
    {
        if (empty($id)) {
            $id = $this->session->userdata('empresa');
        }
        $post = $this->input->post();

        $sql = "SELECT a.nome, 
                       b.nome AS modelo,
                       a.data_inicio,
                       a.data_termino,
                       a.id
                FROM avaliacao_exp a
                INNER JOIN avaliacao_exp_modelos b ON 
                           b.id = a.id_modelo
                WHERE b.id_empresa = '$id'";
        if ($post['ativo']) {
            $sql .= ' AND a.ativo = 1';
        }

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->modelo,
                $row->data_inicio ? date('d/m/Y', strtotime(str_replace('-', '/', $row->data_inicio))) : '',
                $row->data_termino ? date('d/m/Y', strtotime(str_replace('-', '/', $row->data_termino))) : '',
                '<button class="btn btn-sm btn-info" title="Editar" onclick="editAvaliacao(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteAvaliacao(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                 <a class="btn btn-sm btn-primary" href="' . site_url('avaliacaoexp_avaliados/gerenciar/' . $row->id) . '" title="Avaliadores X Avaliados"><i class="glyphicon glyphicon-plus"></i> Avaliadores X Avaliados</a>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_avaliado(string $id = null)
    {
        if (empty($id)) {
            $id = $this->uri->rsegment(3);
        }
        $empresa = $this->session->userdata('empresa');

        $sql = "SELECT c.nome, 
                       DATE_FORMAT(a.data_avaliacao,'%d/%m/%Y') AS data_programada,
                       d.nome AS avaliador,
                       a.id AS id_avaliador,
                       (SELECT MAX(x.data_avaliacao)
                        FROM avaliacao_exp_resultados x
                        WHERE x.id_avaliador = a.id) AS data_realizada,
                       b.id
                FROM avaliacao_exp_avaliadores a
                INNER JOIN avaliacao_exp_avaliados b ON
                           b.id = a.id_avaliado
                LEFT JOIN avaliacao_exp_modelos c ON
                          c.id = b.id_modelo and
                          c.id_empresa = '$empresa'
                LEFT JOIN usuarios d ON
                          d.id = a.id_avaliador
                WHERE b.id_avaliado = '$id' AND 
                      c.tipo IN ('P', 'M')
                GROUP BY a.id";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->data_programada,
                $row->avaliador,
                '<button class="btn btn-warning btn-sm" onclick="notificarAvaliador(\'' . $row->id_avaliador . '\')" title="Enviar e-mail de notificação"><i class="glyphicon glyphicon-envelope"></i></button>',
                $row->data_realizada ? date('d/m/Y', strtotime(str_replace('-', '/', $row->data_realizada))) : '',
                '<button class="btn btn-sm btn-info" title="Gerenciar avaliadores" onclick="editAvaliado(\'' . $row->id . '\')"><i class="glyphicon glyphicon-plus"></i> Gerenciar</button>
                 <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteAvaliado(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                 <a class="btn btn-sm btn-primary" href="' . site_url('avaliacaoexp_avaliados/relatorio/' . $row->id) . '" title="Relatório de avaliação"><i class="glyphicon glyphicon-list-alt"> </i> Relatório</a>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(string $id = null)
    {
        $data = $this->db
            ->get_where('avaliacao_exp', ['id' => $id])
            ->row();

        $data->data_inicio = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_inicio)));
        $data->data_termino = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_termino)));

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();
        if (empty($data['id_modelo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo não deve ficar sem nome']));
        }

        $data['data_inicio'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_inicio'])));
        $data['data_termino'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_termino'])));

        if (!isset($data['ativo'])) {
            $data['ativo'] = 0;
        }

        $status = $this->db->insert('avaliacao_exp', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->input->post();
        if (empty($data['id_modelo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo não deve ficar sem nome']));
        }

        $data['data_inicio'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_inicio'])));
        $data['data_termino'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_termino'])));

        if (!isset($data['ativo'])) {
            $data['ativo'] = 0;
        }

        $where = ['id' => $data['id']];
        unset($data['id']);

        $status = $this->db->update('avaliacao_exp', $data, $where);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete(string $id = null)
    {
        $status = $this->db->delete('avaliacao_exp', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function enviar_email()
    {
        $idUsuario = $this->input->post('id');
        $status = $this->input->post('status');
        $mes = $this->input->post('mes');
        $ano = $this->input->post('ano');
        $mensagem = $this->input->post('mensagem');

        $this->load->helper(['date']);

        $email['titulo'] = 'E-mail de convocação para Exame Periódico';
        $email['id_remetente'] = $this->session->userdata('id');
        $email['data_cadastro'] = mdate('%Y-%m-%d %H:%i:%s');

        $qb = $this->db
            ->select('a.id_usuario, b.nome, b.email, a.data_programada')
            ->select("DATE_FORMAT(a.data_programada, '%d/%m/%Y') AS data_programada", false)
            ->join('usuarios b', 'b.id = a.id_usuario');
        if ($idUsuario) {
            $qb->where('a.id_usuario', $idUsuario);
        }
        if ($status === '0') {
            $qb->where('a.data_realizacao', null);
        } elseif ($status === '1') {
            $qb->where('a.data_realizacao !=', null);
        }

        if ($mes) {
            $qb->where("DATE_FORMAT(a.data_programada, '%m') =", $mes);
        }
        if ($ano) {
            $qb->where("DATE_FORMAT(a.data_programada, '%Y') =", $ano);
        }
        $destinatarios = $qb
            ->get('usuarios_exames_periodicos a')
            ->result();

        $remetente = $this->db
            ->select('a.nome, a.email, IFNULL(b.email, a.email) AS email_empresa', false)
            ->join('usuarios b', 'b.id = a.id_empresa', 'left')
            ->where('a.id', $this->session->userdata('id'))
            ->get('usuarios a')
            ->row();

        $this->load->library('email');

        foreach ($destinatarios as $destinatario) {
            if ($mensagem) {
                $email['mensagem'] = $mensagem;
            } else {
                $email['mensagem'] = "Caro colaborador, você está convocado para realizar exame médico periódico na data de: $destinatario->data_programada. Favor verificar com o Departamento de Gestão de Pessoas";
            }

            $this->email->from($remetente->email, $remetente->nome);
            $this->email->to($destinatario->email);
            $this->email->cc($remetente->email_empresa);
            $this->email->bcc('contato@rhsuite.com.br');

            $this->email->subject($email['titulo']);
            $this->email->message($email['mensagem']);

            if ($this->email->send()) {
                $email['id_destinatario'] = $destinatario->id_usuario;
                $this->db->query($this->db->insert_string('mensagens_recebidas', $email));
                $this->db->query($this->db->insert_string('mensagens_enviadas', $email));
            } else {
                $status = false;
            }

            $this->email->clear();
        }

        echo json_encode(['status' => $status]);
    }
}
