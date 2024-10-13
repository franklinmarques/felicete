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
            ->select('b.nome, a.data_hora, a.turno_evento, a.latitude, a.longitude, a.saldo_horas, a.banco_horas, a.descontos_folha', false)
            ->select('a.justificativa, IFNULL(a.aceite_justificativa, a.modo_cadastramento) AS status')
            ->select('a.data_aceite, c.nome AS usuario_aceite, a.observacoes_aceite')
            ->select('a.aceite_justificativa, a.id, a.id_usuario, a.modo_cadastramento')
            ->select(["DATE_FORMAT(a.data_hora, '%d/%m/%Y') AS data"], false)
            ->select(["TIME_FORMAT(a.data_hora, '%H:%i') AS hora"], false)
            ->select(["DATE_FORMAT(a.data_aceite, '%d/%m/%Y %H:%i') AS data_tratamento"], false)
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
        $query = $qb->get_compiled_select('usuarios_apontamentos_horas a');

        $config = [
            'search' => ['nome', 'justificativa', 'usuario_aceite', 'observacoes_aceite'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->query($query);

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
                $row->latitude,
                $row->longitude,
                timeSimpleFormat($row->saldo_horas),
                timeSimpleFormat($row->banco_horas),
                timeSimpleFormat($row->descontos_folha),
                $row->justificativa ?? '',
                $row->aceite_justificativa ? ($statusAceite[$row->status] ?? '') : ($modoCadastramento[$row->status] ?? ''),
                $row->data_tratamento,
                $row->usuario_aceite,
                $row->observacoes_aceite,
                '<button class="btn btn-sm btn-info" onclick="editEvento(\'' . $row->id . '\')" title="Editar evento"><i class="glyphicon glyphicon-pencil"></i></button>
				 <button class="btn btn-sm btn-danger" onclick="deleteEvento(\'' . $row->id . '\')" title="Excluir evento"><i class="glyphicon glyphicon-trash"></i></button>',
                $row->id,
                $modoCadastramento[$row->modo_cadastramento] ?? null,
            ];
        }

        $query2 = $this->db->query($query)->result_array();

        $colaboradores = array_column($query2, 'nome', 'id_usuario');
        asort($colaboradores);

        $output->data = $data;

        $output->colaboradores = form_dropdown('', ['' => 'Todos'] + $colaboradores, $colaborador);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function listar_banco_horas_2()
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
            ->select('b.nome, a.data_hora, a.turno_evento, a.latitude, a.longitude', false)
            ->select('a.saldo_horas, a.saldo_horas_2, a.banco_horas, a.descontos_folha', false)
            ->select(['IFNULL(a.tipo_evento_entrada, a.turno_evento) AS tipo_evento_entrada, a.tipo_evento_saida'], false)
            ->select('a.justificativa, IFNULL(a.aceite_justificativa, a.modo_automatico) AS status')
            ->select('a.data_aceite, c.nome AS usuario_aceite, a.observacoes_aceite')
            ->select('a.aceite_justificativa, a.id, a.id_usuario')
            ->select(["IF(a.modo_automatico, 'Automática', 'Manual') AS modo_automatico"], false)
            ->select(["IF(a.entrada_automatica, 'A', 'M') AS entrada_automatica"], false)
            ->select(["IF(a.saida_automatica, 'A', 'M') AS saida_automatica"], false)
            ->select(["DATE_FORMAT(IFNULL(a.data_hora_entrada, a.data_hora), '%d/%m') AS data"], false)
            ->select(["TIME_FORMAT(IFNULL(a.data_hora_entrada, a.data_hora), '%H:%i') AS hora_entrada"], false)
            ->select(["DATE_FORMAT(a.data_hora_saida, '%d/%m') AS data_saida"], false)
            ->select(["TIME_FORMAT(a.data_hora_saida, '%H:%i') AS hora_saida"], false)
            ->select(["TIME_FORMAT(SEC_TO_TIME(TIMESTAMPDIFF(SECOND, IFNULL(a.data_hora_entrada, a.data_hora), a.data_hora_saida)), '%H:%i') AS total_horas"], false)
            ->select(["DATE_FORMAT(a.data_aceite, '%d/%m/%Y %H:%i') AS data_tratamento"], false)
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
            if ($status == '100') {
                $qb->where_in('b.status', ['1', '3']);
            } else {
                $qb->where('b.status', $status);
            }
        }
        if (!empty($colaborador)) {
            $qb->where('a.id_usuario', $colaborador);
        }
        $query = $qb->get_compiled_select('usuarios_apontamentos_horas_2 a');

        $config = [
            'search' => ['nome', 'justificativa', 'usuario_aceite', 'observacoes_aceite']
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->query($query);

        $this->load->model('usuario_apontamento_hora_2_model', 'UsuarioApontamentoHora2Model');

        $turnoEvento = array_keys($this->UsuarioApontamentoHora2Model::TURNOS_EVENTO);
        $turnoEvento = array_combine($turnoEvento, $turnoEvento);
        $statusAceite = $this->UsuarioApontamentoHora2Model::ACEITES_JUSTIFICATIVA;

        $this->load->helper('time');

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->data,
                $row->hora_entrada,
                isset($turnoEvento[$row->tipo_evento_entrada]) ? $turnoEvento[$row->tipo_evento_entrada] . ' - ' . $row->entrada_automatica : null,
                $row->data_saida,
                $row->hora_saida,
                isset($turnoEvento[$row->tipo_evento_saida]) ? $turnoEvento[$row->tipo_evento_saida] . ' - ' . $row->saida_automatica : null,
                $row->latitude,
                $row->longitude,
                $row->total_horas,
                timeSimpleFormat($row->saldo_horas_2),
                timeSimpleFormat($row->banco_horas),
                timeSimpleFormat($row->descontos_folha),
                $row->justificativa ?? '',
                $row->aceite_justificativa ? ($statusAceite[$row->status] ?? '') : ($modoCadastramento[$row->status] ?? ''),
                $row->data_tratamento,
                $row->usuario_aceite,
                $row->observacoes_aceite,
                '<button class="btn btn-xs btn-info" onclick="editApontamentoWeb3(\'' . $row->id . '\')" title="Editar evento"><i class="glyphicon glyphicon-pencil"></i></button>
				 <button class="btn btn-xs btn-danger" onclick="deleteApontamentoWeb3(\'' . $row->id . '\')" title="Excluir evento"><i class="glyphicon glyphicon-trash"></i></button>',
                $row->id,
                $row->modo_automatico ?? null,
            ];
        }

        $qb = $this->db
            ->select('b.id, b.nome')
            ->join('usuarios b', 'b.id = a.id_usuario');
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
        $query2 = $qb
            ->order_by('b.nome', 'asc')
            ->get('usuarios_apontamentos_horas_2 a')
            ->result_array();

        $colaboradores = array_column($query2, 'nome', 'id');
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

    public function editar_banco_horas_2()
    {
        $this->load->model('usuario_apontamento_hora_2_model', 'UsuarioApontamentoHora2Model');

        $data = $this->UsuarioApontamentoHora2Model->findOne($this->input->post('id'));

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

    public function editar_banco_horas_3()
    {
        $this->load->model('usuario_apontamento_hora_2_model', 'UsuarioApontamentoHora2Model');

        $data = $this->UsuarioApontamentoHora2Model
            ->select('id, saldo_horas_2, banco_horas, descontos_folha', false)
            ->select(["DATE_FORMAT(data_hora_entrada, '%d/%m/%Y') AS data_entrada"], false)
            ->select(["DATE_FORMAT(data_hora_entrada, '%H:%i:%s') AS hora_entrada"], false)
            ->select(["DATE_FORMAT(data_hora_saida, '%d/%m/%Y') AS data_saida"], false)
            ->select(["DATE_FORMAT(data_hora_saida, '%H:%i:%s') AS hora_saida"], false)
            ->select(["TIME_FORMAT(SEC_TO_TIME(TIMESTAMPDIFF(SECOND, IFNULL(data_hora_entrada, data_hora), data_hora_saida)), '%H:%i:%s') AS total_horas"], false)
            ->findOne($this->input->post('id'));

        if (empty($data)) {
            exit();
        }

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

        $this->UsuarioApontamentoHoraModel->setValidationLabel('aceite_justificativa', 'Status');
        $this->UsuarioApontamentoHoraModel->setValidationLabel('observacoes_aceite', 'Observações');

        $this->UsuarioApontamentoHoraModel->save($data) or exit(json_encode(['erro' => $this->UsuarioApontamentoHoraModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function salvar_banco_horas_2()
    {
        $this->load->library('entities');

        $data = $this->entities->create('UsuarioApontamentoHora2', $this->input->post());
        if (!isset($data->aceite_justificativa)) {
            $data->aceite_justificativa = null;
        }

        $this->load->model('usuario_apontamento_hora_2_model', 'UsuarioApontamentoHora2Model');

        $this->UsuarioApontamentoHora2Model->setValidationLabel('aceite_justificativa', 'Status');
        $this->UsuarioApontamentoHora2Model->setValidationLabel('observacoes_aceite', 'Observações');

        $this->UsuarioApontamentoHora2Model->save($data) or exit(json_encode(['erro' => $this->UsuarioApontamentoHora2Model->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function salvar_banco_horas_3()
    {
        $this->load->library('entities');
        $this->load->helper('time');

        $post = $this->input->post();

        $this->load->model('usuario_apontamento_hora_2_model', 'UsuarioApontamentoHora2Model');

        $apontamentoAnterior = $this->UsuarioApontamentoHora2Model
            ->select('id_usuario, data_hora, banco_horas')
            ->select(["TIME_FORMAT(SEC_TO_TIME(TIMESTAMPDIFF(SECOND, IFNULL(data_hora_entrada, data_hora), data_hora_saida)), '%H:%i') AS total_horas"], false)
            ->findOne($post['id']);

        $usuario = $this->db
            ->select('id, banco_horas_icom')
            ->where('id', $apontamentoAnterior->id_usuario)
            ->get('usuarios')
            ->row();

        $totalDifSecs = timeToSec($post['total_horas']) - timeToSec($apontamentoAnterior->total_horas);

        $posts = [
            'data_hora' => $post['data_entrada'] . ' ' . $post['hora_entrada'],
            'data_hora_entrada' => $post['data_entrada'] . ' ' . $post['hora_entrada'],
            'data_hora_saida' => $post['data_saida'] . ' ' . $post['hora_saida'],
            'saldo_horas_2' => $post['saldo_horas_2'],
            'banco_horas' => $post['banco_horas'],
            'descontos_folha' => $post['descontos_folha'],
        ];

        $data = $this->entities->create('UsuarioApontamentoHora2', $posts);

        $apontamento = $this->db
            ->select('a.horario_entrada_3, a.horario_saida_3, a.qtde_horas_diarias_3, a.qtde_minutos_folga_3', false)
            ->select('a.horario_entrada_2, a.horario_saida_2, a.qtde_horas_diarias_2, a.qtde_minutos_folga_2', false)
            ->select('a.horario_entrada, a.horario_saida, a.qtde_horas_diarias, a.qtde_minutos_folga', false)
            ->select('a.horario_fracionado, d.horas_dia, d.minutos_descanso_dia', false)
            ->join('icom_alocados b', 'b.id = a.id_alocado')
            ->join('usuarios c', 'c.id = b.id_usuario')
            ->join('icom_postos d', 'd.id_usuario = b.id_usuario', 'left')
            ->where('b.id_usuario', $usuario->id)
            ->where_in('a.data', date('Y-m-d', strtotime($data->data_hora)))
            ->where_in('a.tipo_evento', ['PN', 'FO', 'FR', 'HE', 'HF', 'EA', 'AC', 'AJ', 'AS', 'SP', 'SJ', 'SN', 'FJ', 'FN', 'FA', 'FC', 'CO', 'BH', 'EX'])
            ->group_by('a.id')
            ->get('icom_apontamentos a')
            ->row_array();

        if (!empty($apontamento['horario_fracionado']) and ($apontamento['horario_entrada_3'] or $apontamento['horario_saida_3'])) {
            $horasDia = $apontamento['qtde_horas_diarias_3'];
            $minutosDescansoDia = $apontamento['qtde_minutos_folga_3'];
        } elseif (!empty($apontamento['horario_fracionado']) and ($apontamento['horario_entrada_2'] or $apontamento['horario_saida_2'])) {
            $horasDia = $apontamento['qtde_horas_diarias_2'];
            $minutosDescansoDia = $apontamento['qtde_minutos_folga_2'];
        } elseif (!empty($apontamento['horario_fracionado']) and ($apontamento['horario_entrada'] or $apontamento['horario_saida'])) {
            $horasDia = $apontamento['qtde_horas_diarias'];
            $minutosDescansoDia = $apontamento['qtde_minutos_folga'];
        } else {
            $horasDia = $apontamento['horas_dia'];
            $minutosDescansoDia = $apontamento['minutos_descanso_dia'];
        }
        if ($data->data_hora_saida) {
            $segundosTolerancia = 360;
            $saldoHoras2 = timeToSec($post['total_horas']) - timeToSec($horasDia ?? 0);
            if (empty($saldoHoras2) or ($saldoHoras2 < $segundosTolerancia and $saldoHoras2 > ($segundosTolerancia * (-1)))) {
                $saldoHoras2 = 0;
            }
            $data->saldo_horas_2 = secToTime($saldoHoras2);
            $data->banco_horas = secToTime(timeToSec($data->banco_horas) + $saldoHoras2);
            $data->saldo_horas = secToTime($saldoHoras2 - (timeToSec($minutosDescansoDia) ?? 0));
        }

        $this->UsuarioApontamentoHora2Model->setValidationLabel('data_hora_entrada', 'Data/Hora Entrada');
        $this->UsuarioApontamentoHora2Model->setValidationLabel('data_hora_saida', 'Data/Hora Saída');
        $this->UsuarioApontamentoHora2Model->setValidationLabel('saldo_horas_2', 'Gap Entrada/Saída');
        $this->UsuarioApontamentoHora2Model->setValidationLabel('banco_horas', 'Banco Horas');
        $this->UsuarioApontamentoHora2Model->setValidationLabel('descontos_folha', 'Descontos Folha');

        $this->db->trans_start();

        $this->UsuarioApontamentoHora2Model->update($post['id'], $data);

        $this->db
            ->set('banco_horas_icom', secToTime(timeToSec($usuario->banco_horas_icom) + $totalDifSecs))
            ->where('id', $usuario->id)
            ->update('usuarios');

        $this->db->set('banco_horas', secToTime(timeToSec($apontamentoAnterior->banco_horas) + $totalDifSecs))
            ->where('id_usuario', $usuario->id)
            ->where('data_hora >=', $apontamentoAnterior->data_hora)
            ->update('usuarios_apontamentos_horas_2');

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => $this->UsuarioApontamentoHora2Model->errors() ?? 'Erro ao salvar o apontamento web']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function refresh_banco_horas()
    {
        $id = $this->input->post('id');

        $this->load->model('usuario_apontamento_hora_2_model', 'UsuarioApontamentoHora2Model');

        $apontamento = $this->UsuarioApontamentoHora2Model
            ->select('id, id_usuario, data_hora, saldo_horas_2, banco_horas')
            ->findOne($this->input->post('id'));

        $apontamentoAnterior = $this->db
            ->select('a.data_hora, a.banco_horas')
            ->join('usuarios_apontamentos_horas_2 b', 'b.id_usuario = a.id_usuario and b.data_hora > a.data_hora')
            ->where('b.id', $apontamento->id)
            ->order_by('a.data_hora', 'desc')
            ->get('usuarios_apontamentos_horas_2 a')
            ->row();

        $this->load->helper('time');

        $this->db->trans_start();

        $apontamento->banco_horas = secToTime(timeToSec($apontamento->saldo_horas_2) + timeToSec($apontamentoAnterior->banco_horas));

        $this->db->update('usuarios_apontamentos_horas_2', $apontamento, ['id' => $id]);

        $apontamentoPosterior = $this->db
            ->select('id, saldo_horas_2')
            ->where('id_usuario', $apontamento->id_usuario)
            ->where('data_hora >=', $apontamento->data_hora)
            ->order_by('data_hora', 'asc')
            ->get('usuarios_apontamentos_horas_2')
            ->result_array();

        $bancoHoras = $apontamento->banco_horas;

        foreach ($apontamentoPosterior as $k => $row) {
            if ($k == 0) {
                continue;
            }
            $bancoHoras = secToTime(timeToSec($row['saldo_horas_2'] ?? 0) + timeToSec($bancoHoras ?? 0));

            $this->db->update('usuarios_apontamentos_horas_2', ['banco_horas' => $bancoHoras], ['id' => $row['id']]);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => $this->UsuarioApontamentoHora2Model->errors() ?? 'Erro ao atualizar o banco de horas']));
        }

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

    public function excluir_banco_horas_2()
    {
        $this->load->model('usuario_apontamento_hora_2_model', 'UsuarioApontamentoHora2Model');

        $this->UsuarioApontamentoHora2Model->delete($this->input->post('id')) or
        exit(json_encode(['erro' => $this->UsuarioApontamentoHora2Model->errors()]));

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
            ->select('b.nome, a.data_hora, TIME(a.data_hora), a.turno_evento, a.saldo_horas, a.banco_horas, a.descontos_folha')
            ->select('a.justificativa, IFNULL(a.aceite_justificativa, a.modo_cadastramento) AS status')
            ->select('a.data_aceite, c.nome AS usuario_aceite, a.observacoes_aceite')
            ->select('a.aceite_justificativa, a.id, a.id_usuario, a.modo_cadastramento')
            ->select(["DATE_FORMAT(a.data_hora, '%d/%m/%Y') AS data"], false)
            ->select(["TIME_FORMAT(a.data_hora, '%H:%i') AS hora"], false)
            ->select(["DATE_FORMAT(a.data_aceite, '%d/%m/%Y %H:%i') AS data_tratamento"], false)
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
        $data['turnoEvento'] = $this->UsuarioApontamentoHoraModel::TURNOS_EVENTO;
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

        $this->m_pdf->pdf->Output('Controle de Presença - ' . $mesAno . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    public function imprimir_banco_horas_2()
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
            ->select('b.nome, a.data_hora, TIME(a.data_hora), a.turno_evento, a.saldo_horas, a.banco_horas, a.descontos_folha')
            ->select('a.justificativa, IFNULL(a.aceite_justificativa, a.modo_automatico) AS status')
            ->select('a.data_aceite, c.nome AS usuario_aceite, a.observacoes_aceite')
            ->select('a.aceite_justificativa, a.id, a.id_usuario, a.modo_automatico')
            ->select(["DATE_FORMAT(a.data_hora, '%d/%m/%Y') AS data"], false)
            ->select(["TIME_FORMAT(a.data_hora, '%H:%i') AS hora"], false)
            ->select(["DATE_FORMAT(a.data_aceite, '%d/%m/%Y %H:%i') AS data_tratamento"], false)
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
            ->get('usuarios_apontamentos_horas_2 a')
            ->result();

        $this->load->model('usuario_apontamento_hora_2_model', 'UsuarioApontamentoHora2Model');

        $data['rows'] = $eventos;
        $data['turnoEvento'] = $this->UsuarioApontamentoHora2Model::TURNOS_EVENTO;
        $data['modoCadastramento'] = $this->UsuarioApontamentoHora2Model::MODOS_CADASTRAMENTO;
        $data['statusAceite'] = $this->UsuarioApontamentoHora2Model::ACEITES_JUSTIFICATIVA;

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

        $this->m_pdf->pdf->Output('Controle de Presença - ' . $mesAno . '.pdf', 'D');
    }
}
