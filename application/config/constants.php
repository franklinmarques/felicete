<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Display Debug backtrace
|--------------------------------------------------------------------------
|
| If set to TRUE, a backtrace will be displayed along with php errors. If
| error_reporting is disabled, the backtrace will not display, regardless
| of this setting
|
*/
defined('SHOW_DEBUG_BACKTRACE') or define('SHOW_DEBUG_BACKTRACE', TRUE);

/*
|--------------------------------------------------------------------------
| File and Directory Modes
|--------------------------------------------------------------------------
|
| These prefs are used when checking and setting modes when working
| with the file system.  The defaults are fine on servers with proper
| security, but you may wish (or even need) to change the values in
| certain environments (Apache running a separate process for each
| user, PHP under CGI with Apache suEXEC, etc.).  Octal values should
| always be used to set the mode correctly.
|
*/
defined('FILE_READ_MODE') or define('FILE_READ_MODE', 0644);
defined('FILE_WRITE_MODE') or define('FILE_WRITE_MODE', 0666);
defined('DIR_READ_MODE') or define('DIR_READ_MODE', 0755);
defined('DIR_WRITE_MODE') or define('DIR_WRITE_MODE', 0755);

/*
|--------------------------------------------------------------------------
| File Stream Modes
|--------------------------------------------------------------------------
|
| These modes are used when working with fopen()/popen()
|
*/
defined('FOPEN_READ') or define('FOPEN_READ', 'rb');
defined('FOPEN_READ_WRITE') or define('FOPEN_READ_WRITE', 'r+b');
defined('FOPEN_WRITE_CREATE_DESTRUCTIVE') or define('FOPEN_WRITE_CREATE_DESTRUCTIVE', 'wb'); // truncates existing file data, use with care
defined('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE') or define('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE', 'w+b'); // truncates existing file data, use with care
defined('FOPEN_WRITE_CREATE') or define('FOPEN_WRITE_CREATE', 'ab');
defined('FOPEN_READ_WRITE_CREATE') or define('FOPEN_READ_WRITE_CREATE', 'a+b');
defined('FOPEN_WRITE_CREATE_STRICT') or define('FOPEN_WRITE_CREATE_STRICT', 'xb');
defined('FOPEN_READ_WRITE_CREATE_STRICT') or define('FOPEN_READ_WRITE_CREATE_STRICT', 'x+b');

/*
|--------------------------------------------------------------------------
| Exit Status Codes
|--------------------------------------------------------------------------
|
| Used to indicate the conditions under which the script is exit()ing.
| While there is no universal standard for error codes, there are some
| broad conventions.  Three such conventions are mentioned below, for
| those who wish to make use of them.  The CodeIgniter defaults were
| chosen for the least overlap with these conventions, while still
| leaving room for others to be defined in future versions and user
| applications.
|
| The three main conventions used for determining exit status codes
| are as follows:
|
|    Standard C/C++ Library (stdlibc):
|       http://www.gnu.org/software/libc/manual/html_node/Exit-Status.html
|       (This link also contains other GNU-specific conventions)
|    BSD sysexits.h:
|       http://www.gsp.com/cgi-bin/man.cgi?section=3&topic=sysexits
|    Bash scripting:
|       http://tldp.org/LDP/abs/html/exitcodes.html
|
*/
defined('EXIT_SUCCESS') or define('EXIT_SUCCESS', 0); // no errors
defined('EXIT_ERROR') or define('EXIT_ERROR', 1); // generic error
defined('EXIT_CONFIG') or define('EXIT_CONFIG', 3); // configuration error
defined('EXIT_UNKNOWN_FILE') or define('EXIT_UNKNOWN_FILE', 4); // file not found
defined('EXIT_UNKNOWN_CLASS') or define('EXIT_UNKNOWN_CLASS', 5); // unknown class
defined('EXIT_UNKNOWN_METHOD') or define('EXIT_UNKNOWN_METHOD', 6); // unknown class member
defined('EXIT_USER_INPUT') or define('EXIT_USER_INPUT', 7); // invalid user input
defined('EXIT_DATABASE') or define('EXIT_DATABASE', 8); // database error
defined('EXIT__AUTO_MIN') or define('EXIT__AUTO_MIN', 9); // lowest automatically-assigned error code
defined('EXIT__AUTO_MAX') or define('EXIT__AUTO_MAX', 125); // highest automatically-assigned error code


/*
|--------------------------------------------------------------------------
| Status de usuário
|--------------------------------------------------------------------------
|
| Índices de status utilizados na aplicação
|
*/

/**
 * @var int "SP"
 */
defined('ESTADO_DEFAULT') or define('ESTADO_DEFAULT', 35);

/**
 * @var int "São Paulo"
 */
defined('CIDADE_DEFAULT') or define('CIDADE_DEFAULT', 3550308);

/*
|--------------------------------------------------------------------------
| Status de usuário
|--------------------------------------------------------------------------
|
| Índices de status utilizados na aplicação
|
*/
defined('USUARIO_ATIVO') or define('USUARIO_ATIVO', 1);
defined('USUARIO_INATIVO') or define('USUARIO_INATIVO', 2);
defined('USUARIO_EM_EXPERIENCIA') or define('USUARIO_EM_EXPERIENCIA', 3);
defined('USUARIO_EM_DESLIGAMENTO') or define('USUARIO_EM_DESLIGAMENTO', 4);
defined('USUARIO_DESLIGADO') or define('USUARIO_DESLIGADO', 5);
defined('USUARIO_AFASTADO_MATERNIDADE') or define('USUARIO_AFASTADO_MATERNIDADE', 6);
defined('USUARIO_AFASTADO_APOSENTADORIA') or define('USUARIO_AFASTADO_APOSENTADORIA', 7);
defined('USUARIO_AFASTADO_INSS') or define('USUARIO_AFASTADO_INSS', 8);
defined('USUARIO_AFASTADO_ACIDENTE') or define('USUARIO_AFASTADO_ACIDENTE', 9);
defined('USUARIO_DESISTIU_VAGA') or define('USUARIO_DESISTIU_VAGA', 10);
defined('USUARIO_AFASTADO_ATESTADO') or define('USUARIO_AFASTADO_ATESTADO', 11);
defined('USUARIO_ATIVAR') or define('USUARIO_ATIVAR', 12);
defined('USUARIO_DISTRATO_TEMPORARIO') or define('USUARIO_DISTRATO_TEMPORARIO', 13);
defined('USUARIO_DISTRATO') or define('USUARIO_DISTRATO', 14);

/*
|--------------------------------------------------------------------------
| Níveis de acesso de usuário
|--------------------------------------------------------------------------
|
| Índices de níveis de acesso utilizados na aplicação
|
*/
defined('NIVEL_ACESSO_ADMINISTRADOR') or define('NIVEL_ACESSO_ADMINISTRADOR', 1);
defined('NIVEL_ACESSO_MULTIPLICADOR') or define('NIVEL_ACESSO_MULTIPLICADOR', 2);
defined('NIVEL_ACESSO_GESTOR') or define('NIVEL_ACESSO_GESTOR', 3);
defined('NIVEL_ACESSO_COLABORADOR_CLT') or define('NIVEL_ACESSO_COLABORADOR_CLT', 4);
defined('NIVEL_ACESSO_CLIENTE_NIVEL_1') or define('NIVEL_ACESSO_CLIENTE_NIVEL_1', 5);
defined('NIVEL_ACESSO_SELECIONADOR') or define('NIVEL_ACESSO_SELECIONADOR', 6);
defined('NIVEL_ACESSO_PRESIDENTE') or define('NIVEL_ACESSO_PRESIDENTE', 7);
defined('NIVEL_ACESSO_GERENTE') or define('NIVEL_ACESSO_GERENTE', 8);
defined('NIVEL_ACESSO_COORDENADOR') or define('NIVEL_ACESSO_COORDENADOR', 9);
defined('NIVEL_ACESSO_SUPERVISOR') or define('NIVEL_ACESSO_SUPERVISOR', 10);
defined('NIVEL_ACESSO_ENCARREGADO') or define('NIVEL_ACESSO_ENCARREGADO', 11);
defined('NIVEL_ACESSO_LIDER') or define('NIVEL_ACESSO_LIDER', 12);
defined('NIVEL_ACESSO_CUIDADOR_COMUNITARIO') or define('NIVEL_ACESSO_CUIDADOR_COMUNITARIO', 13);
defined('NIVEL_ACESSO_COLABORADOR_PJ') or define('NIVEL_ACESSO_COLABORADOR_PJ', 14);
defined('NIVEL_ACESSO_REPRESENTANTE') or define('NIVEL_ACESSO_REPRESENTANTE', 15);
defined('NIVEL_ACESSO_COLABORADOR_MEI') or define('NIVEL_ACESSO_COLABORADOR_MEI', 16);
defined('NIVEL_ACESSO_VISTORIADOR') or define('NIVEL_ACESSO_VISTORIADOR', 17);
defined('NIVEL_ACESSO_DIRETOR') or define('NIVEL_ACESSO_DIRETOR', 18);
defined('NIVEL_ACESSO_SUPERVISOR_REQUISITANTE') or define('NIVEL_ACESSO_SUPERVISOR_REQUISITANTE', 19);
defined('NIVEL_ACESSO_COLABORADOR_ME') or define('NIVEL_ACESSO_COLABORADOR_ME', 20);
defined('NIVEL_ACESSO_COLABORADOR_LTDA') or define('NIVEL_ACESSO_COLABORADOR_LTDA', 21);
defined('NIVEL_ACESSO_AUTONOMO') or define('NIVEL_ACESSO_AUTONOMO', 22);
defined('NIVEL_ACESSO_FORNECEDOR') or define('NIVEL_ACESSO_FORNECEDOR', 23);
defined('NIVEL_ACESSO_CLIENTE_NIVEL_2') or define('NIVEL_ACESSO_CLIENTE_NIVEL_2', 24);
defined('NIVEL_ACESSO_CLIENTE_NIVEL_0') or define('NIVEL_ACESSO_CLIENTE_NIVEL_0', 25);
defined('NIVEL_ACESSO_PACIENTE') or define('NIVEL_ACESSO_PACIENTE', 26);
