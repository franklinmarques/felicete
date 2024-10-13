<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Importacao_funcionarios extends MY_Controller
{
    public function index()
    {
        $this->load->helper('form');

        $estados = $this->db
            ->select(["cod_uf, CONCAT('Cód. ',cod_uf, ' - ', estado) AS nome"], false)
            ->order_by('estado')
            ->get('estados')
            ->result_array();

        $departamentos = $this->db
            ->select(["id, CONCAT('Cód. ',id, ' - ', nome) AS nome"], false)
            ->order_by('nome')
            ->get('empresa_departamentos')
            ->result_array();

        $cargos = $this->db
            ->select(["id, CONCAT('Cód. ',id, ' - ', nome) AS nome"], false)
            ->order_by('nome')
            ->get('empresa_cargos')
            ->result_array();

        $this->load->model('usuario_model', 'UsuarioModel');

        $data = [
            'niveisAcesso' => $this->UsuarioModel::NIVEIS_ACESSO,
            'tiposVinculo' => $this->UsuarioModel::TIPOS_VINCULO,
            'departamentos' => ['' => 'Todos'] + array_column($departamentos, 'nome', 'id'),
            'cargos' => ['' => 'Todos'] + array_column($cargos, 'nome', 'id'),
            'estados' => array_column($estados, 'nome', 'cod_uf'),
            'codUf' => ESTADO_DEFAULT,
        ];

        $this->load->view('importacao_funcionarios', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list_localidades()
    {
        $sql = $this->db
            ->select('a.cod_mun, a.municipio')
            ->join('estados b', 'b.cod_uf = a.cod_uf')
            ->join('estados c', 'c.cod_uf = b.cod_uf AND b.cod_capital = a.cod_mun', 'left')
            ->where('a.cod_uf', $this->input->post('cod_uf'))
            ->where('c.cod_uf', null)
            ->order_by('a.municipio', 'asc')
            ->get_compiled_select('municipios a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $capital = $this->db
            ->select('a.cod_mun, a.municipio')
            ->join('estados b', 'b.cod_uf = a.cod_uf AND b.cod_capital = a.cod_mun')
            ->where('a.cod_uf', $this->input->post('cod_uf'))
            ->get('municipios a')
            ->row();

        $data = [
            [$capital->cod_mun, $capital->municipio],
        ];

        foreach ($output->data as $row) {
            $data[] = [
                $row->cod_mun,
                $row->municipio,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_estruturas()
    {
        $idDepto = $this->input->post('id_depto');
        $idArea = $this->input->post('id_area');

        $areas = $this->db
            ->select(["id, CONCAT('Cód. ',id, ' - ', nome) AS nome"], false)
            ->where('id_departamento', $idDepto)
            ->order_by('nome')
            ->get('empresa_areas')
            ->result_array();

        $areas = array_column($areas, 'nome', 'id');

        $qb = $this->db
            ->select('a.id AS id_depto, a.nome AS depto')
            ->select('b.id AS id_area, b.nome AS area')
            ->select('c.id AS id_setor, c.nome AS setor')
            ->join('empresa_areas b', 'b.id_departamento = a.id')
            ->join('empresa_setores c', 'c.id_area = b.id');
        if ($idDepto) {
            $qb->where('a.id', $idDepto);
        }
        if (array_key_exists($idArea, $areas)) {
            $qb->where('b.id', $idArea);
        }
        $sql = $qb
            ->order_by('a.nome', 'asc')
            ->order_by('b.nome', 'asc')
            ->order_by('c.nome', 'asc')
            ->get_compiled_select('empresa_departamentos a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->id_depto,
                $row->depto,
                $row->id_area,
                $row->area,
                $row->id_setor,
                $row->setor,
            ];
        }

        $output->data = $data;

        $output->areas = form_dropdown('', ['' => 'Todas'] + $areas, $idArea);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_cargos_funcoes()
    {
        $qb = $this->db
            ->select('a.id AS id_cargo, a.nome AS cargo')
            ->select('b.id AS id_funcao, b.nome AS funcao')
            ->join('empresa_funcoes b', 'b.id_cargo = a.id');
        if ($idCargo = $this->input->post('id_cargo')) {
            $qb->where('a.id', $idCargo);
        }
        $sql = $qb
            ->order_by('a.nome', 'asc')
            ->order_by('b.nome', 'asc')
            ->get_compiled_select('empresa_cargos a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->id_cargo,
                $row->cargo,
                $row->id_funcao,
                $row->funcao,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function baixar_modelo_importacao()
    {
        $this->load->library('phpSpreadsheet');

        $this->phpspreadsheet->sheet->setCellValue('A1', 'Funcionário');
        $this->phpspreadsheet->sheet->setCellValue('B1', 'Data de nascimento');
        $this->phpspreadsheet->sheet->setCellValue('C1', 'Sexo');
        $this->phpspreadsheet->sheet->setCellValue('D1', 'Cód. cargo');
        $this->phpspreadsheet->sheet->setCellValue('E1', 'Cód. função');
        $this->phpspreadsheet->sheet->setCellValue('F1', 'RG');
        $this->phpspreadsheet->sheet->setCellValue('G1', 'CPF');
        $this->phpspreadsheet->sheet->setCellValue('H1', 'CNPJ');
        $this->phpspreadsheet->sheet->setCellValue('I1', 'PIS');
        $this->phpspreadsheet->sheet->setCellValue('J1', 'CEP');
        $this->phpspreadsheet->sheet->setCellValue('K1', 'Endereço');
        $this->phpspreadsheet->sheet->setCellValue('L1', 'Número');
        $this->phpspreadsheet->sheet->setCellValue('M1', 'Bairro');
        $this->phpspreadsheet->sheet->setCellValue('N1', 'Cód. cidade');
        $this->phpspreadsheet->sheet->setCellValue('O1', 'Cód. estado');
        $this->phpspreadsheet->sheet->setCellValue('P1', 'Telefone');
        $this->phpspreadsheet->sheet->setCellValue('Q1', 'E-mail');
        $this->phpspreadsheet->sheet->setCellValue('R1', 'Senha');
        $this->phpspreadsheet->sheet->setCellValue('S1', 'E-mail anterior');
        $this->phpspreadsheet->sheet->setCellValue('T1', 'Contrato');
        $this->phpspreadsheet->sheet->setCellValue('U1', 'Centro de custo');
        $this->phpspreadsheet->sheet->setCellValue('V1', 'Tipo de vínculo');
        $this->phpspreadsheet->sheet->setCellValue('W1', 'Cód. departamento');
        $this->phpspreadsheet->sheet->setCellValue('X1', 'Cód. área/cliente');
        $this->phpspreadsheet->sheet->setCellValue('Y1', 'Cód. setor/unidade');
        $this->phpspreadsheet->sheet->setCellValue('Z1', 'Nome da mãe');
        $this->phpspreadsheet->sheet->setCellValue('AA1', 'Nome do pai');
        $this->phpspreadsheet->sheet->setCellValue('AB1', 'Município');
        $this->phpspreadsheet->sheet->setCellValue('AC1', 'Local de trabalho');
        $this->phpspreadsheet->sheet->setCellValue('AD1', 'Matrícula');
        $this->phpspreadsheet->sheet->setCellValue('AE1', 'Nível de acesso');
        $this->phpspreadsheet->sheet->setCellValue('AF1', 'Data de admissão');
        $this->phpspreadsheet->sheet->setCellValue('AG1', 'Status');

        $styleArray = [
            'font' => [
                'color' => [
                    'rgb' => '000000',
                ],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'rotation' => 90,
                'startColor' => [
                    'rgb' => 'ffff00',
                ],
            ],
        ];

        $this->phpspreadsheet->sheet->getStyle('A1:AG1')->applyFromArray($styleArray);
        foreach (range('A', 'AG') as $col) {
            $this->phpspreadsheet->sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $this->phpspreadsheet->sheet->getStyle('B2')
            ->getNumberFormat()
            ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_DATE_DDMMYYYY);

        $this->phpspreadsheet->sheet->getStyle('AF2')
            ->getNumberFormat()
            ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_DATE_DDMMYYYY);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="RhSuite - Modelo de Importação de Funcionários.xlsx"');

        $this->phpspreadsheet->writer->save('php://output');
    }

    //--------------------------------------------------------------------

    public function importar()
    {
        header('Content-type: text/json; charset=UTF-8');

        if (!(isset($_FILES) && !empty($_FILES))) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Nenhum arquivo para importação foi selecionado.', 'redireciona' => 0, 'pagina' => '']));
        } elseif (!empty($_FILES['arquivo']['error'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro no envio do arquivo. Por favor, tente mais tarde', 'redireciona' => 0, 'pagina' => '']));
        }

        $config = [
            'upload_path' => './arquivos/csv/',
            'file_name' => utf8_decode($_FILES['arquivo']['name']),
            'allowed_types' => '*',
            'overwrite' => true,
        ];

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('arquivo')) {
            exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
        }

        $csv = $this->upload->data();
        $handle = fopen($config['upload_path'] . $csv['file_name'], 'r');

        $label = [
            'nome' => 'Funcionário',
            'data_nascimento' => 'Data de nascimento',
            'sexo' => 'Sexo',
            'id_cargo' => 'Cargo',
            'id_funcao' => 'Função',
            'rg' => 'RG',
            'cpf' => 'CPF',
            'cnpj' => 'CNPJ',
            'pis' => 'PIS',
            'cep' => 'CEP',
            'endereco' => 'Endereço',
            'numero' => 'Número',
            'bairro' => 'Bairro',
            'id_cidade' => 'Cidade',
            'id_estado' => 'Estado',
            'telefone' => 'Telefone',
            'email' => 'E-mail',
            'senha' => 'Senha',
            'email_anterior' => 'E-mail anterior',
            'contrato' => 'Contrato',
            'centro_custo' => 'Centro de custo',
            'tipo_vinculo' => 'Tipo de vínculo',
            'id_depto' => 'Departamento',
            'id_area' => 'Área',
            'id_setor' => 'Setor',
            'nome_mae' => 'Nome da mãe',
            'nome_pai' => 'Nome do pai',
            'municipio' => 'Município',
            'local_trabalho' => 'Local de trabalho',
            'matricula' => 'Matrícula',
            'nivel_acesso' => 'Nível de acesso',
            'data_admissao' => 'Data de admissão',
            'status' => 'Status',
        ];

        $ordemColunas = array_flip(array_keys($label));

        $this->load->library('form_validation');
        $this->load->library('Auth');

        $ln = 0;
        $validacao = true;
        $html = [];

        $this->load->model('usuario_model', 'UsuarioModel');

        $statusUsuario = array_map('utf8_decode', array_map('strtolower', $this->UsuarioModel::STATUS));
        $niveisAcesso = array_map('utf8_decode', array_map('strtolower', $this->UsuarioModel::NIVEIS_ACESSO));
        $tiposVinculo = array_map('utf8_decode', array_map('strtolower', $this->UsuarioModel::TIPOS_VINCULO));

        $estruturasOrganizacionais = $this->db
            ->select('a.id AS id_depto, a.nome AS depto')
            ->select('b.id AS id_area, b.nome AS area')
            ->select('c.id AS id_setor, c.nome AS setor')
            ->join('empresa_areas b', 'b.id_departamento = a.id', 'left')
            ->join('empresa_setores c', 'c.id_area = b.id', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->get('empresa_departamentos a')
            ->result_array();

        $deptos = array_filter(array_column($estruturasOrganizacionais, 'depto', 'id_depto'));
        $areas = array_filter(array_column($estruturasOrganizacionais, 'area', 'id_area'));
        $setores = array_filter(array_column($estruturasOrganizacionais, 'setor', 'id_setor'));

        unset($estruturasOrganizacionais);

        $cargosFuncoes = $this->db
            ->select('a.id AS id_cargo, a.nome AS cargo')
            ->select('b.id AS id_funcao, b.nome AS funcao')
            ->join('empresa_funcoes b', 'b.id_cargo = a.id', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->get('empresa_cargos a')
            ->result_array();

        $cargos = array_filter(array_column($cargosFuncoes, 'cargo', 'id_cargo'));
        $funcoes = array_filter(array_column($cargosFuncoes, 'funcao', 'id_funcao'));

        unset($cargosFuncoes);

        $this->db->trans_begin();

        while (($row = fgetcsv($handle, 1850, ';')) !== false) {

            $ln++;
            if ($ln == 1) {
                if (count(array_filter($row)) == count($label)) {
                    $label = array_combine(array_keys($label), array_filter($row));
                }
                continue;
            }

            $row = array_pad($row, count($label), '');
            if (count(array_filter($row)) == 0) {
                $html[] = 'Linha ' . $ln . ': registro não encontrado.<br>';
                continue;
            }

            $telefones = explode('/', $row[$ordemColunas['telefone']]);
            foreach ($telefones as $k => $telefone) {
                $telefones[$k] = trim($telefone);
            }

            $row[$ordemColunas['senha']] = trim($row[$ordemColunas['senha']]);
            $row[$ordemColunas['telefone']] = implode('/', $telefones);
            $row[$ordemColunas['cnpj']] = preg_replace('/\D/', '', $row[$ordemColunas['cnpj']]);
            $row[$ordemColunas['cnpj']] = preg_replace('/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/', '$1.$2.$3/$4-$5', $row[$ordemColunas['cnpj']]);
            $row[$ordemColunas['municipio']] = trim($row[$ordemColunas['municipio']]);
            $row[$ordemColunas['contrato']] = trim($row[$ordemColunas['contrato']]);
            $row[$ordemColunas['centro_custo']] = trim($row[$ordemColunas['centro_custo']]);
            $row[$ordemColunas['status']] = array_search(strtolower(trim($row[$ordemColunas['status']])), $statusUsuario) ?? 1;
            $row[$ordemColunas['nivel_acesso']] = array_search(strtolower(trim($row[$ordemColunas['nivel_acesso']])), $niveisAcesso);
            $row[$ordemColunas['tipo_vinculo']] = array_search(strtolower(trim($row[$ordemColunas['tipo_vinculo']])), $tiposVinculo) ?? null;

            $data = [];

            foreach ($ordemColunas as $coluna => $ordem) {
                $data[$coluna] = utf8_encode($row[$ordem]);
            }

            $this->form_validation->reset_validation();
            $this->form_validation->set_data($data);

            if ($this->validaCsv($label)) {
                $data['depto'] = $deptos[$data['id_depto']] ?? null;
                $data['area'] = $areas[$data['id_area']] ?? null;
                $data['setor'] = $setores[$data['id_setor']] ?? null;
                $data['cargo'] = $cargos[$data['id_cargo']] ?? null;
                $data['funcao'] = $funcoes[$data['id_funcao']] ?? null;

                $data['data_nascimento'] = strToDate($row[$ordemColunas['data_nascimento']]);
                $data['data_admissao'] = strToDate($row[$ordemColunas['data_admissao']]);
                $data['data_cadastro'] = date('Y-m-d H:i:s');
                $data['senha'] = $this->auth->encryptPassword($data['senha']);
                $data['foto'] = 'avatar.jpg';
                $data['token'] = uniqid();
                $data['tipo'] = 'funcionario';
                $data['id_empresa'] = $this->session->userdata('empresa');
                if (in_array($data['tipo_vinculo'], [null, 1])) {
                    $data['cnpj'] = null;
                }

                $this->db->insert('usuarios', $data);
            } else {
                $html[] = $this->form_validation->error_string('Linha ' . $ln . ': ');
                $validacao = false;
            }
        }

        fclose($handle);

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao salvar a importação', 'redireciona' => 0, 'pagina' => '']));
        }

        if (!$validacao) {
            $this->db->trans_rollback();
            $html = implode('<br>', $html);
            exit(json_encode(['retorno' => 0, 'aviso' => utf8_encode('Erro no registro de alguns arquivos: <br>' . $html), 'redireciona' => 0, 'pagina' => '']));
        }

        $this->db->trans_commit();

        echo json_encode(['retorno' => 1, 'aviso' => 'Importação de funcionários efetuada com sucesso', 'redireciona' => 1, 'pagina' => site_url('home/funcionarios1')]);
    }

    //--------------------------------------------------------------------

    private function validaCsv(array $label): bool
    {
        $lang = [
            'required' => 'A coluna %s &eacute; obrigat&oacute;ria.',
            'max_length' => 'A coluna %s n&atilde;o deve conter mais de %s caracteres.',
            'valid_email' => 'A coluna %s deve conter um endere&ccedil;o de e-mail v&aacute;lido.',
            'is_unique' => 'A coluna %s cont&eacute;m dado j&aacute; cadastrado em outro usu&aacute;rio.',
            'valid_date' => 'A coluna %s deve conter uma data v&aacute;lida.',
            'regex_match' => 'A coluna %s n&atilde;o est&aacute; no formato correto.',
        ];

        $this->form_validation->set_message($lang);

        if ($this->load->is_loaded('UsuarioModel') == false) {
            $this->load->model('usuario_model', 'UsuarioModel');
        }

        $niveisAcesso = array_keys($this->UsuarioModel::NIVEIS_ACESSO);

        $config = [
            [
                'field' => 'nome',
                'label' => $label['nome'],
                'rules' => 'required|max_length[255]',
            ],
            [
                'field' => 'email',
                'label' => $label['email'],
                'rules' => 'required|valid_email|is_unique[usuarios.email]|max_length[255]',
            ],
            [
                'field' => 'email_anterior',
                'label' => $label['email'],
                'rules' => 'valid_email|is_unique[usuarios.email_anterior]|max_length[255]',
            ],
            [
                'field' => 'data_admissao',
                'label' => $label['data_admissao'],
                'rules' => 'valid_date',
            ],
            [
                'field' => 'senha',
                'label' => $label['senha'],
                'rules' => 'required|max_length[32]',
            ],
            [
                'field' => 'id_depto',
                'label' => $label['id_depto'],
                'rules' => 'is_natural_no_zero|max_length[11]',
            ],
            [
                'field' => 'id_area',
                'label' => $label['id_area'],
                'rules' => 'is_natural_no_zero|max_length[11]',
            ],
            [
                'field' => 'id_setor',
                'label' => $label['id_setor'],
                'rules' => 'is_natural_no_zero|max_length[11]',
            ],
            [
                'field' => 'id_cargo',
                'label' => $label['id_cargo'],
                'rules' => 'is_natural_no_zero|max_length[11]',
            ],
            [
                'field' => 'id_funcao',
                'label' => $label['id_funcao'],
                'rules' => 'is_natural_no_zero|max_length[11]',
            ],
            [
                'field' => 'telefone',
                'label' => $label['telefone'],
                'rules' => 'max_length[255]',
            ],
            [
                'field' => 'nivel_acesso',
                'label' => $label['nivel_acesso'],
                'rules' => 'regex_match[/^(' . implode('|', $niveisAcesso) . ')$/i]',
            ],
            [
                'field' => 'tipo_vinculo',
                'label' => $label['tipo_vinculo'],
                'rules' => 'integer|max_length[1]',
            ],
            [
                'field' => 'cnpj',
                'label' => $label['cnpj'],
                'rules' => 'regex_match[/^[0-9]{2}\.?[0-9]{3}\.?[0-9]{3}\/?[0-9]{4}\-?[0-9]{2}$/]',
            ],
            [
                'field' => 'cep',
                'label' => $label['cep'],
                'rules' => 'regex_match[/^[0-9]{5}\-?[0-9]{1,3}$/]',
            ],
            [
                'field' => 'endereco',
                'label' => $label['endereco'],
                'rules' => 'max_length[255]',
            ],
            [
                'field' => 'numero',
                'label' => $label['numero'],
                'rules' => 'is_natural_no_zero|max_length[11]',
            ],
            [
                'field' => 'bairro',
                'label' => $label['bairro'],
                'rules' => 'max_length[255]',
            ],
            [
                'field' => 'id_cidade',
                'label' => $label['id_cidade'],
                'rules' => 'is_natural_no_zero|max_length[11]',
            ],
            [
                'field' => 'id_estado',
                'label' => $label['id_estado'],
                'rules' => 'is_natural_no_zero|max_length[11]',
            ],
            [
                'field' => 'municipio',
                'label' => $label['municipio'],
                'rules' => 'max_length[255]',
            ],
            [
                'field' => 'local_trabalho',
                'label' => $label['local_trabalho'],
                'rules' => 'max_length[255]',
            ],
            [
                'field' => 'contrato',
                'label' => $label['contrato'],
                'rules' => 'max_length[255]',
            ],
            [
                'field' => 'centro_custo',
                'label' => $label['centro_custo'],
                'rules' => 'max_length[255]',
            ],
            [
                'field' => 'sexo',
                'label' => $label['sexo'],
                'rules' => 'regex_match[/^(M|F)$/i]',
            ],
            [
                'field' => 'data_nascimento',
                'label' => $label['data_nascimento'],
                'rules' => 'valid_date',
            ],
        ];

        $this->form_validation->set_rules($config);

        return $this->form_validation->run();
    }
}
