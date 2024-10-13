<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('auth', ['url' => $this->uri->segment(3)]);
    }

    //--------------------------------------------------------------------

    public function index()
    {
        $data = [
            'nome' => 'RhSuite',
            'email' => 'contato@rhsuite.com.br',
            'logoempresa' => '',
            'logo' => '',
            'cabecalho' => '',
            'imagem_fundo' => '',
            'video_fundo' => '',
            'tipo_tela_inicial' => '1',
            'visualizacao_pilula_conhecimento' => [],
            'visualizacao_rodape' => '',
            'area_conhecimento' => [],
            'tema' => '',
        ];

        $uri = $this->uri->segment(1);

        if ($uri != 'login') {
            $row = $this->db
                ->where('url', $uri)
                ->get('usuarios')
                ->row();

            if ($row) {
                $data['nome'] = $row->nome;
                $data['email'] = $row->email;
                $data['logoempresa'] = $row->url;
                $data['logo'] = $row->foto;
                $data['cabecalho'] = $row->cabecalho;
                $data['imagem_fundo'] = $row->imagem_fundo;
                $data['video_fundo'] = $row->video_fundo;
                $data['tipo_tela_inicial'] = $row->tipo_tela_inicial;
                $data['visualizacao_pilula_conhecimento'] = $row->visualizacao_pilula_conhecimento;
                $data['visualizacao_rodape'] = $row->visualizacao_rodape;
            } else {
                show_404();
            }
        }

        if ($data['visualizacao_pilula_conhecimento']) {
            $areasConhecimento = $this->db
                ->select('a.id, a.nome')
                ->join('ead_pilulas_conhecimento b', 'b.id_pilula_conhecimento_area = a.id AND b.publico = 1')
                ->order_by('a.nome', 'asc')
                ->get('ead_pilulas_conhecimento_areas a')
                ->result();

            $data['area_conhecimento'] = ['' => 'selecione...'] + array_column($areasConhecimento, 'nome', 'id');

            $tema = $this->db
                ->select('a.id, a.nome')
                ->join('ead_pilulas_conhecimento b', 'b.id_curso = a.id AND b.publico = 1')
                ->where('b.id_pilula_conhecimento_area', null)
                ->order_by('a.nome', 'asc')
                ->get('cursos a')
                ->result();

            $data['tema'] = ['' => 'selecione...'] + array_column($tema, 'nome', 'id');
        }

        $this->load->view('login', $data);
    }

    //--------------------------------------------------------------------

    public function autenticacao_json()
    {
        header('Content-type: text/json');

        $data = $this->input->post();

        if ($this->auth->validate($data) == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => $this->auth->errors()]));
        }

        $data['senha'] = $this->auth->encryptPassword($data['senha']);

        if ($this->auth->login($data) == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => $this->auth->errors()]));
        }

        $usuario = $this->auth->getUsuario($data['email'], $data['senha']);

        if (!empty($usuario->faz_somente_apontamento)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'E-mail autorizado somente a apontar entrada/saída.']));
        }

        $possuiApontamentoHoras = intval(!empty($data['possui_apontamento_horas']));

        echo json_encode([
            'retorno' => 1,
            'aviso' => 'Login efetuado com sucesso!',
            'redireciona' => $possuiApontamentoHoras ? 0 : 1,
            'possui_apontamento_horas' => $possuiApontamentoHoras,
            'pagina' => site_url('home'),
        ]);
    }

    //--------------------------------------------------------------------

    public function cadastro_geolocalizacao()
    {
        $get = $this->input->get();
        $usuario = $this->db->where('token', $get['token'])->get('usuarios')->row();
        $usuario->latitude = $get['latitude'];
        $usuario->longitude = $get['longitude'];

        if (empty($usuario) or isset($usuario->possui_apontamento_horas) == false) {
            redirect(str_replace('http:', 'http:', site_url('login')));
        }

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
        if ($uri != 'login') {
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
            $usuario->login = 'angel/' . $uri;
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
                ->get('cursos a')
                ->result();

            $usuario->tema = ['' => 'selecione...'] + array_column($tema, 'nome', 'id');
        }

        $this->load->view('login_geolocalizacao_senha', $usuario);
    }

    //--------------------------------------------------------------------

    public function cadastrar_senha_geolocalizacao()
    {
        $post = $this->input->post();
        if (strlen($post['senha']) == 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'A senha é obrigatória.']));
        }

        $data = [
            'id_empresa' => $post['id_empresa'],
            'email' => $post['email'],
            'usuario' => $post['usuario'],
            'senha' => $post['senha'],
            'latitude' => $post['latitude'],
            'longitude' => $post['longitude'],
        ];

        $this->db->insert('geolocalizacoes', $data);

        $query = http_build_query(['token' => $post['token'], 'latitude' => $post['latitude'], 'longitude' => $post['longitude']]);
        $uri = $this->uri->segment(1) == 'login' ? '' : $this->uri->segment(1) . '/';

        echo json_encode([
            'retorno' => 1,
            'aviso' => 'Preparando apontamento de horas',
            'redireciona' => 1,
            'pagina' => str_replace('http:', 'http:', site_url($uri . 'login/solicitar_novo_apontamento/?' . $query)),
        ]);
    }

    //--------------------------------------------------------------------

    public function solicitar_novo_apontamento()
    {
        $get = $this->input->get();
        $latitude = $get['latitude'] ?? null;
        $longitude = $get['longitude'] ?? null;

        $usuario = $this->db
            ->where('token', $get['token'])
            ->get('usuarios')
            ->row();

        if (empty($usuario) or isset($usuario->possui_apontamento_horas) == false) {
            redirect(str_replace('http:', 'http:', site_url('login')));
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
        if ($uri != 'login') {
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
            $usuario->login = 'angel/' . $uri;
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
                ->get('cursos a')
                ->result();

            $usuario->tema = ['' => 'selecione...'] + array_column($tema, 'nome', 'id');
        }

        $posto = $this->db
            ->where('id_usuario', $usuario->id)
            ->get('icom_postos')
            ->row();

        $usuario->turno_evento = 'E';
        if ($posto) {
            if ($posto->tipo_ultimo_evento == 'E') {
                $usuario->turno_evento = 'S';
            }
        }

        $this->load->view('login_apontamento_horas', $usuario);
    }

    //--------------------------------------------------------------------

    public function confirmar_apontamento_horas()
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
        $turnoEvento = $this->input->post('turno_evento');
        if ($modoCadastramento == 'M') {
            $timestamp = strtotime(str_replace('/', '-', $this->input->post('data')));
            $dia = (int)date('d', $timestamp);
            $mes = (int)date('m', $timestamp);
            $ano = (int)date('Y', $timestamp);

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
        if ($hora > 23 or $minuto > 59 or strlen($hora) !== 2 or strlen($minuto) !== 2) {
            $erroDataEHora .= 'O campo Hora contém valor inválido.';
        }
        if ($erroDataEHora) {
            exit(json_encode(['retorno' => 0, 'aviso' => $erroDataEHora]));
        }
        if (in_array($turnoEvento, ['E', 'S']) == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Início ou término de atividade indefinido.']));
        }

        $apontamentoWebAnterior = $this->db
            ->where('id_usuario', $usuario->id)
            ->where('data_hora <=', $dataHora)
            ->order_by('data_hora', 'desc')
            ->get('usuarios_apontamentos_horas_2')
            ->row();

        if ($apontamentoWebAnterior) {
            $diaAnterior = date('d/m/Y', strtotime($apontamentoWebAnterior->data_hora));
            $horaAnterior = date('H:i', strtotime($apontamentoWebAnterior->data_hora));
            if ($turnoEvento == 'E') {
                if (in_array($apontamentoWebAnterior->turno_evento, ['E', 'S']) and empty($apontamentoWebAnterior->data_hora_saida)) {
                    exit(json_encode([
                        'retorno' => 2,
                        'aviso' => "Você esqueceu de apontar a saída no dia $diaAnterior. Efetue-a manualmente.",
                        'data' => $diaAnterior,
                        'hora' => $horaAnterior,
                        'evento' => 'S',
                    ]));
                }
            } elseif (in_array($apontamentoWebAnterior->turno_evento, ['E', 'S']) and !empty($apontamentoWebAnterior->data_hora_saida)) {
                exit(json_encode([
                    'retorno' => 2,
                    'aviso' => "Você esqueceu de apontar a entrada no dia $diaAnterior. Efetue-a manualmente.",
                    'data' => $diaAnterior,
                    'hora' => $horaAnterior,
                    'evento' => 'E',
                ]));
            }
        }

        echo json_encode(['retorno' => 2]);
    }

    //--------------------------------------------------------------------

    public function registrar_apontamento()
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
            $timestamp = strtotime(str_replace('/', '-', $this->input->post('data')));
            $dia = (int)date('d', $timestamp);
            $mes = (int)date('m', $timestamp);
            $ano = (int)date('Y', $timestamp);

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

//		Verifica se efetuou saída no último apontamento de horas
        if ($turnoEvento == 'E') {
            $apontamentoWebAnterior = $this->db
                ->where('id_usuario', $usuario->id)
                ->where('data_hora <=', $dataHora)
                ->order_by('data_hora', 'desc')
                ->get('usuarios_apontamentos_horas_2')
                ->row();

            if ($apontamentoWebAnterior) {
                if (in_array($apontamentoWebAnterior->turno_evento, ['E', 'S']) and empty($apontamentoWebAnterior->data_hora_saida)) {
                    $diaAnterior = date('d/m/Y', strtotime($apontamentoWebAnterior->data_hora));
                    exit(json_encode(['retorno' => 0, 'aviso' => "O último evento (no dia $diaAnterior) não teve a saída efetuada. Encerre-o manualmente."]));
                }
            }
        }

        $posto = $this->db
            ->select('a.id AS id_alocado, d.id AS id_apontamento, d.tipo_evento, a.desconto_folha, c.*', false)
            ->select('d.horario_especial, d.horario_fracionado')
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
            ->where_in('d.tipo_evento', ['FO', 'FR', 'HE', 'HF'])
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
                    'horario_entrada' => null,
                    'horario_saida' => null,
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
                } elseif (($apontamento['horario_fracionado'] and ($apontamento['horario_entrada_2'] or $apontamento['horario_saida_2'])) or ($tipoHorarioEspecial == 'HF' and $numeroTurno == 2)) {
                    $posto->horario_entrada = $posto->horario_entrada_especial_2;
                    $posto->horario_saida = $posto->horario_saida_especial_2;
                } elseif (($apontamento['horario_fracionado'] and ($apontamento['horario_entrada'] or $apontamento['horario_saida'])) or ($tipoHorarioEspecial == 'HF' and $numeroTurno == 1)) {
                    $posto->horario_entrada = $posto->horario_entrada_especial;
                    $posto->horario_saida = $posto->horario_saida_especial;
                } else {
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
                    $apontamento['saldo_banco_horas'] = null;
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
                    $apontamento['saida_banco_horas'] = null;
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

        $this->db->update('usuarios', ['token' => uniqid()], ['id' => $usuario->id]);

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

    //--------------------------------------------------------------------

    protected function notificarApontamentoPorEmail($data): void
    {
        if ($this->config->item('base_url') === 'http://localhost/rhsuite/') {
            return;
        }

        $dadosDoEmail = [
            'usuario' => $data->nome,
            'turno' => $data->turnoEvento == 'S' ? 'término' : 'início',
            'data' => $data->dataFormatada,
            'hora' => $data->hora,
            'minuto' => $data->minuto,
            'depto' => $data->nome_depto,
            'area' => $data->nome_area,
            'setor' => $data->nome_setor,
            'modo_cadastramento' => $data->modoCadastramento == 'M' ? 'Manual' : 'Automático',
            'justificativa' => $data->justificativa,
        ];

        $this->load->library('email');

        $email = $this->email
            ->set_mailtype('html')
            ->from('sistema@rhsuite.com.br', 'RhSuite')
            ->to($data->email)
            ->subject('LMS - Apontamento de horas')
            ->message($this->load->view('controle_frequencias_email', $dadosDoEmail, true))
            ->send();

        if (!$email) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao enviar e-mail, tente novamente.' . chr(10) . 'Se o erro persistir entre em contato com o administrador.']));
        }
    }

    //--------------------------------------------------------------------

    public function recuperar_senha()
    {
        header('Content-type: text/json');

        $data = $this->input->post();

        if ($this->auth->validate($data) == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => $this->auth->errors()]));
        }

        $data['email'] = trim($this->input->post('email'));

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Endereço de e-mail inválido']));
        }

        $usuario = $this->auth->getUsuarioByEmail($data['email']);

        if (empty($usuario)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Não existe nenhum usuário cadastrado com esse endereço de e-mail']));
        }

        $token = $this->auth->updateTokenByEmail($data['email']);
        if (is_null($token)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao editar token, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        $this->config->set_item('index_page', $usuario->url);

        $this->load->library('email');

        $this->email->from('sistema@rhsuite.com.br', 'RhSuite');
        $this->email->to($usuario->email);
        $this->email->set_mailtype('html');
        $this->email->subject('ANGEL - Redefinição de senha');

        $nome = in_array($usuario->tipo, ['administrador', 'empresa']) ? $usuario->tipo : $usuario->nome;

        $urlRedefinicaoSenha = site_url('redefinicao_senha/?token=' . $token);
        $mensagem = "<p style='text-align: center;'>
                        <h1>ANGEL</h1>
                    </p>
                    <hr/>
                    <p>Prezado(a) $nome,</p>
                    <p>Para alterar sua senha, acesso o endereço abaixo</p>
                    <p><a href='$urlRedefinicaoSenha'>$urlRedefinicaoSenha</a></p>
                    <p>Caso não tenha solicitado a alteração de senha, ignore este e-mail.</p>";

        $this->email->message($mensagem);

        if ($this->email->send() == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao enviar e-mail, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Foi enviado um e-mail com endereço de redefinição de senha']);
    }

    //--------------------------------------------------------------------

    public function filtrar_temas()
    {
        $temas = $this->db
            ->select('a.id, a.nome')
            ->join('ead_pilulas_conhecimento b', 'b.id_curso = a.id AND b.publico = 1')
            ->where('b.id_pilula_conhecimento_area', $this->input->post('area_conhecimento'))
            ->order_by('a.nome', 'asc')
            ->get('cursos a')
            ->result();

        $temas = ['' => 'selecione...'] + array_column($temas, 'nome', 'id');
        $data['tema'] = form_dropdown('', $temas, $this->input->post('tema'));

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function mostrar_pilula_conhecimento()
    {
        $data = $this->db
            ->select('conteudo')
            ->where('id_curso', $this->input->post('tema'))
            ->get('ead_cursos_paginas')
            ->row();

        if (empty($data)) {
            exit(json_encode(['erro' => $this->paginas->errors()]));
        }

        echo json_encode($data);
    }
}
