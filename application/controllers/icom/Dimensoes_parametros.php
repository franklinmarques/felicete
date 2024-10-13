<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Dimensoes_parametros extends MY_Controller
{
    public function index()
    {
        $this->load->view('icom/dimensoes_parametros', ['rows' => $this->listarDados()]);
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
            ->order_by('posicao', 'asc')
            ->get('icom_dimensoes_parametros')
            ->result();
        if (empty($data)) {
            $data = $this->db->list_fields('icom_dimensoes_parametros');
            $data = array_combine($data, array_pad([], count($data), null));
            $data = array_pad([], 6, $data);
            foreach ($data as $key => &$row) {
                $row['posicao'] = $key + 1;
                $row = (object)$row;
            }
        }
        return $data;
    }

    //--------------------------------------------------------------------

    public function salvar()
    {
        $posts = [];
        foreach ($this->input->post() as $field => $values) {
            foreach ($values as $key => $value) {
                $posts[$key][$field] = $value;
            }
        }
        $this->load->library('entities');
        $this->load->model('icom_dimensao_parametro_model', 'IcomDimensaoParametro');
        $this->IcomDimensaoParametro->setValidationLabel('titulo', 'Título');
        $this->IcomDimensaoParametro->setValidationLabel('range_0', 'Range 0');
        $this->IcomDimensaoParametro->setValidationLabel('fator_0', 'Fator 0');
        $this->IcomDimensaoParametro->setValidationLabel('range_1', 'Range 1');
        $this->IcomDimensaoParametro->setValidationLabel('fator_1', 'Fator 1');
        $this->IcomDimensaoParametro->setValidationLabel('range_2', 'Range 2');
        $this->IcomDimensaoParametro->setValidationLabel('fator_2', 'Fator 2');
        $this->IcomDimensaoParametro->setValidationLabel('range_3', 'Range 3');
        $this->IcomDimensaoParametro->setValidationLabel('fator_3', 'Fator 3');
        $this->IcomDimensaoParametro->setValidationLabel('range_4', 'Range 4');
        $this->IcomDimensaoParametro->setValidationLabel('fator_4', 'Fator 4');
        $this->db->trans_begin();
        foreach ($posts as $posicao => $post) {
            $data = $this->entities->create('IcomDimensaoParametro', $post);
            $data->id_empresa = $this->session->userdata('empresa');
            $data->posicao = $posicao;
            if ($this->db->trans_status()) {
                $this->IcomDimensaoParametro->save($data);
            }
        }
        if ($this->IcomDimensaoParametro->errors()) {
            $this->db->trans_rollback();
            $this->db->query('ALTER TABLE icom_dimensoes_parametros AUTO_INCREMENT = 1');
            exit(json_encode(['retorno' => 0, 'aviso' => str_replace(chr(10), '<br>', $this->IcomDimensaoParametro->errors())]));
        }
        if (!$this->db->trans_status()) {
            $this->db->trans_rollback();
            $this->db->query('ALTER TABLE icom_dimensoes_parametros AUTO_INCREMENT = 1');
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao editar parâmetros, tente novamente, se o erro persistir entre em contato com o administrador']));
        }
        $this->db->trans_commit();
        echo json_encode(['retorno' => 1, 'aviso' => 'Parâmetros salvos com sucesso', 'redireciona' => 1, 'pagina' => site_url('icom/dimensoes_parametros')]);
    }

}
