<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recrutamento_modelo_model extends MY_Model
{
    protected $table = 'recrutamento_modelos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[50]',
        'tipo' => 'required|exact_length[1]',
        'observacoes' => 'max_length[4294967295]',
        'instrucoes' => 'max_length[4294967295]',
        'aleatorizacao' => 'exact_length[1]',
    ];

    public const TIPOS = [
        'M' => 'Matemática',
        'R' => 'Raciocínio Lógico',
        'P' => 'Português',
        'C' => 'Personalidade - Eneagrama',
        'J' => 'Personalidade - Jung',
        'L' => 'Liderança',
        'D' => 'Digitação',
        'I' => 'Interpretação',
        'T' => 'Conhecimento técnico',
        'A' => 'Conhecimento comportamental',
        'E' => 'Questões dissertativas',
        'F' => 'Preferência Cerebral & Perfil Comportamental',
    ];

    //--------------------------------------------------------------------

}
