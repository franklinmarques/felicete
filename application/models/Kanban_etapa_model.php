<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Kanban_etapa_model extends MY_Model
{
    protected $table = 'kanban_etapas';
    protected $createdField = 'data_inicio';
    protected $updatedField = 'data_termino';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_atividade' => 'required|is_natural_no_zero|max_length[11]',
        'id_coluna' => 'required|is_natural_no_zero|max_length[11]',
        'status' => 'required|in_list[D,N,A]',
        'data_inicio' => 'required|valid_datetime',
        'data_termino' => 'valid_datetime',
    ];

    public const STATUS = [
        'D' => 'Dentro do prazo',
        'N' => 'No prazo',
        'A' => 'Atrasado',
    ];

    //--------------------------------------------------------------------

}
