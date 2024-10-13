<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Login_apontamento_horas extends CI_Controller
{
    public function novo()
    {
        $get = $this->input->get();
        $latitude = $get['latitude'] ?? null;
        $longitude = $get['longitude'] ?? null;

        $usuario = $this->db
            ->select('a.*', false)
            ->select('b.nome AS nome_depto')
            ->select(["DATE_FORMAT(a.data_hora_ultimo_apontamento, '%d/%m - %H:%i') AS data_ultimo_apontamento"], false)
            ->join('empresa_departamentos b', 'b.id = a.id_depto OR b.nome = a.depto', 'left')
            ->where('a.token', $get['token'])
            ->get('usuarios a')
            ->row();

        if (empty($usuario) or isset($usuario->possui_apontamento_horas) == false) {
            redirect(str_replace('http:', 'https:', site_url('login')));
        }

        $geolocalizacao = $this->db
            ->where('latitude', $latitude)
            ->where('longitude', $longitude)
            ->where('email', $usuario->email)
            ->get('geolocalizacoes')
            ->row();

        $usuario->local = $geolocalizacao->local ?? null;
        $usuario->latitude = $geolocalizacao->latitude ?? $latitude;
        $usuario->longitude = $geolocalizacao->longitude ?? $longitude;

        $empresa = $this->db
            ->where('id', $usuario->id_empresa)
            ->get('usuarios')
            ->row();

        if ($empresa) {
            $usuario->logoempresa = $empresa->url;
            $usuario->logo = $empresa->foto;
            $usuario->cabecalho = $empresa->cabecalho;
            $usuario->imagem_fundo = $empresa->imagem_fundo;
            $usuario->video_fundo = $empresa->video_fundo;
            $usuario->visualizacao_pilula_conhecimento = $empresa->visualizacao_pilula_conhecimento;
        } else {
            $usuario->logoempresa = $usuario->url;
            $usuario->logo = $usuario->foto;
        }
        $usuario->area_conhecimento = null;
        $usuario->tema = null;


        $uri = $this->uri->segment(1);
        if ($uri != 'login_apontamento_horas') {
            $row = $this->db
                ->where('url', $uri)
                ->get('usuarios')
                ->row();

            if ($row) {
                $usuario->logoempresa = $row->url;
                $usuario->logo = $row->foto;
                $usuario->cabecalho = $row->cabecalho;
                $usuario->imagem_fundo = $row->imagem_fundo;
                $usuario->video_fundo = $row->video_fundo;
                $usuario->visualizacao_pilula_conhecimento = $row->visualizacao_pilula_conhecimento;
            } else {
                show_404();
            }
            $usuario->login = 'angel/' . $uri . '/login';
        } else {
            $usuario->login = 'angel/login';
        }

        if ($usuario->visualizacao_pilula_conhecimento) {
            $areasConhecimento = $this->db
                ->select('a.id, a.nome')
                ->join('ead_pilulas_conhecimento b', 'b.id_pilula_conhecimento_area = a.id AND b.publico = 1')
                ->order_by('a.nome', 'asc')
                ->get('ead_pilulas_conhecimento_areas a')
                ->result();

            $usuario->area_conhecimento = ['' => 'selecione...'] + array_column($areasConhecimento, 'nome', 'id');

            $tema = $this->db
                ->select('a.id, a.nome')
                ->join('ead_pilulas_conhecimento b', 'b.id_curso = a.id AND b.publico = 1')
                ->where('b.id_pilula_conhecimento_area', null)
                ->order_by('a.nome', 'asc')
                ->get('ead_cursos a')
                ->result();

            $usuario->tema = ['' => 'selecione...'] + array_column($tema, 'nome', 'id');
        }

        if ($usuario->flag_ultimo_apontamento == 'E') {
            $usuario->turno_evento = 'S';
        } else {
            $usuario->turno_evento = 'E';
        }
        if ($usuario->flag_ultimo_apontamento == 'S') {
            $usuario->ultimo_apontamento = 'Saída';
        } else {
            $usuario->ultimo_apontamento = 'Entrada';
        }

        $usuario->meses = [
            '01' => 'Janeiro',
            '02' => 'Fevereiro',
            '03' => 'Março',
            '04' => 'Abril',
            '05' => 'Maio',
            '06' => 'Junho',
            '07' => 'Julho',
            '08' => 'Agosto',
            '09' => 'Setembro',
            '10' => 'Outubro',
            '11' => 'Novembro',
            '12' => 'Dezembro',
        ];

        $view = 'login_apontamento_horas';
        switch ($usuario->nome_depto) {
            case 'Educação Inclusiva' :
                $dataEvento = date('Y-m-d');
                $ano = date('Y', strtotime($dataEvento));
                $diaSemana = date('w', strtotime($dataEvento));
                $periodo = intdiv(date('H', strtotime($dataEvento)), 6) - 1;

                $dataApontamento = $this->db
                    ->select('b.escola, b.id_escola, NULL AS curso, NULL as modulo', false)
                    ->select(["GROUP_CONCAT(i.aluno ORDER BY i.aluno ASC SEPARATOR ', ') AS alunos"], false)
                    ->join('ei_alocacoes_escolas b', 'b.id = a.id_alocacao_escola')
                    ->join('ei_alocacoes c', 'c.id = b.id_alocacao')
                    ->join('ei_ordens_servico_escolas d', 'd.id = b.id_os_escola')
                    ->join('ei_ordens_servico e', 'e.id = d.id_ordem_servico')
                    ->join('ei_contratos f', 'f.id = e.id_contrato')
                    ->join('ei_alocados_horarios g', "g.id_alocado = a.id AND g.dia_semana = '$diaSemana' AND g.periodo = '$periodo'")
                    ->join('ei_matriculados_turmas h', 'h.id_alocado_horario = g.id', 'left')
                    ->join('ei_matriculados i', 'i.id = h.id_matriculado AND i.id_alocacao_escola = b.id', 'left')
                    ->join('ei_apontamentos j', "j.id_alocado = a.id AND j.data = '$dataEvento'", 'left')
                    ->where('c.ano', $ano)
                    ->where('a.id_cuidador', $usuario->id)
                    ->get('ei_alocados a')
                    ->row();

                $frequenciaExistente = $this->db
                    ->select(["DATE_FORMAT(data_evento, '%d/%m/%Y') AS data_anterior"], false)
                    ->select(['YEAR(data_evento) AS ano'], false)
                    ->select('observacoes, justificativa')
                    ->where('id_usuario', $usuario->id)
                    ->where('id_escola', $dataApontamento->id_escola ?? null)
                    ->where('data_evento <= NOW()')
                    ->group_start()
                    ->where('(horario_entrada_1 IS NOT NULL AND horario_saida_1 IS NULL OR periodo_atual = 1)')
                    ->or_where('(horario_entrada_2 IS NOT NULL AND horario_saida_2 IS NULL OR periodo_atual = 2)')
                    ->or_where('(horario_entrada_3 IS NOT NULL AND horario_saida_3 IS NULL OR periodo_atual = 3)')
                    ->group_end()
                    ->order_by('data_evento', 'desc')
                    ->order_by('horario_entrada_3', 'desc')
                    ->order_by('horario_entrada_2', 'desc')
                    ->order_by('horario_entrada_1', 'desc')
                    ->get('ei_usuarios_frequencias')
                    ->row();

                $usuario->escola = $dataApontamento->escola ?? null;
                $usuario->alunos = $dataApontamento->alunos ?? null;
                $usuario->dataAnterior = $frequenciaExistente->data_anterior ?? null;
                $usuario->observacoes = $frequenciaExistente->observacoes ?? null;
                $usuario->justificativa = $frequenciaExistente->justificativa ?? null;

                $view = 'login_apontamento_horas_ei';

                break;
            case 'ICOM' :
                $apontamento = $this->db
                    ->select('b.*', false)
                    ->join('icom_apontamentos b', 'b.id_alocado = a.id AND b.data <= NOW()', 'left')
                    ->where('a.id_usuario', $usuario->id)
                    ->order_by('b.data', 'desc')
                    ->limit(1)
                    ->get('icom_alocados a')
                    ->row();

                if (empty($apontamento)) {
                    exit(json_encode(['retorno' => 0, 'aviso' => 'Apontamento não habilitado. Colaborador não alocado no mês corrente' . chr(10) . 'Favor contatar supervisão para a alocação devida.']));
                }

                $apontamentoWeb = $this->db
                    ->where('id_usuario', $usuario->id)
                    ->order_by('data_hora', 'desc')
                    ->order_by('data_hora_entrada', 'desc')
                    ->order_by('data_hora_saida', 'desc')
                    ->limit(1)
                    ->get('usuarios_apontamentos_horas_2')
                    ->row();

                if ($apontamento->horario_fracionado) {
                    $usuario->tipo_horario_especial = 'HF';
                } elseif ($apontamento->tipo_evento == 'EX') {
                    $usuario->tipo_horario_especial = 'EX';
                } elseif ($apontamento->horario_especial) {
                    $usuario->tipo_horario_especial = 'HE';
                } else {
                    $usuario->tipo_horario_especial = 'PN';
                }

                if (!empty($apontamentoWeb->data_hora_entrada) and !empty($apontamentoWeb->data_hora_saida) == false) {
                    if ($apontamentoWeb->tipo_evento_entrada == 'HF') {
                        $usuario->tipo_horario_especial = 'HF';
                    } elseif ($apontamentoWeb->tipo_evento_entrada == 'EX') {
                        $usuario->tipo_horario_especial = 'EX';
                    } elseif ($apontamentoWeb->tipo_evento_entrada == 'HE') {
                        $usuario->tipo_horario_especial = 'HE';
                    } else {
                        $usuario->tipo_horario_especial = 'PN';
                    }
                    $usuario->turno_evento = 'S';
                } else {
                    if (!empty($apontamentoWeb->data_hora_entrada)) {
                        if ($apontamentoWeb->tipo_evento_saida == 'HF') {
                            $usuario->tipo_horario_especial = 'HF';
                        } elseif ($apontamentoWeb->tipo_evento_saida == 'EX') {
                            $usuario->tipo_horario_especial = 'EX';
                        } elseif ($apontamentoWeb->tipo_evento_saida == 'HE') {
                            $usuario->tipo_horario_especial = 'HE';
                        } else {
                            $usuario->tipo_horario_especial = 'PN';
                        }
                    } else {
                        $usuario->tipo_horario_especial = 'PN';
                    }
                    $usuario->turno_evento = 'E';
                }

                $view = 'login_apontamento_horas_icom';

                break;
            default:
                redirect(str_replace('http:', 'http:', site_url('login')));
        }

        $this->load->view($view, $usuario);
    }

    //--------------------------------------------------------------------

    public function recuperar_dia_selecionado()
    {
        $idUsuario = $this->input->post('id_usuario');
        $dataEvento = $this->input->post('data_evento');
        $periodo = $this->input->post('periodo');
        $ano = date('Y', strtotime($dataEvento));
        $diaSemana = date('w', strtotime($dataEvento));

        $dataApontamento = $this->db
            ->select('b.escola, b.id_escola, NULL AS curso, NULL as modulo', false)
            ->select(["GROUP_CONCAT(i.aluno ORDER BY i.aluno ASC SEPARATOR ', ') AS alunos"], false)
            ->join('ei_alocacoes_escolas b', 'b.id = a.id_alocacao_escola')
            ->join('ei_alocacoes c', 'c.id = b.id_alocacao')
            ->join('ei_ordens_servico_escolas d', 'd.id = b.id_os_escola')
            ->join('ei_ordens_servico e', 'e.id = d.id_ordem_servico')
            ->join('ei_contratos f', 'f.id = e.id_contrato')
            ->join('ei_alocados_horarios g', "g.id_alocado = a.id AND g.dia_semana = '$diaSemana' AND g.periodo = '$periodo'")
            ->join('ei_matriculados_turmas h', 'h.id_alocado_horario = g.id', 'left')
            ->join('ei_matriculados i', 'i.id = h.id_matriculado AND i.id_alocacao_escola = b.id', 'left')
            ->join('ei_apontamentos j', "j.id_alocado = a.id AND j.data = '$dataEvento'", 'left')
            ->where('c.ano', $ano)
            ->where('a.id_cuidador', $idUsuario)
            ->get('ei_alocados a')
            ->row();

        $qb = $this->db;
        if (in_array($periodo, ['1', '2', '3'])) {
            $qb->order_by('horario_entrada_' . $periodo, 'desc');
        } else {
            $qb->order_by('horario_entrada_3', 'desc')
                ->order_by('horario_entrada_2', 'desc')
                ->order_by('horario_entrada_1', 'desc');
        }
        $evento = $qb
            ->where('id_usuario', $idUsuario)
            ->where('id_escola', $dataApontamento->id_escola ?? null)
            ->where('data_evento', $dataEvento)
            ->get('ei_usuarios_frequencias')
            ->row();

        $data = [
            'observacoes' => $evento->observacoes ?? null,
            'justificativa' => $evento->justificativa ?? null,
            'alunos' => $dataApontamento->alunos ?? null,
            'curso' => $dataApontamento->curso ?? null,
            'modulo' => $dataApontamento->modulo ?? null,
            'escola' => $dataApontamento->escola ?? null,
        ];

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function preencher_livro_ata()
    {
        $idUsuario = $this->input->post('id_usuario');
        $dataEvento = $this->input->post('data_evento');
        $ano = date('Y', strtotime($dataEvento));
        $diaSemana = date('w', strtotime(str_replace('/', '-', $dataEvento)));
        $periodo = $this->input->post('periodo');

        $dataApontamento = $this->db
            ->select(['b.escola, IFNULL(k.profissional, a.cuidador) AS profissional'], false)
            ->select(["DATE_FORMAT(k.data_inicio_periodo, '%d/%m/%Y') AS data_inicio_periodo"], false)
            ->select(["DATE_FORMAT(k.data_termino_periodo, '%d/%m/%Y') AS data_termino_periodo"], false)
            ->select(["GROUP_CONCAT(DISTINCT i.aluno ORDER BY i.aluno ASC SEPARATOR ', ') AS alunos"], false)
            ->select(["GROUP_CONCAT(DISTINCT i.modulo ORDER BY i.modulo ASC SEPARATOR ', ') AS modulo"], false)
            ->select(["GROUP_CONCAT(DISTINCT i.curso ORDER BY i.curso ASC SEPARATOR ', ') AS curso"], false)
            ->join('ei_alocacoes_escolas b', 'b.id = a.id_alocacao_escola')
            ->join('ei_alocacoes c', 'c.id = b.id_alocacao')
            ->join('ei_ordens_servico_escolas d', 'd.id = b.id_os_escola')
            ->join('ei_ordens_servico e', 'e.id = d.id_ordem_servico')
            ->join('ei_contratos f', 'f.id = e.id_contrato')
            ->join('ei_alocados_horarios g', "g.id_alocado = a.id AND g.dia_semana = '$diaSemana' AND (g.periodo = '$periodo' OR CHAR_LENGTH('$periodo') = 0)", 'left')
            ->join('ei_matriculados_turmas h', 'h.id_alocado_horario = g.id', 'left')
            ->join('ei_matriculados i', 'i.id = h.id_matriculado AND i.id_alocacao_escola = b.id', 'left')
            ->join('ei_apontamentos j', "j.id_alocado = a.id AND j.data = '$dataEvento' AND j.periodo = '$periodo'", 'left')
            ->join('ei_livros_ata k', "k.id_usuario = a.id_cuidador AND k.data = '$dataEvento'", 'left')
            ->where('c.ano', $ano)
            ->where('a.id_cuidador', $idUsuario)
            ->where('g.periodo IS NOT NULL')
            ->group_by(['a.id', 'g.periodo'])
            ->get('ei_alocados a')
            ->row();

        $data = [
            'data_inicio_periodo' => $dataApontamento->data_inicio_periodo ?? null,
            'data_termino_periodo' => $dataApontamento->data_termino_periodo ?? null,
            'profissional' => $dataApontamento->profissional ?? null,
            'alunos' => $dataApontamento->alunos ?? null,
            'curso' => $dataApontamento->curso ?? null,
            'modulo' => $dataApontamento->modulo ?? null,
            'escola' => $dataApontamento->escola ?? null,
            'atividades_realizadas' => $dataApontamento->atividades_realizadas ?? null,
            'dificuldades_encontradas' => $dataApontamento->dificuldades_encontradas ?? null,
            'sugestoes_observacoes' => $dataApontamento->sugestoes_observacoes ?? null,
        ];

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function validar()
    {
        header('Content-type: text/json');

        // Preparação dos inputs

        $usuario = $this->db
            ->select('a.*', false)
            ->select('b.nome AS nome_depto, c.nome AS nome_area, d.nome AS nome_setor')
            ->join('empresa_departamentos b', 'b.id = a.id_depto OR b.nome = a.depto', 'left')
            ->join('empresa_areas c', 'c.id = a.id_area OR c.nome = a.area', 'left')
            ->join('empresa_setores d', 'd.id = a.id_setor OR d.nome = a.setor', 'left')
            ->where('a.token', $this->input->post('token'))
            ->group_by('a.id')
            ->get('usuarios a')
            ->row();

        $modoCadastramento = $this->input->post('modo_cadastramento');
        if (strlen($modoCadastramento) == 0) {
            $modoCadastramento = 'A';
        }
        $turnoEvento = $this->input->post('turno_evento');
        if ($modoCadastramento == 'M') {
            $timestampData = strtotime(str_replace('/', '-', $this->input->post('data')));
            $dia = (int)date('d', $timestampData);
            $mes = (int)date('m', $timestampData);
            $ano = (int)date('Y', $timestampData);

            $horario = explode(':', $this->input->post('hora'));
            $hora = $horario[0] ?? null;
            $minuto = $horario[1] ?? null;

            $timestamp = mktime((int)$hora, (int)$minuto, 0, $mes, $dia, $ano);
            $dataHora = date('Y-m-d H:i:s', $timestamp);
        } else {
            $dia = date('d');
            $mes = date('m');
            $ano = date('Y');
            $hora = date('H');
            $minuto = date('i');

            $dataHora = date('Y-m-d H:i:s');
        }
        $justificativa = $this->input->post('justificativa');
        if (strlen($justificativa) == 0) {
            $justificativa = null;
        }

        // Validação dos inputs

        if (empty($usuario)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Usuário não encontrado ou token expirado']));
        } elseif (!empty($usuario->possui_apontamento_horas) == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'E-mail não autorizado a apontar entrada/saída.']));
        }

        $erroDataEHora = '';
        if (checkdate($mes, $dia, $ano) == false) {
            $erroDataEHora .= 'O campo Data contém valor inválido.';
        }
        if ($turnoEvento != 'F' and ($hora > 23 or $minuto > 59 or strlen($hora) !== 2 or strlen($minuto) !== 2)) {
            $erroDataEHora .= 'O campo Hora contém valor inválido.';
        }
        if ($erroDataEHora) {
            exit(json_encode(['retorno' => 0, 'aviso' => $erroDataEHora]));
        }
        if (in_array($turnoEvento, ['E', 'S', 'F']) == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Início ou término de atividade indefinido.']));
        }

        switch ($usuario->nome_depto) {
            case 'Educação Inclusiva' :
                $this->validarEi($dataHora);
                $retorno = 'EI';
                break;
            case 'ICOM' :
                $this->validarIcom($usuario, $dataHora, $turnoEvento);
                $retorno = 'ICOM';
                break;
            default:
                exit(json_encode(['retorno' => 0, 'aviso' => 'Departamento do usuário inválido.']));
        }

        echo json_encode(['retorno' => $retorno]);
    }

    //--------------------------------------------------------------------

    private function validarEi(?string $dataHora): void
    {
        $dataHora = explode(' ', $dataHora);
        $data = $dataHora[0];
        $periodo = $this->input->post('numero_turno');

        if (empty($periodo)) {
            exit(json_encode([
                'retorno' => 2, 'aviso' => 'O período é obrigatório.',
            ]));
        }

        $modoCadastramento = $this->input->post('modo_cadastramento');
        $justificativa = $this->input->post('justificativa');
        if ($modoCadastramento == 'M' and strlen($justificativa) == 0) {
            exit(json_encode([
                'retorno' => 2, 'aviso' => 'A justificativa para apontamento manual é obrigatória.',
            ]));
        }

        $tipoEventoEspecial = $this->input->post('tipo_evento_especial');
        if ($tipoEventoEspecial == 'SL' and date('w', strtotime($data)) != '6') {
            exit(json_encode([
                'retorno' => 2, 'aviso' => 'A data não corresponde a um sábado exigido pelo tipo de evento especial.',
            ]));
        }
    }

    //--------------------------------------------------------------------

    private function validarIcom($usuario, ?string $dataHora, ?string $turnoEvento): void
    {
        $apontamentoWebAnterior = $this->db
            ->select('a.*, b.flag_ultimo_apontamento, b.data_hora_ultimo_apontamento', false)
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->where('a.id_usuario', $usuario->id)
            ->where('a.data_hora <=', $dataHora)
            ->order_by('a.data_hora', 'desc')
            ->get('usuarios_apontamentos_horas_2 a')
            ->row();

        if ($apontamentoWebAnterior) {
            $valorDataAtual = (int)date('Ymd', strtotime($dataHora));
            $valorHoraAtual = (float)date('H.i', strtotime($dataHora));

            if ($turnoEvento == 'E' and !empty($apontamentoWebAnterior->data_hora_saida)) {
                $timestampDataHoraAnterior = strtotime($apontamentoWebAnterior->data_hora_saida);
            } elseif ($turnoEvento == 'S' and !empty($apontamentoWebAnterior->data_hora_entrada)) {
                $timestampDataHoraAnterior = strtotime($apontamentoWebAnterior->data_hora_entrada);
            } else {
                $timestampDataHoraAnterior = strtotime($apontamentoWebAnterior->data_hora);
            }

            $valorDataAnterior = (int)date('Ymd', $timestampDataHoraAnterior);
            $valorHoraAnterior = min((float)date('H.i', $timestampDataHoraAnterior), (float)date('H.i', strtotime($dataHora . ' +12 hours')));

            if (in_array($apontamentoWebAnterior->turno_evento, ['FO', 'FR', 'F']) or ($turnoEvento == 'E' and $apontamentoWebAnterior->data_hora_saida and in_array($apontamentoWebAnterior->flag_ultimo_apontamento, ['S', 'SE', 'SX', 'SF', null]))) {
                $dataHoraExpirada = false;
            } else {
                $dataHoraExpirada = !(($valorDataAtual == $valorDataAnterior and $valorHoraAtual > $valorHoraAnterior) or ($valorDataAtual > $valorDataAnterior and $valorHoraAtual < $valorHoraAnterior));
            }
            $diaAnterior = date('d/m/Y', $timestampDataHoraAnterior);
            $horaAnterior = date('H:i', $timestampDataHoraAnterior);
            $dataHoraAnterior = date('Y-m-d H:i', $timestampDataHoraAnterior);
            $dataAtual = date('d/m/Y', strtotime($dataHora));
            $horaAtual = date('H:i', strtotime($dataHora));

            $chr = chr(10);

            if ($turnoEvento == 'E') {
                if ($dataHoraExpirada or in_array($apontamentoWebAnterior->flag_ultimo_apontamento, ['E', 'EE', 'HE', 'SL', 'EF']) and (in_array($apontamentoWebAnterior->turno_evento, ['E', 'S', 'EE', 'HE', 'SL', 'EF', 'SE', 'SX', 'SF']) and empty($apontamentoWebAnterior->data_hora_saida))) {
                    exit(json_encode([
                        'retorno' => 2,
                        'aviso' => "Todo apontamento deve possuir uma entrada e uma saída. Está registrado uma entrada no dia $diaAnterior, porém a saída correspondente não está registrada.{$chr}Realize a saída referente a essa entrada para poder registrar novos apontamentos.",
                        'data' => $diaAnterior,
                        'hora' => $horaAnterior,
                        'evento' => 'S',
                        'confirma' => false,
                    ]));
                }
            } elseif ($dataHoraExpirada or in_array($apontamentoWebAnterior->flag_ultimo_apontamento, ['S', 'SE', 'SX', 'SF', null]) and (in_array($apontamentoWebAnterior->turno_evento, ['E', 'S', 'EE', 'HE', 'SL', 'EF', 'SE', 'SX', 'SF']) and !empty($apontamentoWebAnterior->data_hora_saida))) {
                $dataHoraDiff = $this->db
                    ->query("SELECT SEC_TO_TIME(TIMESTAMPDIFF(SECOND, '$dataHoraAnterior', '$dataHora')) AS diff")
                    ->row();

                exit(json_encode([
                    'retorno' => 2,
                    'aviso' => "Seu apontamento de entrada foi no dia $diaAnterior às $horaAnterior.{$chr}E você está fazendo um apontamento de saída correspondente no dia $dataAtual às $horaAtual.$chr{$chr}Você trabalhou $dataHoraDiff->diff  horas nesse periodo?$chr{$chr}Para efetuar este apontamento, clique em OK; caso deseje corrigir o apontamento clique em cancelar e reveja data e horário corretos.",
                    'data' => $diaAnterior,
                    'hora' => $horaAnterior,
                    'data_hora' => $dataHora,
                    'evento' => 'E',
                    'confirma' => true,
                ]));
            }
        }
    }

    //--------------------------------------------------------------------

    public function registrar_ei()
    {
        header('Content-type: text/json');

        $usuario = $this->db
            ->where('token', $this->input->post('token'))
            ->order_by('IF(status = 3, 1, status) ASC')
            ->get('usuarios')
            ->row();

        if (empty($usuario)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Usuário não encontrado ou token expirado.']));
        } elseif (!empty($usuario->possui_apontamento_horas) == false or in_array($usuario->status, [1, 3]) == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'E-mail não autorizado a apontar entrada/saída.']));
        }

        $horarioEntradaEventoExtra = $this->input->post('horario_entrada');
        $horarioSaidaEventoExtra = $this->input->post('horario_saida');
        if ($horarioEntradaEventoExtra and $horarioSaidaEventoExtra and strtotime($horarioEntradaEventoExtra) > strtotime($horarioSaidaEventoExtra)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O horário de saída não pode ser menor do que o horário de entrada.']));
        }

        $post = $this->input->post();
        $automatico = $this->input->post('modo_cadastramento') === null ? 1 : null;
        if ($automatico) {
            $timestamp = strtotime('now');
            $post['dia'] = date('d', $timestamp);
            $post['mes'] = date('m', $timestamp);
            $post['ano'] = date('Y', $timestamp);
            $post['data'] = date('d/m/Y', $timestamp);
            $post['hora'] = date('H:i', $timestamp);
        } else {
            $timestamp = strtotime(str_replace('/', '-', $post['data']));
            $post['dia'] = date('d', $timestamp);
            $post['mes'] = date('m', $timestamp);
            $post['ano'] = date('Y', $timestamp);
        }

        $horarioEntradaEventoExtra = "{$post['ano']}-{$post['mes']}-{$post['dia']} $horarioEntradaEventoExtra:00";
        $horarioSaidaEventoExtra = "{$post['ano']}-{$post['mes']}-{$post['dia']} $horarioSaidaEventoExtra:00";

        $diaLivroAta = implode('-', [$this->input->post('ano'), $this->input->post('mes'), $this->input->post('dia')]);

        $incluirLivroAta = $this->input->post('incluir_livro_ata');
        $turnoEvento = $post['turno_evento'];
        if ($incluirLivroAta) {
            $periodo = $post['periodo'];
            $dataEvento = $post['ano'] . '-' . $post['mes'] . '-' . str_pad($post['dia'], 2, '0', STR_PAD_LEFT);
            $dataFormatada = $post['dia'] . '/' . $post['mes'] . '/' . $post['ano'];
        } else {
            $periodo = $post['numero_turno'];
            $_POST['periodo'] = $periodo;
            $dataFormatada = $post['data'];
            $dataEvento = date('Y-m-d', $timestamp);
        }
        $hora = (strlen($post['hora']) > 0 ? $post['hora'] : '0:00') . ':00';
        $dataHora = $dataEvento . ' ' . $hora;

        $justificativa = $this->input->post('justificativa');
        $observacoes = $this->input->post('observacoes');
        if (isset($post['tipo_evento_especial']) and in_array($post['tipo_evento_especial'], ['EE', 'HE', 'SL'])) {
            $tipoEventoEspecial = [
                'EE' => 'Evento Extra', 'HE' => 'Horas de Estudo', 'SL' => 'Sábado Letivo',
            ];
            $observacoes = implode(' - ', array_filter([$observacoes, $tipoEventoEspecial[$post['tipo_evento_especial']] . (strlen($post['qtde_horas']) > 0 ? ' (' . $post['qtde_horas'] . ')' : '')]));
        }
        if (strlen($observacoes) == 0) {
            $observacoes = null;
        }

        if ($incluirLivroAta) {
            $this->load->model('ei_livro_ata_model', 'EiLivroAtaModel');

            $this->EiLivroAtaModel->setValidationLabel('data', 'Dia');
            $this->EiLivroAtaModel->setValidationLabel('periodo', 'Período');
            $this->EiLivroAtaModel->setValidationLabel('data_inicio_periodo', 'Início Período ATA');
            $this->EiLivroAtaModel->setValidationLabel('data_termino_periodo', 'Término Período ATA');
            $this->EiLivroAtaModel->setValidationLabel('profissional', 'Profissional');
            $this->EiLivroAtaModel->setValidationLabel('alunos', 'Alunos');
            $this->EiLivroAtaModel->setValidationLabel('curso', 'Curso');
            $this->EiLivroAtaModel->setValidationLabel('modulo', 'Módulo');
            $this->EiLivroAtaModel->setValidationLabel('escola', 'Escola');
            $this->EiLivroAtaModel->setValidationLabel('atividades_realizadas', 'Atividades Realizadas');
            $this->EiLivroAtaModel->setValidationLabel('dificuldades_encontradas', 'Dificuldades Encontradas');
            $this->EiLivroAtaModel->setValidationLabel('sugestoes_observacoes', 'Sugestões para as Dificuldades/Observações');

            $postLivroAta = [
                'id_usuario' => $usuario->id,
                'data' => $diaLivroAta,
                'periodo' => $periodo,
                'data_inicio_periodo' => $this->input->post('data_inicio_periodo'),
                'data_termino_periodo' => $this->input->post('data_termino_periodo'),
                'profissional' => $this->input->post('profissional'),
                'alunos' => $this->input->post('alunos'),
                'curso' => $this->input->post('curso'),
                'modulo' => $this->input->post('modulo'),
                'escola' => $this->input->post('escola'),
                'atividades_realizadas' => $this->input->post('atividades_realizadas'),
                'dificuldades_encontradas' => $this->input->post('dificuldades_encontradas'),
                'sugestoes_observacoes' => $this->input->post('sugestoes_observacoes'),
            ];

            $this->load->library('entities');

            $livroAta = $this->entities->create('eiLivroAta', $postLivroAta);

            if ($this->EiLivroAtaModel->validate($livroAta) == false) {
                exit(json_encode(['retorno' => 0, 'aviso' => $this->EiLivroAtaModel->errors()]));
            }

            $postLivroAta['data_inicio_periodo'] = strToDate($postLivroAta['data_inicio_periodo']);
            $postLivroAta['data_termino_periodo'] = strToDate($postLivroAta['data_termino_periodo']);
        }

        $incluirApontamento = $this->input->post('incluir_apontamento');

        $alert = '';

        $this->db->trans_start();

        if ($incluirApontamento or empty($incluirLivroAta)) {
            $diaSemana = date('w', strtotime($dataEvento));
            $alocacoes = $this->db
                ->select('d.id, a.id AS id_alocado, c.semestre, b.id_escola, d.periodo')
                ->select('d.horario_inicio_mes1, d.horario_termino_mes1')
                ->select('d.horario_inicio_mes2, d.horario_termino_mes2')
                ->select('d.horario_inicio_mes3, d.horario_termino_mes3')
                ->select('d.horario_inicio_mes4, d.horario_termino_mes4')
                ->select('d.horario_inicio_mes5, d.horario_termino_mes5')
                ->select('d.horario_inicio_mes6, d.horario_termino_mes6')
                ->select('d.horario_inicio_mes7, d.horario_termino_mes7')
                ->join('ei_alocacoes_escolas b', 'b.id = a.id_alocacao_escola')
                ->join('ei_alocacoes c', 'c.id = b.id_alocacao')
                ->join('ei_alocados_horarios d', "d.id_alocado = a.id AND d.periodo = '$periodo' AND '$diaSemana' IN (0, 6, d.dia_semana) AND ('$dataEvento' BETWEEN IFNULL(d.data_inicio_real, '$dataEvento') AND IFNULL(d.data_termino_real, '$dataEvento'))", 'left', false)
                ->group_start()
                ->where('a.id_cuidador', $usuario->id)
                ->or_where('d.id_cuidador_sub1', $usuario->id)
                ->or_where('d.id_cuidador_sub2', $usuario->id)
                ->group_end()
                ->where('c.ano', $post['ano'])
                ->where("IF(d.periodo IS NULL, d.periodo = '$periodo', d.periodo = '$periodo')")
                ->group_by(['a.id', 'c.semestre'])
                ->order_by('c.semestre', 'desc')
                ->get('ei_alocados a')
                ->result();

            if (empty($alocacoes)) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Usuário não alocado ou inativo.']));
            }

            $alocacao = $alocacoes[0];

            $semestre = $alocacao->semestre ?? null;
            $semestre = intval($post['mes']) > 7 ? 2 : (intval($post['mes']) < 7 ? 1 : $semestre);
            $mes = intval($post['mes']) - ($post['mes'] > 6 and $semestre == 2 ? 6 : 0);

            $frequenciasExistentes = $this->db
                ->select('a.*', false)
                ->where('a.id_usuario', $usuario->id)
                ->where('a.data_evento', $dataEvento)
                ->where('a.id_escola', $alocacao->id_escola)
                ->group_start()
                ->where('(a.horario_entrada_1 IS NOT NULL AND a.horario_saida_1 IS NULL OR a.periodo_atual = 1)')
                ->or_where('(a.horario_entrada_2 IS NOT NULL AND a.horario_saida_2 IS NULL OR a.periodo_atual = 2)')
                ->or_where('(a.horario_entrada_3 IS NOT NULL AND a.horario_saida_3 IS NULL OR a.periodo_atual = 3)')
                ->group_end()
                ->order_by('a.horario_entrada_real_3', 'desc')
                ->order_by('a.horario_entrada_real_2', 'desc')
                ->order_by('a.horario_entrada_real_1', 'desc')
                ->get('ei_usuarios_frequencias a')
                ->result();

            $frequenciaExistente = $frequenciasExistentes[count($alocacoes) - 1] ?? null;
            $alocacao = $alocacoes[0];

            foreach ($frequenciasExistentes as $k => $row) {
                if (is_null($row->{'horario_entrada_' . $periodo})) {
                    $frequenciaExistente = $row;
                    if (isset($alocacoes[$k])) {
                        $alocacao = $alocacoes[$k];
                    }
                }
            }

            if ($turnoEvento === 'E' and (isset($frequenciaExistente->periodo_atual) and $frequenciaExistente->periodo_atual == $periodo)) {
                $frequenciaExistente = null;
            }

            $periodoAtual = $periodo;
            if ($turnoEvento === 'S' and !empty($frequenciaExistente->periodo_atual)) {
                $periodoAtual = $frequenciaExistente->periodo_atual;
            }

            $dataFrequencia = [
                'id_usuario' => $usuario->id,
                'data_evento' => $dataEvento,
                'periodo_atual' => $periodoAtual,
                'justificativa' => strlen($justificativa) > 0 ? $justificativa : null,
                'id_escola' => $alocacao->id_escola ?? null,
            ];

            if (strlen($observacoes)) {
                $dataFrequencia['observacoes'] = $observacoes;
            }

            $dataApontamentos = $this->db
                ->select('a.id AS id_alocado_evento', false)
                ->select("g.horario_inicio_mes$mes AS horario_inicio_mes", false)
                ->select("g.horario_termino_mes$mes AS horario_termino_mes", false)
                ->select('j.*, f.minutos_tolerancia_entrada_saida, g.id AS id_alocado_horario', false)
                ->select(["GROUP_CONCAT(i.aluno ORDER BY i.aluno ASC SEPARATOR ', ') AS alunos"], false)
                ->join('ei_alocacoes_escolas b', 'b.id = a.id_alocacao_escola')
                ->join('ei_alocacoes c', 'c.id = b.id_alocacao')
                ->join('ei_ordens_servico_escolas d', 'd.id = b.id_os_escola')
                ->join('ei_ordens_servico e', 'e.id = d.id_ordem_servico')
                ->join('ei_contratos f', 'f.id = e.id_contrato')
                ->join('ei_alocados_horarios g', "g.id_alocado = a.id AND g.periodo = '$periodo' AND '$diaSemana' IN (0, 6, g.dia_semana) AND ('$dataEvento' BETWEEN IFNULL(g.data_inicio_real, '$dataEvento') AND IFNULL(g.data_termino_real, '$dataEvento'))", 'left', false)
                ->join('ei_matriculados_turmas h', 'h.id_alocado_horario = g.id', 'left')
                ->join('ei_matriculados i', 'i.id = h.id_matriculado AND i.id_alocacao_escola = b.id', 'left')
                ->join('ei_apontamentos j', "j.id_alocado = a.id AND j.data = '{$dataFrequencia['data_evento']}' AND IF(j.id_horario IS NOT NULL, j.id_horario = g.id, j.periodo = g.periodo OR j.periodo IS NULL)", 'left', false)
                ->where('a.id', $alocacao->id_alocado)
                ->where("IF(g.periodo IS NULL, g.periodo = '$periodo', g.periodo = '$periodo')")
                ->group_by(['a.id', 'g.id', 'j.data', 'j.periodo', "j.horario_entrada_$periodo", "j.horario_saida_$periodo"])
                ->order_by('j.data', 'desc')
                ->order_by('j.periodo', 'desc')
                ->order_by("j.horario_entrada_$periodo", 'desc')
                ->order_by("j.horario_saida_$periodo", 'desc')
                ->get('ei_alocados a')
                ->result_array();

            if (empty($dataApontamentos)) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Usuário não alocado no período ou mês selecionado.']));
            }

            $dataApontamento = [];

            foreach ($dataApontamentos as $rowApontamento) {
                if (empty($rowApontamento["horario_entrada_$periodo"]) or empty($rowApontamento["horario_saida_$periodo"])) {
                    $dataApontamento = $rowApontamento;
                    break;
                }
            }

            if (empty($dataApontamento)) {
                $dataApontamento = $dataApontamentos[0];
            }

            $this->load->helper('time');

            $apontamentoExistente = !empty($dataApontamento);

            $horarioInicioApontamento = $dataApontamento['horario_inicio_mes'] ?? null;
            $horarioTerminoApontamento = $dataApontamento['horario_termino_mes'] ?? null;
            $minutosToleranciaEntradaSaida = strlen($dataApontamento['minutos_tolerancia_entrada_saida']) > 0 ? $dataApontamento['minutos_tolerancia_entrada_saida'] * 60 : 0;
            if ($turnoEvento === 'S') {
                if (timeToSec($hora) < (timeToSec($horarioTerminoApontamento) - $minutosToleranciaEntradaSaida)) {
                    $dataApontamento['status'] = 'SA';
                    $dataApontamento['desconto'] = secToTime(timeToSec($dataApontamento['desconto']) - (timeToSec($horarioTerminoApontamento) - timeToSec($hora)));
                } else {
                    $dataApontamento['status'] = 'PN';
                    $dataApontamento['desconto'] = null;
                }
            } elseif ($turnoEvento === 'E') {
                if (timeToSec($hora) > (timeToSec($horarioInicioApontamento) + $minutosToleranciaEntradaSaida)) {
                    $dataApontamento['status'] = 'AT';
                    $dataApontamento['desconto'] = secToTime(timeToSec($dataApontamento['desconto']) - (timeToSec($hora) - timeToSec($horarioInicioApontamento)));
                } else {
                    $dataApontamento['status'] = 'PN';
                    $dataApontamento['desconto'] = null;
                }
            } elseif ($turnoEvento === 'F') {
                $dataApontamento['status'] = $post['tipo_evento_especial'] ?? 'FE';
                if (in_array($dataApontamento['status'], ['EE', 'HE', 'SL'])) {
                    $dataApontamento['desconto'] = $post['qtde_horas'] . ':00';
                }
            }

            if ($apontamentoExistente and !empty($dataApontamento['status']) == false) {
                $dataApontamento['status'] = 'PN';
            }
            $dataFrequencia['alunos'] = $dataApontamento['alunos'] ?? null;
            $alert .= 'Status = ' . ($dataApontamento['status'] ?? 'sem status') . chr(10);
            $alert .= 'Minutos tolerância = ' . ($dataApontamento['minutos_tolerancia_entrada_saida'] ?? 'vazia') . chr(10);
            $alert .= 'Horário início = ' . ($dataApontamento['horario_inicio_mes'] ?? 'nenhum') . chr(10);
            $alert .= 'Horário término = ' . ($dataApontamento['horario_termino_mes'] ?? 'nenhum') . chr(10);
            $alert .= 'Horário apontamento = ' . ($hora) . chr(10);
            $alert .= 'Desconto = ' . ($dataApontamento['desconto'] ?? 'sem desconto') . chr(10);
            $dataApontamento['observacoes'] = $observacoes;
            $dataApontamento['id_horario'] = $dataApontamento['id_alocado_horario'];
            unset($dataApontamento['id_alocado_horario']);
            unset($dataApontamento['horario_inicio_mes']);
            unset($dataApontamento['horario_termino_mes']);
            unset($dataApontamento['minutos_tolerancia_entrada_saida']);
            unset($dataApontamento['alunos']);

            $statusFrequencia = [
                'SA' => 'SA',
                'AT' => 'AT',
                'FE' => 'FR',
                'EM' => 'EF',
                'RE' => 'RE',
                'EE' => 'EE',
                'HE' => 'HE',
                'SL' => 'SL',
                'PN' => 'PN',
                'FA' => 'FT',
            ];

            $periodosFeriados = [];
            if ($turnoEvento == 'F' and in_array($post['tipo_evento_especial'], ['EE', 'HE', 'SL'])) {
                $rowPeriodosFeriados = $this->db
                    ->select(["GROUP_CONCAT(DISTINCT dia_semana SEPARATOR ',') AS dias_semana"], false)
                    ->select("periodo, horario_inicio_mes$mes AS horario_inicio, horario_termino_mes$mes AS horario_termino", false)
                    ->where('id_alocado', $alocacao->id_alocado)
                    ->where("('$dataEvento' BETWEEN IFNULL(data_inicio_real, '$dataEvento') AND IFNULL(data_termino_real, '$dataEvento'))", null, false)
                    ->group_start()
                    ->where('dia_semana', $diaSemana)
                    ->or_where_in($diaSemana, [0, 6], false)
                    ->group_end()
                    ->get('ei_alocados_horarios')
                    ->result();

                foreach ($rowPeriodosFeriados as $rowPeriodoFeriado) {
                    $rowPeriodoFeriado->dias_semana = explode(',', $rowPeriodoFeriado->dias_semana);
                    $periodosFeriados[$rowPeriodoFeriado->periodo] = $rowPeriodoFeriado;
                }
            }

            if ($periodo === '3' or array_key_exists('3', $periodosFeriados)) {
                if (in_array($turnoEvento, ['S', 'F'])) {
                    $dataApontamento['horario_saida_3'] = $dataHora;
                    $dataFrequencia['status_saida_3'] = $statusFrequencia[$dataApontamento['status']];
                    $dataFrequencia['horario_saida_3'] = $horarioTerminoApontamento;
                    $dataFrequencia['horario_saida_real_3'] = $dataHora;
                    $dataFrequencia['automatico_saida_3'] = $automatico;
                }
                if (in_array($turnoEvento, ['E', 'F'])) {
                    $dataApontamento['horario_entrada_3'] = $dataHora;
                    $dataFrequencia['status_entrada_3'] = $statusFrequencia[$dataApontamento['status']];
                    $dataFrequencia['horario_entrada_3'] = $horarioInicioApontamento;
                    $dataFrequencia['horario_entrada_real_3'] = $dataHora;
                    $dataFrequencia['automatico_entrada_3'] = $automatico;
                }
                if ($turnoEvento == 'F' and in_array($post['tipo_evento_especial'], ['EE', 'HE', 'SL'])) {
                    if ($periodo === '3') {
                        $dataApontamento['horario_entrada_3'] = $horarioEntradaEventoExtra;
                        $dataApontamento['horario_saida_3'] = $horarioSaidaEventoExtra;
                        $dataFrequencia['horario_entrada_real_3'] = $horarioEntradaEventoExtra;
                        $dataFrequencia['horario_saida_real_3'] = $horarioSaidaEventoExtra;
                    }
                    if (isset($periodosFeriados['3']->dias_semana[$diaSemana])) {
                        $dataFrequencia['horario_entrada_3'] = $periodo === '3' ? ($horarioInicioApontamento ?: $horarioEntradaEventoExtra) : $periodosFeriados['3']->horario_inicio ?? null;
                        $dataFrequencia['horario_saida_3'] = $periodo === '3' ? ($horarioTerminoApontamento ?: $horarioSaidaEventoExtra) : $periodosFeriados['3']->horario_termino ?? null;
                    } else {
                        $dataFrequencia['horario_entrada_3'] = $periodo === '3' ? ($horarioEntradaEventoExtra ?: $horarioInicioApontamento) : $periodosFeriados['3']->horario_inicio ?? null;
                        $dataFrequencia['horario_saida_3'] = $periodo === '3' ? ($horarioSaidaEventoExtra ?: $horarioTerminoApontamento) : $periodosFeriados['3']->horario_termino ?? null;
                    }
                }
            }
            if ($periodo === '2' or array_key_exists('2', $periodosFeriados)) {
                if (in_array($turnoEvento, ['S', 'F'])) {
                    $dataApontamento['horario_saida_2'] = $dataHora;
                    $dataFrequencia['status_saida_2'] = $statusFrequencia[$dataApontamento['status']];
                    $dataFrequencia['horario_saida_2'] = $horarioTerminoApontamento;
                    $dataFrequencia['horario_saida_real_2'] = $dataHora;
                    $dataFrequencia['automatico_saida_2'] = $automatico;
                }
                if (in_array($turnoEvento, ['E', 'F'])) {
                    $dataApontamento['horario_entrada_2'] = $dataHora;
                    $dataFrequencia['status_entrada_2'] = $statusFrequencia[$dataApontamento['status']];
                    $dataFrequencia['horario_entrada_2'] = $horarioInicioApontamento;
                    $dataFrequencia['horario_entrada_real_2'] = $dataHora;
                    $dataFrequencia['automatico_entrada_2'] = $automatico;
                }
                if ($turnoEvento == 'F' and in_array($post['tipo_evento_especial'], ['EE', 'HE', 'SL'])) {
                    if ($periodo === '2') {
                        $dataApontamento['horario_entrada_2'] = $horarioEntradaEventoExtra;
                        $dataApontamento['horario_saida_2'] = $horarioSaidaEventoExtra;
                        $dataFrequencia['horario_entrada_real_2'] = $horarioEntradaEventoExtra;
                        $dataFrequencia['horario_saida_real_2'] = $horarioSaidaEventoExtra;
                    }
                    if (isset($periodosFeriados['3']->dias_semana[$diaSemana])) {
                        $dataFrequencia['horario_entrada_2'] = $periodo === '2' ? ($horarioInicioApontamento ?: $horarioEntradaEventoExtra) : $periodosFeriados['2']->horario_inicio ?? null;
                        $dataFrequencia['horario_saida_2'] = $periodo === '2' ? ($horarioTerminoApontamento ?: $horarioSaidaEventoExtra) : $periodosFeriados['2']->horario_termino ?? null;
                    } else {
                        $dataFrequencia['horario_entrada_2'] = $periodo === '2' ? ($horarioEntradaEventoExtra ?: $horarioInicioApontamento) : $periodosFeriados['2']->horario_inicio ?? null;
                        $dataFrequencia['horario_saida_2'] = $periodo === '2' ? ($horarioSaidaEventoExtra ?: $horarioTerminoApontamento) : $periodosFeriados['2']->horario_termino ?? null;
                    }
                }
            }
            if ($periodo === '1' or array_key_exists('1', $periodosFeriados)) {
                if (in_array($turnoEvento, ['S', 'F'])) {
                    $dataApontamento['horario_saida_1'] = $dataHora;
                    $dataFrequencia['status_saida_1'] = $statusFrequencia[$dataApontamento['status']];
                    $dataFrequencia['horario_saida_1'] = $horarioTerminoApontamento;
                    $dataFrequencia['horario_saida_real_1'] = $dataHora;
                    $dataFrequencia['automatico_saida_1'] = $automatico;
                }
                if (in_array($turnoEvento, ['E', 'F'])) {
                    $dataApontamento['horario_entrada_1'] = $dataHora;
                    $dataFrequencia['status_entrada_1'] = $statusFrequencia[$dataApontamento['status']];
                    $dataFrequencia['horario_entrada_1'] = $horarioInicioApontamento;
                    $dataFrequencia['horario_entrada_real_1'] = $dataHora;
                    $dataFrequencia['automatico_entrada_1'] = $automatico;
                }
                if ($turnoEvento == 'F' and in_array($post['tipo_evento_especial'], ['EE', 'HE', 'SL'])) {
                    if ($periodo === '1') {
                        $dataApontamento['horario_entrada_1'] = $horarioEntradaEventoExtra;
                        $dataApontamento['horario_saida_1'] = $horarioSaidaEventoExtra;
                        $dataFrequencia['horario_entrada_real_1'] = $horarioEntradaEventoExtra;
                        $dataFrequencia['horario_saida_real_1'] = $horarioSaidaEventoExtra;
                    }
                    if (isset($periodosFeriados['3']->dias_semana[$diaSemana])) {
                        $dataFrequencia['horario_entrada_1'] = $periodo === '1' ? ($horarioInicioApontamento ?: $horarioEntradaEventoExtra) : $periodosFeriados['1']->horario_inicio ?? null;
                        $dataFrequencia['horario_saida_1'] = $periodo === '1' ? ($horarioTerminoApontamento ?: $horarioSaidaEventoExtra) : $periodosFeriados['1']->horario_termino ?? null;
                    } else {
                        $dataFrequencia['horario_entrada_1'] = $periodo === '1' ? ($horarioEntradaEventoExtra ?: $horarioInicioApontamento) : $periodosFeriados['1']->horario_inicio ?? null;
                        $dataFrequencia['horario_saida_1'] = $periodo === '1' ? ($horarioSaidaEventoExtra ?: $horarioTerminoApontamento) : $periodosFeriados['1']->horario_termino ?? null;
                    }
                }
            }

            if ($frequenciaExistente) {
                $this->db->update('ei_usuarios_frequencias', $dataFrequencia, ['id' => $frequenciaExistente->id]);
                $postLivroAta['id_usuario_frequencia'] = $frequenciaExistente->id;
            } else {
                $this->db->insert('ei_usuarios_frequencias', $dataFrequencia);
                $postLivroAta['id_usuario_frequencia'] = $this->db->insert_id();
            }
            $postLivroAta['id_alocado'] = $dataApontamento['id_alocado_evento'];

            if ($apontamentoExistente) {

                if (!empty($dataApontamento['id'])) {
                    unset($dataApontamento['id_alocado_evento']);
                    $this->db->update('ei_apontamentos', $dataApontamento, ['id' => $dataApontamento['id']]);
                } else {
                    $dataApontamento['data'] = $dataFrequencia['data_evento'];
                    $dataApontamento['periodo'] = $periodo;
                    $dataApontamento['id_alocado'] = $dataApontamento['id_alocado_evento'];
                    unset($dataApontamento['id_alocado_evento']);
                    $this->db->insert('ei_apontamentos', $dataApontamento);
                }
            }

            $this->db->update('usuarios', ['token' => uniqid(), 'flag_ultimo_apontamento' => $turnoEvento, 'data_hora_ultimo_apontamento' => $dataHora], ['id' => $usuario->id]);
        }

        if ($incluirLivroAta) {
            if (strlen($postLivroAta['profissional']) == 0) {
                $postLivroAta['profissional'] = $usuario->nome;
            }
            $postLivroAta['data'] = $this->input->post('ano') . '-' . $this->input->post('mes') . '-' . str_pad($this->input->post('dia'), 2, '0', STR_PAD_LEFT);

            $this->EiLivroAtaModel->insert($postLivroAta);

            $empresa = $this->db
                ->select('foto')
                ->where('id', $usuario->id_empresa)
                ->get('usuarios')
                ->row();

            $nomesPeriodo = $this->EiLivroAtaModel::PERIODOS;
            $data2 = [
                'logoEmpresa' => 'imagens/usuarios/' . $empresa->foto,
                'sexo' => $usuario->sexo,
                'data' => dateFormat($postLivroAta['data']),
                'periodo' => strtolower($nomesPeriodo[$periodo] ?? ''),
            ];

            $this->load->library('email');

            $this->email
                ->set_mailtype('html')
                ->from('contato@rhsuite.com.br', 'RhSuite')
                ->to($usuario->email)
                ->subject('Registro de Livro ATA')
                ->message($this->load->view('ei/email_notificacao_livro_ata', $data2, true))
                ->send();
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => $this->EiLivroAtaModel->errors()]));
        }

        $this->load->helper('time');

        $dados = [
            'usuario' => $usuario->nome,
            'turno' => $turnoEvento == 'S' ? 'Término ' : ($turnoEvento == 'E' ? 'Início ' : 'Feriado/emenda/recesso'),
            'data_hora' => $dataFormatada . ' ' . $hora,
        ];

        echo json_encode([
            'retorno' => 1,
            'aviso' => ($incluirLivroAta ? 'Registro em livro de ata' : 'Apontamento de horas') . ' realizado com sucesso!',
            'data' => $dados,
            'id_usuario' => $usuario->id,
            'livro_ata' => $incluirLivroAta,
            'saida' => $alert,
            'redireciona' => 1,
            'pagina' => site_url('angel/login'),
        ]);
    }

    //--------------------------------------------------------------------

    public function registrar_icom()
    {
        header('Content-type: text/json');

        // Preparação dos inputs

        $usuario = $this->db
            ->select('a.*', false)
            ->select('b.nome AS nome_depto, c.nome AS nome_area, d.nome AS nome_setor')
            ->join('empresa_departamentos b', 'b.id = a.id_depto OR b.nome = a.depto', 'left')
            ->join('empresa_areas c', 'c.id = a.id_area OR c.nome = a.area', 'left')
            ->join('empresa_setores d', 'd.id = a.id_setor OR d.nome = a.setor', 'left')
            ->where('a.token', $this->input->post('token'))
            ->get('usuarios a')
            ->row();

        $modoCadastramento = $this->input->post('modo_cadastramento');
        if (strlen($modoCadastramento) == 0) {
            $modoCadastramento = 'A';
        }
        $tipoHorarioEspecial = $this->input->post('tipo_horario_especial');
        $numeroTurno = $this->input->post('numero_turno');
        $turnoEvento = $this->input->post('turno_evento');
        if ($modoCadastramento == 'M') {
            $timestampData = strtotime(str_replace('/', '-', $this->input->post('data')));
            $dia = (int)date('d', $timestampData);
            $mes = (int)date('m', $timestampData);
            $ano = (int)date('Y', $timestampData);

            $horario = explode(':', $this->input->post('hora'));
            $hora = $horario[0] ?? null;
            $minuto = $horario[1] ?? null;

            $timestamp = mktime((int)$hora, (int)$minuto, 0, $mes, $dia, $ano);
            $data = date('Y-m-d', $timestamp);
            $dataHora = date('Y-m-d H:i:s', $timestamp);
            $dataFormatada = date('d/m/Y', $timestamp);
            $horario = date('H:i:s', $timestamp);
        } else {
            $dia = date('d');
            $mes = date('m');
            $ano = date('Y');
            $hora = date('H');
            $minuto = date('i');

            $data = date('Y-m-d');
            $timestampData = strtotime($data);
            $dataHora = date('Y-m-d H:i:s');
            $dataFormatada = date('d/m/Y');
            $horario = date('H:i:s');
        }
        $justificativa = $this->input->post('justificativa');
        if (strlen($justificativa) == 0) {
            $justificativa = null;
        }

        // Validação dos inputs

        if (empty($usuario)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Usuário não encontrado ou token expirado']));
        } elseif (!empty($usuario->possui_apontamento_horas) == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'E-mail não autorizado a apontar entrada/saída.']));
        }
        $erroDataEHora = '';
        if (checkdate($mes, $dia, $ano) == false) {
            $erroDataEHora .= 'O campo Data contém valor inválido.';
        } elseif ($timestampData > strtotime(date('Y-m-d'))) {
            $erroDataEHora .= 'O campo Data não pode ser superior à data atual.';
        }
        if ($hora > 23 or $minuto > 59 or strlen($hora) !== 2 or strlen($minuto) !== 2) {
            $erroDataEHora .= 'O campo Hora contém valor inválido.';
        }
        if ($erroDataEHora) {
            exit(json_encode(['retorno' => 0, 'aviso' => $erroDataEHora]));
        }
        if (in_array($turnoEvento, ['E', 'S']) == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Início ou término de atividade indefinido.']));
        }

        $posto = $this->db
            ->select('a.id AS id_alocado, d.id AS id_apontamento, d.tipo_evento, a.desconto_folha, c.*', false)
            ->select('d.horario_entrada, d.horario_saida, d.horario_especial, d.horario_fracionado')
            ->select('d.horario_entrada_especial, d.horario_saida_especial, d.qtde_horas_diarias, d.qtde_minutos_folga')
            ->select('d.horario_entrada_especial_2, d.horario_saida_especial_2, d.qtde_horas_diarias_2, d.qtde_minutos_folga_2')
            ->select('d.horario_entrada_especial_3, d.horario_saida_especial_3, d.qtde_horas_diarias_3, d.qtde_minutos_folga_3')
            ->join('icom_alocacoes b', 'b.id = a.id_alocacao')
            ->join('icom_postos c', 'c.id_setor = b.id_setor AND c.id_usuario = a.id_usuario', 'left')
            ->join('icom_apontamentos d', "d.id_alocado = a.id AND d.data = '$data'", 'left')
            ->where('b.id_empresa', $usuario->id_empresa)
            ->where('b.id_depto', $usuario->id_depto)
            ->where('b.id_area', $usuario->id_area)
            ->where('b.id_setor', $usuario->id_setor)
            ->where('b.mes', $mes)
            ->where('b.ano', $ano)
            ->where('c.id_usuario', $usuario->id)
            ->group_start()
            ->where('c.id IS NOT NULL')
            ->or_group_start()
            ->where('c.id', null)
            ->where_in('d.tipo_evento', ['FO', 'FR', 'HE', 'HF', 'EX'])
            ->group_end()
            ->group_end()
            ->group_by('a.id')
            ->order_by('c.data_edicao', 'desc')
            ->get('icom_alocados a')
            ->row();

        $this->load->helper('time');

        // Registrando novo apontamento

        $this->db->trans_start();

        $timestampAtual = timeToSec($horario);

        $this->load->model('Icom_apontamento_model', 'IcomApontamentoModel');
        $a1 = null;
        $a2 = null;

        if ($posto) {

            $apontamento = [];

            if ($posto->id_apontamento) {
                $apontamento = (array)$this->IcomApontamentoModel->findOne($posto->id_apontamento);
            }

            if (empty($apontamento)) {
                $apontamento = [
                    'id' => null,
                    'id_alocado' => $posto->id_alocado,
                    'data' => $data,
                    'tipo_evento' => 'PN',
                    'tipo_evento_2' => null,
                    'tipo_evento_3' => null,
                    'modo_acesso' => $modoCadastramento,
                    'observacoes' => $justificativa,
                    'horario_especial' => $tipoHorarioEspecial === 'HE' ? 1 : null,
                    'horario_fracionado' => $tipoHorarioEspecial === 'HF' ? 1 : null,
                    'horario_entrada' => $tipoHorarioEspecial === 'EX' ? $posto->horario_entrada : null,
                    'horario_saida' => $tipoHorarioEspecial === 'EX' ? $posto->horario_saida : null,
                    'horario_entrada_2' => null,
                    'horario_saida_2' => null,
                    'horario_entrada_3' => null,
                    'horario_saida_3' => null,
                    'desconto_folha' => null,
                    'desconto_folha_saida' => null,
                    'saldo_banco_horas' => null,
                    'saida_banco_horas' => null,
                    'saldo_banco_horas_2' => null,
                    'saida_banco_horas_2' => null,
                    'saldo_banco_horas_3' => null,
                    'saida_banco_horas_3' => null,
                ];
            }

            $a1 = $posto->horario_entrada;
            $a2 = $posto->horario_entrada_especial;

            if ($posto->tipo_evento === ['HF'] or $tipoHorarioEspecial === 'HF') {
                if (($apontamento['horario_fracionado'] and ($apontamento['horario_entrada_3'] or $apontamento['horario_saida_3'])) or ($tipoHorarioEspecial == 'HF' and $numeroTurno == 3)) {
                    $posto->horario_entrada = $posto->horario_entrada_especial_3;
                    $posto->horario_saida = $posto->horario_saida_especial_3;
                    $apontamento['tipo_evento_3'] = 'HF';
                } elseif (($apontamento['horario_fracionado'] and ($apontamento['horario_entrada_2'] or $apontamento['horario_saida_2'])) or ($tipoHorarioEspecial == 'HF' and $numeroTurno == 2)) {
                    $posto->horario_entrada = $posto->horario_entrada_especial_2;
                    $posto->horario_saida = $posto->horario_saida_especial_2;
                    $apontamento['tipo_evento_2'] = 'HF';
                } elseif (($apontamento['horario_fracionado'] and ($apontamento['horario_entrada'] or $apontamento['horario_saida'])) or ($tipoHorarioEspecial == 'HF' and $numeroTurno == 1)) {
                    $posto->horario_entrada = $posto->horario_entrada_especial;
                    $posto->horario_saida = $posto->horario_saida_especial;
                } elseif ($tipoHorarioEspecial != 'EX') {
                    $posto->horario_entrada = $posto->horario_entrada_especial;
                    $posto->horario_saida = $posto->horario_saida_especial;
                }
            }

            $timestampEntrada = timeToSec($posto->horario_entrada);
            $timestampEntrada1 = timeToSec($posto->horario_entrada_especial);
            $timestampEntrada2 = timeToSec($posto->horario_entrada_especial_2);
            $timestampEntrada3 = timeToSec($posto->horario_entrada_especial_3);
            $timestampSaida = timeToSec($posto->horario_saida);
            $timestampSaida1 = timeToSec($posto->horario_saida_especial);
            $timestampSaida2 = timeToSec($posto->horario_saida_especial_2);
            $timestampSaida3 = timeToSec($posto->horario_saida_especial_3);
            $segundosTolerancia = 360;

            if ($turnoEvento == 'E') {
                if (($apontamento['horario_fracionado'] and ($apontamento['horario_entrada_3'] or $apontamento['horario_saida_3'])) or ($tipoHorarioEspecial == 'HF' and $numeroTurno == 3)) {
                    $apontamento['horario_entrada_3'] = $horario;
                    if ($timestampAtual < ($timestampEntrada3 - $segundosTolerancia)) {
                        $apontamento['tipo_evento_3'] = 'EA';
                        $apontamento['saldo_banco_horas_3'] = secToTime($timestampAtual - $timestampEntrada3);
                    } elseif ($timestampAtual > ($timestampEntrada3 + $segundosTolerancia)) {
                        $apontamento['tipo_evento_3'] = 'AS';
                        $apontamento['saldo_banco_horas_3'] = secToTime($timestampEntrada3 - $timestampAtual);
                    }
                } elseif (($apontamento['horario_fracionado'] and ($apontamento['horario_entrada_2'] or $apontamento['horario_saida_2'])) or ($tipoHorarioEspecial == 'HF' and $numeroTurno == 2)) {
                    $apontamento['horario_entrada_2'] = $horario;
                    if ($timestampAtual < ($timestampEntrada2 - $segundosTolerancia)) {
                        $apontamento['tipo_evento_2'] = 'EA';
                        $apontamento['saldo_banco_horas_2'] = secToTime($timestampAtual - $timestampEntrada2);
                    } elseif ($timestampAtual > ($timestampEntrada2 + $segundosTolerancia)) {
                        $apontamento['tipo_evento_2'] = 'AS';
                        $apontamento['saldo_banco_horas_2'] = secToTime($timestampEntrada2 - $timestampAtual);
                    }
                } elseif (($apontamento['horario_fracionado'] and ($apontamento['horario_entrada'] or $apontamento['horario_saida'])) or ($tipoHorarioEspecial == 'HF' and $numeroTurno == 1)) {
                    $apontamento['horario_entrada'] = $horario;
                    if ($timestampAtual < ($timestampEntrada - $segundosTolerancia)) {
                        $apontamento['tipo_evento'] = 'EA';
                        $apontamento['saldo_banco_horas'] = secToTime($timestampAtual - $timestampEntrada);
                    } elseif ($timestampAtual > ($timestampEntrada + $segundosTolerancia)) {
                        $apontamento['tipo_evento'] = 'AS';
                        $apontamento['saldo_banco_horas'] = secToTime($timestampEntrada - $timestampAtual);
                    }
                } elseif ($tipoHorarioEspecial == 'EX') {
                    $apontamento['tipo_evento'] = 'EX';
                    $apontamento['horario_entrada'] = $horario;
                    $apontamento['credito_folha'] = '0:00:00';
                } else {
                    $apontamento['horario_entrada'] = $horario;
                    if ($timestampEntrada1 and $timestampSaida1) {
                        if ($timestampAtual < ($timestampEntrada1 - $segundosTolerancia)) {
                            $apontamento['tipo_evento'] = 'EA';
                            $apontamento['saldo_banco_horas'] = secToTime($timestampAtual - $timestampEntrada1);
                        } elseif ($timestampAtual > ($timestampEntrada1 + $segundosTolerancia)) {
                            $apontamento['tipo_evento'] = 'AS';
                            $apontamento['saldo_banco_horas'] = secToTime($timestampEntrada1 - $timestampAtual);
                        }
                    } elseif ($timestampAtual < ($timestampEntrada - $segundosTolerancia)) {
                        $apontamento['tipo_evento'] = 'EA';
                        $apontamento['saldo_banco_horas'] = secToTime($timestampAtual - $timestampEntrada);
                    } elseif ($timestampAtual > ($timestampEntrada + $segundosTolerancia)) {
                        $apontamento['tipo_evento'] = 'AS';
                        $apontamento['saldo_banco_horas'] = secToTime($timestampEntrada - $timestampAtual);
                    }
                }
            } elseif ($turnoEvento == 'S') {
                if (($apontamento['horario_fracionado'] and ($apontamento['horario_entrada_3'] or $apontamento['horario_saida_3'])) or ($tipoHorarioEspecial == 'HF' and $numeroTurno == 3)) {
                    $apontamento['horario_saida_3'] = $horario;
                    if ($timestampAtual < ($timestampSaida3 - $segundosTolerancia)) {
                        $apontamento['tipo_evento_3'] = 'SN';
                        $apontamento['saida_banco_horas_3'] = secToTime($timestampAtual - $timestampSaida3);
                    } elseif ($timestampAtual > ($timestampSaida3 + $segundosTolerancia)) {
                        $apontamento['tipo_evento_3'] = 'SP';
                        $apontamento['saida_banco_horas_3'] = secToTime($timestampSaida3 - $timestampAtual);
                    }
                } elseif (($apontamento['horario_fracionado'] and ($apontamento['horario_entrada_2'] or $apontamento['horario_saida_2'])) or ($tipoHorarioEspecial == 'HF' and $numeroTurno == 2)) {
                    $apontamento['horario_saida_2'] = $horario;
                    if ($timestampAtual < ($timestampSaida2 - $segundosTolerancia)) {
                        $apontamento['tipo_evento_2'] = 'SN';
                        $apontamento['saida_banco_horas_2'] = secToTime($timestampAtual - $timestampSaida2);
                    } elseif ($timestampAtual > ($timestampSaida2 + $segundosTolerancia)) {
                        $apontamento['tipo_evento_2'] = 'SP';
                        $apontamento['saida_banco_horas_2'] = secToTime($timestampSaida2 - $timestampAtual);
                    }
                } elseif (($apontamento['horario_fracionado'] and ($apontamento['horario_entrada'] or $apontamento['horario_saida'])) or ($tipoHorarioEspecial == 'HF' and $numeroTurno == 1)) {
                    $apontamento['horario_saida'] = $horario;
                    if ($timestampAtual < ($timestampSaida - $segundosTolerancia)) {
                        $apontamento['tipo_evento'] = 'SN';
                        $apontamento['saida_banco_horas'] = secToTime($timestampAtual - $timestampSaida);
                    } elseif ($timestampAtual > ($timestampSaida + $segundosTolerancia)) {
                        $apontamento['tipo_evento'] = 'SP';
                        $apontamento['saida_banco_horas'] = secToTime($timestampSaida - $timestampAtual);
                    }
                } elseif ($tipoHorarioEspecial == 'EX') {
                    $apontamento['tipo_evento'] = 'EX';
                    $apontamento['horario_saida'] = $horario;
                    $apontamento['credito_folha'] = secToTime(timeToSec($apontamento['horario_saida']) - timeToSec($apontamento['horario_entrada']));
                } else {
                    $apontamento['horario_saida'] = $horario;
                    if ($timestampEntrada1 and $timestampSaida1) {
                        if ($timestampAtual < ($timestampSaida1 - $segundosTolerancia)) {
                            $apontamento['tipo_evento'] = 'SN';
                            $apontamento['saida_banco_horas'] = secToTime($timestampAtual - $timestampSaida1);
                        } elseif ($timestampAtual > ($timestampSaida1 + $segundosTolerancia)) {
                            $apontamento['tipo_evento'] = 'SP';
                            $apontamento['saida_banco_horas'] = secToTime($timestampSaida1 - $timestampAtual);
                        }
                    } elseif ($timestampAtual < ($timestampSaida - $segundosTolerancia)) {
                        $apontamento['tipo_evento'] = 'SN';
                        $apontamento['saida_banco_horas'] = secToTime($timestampAtual - $timestampSaida);
                    } elseif ($timestampAtual > ($timestampSaida + $segundosTolerancia)) {
                        $apontamento['tipo_evento'] = 'SP';
                        $apontamento['saida_banco_horas'] = secToTime($timestampSaida - $timestampAtual);
                    }
                }
            }

            $this->IcomApontamentoModel->save($apontamento);
        }

        // Atualizando token e coordenadas

        $latitude = $this->input->post('latitude');
        $longitude = $this->input->post('longitude');

        $this->db
            ->set('latitude', $latitude ?: null)
            ->set('longitude', $longitude ?: null)
            ->where('id_usuario', $usuario->id)
            ->where('data_hora', $dataHora)
            ->update('usuarios_apontamentos_horas');

        $this->db->update('usuarios', ['token' => uniqid(), 'flag_ultimo_apontamento' => $turnoEvento, 'data_hora_ultimo_apontamento' => $dataHora], ['id' => $usuario->id]);

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Não foi possível salvar o apontamento de horas.']));
        }

        // Enviando e-mail de confirmação

        if ($this->config->item('base_url') != 'http://localhost/rhsuite/') {
            $dadosDoEmail = [
                'usuario' => $usuario->nome,
                'turno' => $turnoEvento == 'S' ? 'término' : 'início',
                'data' => $dataFormatada,
                'hora' => $hora,
                'minuto' => $minuto,
                'depto' => $usuario->nome_depto,
                'area' => $usuario->nome_area,
                'setor' => $usuario->nome_setor,
                'modo_cadastramento' => $modoCadastramento == 'M' ? 'Manual' : 'Automático',
                'justificativa' => $justificativa,
            ];

            $this->load->library('email');

            $email = $this->email
                ->set_mailtype('html')
                ->from('sistema@rhsuite.com.br', 'RhSuite')
                ->to($usuario->email)
                ->subject('LMS - Apontamento de horas')
                ->message($this->load->view('controle_frequencias_email', $dadosDoEmail, true))
                ->send();

            if (!$email) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao enviar e-mail, tente novamente.' . chr(10) . 'Se o erro persistir entre em contato com o administrador.']));
            }
        }

        // Log de saida de dados

        $this->load->helper('time');

        $dados = [
            'usuario' => $usuario->nome,
            'turno' => $turnoEvento == 'S' ? 'Término ' : 'Início',
            'data_hora' => secToTime($timestampAtual, false),
        ];

        echo json_encode([
            'retorno' => 1,
            'aviso' => 'Apontamento realizado com sucesso!',
            'data' => $dados,
            'id_usuario' => $usuario->id,
            'saida' => $this->IcomApontamentoModel->alert,
            'saida2' => 'Horario = ' . $horario . chr(10) . 'Entrada posto = ' . $a1 . chr(10) . 'Entrada especial = ' . $a2,
        ]);
    }


    public function registrar_livro_ata()
    {
        header('Content-type: text/json');

        $this->load->model('ei_livro_ata_model', 'EiLivroAtaModel');
        $this->EiLivroAtaModel->setValidationLabel('data', 'Dia');
        $this->EiLivroAtaModel->setValidationLabel('periodo', 'Período');
        $this->EiLivroAtaModel->setValidationLabel('data_inicio_periodo', 'Início Período ATA');
        $this->EiLivroAtaModel->setValidationLabel('data_termino_periodo', 'Término Período ATA');
        $this->EiLivroAtaModel->setValidationLabel('profissional', 'Profissional');
        $this->EiLivroAtaModel->setValidationLabel('alunos', 'Alunos');
        $this->EiLivroAtaModel->setValidationLabel('curso', 'Curso');
        $this->EiLivroAtaModel->setValidationLabel('modulo', 'Módulo');
        $this->EiLivroAtaModel->setValidationLabel('escola', 'Escola');
        $this->EiLivroAtaModel->setValidationLabel('atividades_realizadas', 'Atividades Realizadas');
        $this->EiLivroAtaModel->setValidationLabel('dificuldades_encontradas', 'Dificuldades Encontradas');
        $this->EiLivroAtaModel->setValidationLabel('sugestoes_observacoes', 'Sugestões para as Dificuldades/Observações');

        $this->load->library('entities');
        $data = $this->entities->create('EiLivroAta', $this->input->post());
        if ($this->livroAta->insert($data) == false) {
            echo json_encode([
                'retorno' => 0,
                'aviso' => $this->livroAta->errors(),
            ]);
        }

        echo json_encode([
            'retorno' => 1,
            'aviso' => 'Apontamento realizado com sucesso!',
            'data' => $data,
        ]);
    }
}
