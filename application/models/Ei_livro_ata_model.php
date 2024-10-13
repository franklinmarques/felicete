<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ei_livro_ata_model extends MY_Model
{
    protected $table = 'ei_livros_ata';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_usuario_frequencia' => 'required|integer|max_length[11]',
        'id_usuario' => 'required|integer|max_length[11]',
        'data' => 'required|valid_date',
        'periodo' => 'is_natural_no_zero|less_than_equal_to[3]',
        'data_inicio_periodo' => 'valid_date',
        'data_termino_periodo' => 'valid_date|after_or_equal_date[data_inicio_periodo]',
        'profissional' => 'max_length[255]',
        'alunos' => 'max_length[255]',
        'curso' => 'max_length[255]',
        'modulo' => 'max_length[255]',
        'escola' => 'max_length[255]',
        'atividades_realizadas' => 'max_length[4294967295]',
        'dificuldades_encontradas' => 'max_length[4294967295]',
        'sugestoes_observacoes' => 'max_length[4294967295]',
        'id_alocado' => 'is_natural_no_zero|max_length[11]',
    ];

    public const PERIODOS = [
        '0' => 'Madrugada',
        '1' => 'Manhã',
        '2' => 'Tarde',
        '3' => 'Noite',
    ];

    //--------------------------------------------------------------------

}
