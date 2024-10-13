<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Pacientes extends MY_Controller
{
    public function index()
    {
        $data['meses'] = [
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
        $this->load->view('papd/pacientes', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $idDeficiencia = $this->input->post('deficiencia');
        $idStatus = $this->input->post('status');
        $contrato = $this->input->post('contrato');
        $estado = $this->input->post('estado');
        $cidade = $this->input->post('cidade');
        $bairro = $this->input->post('bairro');

        $this->db->start_cache();
        $this->db
            ->select('a.nome, a.status')
            ->select(["CONCAT_WS('/', CONCAT(IF(b.id > 0, '', '_'), b.tipo) , c.nome) AS deficiencia"], false)
            ->select('a.data_ingresso, a.id, a.id_hipotese_diagnostica, a.contrato')
            ->select('a.estado AS id_estado, d.uf, a.cidade AS id_cidade, e.municipio, a.bairro')
            ->join('deficiencias b', 'b.id = a.id_deficiencia', 'left')
            ->join('papd_hipoteses_diagnosticas c', 'c.id = a.id_hipotese_diagnostica', 'left')
            ->join('estados d', 'd.cod_uf = a.estado', 'left')
            ->join('municipios e', 'e.cod_mun = a.cidade', 'left')
            ->where('a.id_instituicao', $this->session->userdata('empresa'));
        $this->db->stop_cache();
        $sqlFiltro = $this->db->get_compiled_select('papd_pacientes a');
        if ($idDeficiencia) {
            $this->db->where('a.id_hipotese_diagnostica', $idDeficiencia);
        }
        if ($idStatus) {
            $this->db->where('a.status', $idStatus);
        }
        if ($contrato) {
            $this->db->where('a.contrato', $contrato);
        }
        if ($estado) {
            $this->db->where('a.estado', $estado);
        }
        if ($cidade) {
            $this->db->group_start()
                ->where('a.cidade', $cidade)
                ->or_where('a.cidade_nome', $cidade)
                ->group_end();
        }
        if ($bairro) {
            $this->db->where('a.bairro', $bairro);
        }
        $sql = $this->db->get_compiled_select('papd_pacientes a');
        $this->db->flush_cache();

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $this->load->model('papd_paciente_model', 'PapdPacienteModel');

        $data = [];
        $status = $this->PapdPacienteModel::STATUS;
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $status[$row->status] ?? null,
                str_replace('_', '', $row->deficiencia),
                dateFormat($row->data_ingresso),
                '<a class="btn btn-sm btn-primary" href="' . site_url('papd/pacientes/edicao/' . $row->id) . '" title="Editar"><i class="glyphicon glyphicon-pencil"></i></a>
                 <button class="btn btn-sm btn-danger" onclick="deletePaciente(\'' . $row->id . '\')" title="Excluir"><i class="glyphicon glyphicon-trash"></i></button>
                 <a class="btn btn-sm btn-primary" href="' . site_url('papd/relatorios/frequencia/' . $row->id) . '" title="Gerar controle de frequência individual"><i class="glyphicon glyphicon-list"></i> Controle de frequência individual</a>
                 <a class="btn btn-sm btn-primary" href="' . site_url('papd/relatorios/atendimentos_realizados/' . $row->id) . '" title="Relatório"><i class="glyphicon glyphicon-list-alt"></i> Relatório</a>
                 <a class="btn btn-sm btn-primary" href="' . site_url('papd/mif/gerenciar/' . $row->id) . '" title="Medida de Independência Funcional (MIF)">MIF</a>
                 <a class="btn btn-sm btn-primary" href="' . site_url('papd/zarit/gerenciar/' . $row->id) . '" title="Avaliação da Sobrecarga dos Cuidadores (ZARIT)">ZARIT</a>'
            ];
        }
        $output->data = $data;

        $deficiencias = $this->db
            ->select('s.id_hipotese_diagnostica, s.deficiencia')
            ->from('(' . $sqlFiltro . ') s', false)
            ->group_by('s.deficiencia')
            ->order_by('s.deficiencia', 'asc')
            ->get()
            ->result_array();
        $deficiencias = ['' => 'Sem filtro'] + array_filter(array_column($deficiencias, 'deficiencia', 'id_hipotese_diagnostica'));
        $output->deficiencias = form_dropdown('', $deficiencias, $idDeficiencia);

        $output->status = form_dropdown('', ['' => 'Todos'] + $status, $idStatus);

        $contratos = $this->db
            ->select('s.contrato')
            ->from('(' . $sqlFiltro . ') s', false)
            ->group_by('s.contrato')
            ->order_by('s.contrato', 'asc')
            ->get()
            ->result_array();
        $contratos = ['' => 'Todos'] + array_filter(array_column($contratos, 'contrato', 'contrato'));
        $output->contratos = form_dropdown('', $contratos, $contrato);

        $estados = $this->db
            ->select('s.id_estado, s.uf')
            ->from('(' . $sqlFiltro . ') s', false)
            ->group_by('s.uf')
            ->order_by('s.uf', 'asc')
            ->get()
            ->result_array();
        $estados = ['' => 'Todos'] + array_filter(array_column($estados, 'uf', 'id_estado'));
        $output->estados = form_dropdown('', $estados, $estado);

        $cidades = $this->db
            ->select('s.id_cidade, s.municipio')
            ->from('(' . $sqlFiltro . ') s', false)
            ->where('s.id_estado', $estado)
            ->group_by('s.municipio')
            ->order_by('s.municipio', 'asc')
            ->get()
            ->result_array();
        $cidades = ['' => 'Todas'] + array_filter(array_column($cidades, 'municipio', 'id_cidade'));
        $output->cidades = form_dropdown('', $cidades, $cidade);

        $bairros = $this->db
            ->select('s.bairro')
            ->from('(' . $sqlFiltro . ') s', false)
            ->where('s.id_cidade', $cidade)
            ->group_by('s.bairro')
            ->order_by('s.bairro', 'asc')
            ->get()
            ->result_array();
        $bairros = ['' => 'Todos'] + array_filter(array_column($bairros, 'bairro', 'bairro'));
        $output->bairros = form_dropdown('', $bairros, $bairro);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_consolidados_mif_zarit()
    {
        $anoInicial = $this->input->post('ano_inicial');
        $anoFinal = $this->input->post('ano_final');

        if (empty($anoInicial)) {
            $anoInicial = date('Y');
        }
        if (empty($anoFinal) or $anoFinal < $anoInicial) {
            $anoFinal = date('Y', mktime(0, 0, 0, 1, 1, $anoInicial + 5));
        }

        $mif = [];
        $zarit = [];

        $qb = $this->db
            ->select('p.nome AS paciente');
        for ($i = $anoInicial; $i <= $anoFinal; $i++) {
            $qb->select("ROUND(AVG(CASE YEAR(m.data_avaliacao) WHEN '$i' THEN m.mif END)) AS mif_$i", false)
                ->select("ROUND(AVG(CASE YEAR(z.data_avaliacao) WHEN '$i' THEN z.sobrecarga END)) AS zarit_$i", false);
            $mif[] = 'mif_' . $i;
            $zarit[] = 'zarit_' . $i;
        }
        $sql = $qb
            ->join('papd_mif m', 'm.id_paciente = p.id', 'left')
            ->join('papd_zarit z', 'z.id_paciente = p.id', 'left')
            ->where('p.id_empresa', $this->session->userdata('empresa'))
            ->group_by('p.id')
            ->get_compiled_select('papd_pacientes p');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $this->load->model('papd_zarit_model', 'PapdZaritModel');

        $sobrecarga = $this->PapdZaritModel::SOBRECARGAS;
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->paciente,
                $row->{$mif[0]} ?? null,
                $sobrecarga[$row->{$zarit[0]} ?? null] ?? null,
                $row->{$mif[1]} ?? null,
                $sobrecarga[$row->{$zarit[1]} ?? null] ?? null,
                $row->{$mif[2]} ?? null,
                $sobrecarga[$row->{$zarit[2]} ?? null] ?? null,
                $row->{$mif[3]} ?? null,
                $sobrecarga[$row->{$zarit[3]} ?? null] ?? null,
                $row->{$mif[4]} ?? null,
                $sobrecarga[$row->{$zarit[4]} ?? null] ?? null,
            ];
        }
        $output->ano_inicial = intval($anoInicial);
        $output->ano_final = $output->ano_inicial + 4;
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function novo()
    {
        $this->load->model('papd_paciente_model', 'PapdPacienteModel');

        $fields = $this->db->list_fields($this->PapdPacienteModel->getTable());
        $data = array_combine($fields, array_pad([], count($fields), null));

        $this->load->model('estado_model', 'EstadoModel');

        $estados = $this->EstadoModel->order_by('uf', 'asc')->findAll();

        $this->load->model('municipio_model', 'MunicipioModel');

        $cidades = $this->MunicipioModel
            ->where('cod_uf', ESTADO_DEFAULT)
            ->order_by('municipio', 'asc')
            ->findAll();

        $this->load->model('deficiencia_model', 'DeficienciaModel');

        $deficiencias = $this->DeficienciaModel->order_by('tipo', 'asc')->findAll();

        $this->load->model('papd_hipotese_diagnostica_model', 'PapdHipoteseDiagnosticaModel');

        $hipotesesDiagnosticas = $this->PapdHipoteseDiagnosticaModel
            ->where('id_instituicao', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->findAll();

        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['id_instituicao'] = $this->session->userdata('empresa');
        $data['estados'] = ['' => 'selecione...'] + array_column($estados, 'uf', 'cod_uf');
        $data['cidades'] = ['' => 'digite ou selecione...'] + array_column($cidades, 'municipio', 'cod_mun');
        $data['deficiencias'] = ['' => 'selecione...'] + array_column($deficiencias, 'tipo', 'id');
        $data['hipoteses_diagnosticas'] = ['' => 'selecione...'] + array_column($hipotesesDiagnosticas, 'nome', 'id');
        $data['estado'] = ESTADO_DEFAULT;
        $data['cidade'] = CIDADE_DEFAULT;
        $data['grupo_status'] = ['' => 'selecione...'] + $this->PapdPacienteModel::STATUS;

        $this->load->view('papd/perfil', $data);
    }

    //--------------------------------------------------------------------

    public function edicao(string $id = null)
    {
        if (empty($id)) {
            redirect(site_url('home'));
        }

        $this->load->model('papd_paciente_model', 'PapdPacienteModel');

        $data = $this->PapdPacienteModel->findOne($id);
        if (empty($data)) {
            redirect(site_url('papd/pacientes'));
        }

        if (empty($data->id_empresa)) {
            $data->id_empresa = $this->session->userdata('empresa');
        }
        $data->data_nascimento = dateFormat($data->data_nascimento);
        $data->data_ingresso = dateFormat($data->data_ingresso);
        $data->data_inativo = dateFormat($data->data_inativo);
        $data->data_afastamento = dateFormat($data->data_afastamento);
        $data->data_fila_espera = dateFormat($data->data_fila_espera);

        $this->load->model('estado_model', 'EstadoModel');

        $estados = $this->EstadoModel->order_by('uf', 'asc')->findAll();

        $this->load->model('municipio_model', 'MunicipioModel');

        $cidades = $this->MunicipioModel
            ->where('cod_uf', $data->estado)
            ->order_by('municipio', 'asc')
            ->findAll();

        $this->load->model('deficiencia_model', 'DeficienciaModel');

        $deficiencias = $this->DeficienciaModel->order_by('tipo', 'asc')->findAll();

        $this->load->model('papd_hipotese_diagnostica_model', 'PapdHipoteseDiagnosticaModel');

        $hipotesesDiagnosticas = $this->PapdHipoteseDiagnosticaModel
            ->where('id_instituicao', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->findAll();

        $data->estados = ['' => 'selecione...'] + array_column($estados, 'uf', 'cod_uf');
        $data->cidades = ['' => 'digite ou selecione...'] + array_column($cidades, 'municipio', 'cod_mun');
        $data->deficiencias = ['' => 'selecione...'] + array_column($deficiencias, 'tipo', 'id');
        $data->hipoteses_diagnosticas = ['' => 'selecione...'] + array_column($hipotesesDiagnosticas, 'nome', 'id');
        $data->grupo_status = ['' => 'selecione...'] + $this->PapdPacienteModel::STATUS;

        $this->load->view('papd/perfil', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $post = $this->input->post();

        $this->load->model('municipio_model', 'MunicipioModel');

        $cidade = $this->MunicipioModel
            ->where('cod_uf', $post['cidade'])
            ->or_like('municipio', $post['cidade'])
            ->first();
        if ($cidade) {
            $post['cidade'] = $cidade->cod_mun;
            $post['cidade_nome'] = null;
        } else {
            $post['cidade_nome'] = $post['cidade'];
            $post['cidade'] = null;
        }
        $this->load->library('entities');
        $data = $this->entities->create('PapdPaciente', $post);

        $this->load->model('papd_paciente_model', 'PapdPacienteModel');

        $this->PapdPacienteModel->setValidationLabel('nome', 'Nome');
        $this->PapdPacienteModel->setValidationLabel('cpf', 'CPF');
        $this->PapdPacienteModel->setValidationLabel('data_nascimento', 'Data de nascimento');
        $this->PapdPacienteModel->setValidationLabel('sexo', 'Sexo');
        $this->PapdPacienteModel->setValidationLabel('id_deficiencia', 'Deficiência');
        $this->PapdPacienteModel->setValidationLabel('cadastro_municipal', 'Cadastro municipal');
        $this->PapdPacienteModel->setValidationLabel('id_hipotese_diagnostica', 'Hipótese Diagnóstica');
        $this->PapdPacienteModel->setValidationLabel('logradouro', 'Logradouro');
        $this->PapdPacienteModel->setValidationLabel('numero', 'Número');
        $this->PapdPacienteModel->setValidationLabel('cep', 'CEP');
        $this->PapdPacienteModel->setValidationLabel('complemento', 'Complemento');
        $this->PapdPacienteModel->setValidationLabel('bairro', 'Bairro');
        $this->PapdPacienteModel->setValidationLabel('cidade', 'Cidade');
        $this->PapdPacienteModel->setValidationLabel('estado', 'Estado');
        $this->PapdPacienteModel->setValidationLabel('nome_responsavel_1', 'Nome Responsável 1');
        $this->PapdPacienteModel->setValidationLabel('telefone_fixo_1', 'Telefone Fixo Responsável 1');
        $this->PapdPacienteModel->setValidationLabel('telefone_celular_1', 'Telefone Celular Responsável 1');
        $this->PapdPacienteModel->setValidationLabel('nome_responsavel_2', 'Nome Responsável 2');
        $this->PapdPacienteModel->setValidationLabel('telefone_fixo_2', 'Telefone Fixo Responsável 2');
        $this->PapdPacienteModel->setValidationLabel('telefone_celular_2', 'Telefone Celular Responsável 2');
        $this->PapdPacienteModel->setValidationLabel('contratante', 'Nome Contratante');
        $this->PapdPacienteModel->setValidationLabel('contrato', 'Contrato');
        $this->PapdPacienteModel->setValidationLabel('data_ingresso', 'Data de ingresso');
        $this->PapdPacienteModel->setValidationLabel('data_inativo', 'Data início inatividade');
        $this->PapdPacienteModel->setValidationLabel('data_afastamento', 'Data início monitoramento');
        $this->PapdPacienteModel->setValidationLabel('data_fila_espera', 'Data início fila de espera');
        $this->PapdPacienteModel->setValidationLabel('status', 'Status');

        if ($this->PapdPacienteModel->save($data) == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => $this->PapdPacienteModel->errors()]));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Cadastro de paciente salvo com sucesso', 'redireciona' => 1, 'pagina' => site_url('papd/pacientes')]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('papd_paciente_model', 'PapdPacienteModel');
        echo $this->PapdPacienteModel->deleteOrFail($this->input->post('id'));
    }
}
