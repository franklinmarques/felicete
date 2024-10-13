<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recursos_apoio_op extends MY_Controller
{
    public function index()
    {
        $empresa = $this->session->userdata('empresa');

        $arrDeptos = $this->db
            ->select('id, nome')
            ->where('id_empresa', $empresa)
            ->where('nome', 'ICOM')
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result();

        $deptos = array_column($arrDeptos, 'nome', 'id');

        if (count($deptos) === 1) {
            $arrAreas = $this->db
                ->select('a.id, a.nome')
                ->join('empresa_departamentos b', 'b.id = a.id_departamento')
                ->where_in('b.id', array_column($arrDeptos, 'id'))
                ->order_by('a.nome', 'asc')
                ->get('empresa_areas a')
                ->result();

            $areas = ['' => 'selecione...'] + array_column($arrAreas, 'nome', 'id');
        } else {
            $arrAreas = [];
            $areas = ['' => 'selecione...'];
        }

        if (count($deptos) === 1 and count($areas) > 1) {
            $arrSetores = $this->db
                ->select('a.id, a.nome')
                ->join('empresa_areas b', 'b.id = a.id_area')
                ->join('empresa_departamentos c', 'c.id = b.id_departamento')
                ->where_in('b.id', array_column($arrAreas, 'id'))
                ->where_in('c.id', array_column($arrDeptos, 'id'))
                ->order_by('a.nome', 'asc')
                ->get('empresa_setores a')
                ->result();

            $setores = ['' => 'selecione...'] + array_column($arrSetores, 'nome', 'id');
        } else {
            $setores = ['' => 'selecione...'];
        }

        $this->load->model('icom_alocado_model', 'IcomAlocadoModel');

        $nivelPerformance = [];
        foreach ($this->IcomAlocadoModel::NIVEIS_PERFORMANCE as $k => $nivel) {
            $nivelPerformance[] = '<strong>' . $k . '</strong> - ' . $nivel;
        }

        $areaAtual = $this->db
            ->select('id, ')
            ->where('nome', 'ICOM')
            ->get('empresa_areas')
            ->row();

        $setorAtual = $this->db
            ->select('id')
            ->where('nome', 'ICOM')
            ->get('empresa_setores')
            ->row();

        $rowSupervisores = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_setores b', 'b.id = a.id_setor OR b.nome = a.setor')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('a.status', 1)
            ->where('a.nivel_acesso', 10)
            ->where('b.id', $setorAtual->id ?? '')
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        $supervisores = ['' => 'Todos'] + array_column($rowSupervisores, 'nome', 'id');

        $this->load->model('Icom_apontamento_model', 'IcomApontamentoModel');

        $data = [
            'id_empresa' => $empresa,
            'tipo_evento' => ['' => 'selecione...'] + $this->IcomApontamentoModel::TIPOS_EVENTO,
            'nivel_performance' => implode('; ', $nivelPerformance),
            'deptos' => count($deptos) === 1 ? $deptos : ['' => 'selecione...'] + $deptos,
            'areas' => $areas,
            'setores' => $setores,
            'supervisores' => $supervisores,
            'depto_atual' => count($deptos) === 1 ? array_keys($deptos)[0] : '',
            'area_atual' => $areaAtual->id ?? '',
            'setor_atual' => $setorAtual->id ?? '',
            'meses' => [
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
            ],
        ];

        $this->load->model('icom_sp_ligacao_sac_model', 'IcomSpLigacaoSacModel');
        $this->load->model('icom_sp_item_model', 'IcomSpItemModel');

        $tipos = $this->IcomSpItemModel::TIPOS;

        $data['atendimentos'] = ['' => 'selecione...'] + $this->IcomSpLigacaoSacModel::TIPOS_ATENDIMENTO;
        $data['tipos_revezamento'] = array_intersect_key($tipos, array_flip([11]));
        $data['tipos_escala'] = array_intersect_key($tipos, array_flip([2, 3, 4, 5, 6, 7]));
        $data['tipos_pausa'] = array_intersect_key($tipos, array_flip([8, 9, 10]));
        $data['tipos_escalonamento'] = array_intersect_key($tipos, array_flip([12]));
        $data['tipos_script'] = $tipos;
        $data['tipos_manual'] = array_intersect_key($tipos, array_flip([1]));

        $estados = $this->db
            ->select('cod_uf, estado')
            ->order_by('estado', 'asc')
            ->get('estados')
            ->result_array();

        $data['estados'] = ['' => 'selecione...'] + array_column($estados, 'estado', 'cod_uf');
        $data['estados2'] = ['' => 'Todos'] + array_column($estados, 'estado', 'cod_uf');

        $this->load->view('icom/recursos_apoio_op', $data);
    }

    //--------------------------------------------------------------------

    public function listar_comunicados()
    {
        $idCategoria = $this->input->post('id_categoria');
        $idSubcategoria = $this->input->post('id_subcategoria');
        $titulo = $this->input->post('titulo');
        $palavraChave = $this->input->post('palavra_chave');

        $qb = $this->db
            ->select('a.nome AS categoria, b.nome AS subcategoria')
            ->select('c.numero, c.data, c.titulo, c.conteudo')
            ->select('a.id AS id_categoria, b.id AS id_subcategoria, c.id, c.arquivo')
            ->join('icom_sp_comunicados_subcategorias b', 'b.id_categoria = a.id', 'left')
            ->join('icom_sp_comunicados c', 'c.id_subcategoria = b.id', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if (!empty($idCategoria)) {
            $qb->where('a.id', $idCategoria);
        }
        if (!empty($idSubcategoria)) {
            $qb->where('b.id', $idSubcategoria);
        }
        if (!empty($titulo)) {
            $qb->where('c.titulo', $titulo);
        }
        if (!empty($palavraChave)) {
            $qb->like('c.palavras_chave', $palavraChave, 'both');
        }
        $sql = $qb->get_compiled_select('icom_sp_comunicados_categorias a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            if ($row->arquivo) {
                $btn = '<button class="btn btn-sm btn-info" onclick="visualizarComunicadoVideo(\'' . $row->id . '\')"><i class="fa fa-play"></i> Ver vídeo</button>';
            } else {
                $btn = '<button class="btn btn-sm btn-info" disabled><i class="fa fa-play"></i> Ver vídeo</button>';
            }

            $data[] = [
                dateFormat($row->data),
                $row->titulo,
                $row->conteudo,
                $btn,
            ];
        }

        $output->data = $data;

        $rows = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->get('icom_sp_comunicados_categorias')
            ->result_array();

        $categorias = ['' => 'Todas'] + array_column($rows, 'nome', 'id');
        $output->categorias = form_dropdown('', $categorias, $idCategoria);

        $rows = $this->db
            ->where('id_categoria', $idCategoria)
            ->order_by('nome', 'asc')
            ->get('icom_sp_comunicados_subcategorias')
            ->result_array();

        $subcategorias = ['' => 'Todas'] + array_column($rows, 'nome', 'id');
        $output->subcategorias = form_dropdown('', $subcategorias, $idSubcategoria);

        $rows = $this->db
            ->where('id_subcategoria', $idSubcategoria)
            ->order_by('titulo', 'asc')
            ->get('icom_sp_comunicados')
            ->result_array();

        $titulos = ['' => 'Todos'] + array_column($rows, 'titulo', 'titulo');
        $output->titulos = form_dropdown('', $titulos, $titulo);

        $rows = $this->db
            ->select('a.palavras_chave')
            ->join('icom_sp_comunicados_subcategorias b', 'b.id = a.id_subcategoria')
            ->join('icom_sp_comunicados_categorias c', 'c.id = b.id_categoria')
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->where('a.palavras_chave IS NOT NULL')
            ->order_by('a.palavras_chave', 'asc')
            ->get('icom_sp_comunicados a')
            ->result();

        $palavrasChave = [];
        foreach ($rows as $row) {
            $palavrasChave += explode(',', $row->palavras_chave);
        }
        sort($palavrasChave);
        $output->palavras_chave = form_dropdown('', ['' => 'Todas'] + array_combine($palavrasChave, $palavrasChave), $palavraChave);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function listar_itens()
    {
        $tipo = $this->input->post('tipo');
        $mes = $this->input->post('mes');

        $qb = $this->db
            ->select('data, versao, mes, descricao, id')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('tipo', $tipo)
            ->where('privado', 0);
        if (!empty($mes)) {
            $qb->where('mes', $mes);
        }
        $sql = $qb->get_compiled_select('icom_sp_itens');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $meses = [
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

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                dateFormat($row->data),
                $row->versao,
                $meses[$row->mes] ?? null,
                $row->descricao,
                '<button type="button" class="btn btn-info btn-sm" onclick="visualizarItem(\'' . $row->id . '\')" title="Visualizar pdf">Visualizar</button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function listar_scripts()
    {
        $idCliente = $this->input->post('id_cliente');
        $idTipo = $this->input->post('id_tipo');
        $titulo = $this->input->post('titulo');
        $palavraChave = $this->input->post('palavra_chave');

        $qb = $this->db
            ->select('a.nome AS cliente, b.nome AS tipo')
            ->select('c.data, c.titulo')
            ->select('a.id AS id_cliente, b.id AS id_tipo, c.id, c.arquivo_video, c.arquivo_pdf')
            ->join('icom_sp_scripts_tipos b', 'b.id_cliente = a.id', 'left')
            ->join('icom_sp_scripts c', 'c.id_tipo = b.id', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if (!empty($idCliente)) {
            $qb->where('a.id', $idCliente);
        }
        if (!empty($idTipo)) {
            $qb->where('b.id', $idTipo);
        }
        if (!empty($titulo)) {
            $qb->where('c.titulo', $titulo);
        }
        if (!empty($palavraChave)) {
            $qb->like('c.palavras_chave', $palavraChave, 'both');
        }
        $sql = $qb->get_compiled_select('icom_sp_scripts_clientes a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            if ($row->arquivo_video) {
                $acaoVideo = '<button class="btn btn-sm btn-info" onclick="visualizarScriptVideo(\'' . $row->id . '\')"><i class="fa fa-play"></i> Ver vídeo</button>';
            } else {
                $acaoVideo = '<button class="btn btn-sm btn-info" disabled><i class="fa fa-play"></i> Ver vídeo</button>';
            }
            if ($row->arquivo_pdf) {
                $acaoPdf = '<button class="btn btn-sm btn-info" onclick="visualizarScriptPdf(\'' . $row->id . '\')"><i class="fa fa-file-pdf-o"></i> Ver pdf</button>';
            } else {
                $acaoPdf = '<button class="btn btn-sm btn-info" disabled><i class="fa fa-file-pdf-o"></i> Ver pdf</button>';
            }

            $data[] = [
                dateFormat($row->data),
                $row->titulo,
                $acaoVideo . ' ' . $acaoPdf,
            ];
        }

        $output->data = $data;

        $rows = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->get('icom_sp_scripts_clientes')
            ->result_array();

        $clientes = ['' => 'Todos'] + array_column($rows, 'nome', 'id');
        $output->clientes = form_dropdown('', $clientes, $idCliente);

        $rows = $this->db
            ->where('id_cliente', $idCliente)
            ->order_by('nome', 'asc')
            ->get('icom_sp_scripts_tipos')
            ->result_array();

        $tipos = ['' => 'Todos'] + array_column($rows, 'nome', 'id');
        $output->tipos = form_dropdown('', $tipos, $idTipo);

        $rows = $this->db
            ->where('id_tipo', $idTipo)
            ->order_by('titulo', 'asc')
            ->get('icom_sp_scripts')
            ->result_array();

        $titulos = ['' => 'Todos'] + array_column($rows, 'titulo', 'titulo');
        $output->titulos = form_dropdown('', $titulos, $titulo);

        $rows = $this->db
            ->select('a.palavras_chave')
            ->join('icom_sp_scripts_tipos b', 'b.id = a.id_tipo')
            ->join('icom_sp_scripts_clientes c', 'c.id = b.id_cliente')
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->where('a.palavras_chave IS NOT NULL')
            ->order_by('a.palavras_chave', 'asc')
            ->get('icom_sp_scripts a')
            ->result();

        $palavrasChave = [];
        foreach ($rows as $row) {
            $palavrasChave += explode(',', $row->palavras_chave);
        }
        sort($palavrasChave);
        $output->palavras_chave = form_dropdown('', ['' => 'Todas'] + array_combine($palavrasChave, $palavrasChave), $palavraChave);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function listar_faqs()
    {
        $idCliente = $this->input->post('id_cliente');
        $titulo = $this->input->post('titulo');
        $palavraChave = $this->input->post('palavra_chave');

        $qb = $this->db
            ->select('a.nome, a.id AS id_cliente, b.data, b.titulo, b.pergunta, b.resposta, b.id, b.arquivo_video')
            ->join('icom_sp_faqs b', 'b.id_cliente = a.id', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if (!empty($idCliente)) {
            $qb->where('a.id', $idCliente);
        }
        if (!empty($titulo)) {
            $qb->where('b.titulo', $titulo);
        }
        if (!empty($palavraChave)) {
            $qb->like('b.palavras_chave', $palavraChave, 'both');
        }
        $sql = $qb->get_compiled_select('icom_sp_faqs_clientes a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            if ($row->arquivo_video) {
                $acaoVideo = '<button class="btn btn-sm btn-info" onclick="visualizarFaqVideo(\'' . $row->id . '\')"><i class="fa fa-play"></i> Ver vídeo</button>';
            } else {
                $acaoVideo = '<button class="btn btn-sm btn-info" disabled><i class="fa fa-play"></i> Ver vídeo</button>';
            }

            $data[] = [
                $row->nome,
                dateFormat($row->data),
                $row->titulo,
                $row->pergunta,
                $row->resposta,
                $acaoVideo,
            ];
        }

        $output->data = $data;

        $rows = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->get('icom_sp_faqs_clientes')
            ->result_array();

        $clientes = ['' => 'Todas'] + array_column($rows, 'nome', 'id');
        $output->clientes = form_dropdown('', $clientes, $idCliente);

        $rows = $this->db
            ->where('id_cliente', $idCliente)
            ->order_by('titulo', 'asc')
            ->get('icom_sp_faqs')
            ->result_array();

        $titulos = ['' => 'Todos'] + array_column($rows, 'titulo', 'titulo');
        $output->titulos = form_dropdown('', $titulos, $titulo);

        $rows = $this->db
            ->select('a.palavras_chave')
            ->join('icom_sp_faqs_clientes b', 'b.id = a.id_cliente')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('a.palavras_chave IS NOT NULL')
            ->order_by('a.palavras_chave', 'asc')
            ->get('icom_sp_faqs a')
            ->result();

        $palavrasChave = [];
        foreach ($rows as $row) {
            $palavrasChave += explode(',', $row->palavras_chave);
        }
        sort($palavrasChave);
        $output->palavras_chave = form_dropdown('', ['' => 'Todas'] + array_combine($palavrasChave, $palavrasChave), $palavraChave);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function listar_icom_news()
    {
        $mes = $this->input->post('mes');

        $qb = $this->db
            ->select('data, mes, descricao, id')
            ->where('id_empresa', $this->session->userdata('empresa'));
        if (!empty($mes)) {
            $qb->where('mes', $mes);
        }
        $sql = $qb->get_compiled_select('icom_sp_news');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $meses = [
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

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                dateFormat($row->data),
                $meses[$row->mes] ?? null,
                $row->descricao,
                '<button type="button" class="btn btn-info btn-sm" onclick="visualizarIcomNew(\'' . $row->id . '\')" title="Visualizar pdf">Visualizar</button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function listar_lembretes()
    {
        $titulo = $this->input->post('titulo');
        $palavraChave = $this->input->post('palavra_chave');

        $qb = $this->db
            ->select('data, titulo, conteudo_texto, arquivo_video, palavras_chave, id')
            ->where('id_empresa', $this->session->userdata('empresa'));
        if (!empty($titulo)) {
            $qb->where('titulo', $titulo);
        }
        if (!empty($palavraChave)) {
            $qb->like('palavras_chave', $palavraChave, 'both');
        }
        $sql = $qb->get_compiled_select('icom_sp_lembretes');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                dateFormat($row->data),
                $row->conteudo_texto,
            ];
        }

        $output->data = $data;

        $rows = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('titulo', 'asc')
            ->get('icom_sp_lembretes')
            ->result_array();

        $titulos = ['' => 'Todos'] + array_column($rows, 'titulo', 'titulo');
        $output->titulos = form_dropdown('', $titulos, $titulo);

        $rows = $this->db
            ->select('palavras_chave')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('palavras_chave IS NOT NULL')
            ->order_by('palavras_chave', 'asc')
            ->get('icom_sp_lembretes')
            ->result();

        $palavrasChave = [];
        foreach ($rows as $row) {
            $palavrasChave += explode(',', $row->palavras_chave);
        }
        sort($palavrasChave);
        $output->palavras_chave = form_dropdown('', ['' => 'Todas'] + array_combine($palavrasChave, $palavrasChave), $palavraChave);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function listar_emergenciais()
    {
        $idEstado = $this->input->post('id_estado');
        $idMunicipio = $this->input->post('id_municipio');
        $localidade = $this->input->post('localidade');

        $qb = $this->db
            ->select('nome_servico, codigo_numerico, nome_prestadora, codigo_tridigito')
            ->select('telefone_1, telefone_alternativo_1, telefone_alternativo_2, id')
            ->where('id_empresa', $this->session->userdata('empresa'));
        if (!empty($idEstado)) {
            $qb->where('id_estado', $idEstado);
        }
        if (!empty($idMunicipio)) {
            $qb->where('id_municipio', $idMunicipio);
        }
        if (!empty($localidade)) {
            $qb->where('localidade', $localidade);
        }
        $sql = $qb->get_compiled_select('icom_sp_telefones_emergenciais');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome_servico,
                $row->codigo_numerico,
                $row->nome_prestadora,
                $row->codigo_tridigito,
                $row->telefone_1,
                $row->telefone_alternativo_1,
                $row->telefone_alternativo_2,
                '<button type="button" class="btn btn-info btn-sm" onclick="editEmergencial(\'' . $row->id . '\')" title="Editar serviço de emergência"><i class="glyphicon glyphicon-pencil"></i></button>',
            ];
        }

        $output->data = $data;

        $rowEstados = $this->db
            ->select('b.cod_uf, b.estado')
            ->join('estados b', 'b.cod_uf = a.id_estado')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->group_by('a.id_estado')
            ->order_by('b.estado', 'asc')
            ->get('icom_sp_telefones_emergenciais a')
            ->result_array();

        $estados = array_column($rowEstados, 'estado', 'cod_uf');
        $output->estados = form_dropdown('', ['' => 'Todos'] + $estados, $idEstado);

        $rowMunicipios = $this->db
            ->select('b.cod_mun, b.municipio')
            ->join('municipios b', 'b.cod_mun = a.id_municipio')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('a.id_estado', $idEstado)
            ->group_by('a.id_municipio')
            ->order_by('b.municipio', 'asc')
            ->get('icom_sp_telefones_emergenciais a')
            ->result_array();

        $municipios = array_column($rowMunicipios, 'municipio', 'cod_mun');
        $output->municipios = form_dropdown('', ['' => 'Todos'] + $municipios, $idMunicipio);

        $qb = $this->db
            ->select('localidade')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('id_estado', $idEstado);
        if ($idMunicipio) {
            $qb->where('id_municipio', $idMunicipio);
        }
        $rowLocalidades = $qb
            ->group_by('localidade')
            ->order_by('localidade', 'asc')
            ->get('icom_sp_telefones_emergenciais')
            ->result_array();

        $localidades = array_column($rowLocalidades, 'localidade', 'localidade');
        $output->localidades = form_dropdown('', ['' => 'Todas'] + $localidades, $localidade);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function listar_utilitarios_categorias()
    {
        $sql = $this->db
            ->select('a.nome AS nome_categoria, b.nome AS nome_servico')
            ->join('icom_sp_telefones_uteis_servicos b', 'b.id_categoria = a.id', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->get_compiled_select('icom_sp_telefones_uteis_categorias a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome_categoria,
                $row->nome_servico,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function listar_utilitarios_clientes()
    {
        $idCategoria = $this->input->post('id_categoria');
        $idServico = $this->input->post('id_servico');
        $idCliente = $this->input->post('id_cliente');
        $idEstado = $this->input->post('id_estado');
        $idCidade = $this->input->post('id_cidade');

        $qb = $this->db
            ->select('b.nome AS nome_categoria, a.nome AS nome_cliente')
            ->select('c.nome AS nome_servico, f.descricao, f.observacoes')
            ->select('a.id AS id_cliente, a.id_categoria, c.id AS id_servico')
            ->select('a.id_estado, d.uf AS nome_estado')
            ->select('a.id_cidade, e.municipio AS nome_cidade')
            ->join('icom_sp_telefones_uteis_categorias b', 'b.id = a.id_categoria')
            ->join('estados d', 'd.cod_uf = a.id_estado', 'left')
            ->join('municipios e', 'e.cod_mun = a.id_cidade', 'left')
            ->join('icom_sp_telefones_uteis f', 'f.id_cliente = a.id', 'left')
            ->join('icom_sp_telefones_uteis_servicos c', 'c.id_categoria = b.id AND c.id = f.id_servico')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if (!empty($idCategoria)) {
            $qb->where('b.id', $idCategoria);
        }
        if (!empty($idServico)) {
            $qb->where('c.id', $idServico);
        }
        if (!empty($idCliente)) {
            $qb->where('a.id', $idCliente);
        }
        if (!empty($idEstado)) {
            $qb->where('a.id_estado', $idEstado);
        }
        if (!empty($idCidade)) {
            $qb->where('a.id_cidade', $idCidade);
        }
        $sql = $qb->get_compiled_select('icom_sp_telefones_uteis_clientes a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $categorias = array_column($output->data, 'id_categoria', 'nome_categoria');
        $servicos = array_column($output->data, 'id_servico', 'nome_servico');
        $clientes = array_column($output->data, 'id_cliente', 'nome_cliente');
        $estados = array_column($output->data, 'id_estado', 'nome_estado');
        $cidades = array_column($output->data, 'id_cidade', 'nome_cidade');

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome_categoria,
                $row->nome_cliente,
                $row->nome_servico,
                $row->descricao,
                $row->observacoes,
            ];
        }

        $output->data = $data;

        $output->categorias = form_dropdown('', ['' => 'Todas'] + $categorias, $idCategoria);
        $output->servicos = form_dropdown('', ['' => 'Todos'] + $servicos, $idServico);
        $output->clientes = form_dropdown('', ['' => 'Todos'] + $clientes, $idCliente);
        $output->estados = form_dropdown('', ['' => 'Todos'] + $estados, $idEstado);
        $output->cidades = form_dropdown('', ['' => 'Todas'] + $cidades, $idCidade);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function listar_sites_busca()
    {
        $sql = $this->db
            ->select('nome, link_acesso, observacoes')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get_compiled_select('icom_sp_sites_busca');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                '<a href="' . $row->link_acesso . '" target="_blank">' . $row->link_acesso . '</a>',
                $row->observacoes,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function listar_operadoras()
    {
        $sql = $this->db
            ->select('nome_operadora, link_acesso')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get_compiled_select('icom_sp_operadoras');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome_operadora,
                $row->link_acesso,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function listar_ead()
    {
        $sql = $this->db
            ->select('titulo, descricao, id, tipo_arquivo')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get_compiled_select('icom_sp_ead');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            if ($row->tipo_arquivo == 'P') {
                $acao = '<button type="button" class="btn btn-sm btn-info" onclick="visualizarEadPdf(\'' . $row->id . '\')" title="Visualizar PDF"><i class="fa fa-eye"></i> Visualizar</button>';
            } else {
                $acao = '<button type="button" class="btn btn-sm btn-info" onclick="visualizarEadVideo(\'' . $row->id . '\')" title="Visualizar vídeo"><i class="fa fa-eye"></i> Visualizar</button>';
            }

            $data[] = [
                $row->titulo,
                $row->descricao,
                $acao,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }
}
