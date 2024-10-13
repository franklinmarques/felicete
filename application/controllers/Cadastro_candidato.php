<?php

defined('BASEPATH') or exit('No direct script access allowed');

class cadastro_candidato extends CI_Controller
{
    public function index()
    {
        $cabecalho = $this->getCabecalho();

        $fields = $this->db->get('recrutamento_usuarios')->list_fields();
        $data = array_combine($fields, array_pad([], count($fields), ''));
        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['titulo'] = 'Cadastro de novo candidato';
        $data['url'] = 'recrutamento_candidatos/ajax_add_perfil';
        $data['logoempresa'] = $cabecalho['logoempresa'];
        $data['imagem_fundo'] = $cabecalho['imagem_fundo'];

        $data['estado'] = ESTADO_DEFAULT;
        $data['cidade'] = CIDADE_DEFAULT;
        $data['escolaridade'] = 4; # Ensino médio completo
        $data['deficiencia'] = 0; # Nenhuma

        $data['estados'] = ['' => 'selecione ...'];
        $data['cidades'] = ['' => 'selecione ...'];
        $data['escolaridades'] = ['' => 'selecione ...'];
        $data['deficiencias'] = ['' => 'selecione ...'];

        $estados = $this->db
            ->order_by('uf', 'asc')
            ->get('estados')
            ->result();

        foreach ($estados as $estado) {
            $data['estados'][$estado->cod_uf] = $estado->uf;
        }

        $cidades = $this->db
            ->get_where('municipios', ['cod_uf' => $data['estado']])
            ->result();

        foreach ($cidades as $cidade) {
            $data['cidades'][$cidade->cod_mun] = $cidade->municipio;
        }

        $escolaridade = $this->db
            ->get('escolaridades')
            ->result();

        foreach ($escolaridade as $nivel) {
            $data['escolaridades'][$nivel->id] = $nivel->nome;
        }

        $deficiencias = $this->db
            ->get('deficiencias')
            ->result();

        foreach ($deficiencias as $deficiencia) {
            $data['deficiencias'][$deficiencia->id] = $deficiencia->tipo;
        }

        $fontesContratacao = $this->db
            ->select('nome')
            ->where('id_empresa', $data['id_empresa'])
            ->order_by('nome', 'asc')
            ->get('requisicoes_pessoal_fontes')
            ->result();

        $data['fontesContratacao'] = ['' => 'selecione...'] + array_column($fontesContratacao, 'nome', 'nome');

        $codigo = $this->uri->rsegment(3);

        $row = $this->db
            ->get_where('gestao_vagas', ['codigo' => $codigo])
            ->row();

        $data['codigo'] = $row->codigo;

        $this->load->view('cadastro_candidato', $data);
    }

    //--------------------------------------------------------------------

    private function getCabecalho(): array
    {
        $uri = $this->uri->segment(1);
        $data['logoempresa'] = '';
        $data['logo'] = '';
        $data['cabecalho'] = '';
        $data['imagem_fundo'] = '';
        if ($uri != 'login') {
            $row = $this->db->query('SELECT u.* FROM usuarios u
                                   WHERE u.url = ?', $uri);
            if ($row->num_rows() > 0) {
                $data['logoempresa'] = $row->row()->url;
                $data['logo'] = $row->row()->foto;
                $data['cabecalho'] = $row->row()->cabecalho;
                $data['imagem_fundo'] = $row->row()->imagem_fundo;
            } else {
                show_404();
            }
        }
        return $data;
    }
}
