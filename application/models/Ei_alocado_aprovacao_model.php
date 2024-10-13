<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ei_alocado_aprovacao_model extends MY_Model
{
    protected $table = 'ei_alocados_aprovacoes';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_alocado' => 'required|is_natural_no_zero|max_length[11]',
        'cargo' => 'max_length[255]',
        'funcao' => 'max_length[255]',
        'mes_referencia' => 'is_natural_no_zero|less_than_equal_to[12]',
        'data_hora_envio_solicitacao' => 'valid_datetime',
        'data_hora_aprovacao_escola' => 'valid_datetime',
        'nome_aprovador_escola' => 'max_length[255]',
        'status_aprovacao_escola' => 'exact_length[1]',
        'observacoes_escola' => 'max_length[65535]',
        'data_hora_aprovacao_cps' => 'valid_datetime',
        'nome_aprovador_cps' => 'max_length[255]',
        'status_aprovacao_cps' => 'exact_length[1]',
        'observacoes_cps' => 'max_length[65535]',
        'tipo_arquivo' => 'in_list[I,P]',
        'assinatura_digital' => 'max_length[255]',
        'arquivo_medicao' => 'max_length[255]',
        'id_aprovacao_coordenador' => 'is_natural_no_zero|max_length[11]',
    ];
    protected $beforeInsert = ['renomearArquivo'];
    protected $beforeUpdate = ['renomearArquivo', 'validarAprovacao'];

    protected $uploadConfig = [
        'assinatura_digital' => ['upload_path' => './arquivos/ei/assinatura_digital/', 'allowed_types' => 'gif|jpg|jpeg|png'],
        'arquivo_medicao' => ['upload_path' => './arquivos/ei/pdf/', 'allowed_types' => 'pdf'],
    ];

    public const STATUS = [
        '1' => 'Fechando medição',
        '2' => 'Validar medição',
        '3' => 'Ajustar medição',
        '4' => 'Medição validada',
    ];
    public const STATUS_APROVACAO = [
        '1' => 'Validar aprovação',
        '2' => 'Aprovação validada',
    ];

    //--------------------------------------------------------------------

    protected function renomearArquivo($data)
    {
        if (empty($data['data'])) {
            return $data;
        }

        $alocacao = $this->db
            ->select('c.ano, b.id_escola, a.id_cuidador')
            ->join('ei_alocacoes_escolas b', 'b.id = a.id_alocacao_escola')
            ->join('ei_alocacoes c', 'c.id = b.id_alocacao')
            ->where('a.id', $data['data']['id_alocado'])
            ->get('ei_alocados a')
            ->row();

        if (empty($alocacao)) {
            return $data;
        }

        $nomeArquivo = "{$data['data']['mes_referencia']}-{$alocacao->ano}-{$alocacao->id_escola}-{$alocacao->id_cuidador}";
        if (!empty($_FILES['assinatura_digital'])) {
            $assinaturaDigital = explode('.', $_FILES['assinatura_digital']['name']);
            $this->uploadConfig['assinatura_digital']['file_name'] = $nomeArquivo . $assinaturaDigital[0];
        }
        if (!empty($_FILES['arquivo_medicao'])) {
            $arquivoMedicao = explode('.', $_FILES['arquivo_medicao']['name']);
            $this->uploadConfig['arquivo_medicao']['file_name'] = $nomeArquivo . $arquivoMedicao[0];
        }

        return $data;
    }

    //--------------------------------------------------------------------

    protected function validarAprovacao($data): array
    {
        if (empty($data['data'])) {
            return $data;
        }

        if (($data['data']['status_aprovacao_escola'] ?? null) == '3') {
            $data['data']['data_hora_aprovacao_escola'] = null;
            $data['data']['nome_aprovador_escola'] = null;
        }
        if (($data['data']['status_aprovacao_cps'] ?? null) == '1') {
            $data['data']['data_hora_aprovacao_cps'] = null;
            $data['data']['nome_aprovador_cps'] = null;
        }

        return $data;
    }

}
