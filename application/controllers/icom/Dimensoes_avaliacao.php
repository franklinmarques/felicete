<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Dimensoes_avaliacao extends MY_Controller
{
    public function index()
    {
        $data = $this->listarDados();
        $parametrosCp = $this->db->get('icom_parametros_comportamentais')->result();
        $parametrosMq = $this->db->get('icom_parametros_qualidade')->result();
        $parametrosDq = $this->db->get('icom_parametros_infraestrutura')->result();
        $parametros = $this->db->get('icom_dimensoes_avaliacao')->row();
        $data->titulo = new stdClass;
        foreach ($parametrosCp as $k => $parametroCp) {
            $data->titulo->{'peso_comportamental_' . $parametroCp->posicao} = $parametroCp->titulo;
            $data->titulo->{'descricao_comportamental_' . $parametroCp->posicao} = $parametros->{'descricao_comportamental_' . ($k + 1)};
        }
        foreach ($parametrosMq as $k => $parametroMq) {
            $data->titulo->{'peso_qualidade_' . $parametroMq->posicao} = $parametroMq->titulo;
            $data->titulo->{'descricao_qualidade_' . $parametroMq->posicao} = $parametros->{'descricao_qualidade_' . ($k + 1)};
        }
        foreach ($parametrosDq as $k => $parametroDq) {
            $data->titulo->{'peso_infraestrutura_' . $parametroDq->posicao} = $parametroDq->titulo;
            $data->titulo->{'descricao_infraestrutura_' . $parametroDq->posicao} = $parametros->{'descricao_infraestrutura_' . ($k + 1)};
        }
        $this->load->view('icom/dimensoes_avaliacao', $data);
    }

    //--------------------------------------------------------------------

    public function buscar()
    {
        echo json_encode($this->listarDados());
    }

    //--------------------------------------------------------------------

    private function listarDados()
    {
        $data = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get('icom_dimensoes_avaliacao')
            ->row();
        if (empty($data)) {
            $data = $this->db->list_fields('icom_dimensoes_avaliacao');
            $data = array_combine($data, array_pad([], count($data), null));
        }
        return $data;
    }

    //--------------------------------------------------------------------

    public function salvar()
    {
        $this->load->library('entities');
        $data = $this->entities->create('IcomDimensaoAvaliacao', $this->input->post());
        $data->id_empresa = $this->session->userdata('empresa');
        $this->load->model('icom_dimensao_avaliacao_model', 'IcomDimensaoAvaliacao');
        if ($this->IcomDimensaoAvaliacao->save($data) === false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao editar pesos, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Pesos salvos com sucesso', 'redireciona' => 1, 'pagina' => site_url('icom/dimensoes_avaliacao')]);
    }

}
