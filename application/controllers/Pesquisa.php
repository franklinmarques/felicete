<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Pesquisa extends MY_Controller
{
    public function index()
    {
        $data = [
            'id_empresa' => $this->session->userdata('empresa'),
            'tipo' => '',
        ];

        $data['modelos'] = $this->db
            ->select('id, nome')
            ->where('id_empresa', $data['id_empresa'])
            ->get('pesquisa_modelos')
            ->result();

        $this->load->view('pesquisa', $data);
    }

    //--------------------------------------------------------------------

    public function clima()
    {
        $empresa = $this->session->userdata('empresa');
        $arrSql = ['depto', 'area', 'setor', 'cargo', 'funcao'];

        $data = array_combine($arrSql, array_pad([], count($arrSql), []));

        foreach ($arrSql as $field) {
            $sql = "SELECT DISTINCT(TRIM($field)) AS $field 
                    FROM usuarios 
                    WHERE id_empresa = '$empresa' AND NOT
                          ($field IS NULL OR $field = '')";

            $rows = $this->db
                ->query($sql)
                ->result_array();

            $data[$field] = ['' => 'Todos'];
            foreach ($rows as $row) {
                $data[$field][$row[$field]] = $row[$field];
            }
        }

        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['tipo'] = 'clima';

        $data['modelos'] = $this->db
            ->select('id, nome')
            ->where('id_empresa', $data['id_empresa'])
            ->where('tipo', 'C')
            ->get('pesquisa_modelos')
            ->result();

        $avaliadores = $this->db
            ->select('nome, id')
            ->where('id_empresa', $data['id_empresa'])
            ->order_by('nome', 'ASC')
            ->get('usuarios')
            ->result();

        $data['avaliadores'] = [];
        foreach ($avaliadores as $avaliador) {
            $data['avaliadores'][$avaliador->id] = $avaliador->nome;
        }
        $data['avaliado'] = ['' => 'selecione...'] + $data['avaliadores'];

        $this->load->view('pesquisa', $data);
    }

    //--------------------------------------------------------------------

    public function perfil()
    {
        $data = [
            'id_empresa' => $this->session->userdata('empresa'),
            'tipo' => 'perfil',
        ];

        $data['modelos'] = $this->db
            ->select('id, nome')
            ->where('id_empresa', $data['id_empresa'])
            ->where_in('tipo', ['P', 'M'])
            ->get('pesquisa_modelos')
            ->result();

        $this->load->view('pesquisa', $data);
    }

    //--------------------------------------------------------------------

    public function eneagrama()
    {
        $empresa = $this->session->userdata('empresa');
        $arrSql = ['depto', 'area', 'setor', 'cargo', 'funcao'];

        $data = array_combine($arrSql, array_pad([], count($arrSql), []));

        foreach ($arrSql as $field) {
            $sql = "SELECT DISTINCT(TRIM($field)) AS $field 
                    FROM usuarios 
                    WHERE id_empresa = '$empresa' AND NOT
                          ($field IS NULL OR $field = '')";

            $rows = $this->db
                ->query($sql)
                ->result_array();

            $data[$field] = ['' => 'Todos'];
            foreach ($rows as $row) {
                $data[$field][$row[$field]] = $row[$field];
            }
        }

        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['tipo'] = 'personalidade';

        $data['modelos'] = $this->db
            ->select('id, nome')
            ->where('id_empresa', $data['id_empresa'])
            ->where('tipo', 'E')
            ->get('pesquisa_modelos')
            ->result();

        $avaliadores = $this->db
            ->select('nome, id')
            ->where('id_empresa', $data['id_empresa'])
            ->order_by('nome', 'asc')
            ->get('usuarios')
            ->result();

        $data['avaliador'] = ['' => 'selecione...'];
        $data['avaliadores'] = [];
        foreach ($avaliadores as $avaliador) {
            $data['avaliador'][$avaliador->id] = $avaliador->nome;
            $data['avaliadores'][$avaliador->id] = $avaliador->nome;
        }
        $data['avaliado'] = ['' => 'selecione...'] + $data['avaliadores'];

        $this->load->view('pesquisa_eneagrama', $data);
    }

    //--------------------------------------------------------------------

    public function lifo()
    {
        $empresa = $this->session->userdata('empresa');
        $arrSql = ['depto', 'area', 'setor', 'cargo', 'funcao'];

        $data = array_combine($arrSql, array_pad([], count($arrSql), []));

        foreach ($arrSql as $field) {
            $sql = "SELECT DISTINCT(TRIM($field)) AS $field 
                    FROM usuarios 
                    WHERE id_empresa = '$empresa' AND NOT
                          ($field IS NULL OR $field = '')";

            $rows = $this->db
                ->query($sql)
                ->result_array();

            $data[$field] = ['' => 'Todos'];
            foreach ($rows as $row) {
                $data[$field][$row[$field]] = $row[$field];
            }
        }

        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['tipo'] = 'lifo';

        $data['modelos'] = $this->db
            ->select('id, nome')
            ->where('id_empresa', $data['id_empresa'])
            ->where('tipo', 'O')
            ->get('pesquisa_modelos')
            ->result();

        $avaliadores = $this->db
            ->select('nome, id')
            ->where('id_empresa', $data['id_empresa'])
            ->order_by('nome', 'ASC')
            ->get('usuarios')
            ->result();

        $data['avaliador'] = ['' => 'selecione...'];
        $data['avaliadores'] = [];
        foreach ($avaliadores as $avaliador) {
            $data['avaliador'][$avaliador->id] = $avaliador->nome;
            $data['avaliadores'][$avaliador->id] = $avaliador->nome;
        }
        $data['avaliado'] = ['' => 'selecione...'] + $data['avaliadores'];

        $this->load->view('pesquisa_lifo', $data);
    }

    //--------------------------------------------------------------------

    public function jung()
    {
        $empresa = $this->session->userdata('empresa');
        $arrSql = ['depto', 'area', 'setor', 'cargo', 'funcao'];

        $data = array_combine($arrSql, array_pad([], count($arrSql), []));

        foreach ($arrSql as $field) {
            $sql = "SELECT DISTINCT(TRIM($field)) AS $field 
                    FROM usuarios 
                    WHERE id_empresa = '$empresa' AND NOT
                          ($field IS NULL OR $field = '')";

            $rows = $this->db
                ->query($sql)
                ->result_array();

            $data[$field] = ['' => 'Todos'];
            foreach ($rows as $row) {
                $data[$field][$row[$field]] = $row[$field];
            }
        }

        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['tipo'] = 'jung';

        $data['modelos'] = $this->db
            ->select('id, nome')
            ->where('id_empresa', $data['id_empresa'])
            ->where('tipo', 'Q')
            ->get('pesquisa_modelos')
            ->result();

        $avaliadores = $this->db
            ->select('nome, id')
            ->where('id_empresa', $data['id_empresa'])
            ->order_by('nome', 'asc')
            ->get('usuarios')
            ->result();

        $data['avaliador'] = ['' => 'selecione...'];
        $data['avaliadores'] = [];
        foreach ($avaliadores as $avaliador) {
            $data['avaliador'][$avaliador->id] = $avaliador->nome;
            $data['avaliadores'][$avaliador->id] = $avaliador->nome;
        }

        $data['avaliado'] = ['' => 'selecione...'] + $data['avaliadores'];

        $this->load->view('pesquisa_jung1', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $id = null, string $tipo = null)
    {
        if (empty($id)) {
            $id = $this->session->userdata('empresa');
        }

        $sql = "SELECT a.nome,
                       b.nome AS modelo,
                       (CASE b.tipo 
                             WHEN 'C' THEN 'Clima' 
                             WHEN 'E' THEN 'Personalidade' 
                             WHEN 'P' THEN 'Perfil'
                             WHEN 'M' THEN 'Perfil múltiplo'
                             ELSE '' END) AS nome_tipo,
                       a.data_inicio,
                       a.data_termino,
                       a.id,
                       b.tipo
                FROM pesquisa a
                INNER JOIN pesquisa_modelos b ON 
                            b.id = a.id_modelo
                LEFT JOIN pesquisa_avaliadores c
                        ON c.id_pesquisa = a.id
                        AND b.tipo = 'E'
                LEFT JOIN usuarios d
                        ON d.id = c.id_avaliador
                WHERE b.id_empresa = '$id'";
        if ($tipo) {
            if ($tipo == 'clima') {
                $tipo = 'C';
            } elseif ($tipo == 'personalidade') {
                $tipo = 'E';
            } elseif ($tipo == 'perfil multiplo') {
                $tipo = 'M';
            } elseif ($tipo == 'perfil') {
                $tipo = 'P';
            }
            $sql .= " AND b.tipo = '$tipo'";
        }

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $acoes = '<button class="btn btn-sm btn-info" title="Editar" onclick="editPesquisa(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
			          <button class="btn btn-sm btn-danger" title="Excluir" onclick="deletePesquisa(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button> ';
            if ($row->tipo == 'C' || $row->tipo == 'E') {
                $acoes .= '<button class="btn btn-sm btn-info" title="Participantes" onclick="editParticipantes(\'' . $row->id . '\')"><i class="glyphicon glyphicon-plus"></i> Participantes</button>
			               <a class="btn btn-sm btn-primary" href="' . site_url('pesquisa/relatorio/' . $row->id) . '" title="Relatórios"><i class="glyphicon glyphicon-list-alt"></i> Relatórios</a>
			               <a class="btn btn-sm btn-primary" href="' . site_url('pesquisa/status/' . $row->id) . '" title="Status"><i class="glyphicon glyphicon-info-sign"></i> Status</a>';
            } elseif ($row->tipo == 'P' || $row->tipo == 'M') {
                $acoes .= '<a class="btn btn-sm btn-primary" href="' . site_url('pesquisa_avaliados/gerenciar/' . $row->id) . '" title="Avaliadores X Avaliados"><i class="glyphicon glyphicon-plus"></i> Avaliadores X Avaliados</a>';
            }

            $data[] = [
                $row->nome,
                $row->modelo,
                $row->nome_tipo,
                $row->data_inicio ? date('d/m/Y', strtotime(str_replace('-', '/', $row->data_inicio))) : '',
                $row->data_termino ? date('d/m/Y', strtotime(str_replace('-', '/', $row->data_termino))) : '',
                $acoes,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_eneagrama(string $id = null)
    {
        if (empty($id)) {
            $id = $this->session->userdata('empresa');
        }

        $sql = "SELECT d.nome AS avaliador,
                       b.nome AS modelo,
                       a.data_inicio,
                       a.data_termino,
                       c.id,
                       a.nome,
                       (CASE b.tipo 
                             WHEN 'E' THEN 'Personalidade' 
                             ELSE '' END) AS tipo
                FROM pesquisa a
                INNER JOIN pesquisa_modelos b ON 
                           b.id = a.id_modelo
                INNER JOIN pesquisa_avaliadores c
                           ON c.id_pesquisa = a.id
                           AND b.tipo = 'E'
                INNER JOIN usuarios d
                           ON d.id = c.id_avaliador
                WHERE b.id_empresa = '$id'
                      AND b.tipo = 'E'";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->avaliador,
                $row->modelo,
                $row->data_inicio ? date('d/m/Y', strtotime(str_replace('-', '/', $row->data_inicio))) : '',
                $row->data_termino ? date('d/m/Y', strtotime(str_replace('-', '/', $row->data_termino))) : '',
                '<button class="btn btn-sm btn-info" title="Editar" onclick="editPesquisa(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" title="Excluir" onclick="deletePesquisa(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                 <a class="btn btn-sm btn-primary" href="' . site_url('pesquisa_eneagrama/relatorio/' . $row->id) . '" title="Relatórios"><i class="glyphicon glyphicon-list-alt"></i> Relatórios</a>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_lifo(string $id = null)
    {
        if (empty($id)) {
            $id = $this->session->userdata('empresa');
        }

        $sql = "SELECT a.nome,
                       a.data_inicio,
                       a.data_termino,
                       b.nome AS modelo,
                       d.nome AS avaliador,
                       c.id AS id_avaliador, 
                       a.id
                FROM pesquisa a
                INNER JOIN pesquisa_modelos b ON 
                           b.id = a.id_modelo
                LEFT JOIN pesquisa_avaliadores c
                          ON c.id_pesquisa = a.id
                LEFT JOIN usuarios d
                          ON d.id = c.id_avaliador
                WHERE b.id_empresa = '$id'
                      AND b.tipo = 'O'";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            if ($row->id_avaliador) {
                $acoesAvaliador = '<button class="btn btn-sm btn-danger" title="Excluir avaliado(a)" onclick="deleteAvaliador(\'' . $row->id_avaliador . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                                   <a class="btn btn-sm btn-primary" href="' . site_url('pesquisa_lifo/relatorio/' . $row->id_avaliador) . '" title="Relatórios"><i class="glyphicon glyphicon-list-alt"></i> Relatórios</a>';
            } else {
                $acoesAvaliador = '<button class="btn btn-sm btn-danger disabled" title="Excluir avaliação"><i class="glyphicon glyphicon-trash"></i></button>
                                   <button class="btn btn-sm btn-primary disabled" title="Relatórios"><i class="glyphicon glyphicon-list-alt"></i> Relatórios</button>';
            }

            $data[] = [
                $row->nome,
                $row->data_inicio ? date('d/m/Y', strtotime(str_replace('-', '/', $row->data_inicio))) : '',
                $row->data_termino ? date('d/m/Y', strtotime(str_replace('-', '/', $row->data_termino))) : '',
                '<button class="btn btn-sm btn-info" title="Editar avaliação" onclick="editPesquisa(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" title="Excluir avaliação" onclick="deletePesquisa(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>',
                $row->avaliador,
                $acoesAvaliador,
                $row->id,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_jung(string $id = null)
    {
        if (empty($id)) {
            $id = $this->session->userdata('empresa');
        }

        $sql = "SELECT a.nome,
                       a.data_inicio,
                       a.data_termino,
                       b.nome AS modelo,
                       d.nome AS avaliador,
                       c.id AS id_avaliador, 
                       a.id
                FROM pesquisa a
                INNER JOIN pesquisa_modelos b ON 
                           b.id = a.id_modelo
                LEFT JOIN pesquisa_avaliadores c
                         ON c.id_pesquisa = a.id
                LEFT JOIN usuarios d
                         ON d.id = c.id_avaliador
                WHERE b.id_empresa = '$id'
                      AND b.tipo = 'Q'";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            if ($row->id_avaliador) {
                $acoesAvaliador = '<button class="btn btn-sm btn-danger" title="Excluir avaliado(a)" onclick="deleteAvaliador(\'' . $row->id_avaliador . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                                   <a class="btn btn-sm btn-primary" href="' . site_url('pesquisa_jung/relatorio/' . $row->id_avaliador) . '" title="Relatórios"><i class="glyphicon glyphicon-list-alt"></i> Relatórios</a>';
            } else {
                $acoesAvaliador = '<button class="btn btn-sm btn-danger disabled" title="Excluir avaliação"><i class="glyphicon glyphicon-trash"></i></button>
                                   <button class="btn btn-sm btn-primary disabled" title="Relatórios"><i class="glyphicon glyphicon-list-alt"></i> Relatórios</button>';
            }
            $data[] = [
                $row->nome,
                $row->data_inicio ? date('d/m/Y', strtotime(str_replace('-', '/', $row->data_inicio))) : '',
                $row->data_termino ? date('d/m/Y', strtotime(str_replace('-', '/', $row->data_termino))) : '',
                '<button class="btn btn-sm btn-info" title="Editar avaliação" onclick="editPesquisa(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" title="Excluir avaliação" onclick="deletePesquisa(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>',
                $row->avaliador,
                $acoesAvaliador,
                $row->id,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_avaliadores()
    {
        $where = array_filter($this->input->post());

        $rows = $this->db->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'ASC')
            ->get_where('usuarios', $where)
            ->result_array();

        $options = array_column($rows, 'nome', 'id');

        $data['avaliadores'] = form_multiselect('avaliadores', $options, [], 'size="10" id="avaliadores" class="demo2"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(string $id = null)
    {
        $data = $this->db
            ->select('*, NULL AS avaliador', false)
            ->get_where('pesquisa', ['id' => $id])
            ->row();

        $data->data_inicio = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_inicio)));
        $data->data_termino = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_termino)));

        $modelo = $this->db
            ->select('tipo')
            ->get_where('pesquisa_modelos', ['id' => $data->id_modelo])
            ->row();

        if ($modelo->tipo == 'E') {
            $avaliador = $this->db
                ->select('id_avaliador AS id', false)
                ->get_where('pesquisa_avaliadores', ['id_pesquisa' => $id])
                ->row();

            $data->avaliador = $avaliador->id;
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_eneagrama(string $id = null)
    {
        $data = $this->db
            ->select('a.id, a.id_avaliador')
            ->select('b.id AS id_pesquisa, b.nome, b.id_modelo')
            ->select("DATE_FORMAT(b.data_inicio, '%d/%m/%Y') AS data_inicio", false)
            ->select("DATE_FORMAT(b.data_termino, '%d/%m/%Y') AS data_termino", false)
            ->join('pesquisa b', 'b.id = a.id_pesquisa')
            ->where('a.id', $id)
            ->get('pesquisa_avaliadores a')
            ->row();

        if (empty($data)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Pesquisa de eneagrama não encontrada']));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_lifo(string $id = null)
    {
        $data = $this->db
            ->get_where('pesquisa', ['id' => $id])
            ->row();

        $data->data_inicio = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_inicio)));
        $data->data_termino = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_termino)));

        $sql = "SELECT id, nome
                FROM usuarios
                WHERE id_empresa = '{$this->session->userdata('empresa')}'
                      AND tipo = 'funcionario'
                ORDER BY nome ASC";

        $rowsAvaliadores = $this->db
            ->query($sql)
            ->result();

        $avaliadores = array_column($rowsAvaliadores, 'nome', 'id');

        $rowsAvaliadoresSelecionados = $this->db
            ->select('id_avaliador')
            ->where('id_pesquisa', $id)
            ->get('pesquisa_avaliadores')
            ->result();

        $avaliadoresSelecionados = array_column($rowsAvaliadoresSelecionados, 'id_avaliador') + [''];

        $data->avaliadores = form_multiselect('', $avaliadores, $avaliadoresSelecionados);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_jung(string $id = null)
    {
        $data = $this->db
            ->get_where('pesquisa', ['id' => $id])
            ->row();

        $data->data_inicio = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_inicio)));
        $data->data_termino = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_termino)));

        $sql = "SELECT id, nome
                FROM usuarios
                WHERE id_empresa = '{$this->session->userdata('empresa')}'
                      AND tipo = 'funcionario'
                ORDER BY nome ASC";

        $rowsAvaliadores = $this->db->query($sql)->result();

        $avaliadores = array_column($rowsAvaliadores, 'nome', 'id');

        $rowsAvaliadoresSelecionados = $this->db
            ->select('id_avaliador')
            ->where('id_pesquisa', $id)
            ->get('pesquisa_avaliadores')
            ->result();

        $avaliadoresSelecionados = array_column($rowsAvaliadoresSelecionados, 'id_avaliador') + [''];

        $data->avaliadores = form_multiselect('', $avaliadores, $avaliadoresSelecionados);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_participantes(string $id = null)
    {
        $row = $this->db
            ->get_where('pesquisa', ['id' => $id])
            ->row();

        if (empty($row)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Pesquisa de clima não encontrada']));
        }

        $avaliadores = $this->db
            ->get_where('pesquisa_avaliadores', ['id_pesquisa' => $row->id, 'id_avaliado' => null])
            ->result();

        $data['pesquisa'] = $row->id;
        $data['avaliadores'] = [];
        foreach ($avaliadores as $avaliador) {
            $data['avaliadores'][] = $avaliador->id_avaliador;
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();
        if (empty($data['id_modelo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo não deve ficar sem nome']));
        }

        $avaliadores = $data['avaliador'] ?? null;
        if (is_string($avaliadores)) {
            $avaliadores = [$avaliadores];
        }

        $modelo = $this->db
            ->select('tipo')
            ->get_where('pesquisa_modelos', ['id' => $data['id_modelo']])
            ->row();

        if ($modelo->tipo == 'E' and empty($avaliadores)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Nenhum avaliador incluso']));
        }

        $data['data_inicio'] = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $data['data_inicio']) . ' 00:00:00'));
        $data['data_termino'] = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $data['data_termino']) . ' 23:59:59'));

        if (isset($data['avaliador'])) {
            unset($data['avaliador']);
        }
        if (isset($data['id_pesquisa'])) {
            unset($data['id_pesquisa']);
        }

        $this->db->trans_start();
        $this->db->insert('pesquisa', $data);

        if ($modelo->tipo == 'E') {
            $pesquisa = $this->db->insert_id();
            $data2 = [];
            foreach ($avaliadores as $avaliador) {
                $data2[] = [
                    'id_pesquisa' => $pesquisa,
                    'id_avaliador' => $avaliador,
                ];
            }
            $this->db->insert_batch('pesquisa_avaliadores', $data2);
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_add_participantes()
    {
        $avaliadores = $this->input->post('avaliadores');
        if (empty($avaliadores)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Nenhum avaliador incluso']));
        }
        $pesquisa = $this->input->post('pesquisa');

        $this->db->trans_begin();

        foreach ($avaliadores as $avaliador) {
            $data = [
                'id_pesquisa' => $pesquisa,
                'id_avaliador' => $avaliador,
            ];

            $this->db->query($this->db->insert_string('pesquisa_avaliadores', $data));
        }

        $status = $this->db->trans_status();
        if ($status === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_add_lifo()
    {
        $data = $this->input->post();
        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'O nome da avaliação é obrigatório']));
        }
        if (empty($data['id_modelo'])) {
            exit(json_encode(['erro' => 'O modelo da avaliacao é obrigatório']));
        }

        $avaliadores = $data['avaliador'] ?? null;
        if (is_string($avaliadores)) {
            $avaliadores = [$avaliadores];
        }

        $modelo = $this->db
            ->select('tipo')
            ->get_where('pesquisa_modelos', ['id' => $data['id_modelo'], 'tipo' => 'O'])
            ->row();

        if (empty($modelo)) {
            exit(json_encode(['erro' => 'Nenhum modelo encontrado']));
        }

        $data['data_inicio'] = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $data['data_inicio']) . ' 00:00:00'));
        $data['data_termino'] = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $data['data_termino']) . ' 23:59:59'));

        if (isset($data['avaliador'])) {
            unset($data['avaliador']);
        }
        if (isset($data['id_pesquisa'])) {
            unset($data['id_pesquisa']);
        }

        $this->db->trans_start();

        $this->db->insert('pesquisa', $data);

        if ($avaliadores) {
            $pesquisa = $this->db->insert_id();
            $data2 = [];
            foreach ($avaliadores as $avaliador) {
                $data2[] = [
                    'id_pesquisa' => $pesquisa,
                    'id_avaliador' => $avaliador,
                ];
            }

            $this->db->insert_batch('pesquisa_avaliadores', $data2);
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_add_jung()
    {
        $data = $this->input->post();
        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'O nome da avaliação é obrigatório']));
        }
        if (empty($data['id_modelo'])) {
            exit(json_encode(['erro' => 'O modelo da avaliacao é obrigatório']));
        }

        $avaliadores = $data['avaliador'] ?? null;
        if (is_string($avaliadores)) {
            $avaliadores = [$avaliadores];
        }

        $modelo = $this->db
            ->select('tipo')
            ->get_where('pesquisa_modelos', ['id' => $data['id_modelo'], 'tipo' => 'Q'])
            ->row();

        if (empty($modelo)) {
            exit(json_encode(['erro' => 'Nenhum modelo encontrado']));
        }

        $data['data_inicio'] = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $data['data_inicio']) . ' 00:00:00'));
        $data['data_termino'] = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $data['data_termino']) . ' 23:59:59'));

        if (isset($data['avaliador'])) {
            unset($data['avaliador']);
        }
        if (isset($data['id_pesquisa'])) {
            unset($data['id_pesquisa']);
        }

        $this->db->trans_start();

        $this->db->insert('pesquisa', $data);

        if ($avaliadores) {
            $pesquisa = $this->db->insert_id();
            $data2 = [];
            foreach ($avaliadores as $avaliador) {
                $data2[] = [
                    'id_pesquisa' => $pesquisa,
                    'id_avaliador' => $avaliador,
                ];
            }

            $this->db->insert_batch('pesquisa_avaliadores', $data2);
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->input->post();
        if (empty($data['id_modelo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo não deve ficar sem nome']));
        }

        $avaliador = $data['avaliador'] ?? null;

        $modelo = $this->db
            ->select('tipo')
            ->get_where('pesquisa_modelos', ['id' => $data['id_modelo']])
            ->row();

        if ($modelo->tipo == 'E' and empty($avaliador)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Nenhum avaliador incluso']));
        }

        $data['data_inicio'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_inicio'])));
        $data['data_termino'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_termino'])));

        $id = $data['id'];
        unset($data['id'], $data['avaliador']);
        $where = ['id' => $id];

        $this->db->trans_start();

        $this->db->update('pesquisa', $data, $where);

        if ($modelo->tipo == 'E') {
            $where2 = ['id_pesquisa' => $id];
            $data2 = [
                'id_avaliador' => $avaliador,
            ];

            $this->db->update('pesquisa_avaliadores', $data2, $where2);
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_eneagrama()
    {
        $data = $this->input->post();
        if (empty($data['nome']) or empty($data['id_modelo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo não deve ficar sem nome']));
        }

        $idAvaliador = $data['id_avaliador'] ?? null;

        $modelo = $this->db
            ->select('tipo')
            ->get_where('pesquisa_modelos', ['id' => $data['id_modelo']])
            ->row();

        if ($modelo->tipo == 'E' and empty($idAvaliador)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Nenhum avaliador incluso']));
        }

        $data['data_inicio'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_inicio'])));
        $data['data_termino'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_termino'])));

        $id = $data['id'];
        $idPesquisa = $data['id_pesquisa'];
        unset($data['id'], $data['id_pesquisa'], $data['id_avaliador']);
        $where = ['id' => $idPesquisa];

        $this->db->trans_start();

        $this->db->update('pesquisa', $data, $where);

        if ($modelo->tipo == 'E') {
            $data2 = [
                'id_pesquisa' => $idPesquisa,
                'id_avaliador' => $idAvaliador,
            ];

            $this->db->update('pesquisa_avaliadores', $data2, ['id' => $id]);
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_lifo()
    {
        $data = $this->input->post();
        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'O nome da avaliação é obrigatório']));
        }
        if (empty($data['id_modelo'])) {
            exit(json_encode(['erro' => 'O modelo da avaliacao é obrigatório']));
        }

        $avaliadores = $data['avaliador'] ?? [0];

        $modelo = $this->db
            ->select('tipo')
            ->get_where('pesquisa_modelos', ['id' => $data['id_modelo'], 'tipo' => 'O'])
            ->row();

        if (empty($modelo)) {
            exit(json_encode(['erro' => 'Nenhum modelo encontrado']));
        }

        $data['data_inicio'] = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $data['data_inicio']) . ' 00:00:00'));
        $data['data_termino'] = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $data['data_termino']) . ' 23:59:59'));

        $idPesquisa = $data['id_pesquisa'];
        unset($data['id'], $data['id_pesquisa'], $data['id_avaliador'], $data['avaliador']);
        $where = ['id' => $idPesquisa];

        $this->db->trans_start();

        $this->db->update('pesquisa', $data, $where);

        $this->db
            ->where('id_pesquisa', $idPesquisa)
            ->where_not_in('id_avaliador', $avaliadores)
            ->delete('pesquisa_avaliadores');

        $rowsAvaliadores = $this->db
            ->select('id_avaliador')
            ->where('id_pesquisa', $idPesquisa)
            ->get('pesquisa_avaliadores')
            ->result();

        $avaliadoresExistentes = array_column($rowsAvaliadores, 'id_avaliador');
        $avaliadores = array_diff($avaliadores, $avaliadoresExistentes);

        $data2 = [];
        if ($avaliadores) {
            foreach ($avaliadores as $avaliador) {
                $data2[] = [
                    'id_pesquisa' => $idPesquisa,
                    'id_avaliador' => $avaliador,
                ];
            }

            $this->db->insert_batch('pesquisa_avaliadores', $data2);
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_jung()
    {
        $data = $this->input->post();
        if (strlen($data['nome']) == 0) {
            exit(json_encode(['erro' => 'O nome da avaliação é obrigatório']));
        }
        if (empty($data['id_modelo'])) {
            exit(json_encode(['erro' => 'O modelo da avaliacao é obrigatório']));
        }

        $avaliadores = $data['avaliador'] ?? [0];

        $modelo = $this->db
            ->select('tipo')
            ->get_where('pesquisa_modelos', ['id' => $data['id_modelo'], 'tipo' => 'Q'])
            ->row();

        if (empty($modelo)) {
            exit(json_encode(['erro' => 'Nenhum modelo encontrado']));
        }

        $data['data_inicio'] = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $data['data_inicio']) . ' 00:00:00'));
        $data['data_termino'] = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $data['data_termino']) . ' 23:59:59'));

        $idPesquisa = $data['id_pesquisa'];
        unset($data['id'], $data['id_pesquisa'], $data['id_avaliador'], $data['avaliador']);
        $where = ['id' => $idPesquisa];

        $this->db->trans_start();

        $this->db->update('pesquisa', $data, $where);

        $this->db
            ->where('id_pesquisa', $idPesquisa)
            ->where_not_in('id_avaliador', $avaliadores)
            ->delete('pesquisa_avaliadores');

        $rowsAvaliadores = $this->db
            ->select('id_avaliador')
            ->where('id_pesquisa', $idPesquisa)
            ->get('pesquisa_avaliadores')
            ->result();

        $avaliadoresExistentes = array_column($rowsAvaliadores, 'id_avaliador');
        $avaliadores = array_diff($avaliadores, $avaliadoresExistentes);

        $data2 = [];
        if ($avaliadores) {
            foreach ($avaliadores as $avaliador) {
                $data2[] = [
                    'id_pesquisa' => $idPesquisa,
                    'id_avaliador' => $avaliador,
                ];
            }

            $this->db->insert_batch('pesquisa_avaliadores', $data2);
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_participantes()
    {
        $postAvaliadores = $this->input->post('avaliadores');
        $avaliadores = is_array($postAvaliadores) ? $postAvaliadores : [$postAvaliadores];
        if (empty($avaliadores)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Nenhum avaliador incluso']));
        }
        $pesquisa = $this->input->post('pesquisa');

        $this->db->trans_begin();

        $strAvaliadores = implode(',', $avaliadores);
        $delete = "DELETE FROM pesquisa_avaliadores 
                   WHERE id_pesquisa = '$pesquisa' AND 
                         id_avaliado IS NULL AND
                         id_avaliador NOT IN ($strAvaliadores)";

        $this->db->query($delete);

        $select = "SELECT id, id_avaliador 
                   FROM pesquisa_avaliadores 
                   WHERE id_pesquisa = '$pesquisa' AND 
                         id_avaliado IS NULL";

        $rows = $this->db->query($select)->result();

        $arrAvaliadores = [];
        foreach ($rows as $row) {
            $arrAvaliadores[$row->id] = $row->id_avaliador;
        }

        $keysAvaliadores = array_flip($arrAvaliadores);

        foreach ($avaliadores as $avaliador) {
            $data = [
                'id_pesquisa' => $pesquisa,
                'id_avaliador' => $avaliador,
            ];

            if (in_array($avaliador, $arrAvaliadores)) {
                $where = ['id' => $keysAvaliadores[$avaliador]];

                $this->db->query($this->db->update_string('pesquisa_avaliadores', $data, $where));
            } else {
                $this->db->query($this->db->insert_string('pesquisa_avaliadores', $data));
            }
        }

        $status = $this->db->trans_status();
        if ($status === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete(string $id = null)
    {
        $status = $this->db->delete('pesquisa', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_eneagrama(string $id = null)
    {
        $pesquisa = $this->db
            ->select('id_pesquisa AS id')
            ->get_where('pesquisa_avaliadores', ['id' => $id])
            ->row();

        $status = $this->db->delete('pesquisa_avaliadores', ['id' => $id]);

        $numRows = $this->db
            ->get_where('pesquisa_avaliadores', ['id_pesquisa' => $pesquisa->id])
            ->num_rows();

        if ($numRows == 0) {
            $status = $this->db->delete('pesquisa', ['id' => $pesquisa->id]);
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_lifo(string $id = null)
    {
        $status = $this->db->delete('pesquisa_avaliadores', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_jung(string $id = null)
    {
        $status = $this->db->delete('pesquisa_avaliadores', ['id' => $id]);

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

    //--------------------------------------------------------------------

    public function status(string $id = null)
    {
        $sql = "SELECT a.id, 
                       b.nome, 
                       b.tipo, 
                       DATE_FORMAT(a.data_inicio, '%d/%m/%Y') AS data_inicio, 
                       DATE_FORMAT(a.data_termino, '%d/%m/%Y') AS data_termino, 
                       'PESQUISA DE CLIMA - ANDAMENTO' as titulo
                FROM pesquisa a 
                INNER JOIN pesquisa_modelos b ON 
                           b.id = a.id_modelo 
                WHERE a.id = '$id'";

        $row = $this->db->query($sql)->row();

        if ($row->tipo == 'P') {
            $row->titulo = 'PESQUISA DE PERFIL - ANDAMENTO';
            $query = "SELECT c.nome, 
                             c.funcao, 
                             CONCAT_WS('/', c.depto, c.area, c.setor) AS depto, 
                             DATE_FORMAT(c.data_admissao, '%d/%m/%Y') AS data_admissao
                      FROM pesquisa_avaliados a 
                      INNER JOIN pesquisa b ON 
                                 b.id = a.id_pesquisa 
                      INNER JOIN usuarios c ON
                                 c.id = a.id_avaliado
                      WHERE a.id_pesquisa = '$row->id'";
            $data['avaliado'] = $this->db->query($query)->row();
        }

        $data['pesquisa'] = $row;

        $query = "SELECT s.nome, 
                         s.funcao, 
                         s.depto, 
                         (s.qtde_perguntas > 0 AND s.qtde_respostas > 0) AS status 
                  FROM (SELECT c.nome, 
                               c.funcao, 
                               CONCAT_WS('/', c.depto, c.area, c.setor) AS depto, 
                               (SELECT count(p.id) 
                                FROM pesquisa_perguntas p 
                                INNER JOIN pesquisa_modelos m ON 
                                           m.id = p.id_modelo 
                                WHERE m.id = b.id_modelo) AS qtde_perguntas,
                               (SELECT count(r.id_pergunta) 
                                FROM pesquisa_resultados r 
                                WHERE r.id_avaliador = a.id) AS qtde_respostas
                        FROM pesquisa_avaliadores a 
                        INNER JOIN pesquisa b ON 
                                   b.id = a.id_pesquisa 
                        INNER JOIN usuarios c ON
                                   c.id = a.id_avaliador
                        WHERE a.id_pesquisa = '$row->id') s";

        $avaliadores = $this->db->query($query)->result();

        $data['avaliadores'] = [];
        foreach ($avaliadores as $avaliador) {
            $data['avaliadores'][] = $avaliador;
        }

        $this->load->view('pesquisa_status', $data);
    }

    //--------------------------------------------------------------------

    public function relatorio(string $idPesquisa = null, ?bool $pdf = false)
    {
        if (empty($idPesquisa)) {
            $idPesquisa = $this->uri->rsegment(3);
        }

        $data['empresa'] = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $sql = "SELECT a.id, 
                       b.nome, 
                       b.tipo, 
                       '{$this->input->get('depto')}' AS depto,
                       '{$this->input->get('area')}' AS area,
                       '{$this->input->get('setor')}' AS setor,
                       DATE_FORMAT(a.data_inicio, '%d/%m/%Y') AS data_inicio, 
                       DATE_FORMAT(a.data_termino, '%d/%m/%Y') AS data_termino
                FROM pesquisa a 
                INNER JOIN pesquisa_modelos b ON 
                           b.id = a.id_modelo 
                WHERE a.id = '$idPesquisa'";

        $row = $this->db->query($sql)->row();

        $data['pesquisa'] = $row;

        $sql2 = "SELECT a.alternativa
                 FROM pesquisa_alternativas a 
                 INNER JOIN pesquisa_modelos b ON 
                            b.id = a.id_modelo 
                 INNER JOIN pesquisa c ON
                            c.id_modelo = b.id
                 WHERE c.id = '$row->id' AND 
                       a.id_pergunta IS NULL";

        $alternativas = $this->db->query($sql2)->result();

        $data['alternativas'] = $alternativas;

        foreach (['depto', 'area', 'setor'] as $field) {
            $sql3 = "SELECT DISTINCT(c.$field)  
                     FROM pesquisa_avaliadores a 
                     INNER JOIN pesquisa b ON 
                                b.id = a.id_pesquisa 
                     INNER JOIN usuarios c ON 
                                c.id = a.id_avaliador
                     WHERE a.id_pesquisa = '$row->id' AND 
                           c.$field IS NOT NULL";

            $rows = $this->db->query($sql3)->result();

            $data[$field] = [];
            foreach ($rows as $row2) {
                $data[$field][$row2->$field] = $row2->$field;
            }
        }

        $data['is_pdf'] = $pdf;

        if ($pdf) {
            $depto = $this->input->get('depto');
            $area = $this->input->get('area');
            $setor = $this->input->get('setor');

            $data['data'] = $this->getRelatorio($idPesquisa, $depto, $area, $setor);

            return $this->load->view('getpesquisa_relatorio', $data, true);
        }

        $this->load->view('pesquisa_relatorio', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_relatorio(string $id = null)
    {
        $depto = $this->input->post('depto');
        $area = $this->input->post('area');
        $setor = $this->input->post('setor');

        $data = $this->getRelatorio($id, $depto, $area, $setor);

        $output = [
            'draw' => $this->input->post('draw'),
            'data' => $data,
        ];
        //output to json format
        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    private function getRelatorio(?int $id, ?string $depto, ?string $area, ?string $setor): array
    {
        $where = array_filter(['b.depto' => $depto, 'b.area' => $area, 'b.setor' => $setor]);

        $qb = $this->db
            ->select('a.id')
            ->join('usuarios b', 'b.id = a.id_avaliador')
            ->where('a.id_pesquisa', $id);
        if ($where) {
            $qb->where($where);
        }
        $rows = $qb
            ->get('pesquisa_avaliadores a')
            ->result();

        $avaliadores = [];
        foreach ($rows as $row) {
            $avaliadores[] = $row->id;
        }

        $strAvaliadores = implode(',', $avaliadores);

        $sql = "SELECT a.id,
                       d.categoria,
                       a.pergunta 
                FROM pesquisa_perguntas a 
                INNER JOIN pesquisa_modelos b ON 
                           b.id = a.id_modelo 
                INNER JOIN pesquisa c ON
                           c.id_modelo = b.id
                LEFT JOIN pesquisa_categorias d ON
                          d.id = a.id_categoria
                WHERE c.id = '$id' 
                ORDER BY d.id, 
                         a.id";

        $perguntas = $this->db->query($sql)->result();

        $sql3 = "SELECT a.id,
                        a.alternativa, 
                        a.peso 
                 FROM pesquisa_alternativas a 
                 INNER JOIN pesquisa_modelos b ON 
                            b.id = a.id_modelo 
                 INNER JOIN pesquisa c ON
                            c.id_modelo = b.id
                 WHERE c.id = '$id' AND 
                       a.id_pergunta IS NULL";

        $alternativas = $this->db->query($sql3)->result();

        $data = [];

        if ($avaliadores) {
            $sql4 = "SELECT distinct(a.id_pergunta), 
                        a.id_alternativa, 
                        COUNT(a.id_alternativa) / (SELECT count(b.id_pergunta) 
                                                   FROM pesquisa_resultados b 
                                                   WHERE b.id_avaliador IN ($strAvaliadores) and 
                                                         b.id_pergunta = a.id_pergunta) * 100 AS resposta
                 FROM pesquisa_resultados a
                 WHERE a.id_avaliador IN ($strAvaliadores) 
                 GROUP BY a.id_pergunta, 
                          a.id_alternativa";

            $rows2 = $this->db->query($sql4)->result();

            $resultado = [];
            foreach ($rows2 as $row2) {
                $resultado[$row2->id_pergunta][$row2->id_alternativa] = $row2->resposta;
            }
        }

        foreach ($perguntas as $pergunta) {
            $row = [];
            $row[] = $pergunta->categoria;
            $row[] = $pergunta->pergunta;

            $resposta = [];
            if (isset($resultado[$pergunta->id])) {
                $resposta = $resultado[$pergunta->id];
            }

            foreach ($alternativas as $alternativa) {
                if (isset($resposta[$alternativa->id])) {
                    $row[] = round($resposta[$alternativa->id], 2);
                } elseif ($resposta) {
                    $row[] = 0;
                } else {
                    $row[] = null;
                }
            }

            $data[] = $row;
        }

        return $data;
    }

    //--------------------------------------------------------------------

    public function pdf_relatorio()
    {
        $this->load->library('m_pdf');

        $stylesheet = 'table.pesquisa thead th {
                        font - size: 11px; padding: 5px; font - weight: normal; } ';
        $stylesheet .= 'table.pesquisa tbody tr {
                        border - width: 5px; border - color: #ddd; } ';
        $stylesheet .= 'table.pesquisa tbody tr th { font-size: 11px; padding: 2px; } ';
        $stylesheet .= 'table.pesquisa tbody tr:nth-child(2) td { border-top: 1px solid #ddd;} ';
        $stylesheet .= 'table.pesquisa tbody td { font-size: 11px; padding: 5px; border-top: 1px solid #ddd;} ';
        $stylesheet .= 'table.pesquisa tbody td strong { font-weight: bold; } ';

        $stylesheet .= 'table.resultado tr th, table.resultado tr td { font-size: 11px; padding: 5px; } ';
        $stylesheet .= 'table.resultado thead tr th { background-color: #f5f5f5; } ';
        $stylesheet .= 'table.resultado thead tr th.text-center { width: auto; } ';
        $stylesheet .= 'table.resultado tbody tr th { background-color: #dff0d8; } ';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->relatorio($this->uri->rsegment(3), true));

        $sql = "SELECT a.nome
                FROM pesquisa a 
                WHERE a.id = {$this->uri->rsegment(3)}";

        $row = $this->db->query($sql)->row();

        $this->m_pdf->pdf->Output($row->nome . '.pdf', 'D');
    }
}
