<?php
$uri = $this->uri->rsegment(2);
$toggleMenu = $uri === 'acessarcurso' ? 'hide-left-bar' : '';
$hash_acesso = $this->session->userdata('hash_acesso');

$this->db->select('depto, nivel_acesso');
$this->db->where('id', $this->session->userdata('id'));
$usuariox = $this->db->get('usuarios')->row();
?>

<?php if ($toggleMenu): ?>
    <style>
        @media only screen and (max-width: 479px) {
            .hide-left-bar {
                margin-left: -240px !important;
            }
        }
    </style>
<?php endif; ?>

<!--sidebar start-->
<aside>
    <div id="sidebar" class="nav-collapse <?= $toggleMenu ?>">

        <!-- sidebar menu start-->

        <div class="leftside-navigation">
            <ul class="sidebar-menu" id="nav-accordion">
                <li>
                    <a href="<?= site_url('home'); ?>"
                       class="<?= (in_array($this->uri->rsegment(2), array('')) ? 'active' : ''); ?>">
                        <i class="fa fa-home"></i>
                        <span>Início</span>
                    </a>
                </li>

                <?php if ($this->session->userdata('tipo') == 'selecionador'): ?>
                    <?php if (isset($hash_acesso['APP']) and in_array('10', $hash_acesso['APP'])): ?>
                        <li>
                            <a href="<?= site_url('atividades'); ?>">
                                <i class="fa fa-calendar"></i>
                                <span>Lista de Pendências</span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if (isset($hash_acesso['APP']) and in_array('11', $hash_acesso['APP'])): ?>
                        <li>
                            <a href="<?= site_url('atividades_scheduler'); ?>">
                                <i class="fa fa-address-book"></i>
                                <span>Scheduler - Atividades</span>
                            </a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if (isset($hash_acesso['FNC']) and in_array($this->session->userdata('nivel'), [6, 7, 8, 9, 18])): ?>
                    <li class="sub-menu">
                        <a href="javascript:void(0);"
                            <?= (in_array($this->uri->rsegment(2), array('home', 'funcionarios', 'cursosfuncionario', 'novocursofuncionario', 'novofuncionario', 'editarfuncionario')) ? ' class="active"' : ''); ?>>
                            <i class="fa fa-users"></i>
                            <span>Gestão de Pessoas</span>
                        </a>
                        <ul class="sub">
                            <?php if (in_array('100', $hash_acesso['FNC'])): ?>
                                <li class="<?= (in_array($this->uri->rsegment(2), array('novofuncionario')) ? 'active' : ''); ?>">
                                    <a href="<?= site_url('funcionario/novo'); ?>">Adicionar colaborador
                                        (CLT/PJ)</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array('101', $hash_acesso['FNC'])): ?>
                                <li class="<?= (in_array($this->uri->rsegment(2), array('funcionarios', 'cursosfuncionario', 'novocursofuncionario', 'editarfuncionario')) ? 'active' : ''); ?>">
                                    <a href="<?= site_url('home/funcionarios1'); ?>">Gerenciar colaboradores
                                        (CLT/PJ)</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array('102', $hash_acesso['FNC'])): ?>
                                <li class="<?= (in_array($this->uri->rsegment(2), array('importar_funcionario')) ? 'active' : ''); ?>">
                                    <a href="<?= site_url('funcionario/importar_funcionario'); ?>">Importar
                                        colaboradores (CLT)</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array('103', $hash_acesso['FNC'])): ?>
                                <li style="border-bottom: solid 1px rgba(255,255,255,0.2);">
                                    <a href="<?= site_url('gestao_de_pessoal'); ?>">Relatórios de Gestão GP</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array('104', $hash_acesso['FNC'])): ?>
                                <li>
                                    <a href="<?= site_url('exames_periodicos'); ?>">Relatório de Exames
                                        Periódicos</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array('105', $hash_acesso['FNC'])): ?>
                                <li>
                                    <a href="<?= site_url('usuario_afastamentos'); ?>">Relatório de
                                        Afastamentos</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array('106', $hash_acesso['FNC'])): ?>
                                <li>
                                    <a href="<?= site_url('usuario_demissoes'); ?>">Relatório de Demissões</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array('107', $hash_acesso['FNC'])): ?>
                                <li>
                                    <a href="<?= site_url('funcionario/aniversariantes'); ?>">Lista de
                                        Aniversariantes</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array('108', $hash_acesso['FNC'])): ?>
                                <li <?= (in_array($this->uri->rsegment(2), array('status')) ? ' class="active"' : ''); ?>>
                                    <a href="<?= site_url('ead/funcionarios'); ?>">Gerenciar alocação
                                        treinamentos</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array('109', $hash_acesso['FNC'])): ?>
                                <li><a href="<?= site_url('avaliacaoexp_avaliados/status/2'); ?>">Status
                                        Avaliações
                                        Experiência</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array('110', $hash_acesso['FNC'])): ?>
                                <li style="border-bottom: solid 1px rgba(255,255,255,0.2);"><a
                                            href="<?= site_url('avaliacaoexp_avaliados/status/1'); ?>">Status
                                        Avaliações Periódicas</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array('111', $hash_acesso['FNC'])): ?>
                                <li style="border-bottom: solid 1px rgba(255,255,255,0.2);"><a
                                            href="<?= site_url('home/funcionarios'); ?>">PDIs - Planos Desenv.
                                        Individuais</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </li>
                <?php endif; ?>

                <?php if (in_array($this->session->userdata('tipo'), array('selecionador'))) : ?>
                    <?php

                    ?>
                    <!--<li>
                        <a href="javascript:void(0);" data-toggle="modal" data-target="#modal-ajuda">
                            <i class="fa fa-question-circle"></i>
                            <span>Ajuda</span>
                        </a>
                    </li>-->
                    <?php if (isset($hash_acesso['SEL']) and in_array($usuariox->nivel_acesso, array(0, 1, 4, 7, 8, 9, 10, 18, 19)) or $usuariox->depto == 'Gestão de Pessoas'): ?>
                        <li class="sub-menu">
                            <a href="javascript:;" class="active">
                                <i class="fa fa-user-plus"></i>
                                <span>Gestão Processos Seletivos</span>
                            </a>
                            <?php if ($this->session->userdata('tipo') == 'selecionador'): ?>

                                <ul class="sub">
                                    <?php if (in_array('100', $hash_acesso['SEL'])): ?>
                                        <li><a href="<?= site_url('recrutamento_modelos'); ?>">Modelos de Testes
                                                Online</a>
                                        </li>
                                    <?php endif; ?>
                                    <?php if (in_array('101', $hash_acesso['SEL'])): ?>
                                        <li><a href="<?= site_url('requisicao_pessoal_emails'); ?>">E-mails - De
                                                Apoio</a>
                                        </li>
                                    <?php endif; ?>
                                    <?php if (in_array('102', $hash_acesso['SEL'])): ?>
                                        <li><a href="<?= site_url('recrutamento_candidatos'); ?>">Banco de
                                                Candidatos</a>
                                        </li>
                                    <?php endif; ?>
                                    <?php if (in_array('103', $hash_acesso['SEL'])): ?>
                                        <li><a href="<?= site_url('gestao_vagas'); ?>">Gerenciar Vagas
                                                Publicadas</a>
                                        </li>
                                    <?php endif; ?>
                                    <?php if (in_array('104', $hash_acesso['SEL'])): ?>
                                        <li><a href="<?= site_url('vagas'); ?>" target="_blank">Visualizar Vagas
                                                Publicadas</a>
                                        </li>
                                    <?php endif; ?>
                                    <?php if (in_array('105', $hash_acesso['SEL'])): ?>
                                        <li><a href="<?= site_url('requisicao_pessoal_fontes'); ?>">Gerenciar
                                                fontes/aprovadores</a>
                                        </li>
                                    <?php endif; ?>
                                    <?php if (in_array('106', $hash_acesso['SEL'])): ?>
                                        <li><a href="<?= site_url('requisicao_pessoal_candidatos'); ?>">Relatório
                                                de Gestão</a>
                                        </li>
                                    <?php endif; ?>
                                    <?php if (in_array('107', $hash_acesso['SEL'])): ?>
                                        <li><a href="<?= site_url('requisicao_pessoal_estagios'); ?>">Texto
                                                e-mails apoio</a>
                                        </li>
                                    <?php endif; ?>
                                </ul>

                            <?php else: ?>

                                <ul class="sub">
                                    <?php if (in_array('100', $hash_acesso['SEL'])): ?>
                                        <li><a href="<?= site_url('recrutamento_modelos'); ?>">Modelos de Testes
                                                Online</a>
                                        </li>
                                    <?php endif; ?>
                                    <?php if (in_array('102', $hash_acesso['SEL'])): ?>
                                        <li style="border-bottom: solid 1px rgba(255,255,255,0.2);"><a
                                                    href="<?= site_url('recrutamento_candidatos'); ?>">Banco de
                                                Candidatos</a>
                                        </li>
                                    <?php endif; ?>
                                    <?php if (in_array('108', $hash_acesso['SEL']) and $usuariox->depto != 'Gestão de Pessoas'): ?>
                                        <li><a href="<?= site_url('recrutamento_presencial_cargos'); ?>">Processos
                                                Seletivos</a>
                                        </li>
                                    <?php endif; ?>
                                    <?php if (in_array('105', $hash_acesso['SEL'])): ?>
                                        <li><a href="<?= site_url('requisicao_pessoal_fontes'); ?>">Gerenciar
                                                fontes/aprovadores</a>
                                        </li>
                                    <?php endif; ?>
                                </ul>

                            <?php endif; ?>
                        </li>
                    <?php endif; ?>

                    <?php if (isset($hash_acesso['RP'])): ?>
                        <li>
                            <a href="<?= site_url('requisicao_pessoal'); ?>"<?php echo($this->uri->rsegment(2) == 'requisicao_pessoal' ? 'class="active"' : ''); ?>>
                                <i class="glyphicon glyphicon-briefcase"> </i>
                                <span>Requisições de Pessoal</span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if (isset($hash_acesso['APP']) and in_array('17', $hash_acesso['APP'])): ?>
                        <li class="sub-menu">
                            <a href="javascript:;">
                                <i class="fa fa-graduation-cap"></i>
                                <span>Gestão de Treinamentos</span>
                            </a>
                            <ul class="sub">
                                <li<?php (in_array($this->uri->rsegment(2), array('')) ? ' class="active"' : ''); ?>>
                                    <a href="<?= site_url('ead/treinamento'); ?>">Meus treinamentos</a>
                                </li>
                                <?php if ($this->agent->is_mobile() == false): ?>
                                    <li<?php (in_array($this->uri->rsegment(2), array('disponiveis')) ? ' class="active"' : ''); ?>>
                                        <a href="<?= site_url('ead/cursos/disponiveis'); ?>">Treinamentos
                                            disponíveis</a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </li>
                    <?php endif; ?>

                <?php elseif (in_array($this->session->userdata('tipo'), array('candidato'))) : ?>
                    <li class="sub-menu">
                        <a href="javascript:;">
                            <i class="fa fa-graduation-cap"></i>
                            <span>Testes de Seleção</span>
                        </a>
                        <ul class="sub">
                            <li<?= (in_array($this->uri->rsegment(2), array('matematica')) ? ' class="active"' : ''); ?>>
                                <a href="<?= site_url('recrutamento/testes/matematica'); ?>">
                                    <i class="glyphicons glyphicons-calculator"></i>
                                    <span> Matemática</span>
                                </a>
                            </li>
                            <li<?= (in_array($this->uri->rsegment(2), array('raciocinio-logico')) ? ' class="active"' : ''); ?>>
                                <a href="<?= site_url('recrutamento/testes/raciocinio-logico'); ?>">
                                    <i class="fa fa-puzzle-piece"></i>
                                    <span>TestRaciocínio Lógico</span>
                                </a>
                            </li>
                            <li<?= (in_array($this->uri->rsegment(2), array('portugues')) ? ' class="active"' : ''); ?>>
                                <a href="<?= site_url('recrutamento/testes/portugues'); ?>">
                                    <i class="fa fa-language"></i>
                                    <span>Português</span>
                                </a>
                            </li>
                            <li<?= (in_array($this->uri->rsegment(2), array('lideranca')) ? ' class="active"' : ''); ?>>
                                <a href="<?= site_url('recrutamento/testes/lideranca'); ?>">
                                    <i class="glyphicons glyphicons-bullhorn"></i>
                                    <span>Liderança</span>
                                </a>
                            </li>
                            <li<?= (in_array($this->uri->rsegment(2), array('personalidade-eneagrama')) ? ' class="active"' : ''); ?>>
                                <a href="<?= site_url('recrutamento/testes/personalidade-eneagrama'); ?>">
                                    <i class="glyphicons glyphicons-tie"></i>
                                    <span>Personalidade - Eneagrama</span>
                                </a>
                            </li>
                            <li<?= (in_array($this->uri->rsegment(2), array('personalidade-jung')) ? ' class="active"' : ''); ?>>
                                <a href="<?= site_url('recrutamento/testes/personalidade-jung'); ?>">
                                    <i class="glyphicons glyphicons-tie"></i>
                                    <span>Personalidade - Jung</span>
                                </a>
                            </li>
                            <li<?= (in_array($this->uri->rsegment(2), array('personalidade-lifo')) ? ' class="active"' : ''); ?>>
                                <a href="<?= site_url('recrutamento/testes/personalidade-lifo'); ?>">
                                    <i class="glyphicons glyphicons-tie"></i>
                                    <span>Personalidade - Estilos LIFO</span>
                                </a>
                            </li>
                            <li<?= (in_array($this->uri->rsegment(2), array('digitacao')) ? ' class="active"' : ''); ?>>
                                <a href="<?= site_url('recrutamento/testes/digitacao'); ?>">
                                    <i class="fa fa-keyboard-o"></i>
                                    <span>Digitação</span>
                                </a>
                            </li>
                            <!--<li<? /*= (in_array($this->uri->rsegment(2), array('interpretacao')) ? ' class="active"' : ''); */ ?>>
                                <a href="<?php /*echo site_url('recrutamento/testes/interpretacao'); */ ?>">
                                    <i class="fa fa-lightbulb-o"></i>
                                    <span>Testes de Interpretação</span>
                                </a>
                            </li>-->
                            <li<?= (in_array($this->uri->rsegment(2), array('entrevista')) ? ' class="active"' : ''); ?>>
                                <a href="<?= site_url('recrutamento/testes/entrevista'); ?>">
                                    <i class="glyphicons glyphicons-nameplate"></i>
                                    <span>Entrevista por Competências</span>
                                </a>
                            </li>
                            <li<?= (in_array($this->uri->rsegment(2), array('preferencias')) ? ' class="active"' : ''); ?>>
                                <a href="<?= site_url('recrutamento/testes/preferencias'); ?>">
                                    <i class="fa fa-universal-access"></i>
                                    <span>Entrevista por Preferências</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li>
                        <a href="<?= site_url('candidato_vagas'); ?>"
                           class="<?= (in_array($this->uri->rsegment(2), array('candidato_vagas')) ? 'active' : ''); ?>">
                            <i class="fa fa-briefcase"></i>
                            <span>Painel de Vagas</span>
                        </a>
                    </li>

                    <li>
                        <a href="<?= site_url('recrutamento_candidatos/meu_perfil'); ?>"
                           class="<?= (in_array($this->uri->rsegment(3), array('meu_perfil')) ? 'active' : ''); ?>">
                            <i class="fa fa-user-circle-o"></i>
                            <span>Meu Dados Cadastrais</span>
                        </a>
                    </li>

                    <li>
                        <a href="<?= site_url('candidato/processos_seletivos'); ?>"
                            class="<?= (in_array($this->uri->rsegment(2), ['', 'processos_seletivos']) ? 'active' : ''); ?>">
                            <i class="fa fa-calendar"></i>
                            <span>Meus Processos Seletivos</span>
                        </a>
                    </li>

                    <li>
                        <a href="<?= site_url('home/sair'); ?>"
                        class="<?= (in_array($this->uri->rsegment(2), ['', 'sair']) ? 'active' : ''); ?>">
                            <i class="fa fa-sign-out"></i>
                            <span>Sair</span>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if ($this->session->userdata('tipo') == 'selecionador'): ?>
                    <?php if (isset($hash_acesso['APP']) and in_array('22', $hash_acesso['APP']) and !in_array($this->session->userdata('nivel'), [4, 14, 16])): ?>
                        <li>
                            <a href="<?= site_url('facilities/ordens_servico'); ?>">
                                <i class="fa fa-sticky-note-o"></i>
                                <span>Gerenciar Ordens de Serviço</span>
                            </a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>

            </ul>
        </div>

        <!-- sidebar menu end-->

    </div>
</aside>

<!--sidebar end-->
