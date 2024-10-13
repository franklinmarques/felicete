<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Controle_frequencias extends MY_Controller
{
    public function index()
    {
        $this->load->library('calendar');

        $data = $this->input->get();

        $data['id_empresa'] = $this->session->userdata('empresa');

        $data['mes'] = $this->calendar->get_month_name(date('m'));

        if ($this->session->userdata('tipo') == 'funcionario' and in_array($this->session->userdata('nivel'), [3, 7, 8, 18]) == false) {
            $usuario = $this->db
                ->select('b.id AS id_depto')
                ->join('empresa_departamentos b', 'b.id = a.id_depto OR b.nome = a.depto')
                ->where('a.id', $this->session->userdata('id'))
                ->get('usuarios a')
                ->row();

            $data['depto'] = [$usuario->id_depto => $usuario->depto];

            $areas = $this->db
                ->select('id, nome')
                ->where('id_departamento', $usuario->id_depto)
                ->order_by('nome', 'asc')
                ->get('empresa_areas')
                ->result();

            $data['area'] = ['' => 'selecione...'] + array_column($areas, 'nome', 'id');
        } else {
            $deptos = $this->db
                ->select('id, nome')
                ->where('id_empresa', $data['id_empresa'])
                ->order_by('nome', 'asc')
                ->get('empresa_departamentos')
                ->result();

            $data['depto'] = ['' => 'selecione...'] + array_column($deptos, 'nome', 'id');
            $data['area'] = ['' => 'selecione...'];

        }
        $data['setor'] = ['' => 'selecione...'];

        $this->load->view('controle_frequencias', $data);
    }

    //--------------------------------------------------------------------

    public function filtrar()
    {
        $depto = $this->input->post('depto');
        $area = $this->input->post('area');
        $setor = $this->input->post('setor');

        $rowAreas = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_departamentos b', 'b.id = a.id_departamento')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('b.id', $depto)
            ->order_by('a.nome', 'asc')
            ->get('empresa_areas a')
            ->result();

        $areas = array_column($rowAreas, 'nome', 'id');

        $rowSetores = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->join('empresa_departamentos c', 'c.id = b.id_departamento')
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->where('c.id', $depto)
            ->where('b.id', $area)
            ->order_by('a.nome', 'asc')
            ->get('empresa_setores a')
            ->result();

        $setores = array_column($rowSetores, 'nome', 'id');

        $data['area'] = form_dropdown('', ['' => 'selecione...'] + $areas, $area);
        $data['setor'] = form_dropdown('', ['' => 'selecione...'] + $setores, $setor);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function listar()
    {
        $empresa = $this->session->userdata('empresa');
        $idDepto = $this->input->post('depto');
        $idArea = $this->input->post('area');
        $idSetor = $this->input->post('setor');
        $status = $this->input->post('status');
        $mes = $this->input->post('mes');
        $ano = $this->input->post('ano');
        $dataInicio = $this->input->post('data_inicio');
        $dataTermino = $this->input->post('data_termino');
        $colaborador = $this->input->post('colaborador');

        $qb = $this->db
            ->select('b.nome, a.data_hora, TIME(a.data_hora), a.turno_evento, a.saldo_horas, a.banco_horas')
            ->select('a.justificativa, IFNULL(a.aceite_justificativa, a.modo_cadastramento) AS status')
            ->select('a.data_aceite, c.nome AS usuario_aceite, a.observacoes_aceite')
            ->select('a.aceite_justificativa, a.id, a.id_usuario')
            ->select(["DATE_FORMAT(a.data_hora, '%d/%m/%Y') AS data"], false)
            ->select(["TIME_FORMAT(a.data_hora, '%H:%i') AS hora"], false)
            ->select(["DATE_FORMAT(a.data_aceite, '%d/%m/%Y') AS data_tratamento"], false)
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->join('usuarios c', 'c.id = a.id_usuario_aceite', 'left')
            ->group_start()
            ->where('b.id', $empresa)
            ->or_where('b.id_empresa', $empresa)
            ->group_end();
        if (!empty($dataInicio) or !empty($dataTermino)) {
            if (!empty($dataInicio)) {
                $dataInicio = date('Y-m-d 00:00:00', strtotime(str_replace('/', '-', $dataInicio)));
                $qb->where('a.data_hora >=', $dataInicio);
            }
            if (!empty($dataTermino)) {
                $dataTermino = date('Y-m-d 23:59:59', strtotime(str_replace('/', '-', $dataTermino)));
                $qb->where('a.data_hora <=', $dataTermino);
            }
        } else {
            $qb->where('YEAR(a.data_hora)', $ano)
                ->where('MONTH(a.data_hora)', $mes);
        }
        if (!empty($idDepto)) {
            $qb->where('a.id_depto', $idDepto);
        }
        if (!empty($idArea)) {
            $qb->where('a.id_area', $idArea);
        }
        if (!empty($idSetor)) {
            $qb->where('a.id_setor', $idSetor);
        }
        if (!empty($status)) {
            $qb->where('b.status', $status);
        }
        if (!empty($colaborador)) {
            $qb->where('a.id_usuario', $colaborador);
        }
        $query = $qb->get('usuarios_apontamentos_horas a');

        $config = [
            'search' => ['nome', 'justificativa', 'usuario_aceite', 'observacoes_aceite'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $this->load->model('usuario_apontamento_hora_model', 'UsuarioApontamentoHoraModel');

        $turnoEvento = $this->UsuarioApontamentoHoraModel::TURNOS_EVENTO;
        $modoCadastramento = $this->UsuarioApontamentoHoraModel::MODOS_CADASTRAMENTO;
        $statusAceite = $this->UsuarioApontamentoHoraModel::ACEITES_JUSTIFICATIVA;

        $this->load->helper('time');

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->data,
                $row->hora,
                $turnoEvento[$row->turno_evento] ?? null,
                timeSimpleFormat($row->saldo_horas),
                timeSimpleFormat($row->banco_horas),
                $row->justificativa,
                $row->aceite_justificativa ? ($statusAceite[$row->status] ?? '') : ($modoCadastramento[$row->status] ?? ''),
                $row->data_tratamento,
                $row->usuario_aceite,
                $row->observacoes_aceite,
                '<button class="btn btn-sm btn-info" onclick="editEvento(\'' . $row->id . '\')" title="Editar evento"><i class="glyphicon glyphicon-pencil"></i></button>
				 <button class="btn btn-sm btn-danger" onclick="deleteEvento(\'' . $row->id . '\')" title="Excluir evento"><i class="glyphicon glyphicon-trash"></i></button>',
                $row->id,
            ];
        }

        $colaboradores = array_column($output->data, 'nome', 'id_usuario');
        asort($colaboradores);

        $output->data = $data;

        $output->colaboradores = form_dropdown('', ['' => 'Todos'] + $colaboradores, $colaborador);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function editar()
    {
        $this->load->model('usuario_apontamento_hora_model', 'UsuarioApontamentoHoraModel');

        $data = $this->UsuarioApontamentoHoraModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit();
        }

        $usuario = $this->db
            ->select('nome')
            ->where('id', $data->id_usuario)
            ->get('usuarios')
            ->row();

        $data->nome = $usuario->nome;

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function salvar()
    {
        $this->load->library('entities');

        $data = $this->entities->create('UsuarioApontamentoHora', $this->input->post());
        if (!isset($data->aceite_justificativa)) {
            $data->aceite_justificativa = null;
        }

        $this->load->model('usuario_apontamento_hora_model', 'UsuarioApontamentoHoraModel');

        $this->UsuarioApontamentoHoraModel->setValidationRule('aceite_justificativa', 'required|is_natural|less_than_equal_to[1]');

        $this->UsuarioApontamentoHoraModel->setValidationLabel('aceite_justificativa', 'Status');
        $this->UsuarioApontamentoHoraModel->setValidationLabel('observacoes_aceite', 'Observações');

        $this->UsuarioApontamentoHoraModel->save($data) or exit(json_encode(['erro' => $this->UsuarioApontamentoHoraModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir()
    {
        $this->load->model('usuario_apontamento_hora_model', 'UsuarioApontamentoHoraModel');

        $this->UsuarioApontamentoHoraModel->delete($this->input->post('id')) or
        exit(json_encode(['erro' => $this->UsuarioApontamentoHoraModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function imprimir()
    {
        $idUsuario = $this->input->get('id_usuario');
        $mes = $this->input->get('mes');
        $ano = $this->input->get('ano');
        $dataInicio = $this->input->get('data_inicio');
        $dataTermino = $this->input->get('data_termino');
        $status = $this->input->get('status');

        $data = $this->db
            ->select('id AS id_empresa, foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row_array();

        $qb = $this->db
            ->select('a.id, a.nome')
            ->select('b.nome AS depto, c.nome AS area, d.nome AS setor')
            ->join('empresa_departamentos b', 'b.id = a.id_depto', 'left')
            ->join('empresa_areas c', 'c.id = a.id_area', 'left')
            ->join('empresa_setores d', 'd.id = a.id_setor', 'left')
            ->where('a.id', $idUsuario);
        if ($status) {
            $qb->where('a.status', $status);
        }
        $usuario = $qb
            ->get('usuarios a')
            ->row();

        $data['nome'] = $usuario->nome;
        $data['depto'] = $usuario->depto;
        $data['area'] = $usuario->area;
        $data['setor'] = $usuario->setor;

        $this->load->library('Calendar');
        $mesAno = ucfirst($this->calendar->get_month_name($mes)) . '/' . $ano;
        $data['mes_ano'] = $mesAno;
        $data['data_inicio'] = $dataInicio;
        $data['data_termino'] = $dataTermino;

        $qb = $this->db
            ->select('a.id, a.saldo_horas, a.observacoes_aceite, a.justificativa')
            ->select('DAY(a.data_hora) AS dia', false)
            ->select(["IF(turno_evento = 'E', TIME_FORMAT(a.data_hora, '%H:%i'), NULL) AS horario_entrada"], false)
            ->select(["IF(turno_evento = 'S', TIME_FORMAT(a.data_hora, '%H:%i'), NULL) AS horario_saida"], false)
            ->select(["DATE_FORMAT(a.data_aceite, '%d/%m/%Y') AS data_tratamento"], false)
            ->select('c.nome AS usuario_aceite, a.aceite_justificativa, IFNULL(a.aceite_justificativa, a.modo_cadastramento) AS status', false)
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->join('usuarios c', 'c.id = a.id_usuario_aceite', 'left')
            ->where('a.id_usuario', $idUsuario);
        if (!empty($dataInicio) or !empty($dataTermino)) {
            if (!empty($dataInicio)) {
                $dataInicio = date('Y-m-d 00:00:00', strtotime(str_replace('/', '-', $dataInicio)));
                $qb->where('a.data_hora >=', $dataInicio);
            }
            if (!empty($dataTermino)) {
                $dataTermino = date('Y-m-d 23:59:59', strtotime(str_replace('/', '-', $dataTermino)));
                $qb->where('a.data_hora <=', $dataTermino);
            }
        } else {
            $qb->where('YEAR(a.data_hora)', $ano)
                ->where('MONTH(a.data_hora)', $mes);
        }
        $eventos = $qb
            ->get('usuarios_apontamentos_horas a')
            ->result();

        $this->load->model('usuario_apontamento_hora_model', 'UsuarioApontamentoHoraModel');

        $data['rows'] = $eventos;
        $data['modoCadastramento'] = $this->UsuarioApontamentoHoraModel::MODOS_CADASTRAMENTO;
        $data['statusAceite'] = $this->UsuarioApontamentoHoraModel::ACEITES_JUSTIFICATIVA;

        $this->load->helper('time');
        $this->load->library('m_pdf');

        $stylesheet = '#totalizacao thead tr th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= '#totalizacao thead tr, #totalizacao tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= '#totalizacao tbody td { font-size: 11px; padding: 5px; } ';
        $stylesheet .= '#table thead th { font-size: 12px; padding: 5px; background-color: #f5f5f5;} ';
        $stylesheet .= '#table tbody td { font-size: 12px; padding: 5px; vertical-align: top; } ';

        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->load->view('controle_frequencias_pdf', $data, true));
        unset($data);

        $this->m_pdf->pdf->Output('Controle Frequências ' . $mesAno . '.pdf', 'D');
    }
}
