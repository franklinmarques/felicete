<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Agenda extends MY_Controller
{
    public function ver_agenda()
    {
        header('Content-type: text/json');

        $eventos = $this->db
            ->select("id, date_to AS date, 'meeting' AS type, title, description, link AS url, status, color", false)
            ->where('id_usuario', $this->session->userdata('id'))
            ->or_where('id_usuario_referenciado', $this->session->userdata('id'))
            ->get('eventos')
            ->result();

        echo count($eventos) > 0 ? json_encode($eventos) : null;
    }

    //--------------------------------------------------------------------

    public function inserir()
    {
        header('Content-type: text/json');

        $dateTo = strToDatetime($this->input->post('date_to'));
        $title = trim($this->input->post('title'));
        $link = trim($this->input->post('link'));
        $description = $this->input->post('description');
        $idUsuarioRefernciado = $this->input->post('id_usuario_referenciado');

        if (empty($description) or is_null($dateTo)) {
            exit(json_encode(['retorno' => 0, 'erro' => 'Todos os campos não podem ficar em branco']));
        } elseif (empty($dateTo)) {
            exit(json_encode(['retorno' => 0, 'erro' => 'A data/hora do evento é inválida']));
        }

        $data = [
            'date_from' => date('Y-m-d H:i:s'),
            'date_to' => $dateTo,
            'title' => $title,
            'link' => $link,
            'description' => $description,
            'id_usuario' => $this->session->userdata('id'),
            'id_usuario_referenciado' => $idUsuarioRefernciado ?: $this->session->userdata('id'),
        ];

        if ($this->db->insert('eventos', $data) == false) {
            exit(json_encode(['retorno' => 0, 'erro' => 'Erro ao efetuar cadastro de evento, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Cadastro de evento efetuado com sucesso', 'redireciona' => 1, 'pagina' => site_url('home')]);
    }

    //--------------------------------------------------------------------

    public function atualizar_filtro()
    {
        $empresa = $this->session->userdata('empresa');
        $idDepto = $this->input->post('depto');
        $idArea = $this->input->post('area');
        $idUsuarioReferenciado = $this->input->post('id_usuario_referenciado');

        $deptoAreaSetorRepository = $this->repository->new('DeptoAreaSetor');
        $areas = ['' => 'selecione...'] + $deptoAreaSetorRepository->getAreas($idDepto);

        $qb = $this->db
            ->select('id, nome');
        if ($this->session->userdata('tipo') != 'administrador') {
            $qb->where('id_empresa', $empresa);
        }
        $usuarios = $qb
            ->where_in('tipo', ['funcionario', 'selecionador'])
            ->where_in('status', [USUARIO_ATIVO, USUARIO_EM_EXPERIENCIA])
            ->where('id_depto', $idDepto)
            ->where('id_area', $idArea)
            ->order_by('nome')
            ->get('usuarios')
            ->result_array();

        $usuarios = ['' => 'selecione...'] + array_column($usuarios, 'nome', 'id');

        $data = [
            'areas' => form_dropdown('', $areas, $idArea),
            'usuarios' => form_dropdown('', $usuarios, $idUsuarioReferenciado),
        ];

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function finalizar()
    {
        $id = $this->input->post('id');
        if (empty($id)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Evento não localizado, tente novamente. Se o erro persistir, entre em contato com o administrador']));
        }

        $qb = $this->db
            ->where('id', $id);
        if ($this->session->userdata('tipo') != 'administrador') {
            $qb->group_start()
                ->where('id_usuario', $this->session->userdata('id'))
                ->or_where('id_usuario_referenciado', $this->session->userdata('id'))
                ->group_end();
        }
        $numRows = $qb
            ->get('eventos')
            ->num_rows();

        if ($numRows == 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Evento não localizado ou sem permissão para alteração, tente novamente. Se o erro persistir, entre em contato com o administrador']));
        }

        if ($this->db->set('status', 1)->where('id', $id)->update('eventos') == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao efetuar finalização do evento, tente novamente. Se o erro persistir, entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Evento finalizado com sucesso', 'redireciona' => 1, 'pagina' => site_url('home')]);
    }

    //--------------------------------------------------------------------

    public function excluir()
    {
        $id = $this->input->post('id');
        if (empty($id)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Evento não localizado, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        $qb = $this->db
            ->where('id', $id);
        if ($this->session->userdata('tipo') != 'administrador') {
            $qb->group_start()
                ->where('id_usuario', $this->session->userdata('id'))
                ->or_where('id_usuario_referenciado', $this->session->userdata('id'))
                ->group_end();
        }
        $numRows = $qb
            ->get('eventos')
            ->num_rows();

        if ($numRows == 0) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Evento não localizado ou sem permissão para alteração, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        if ($this->db->where('id', $id)->delete('eventos') == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao efetuar exclusão do evento, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Evento excluído com sucesso', 'redireciona' => 1, 'pagina' => site_url('home')]);
    }
}
