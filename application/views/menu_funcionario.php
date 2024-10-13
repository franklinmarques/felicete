<?php
$uri = $this->uri->rsegment(2);
$toggleMenu = ($uri === 'acessarcurso' or
    $this->uri->rsegment(1) == 'gestao_medicoes' or
    $this->session->flashdata('recolher_menu') or
    $this->session->userdata('nivel') == NIVEL_ACESSO_PACIENTE) ? 'hide-left-bar' : '';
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
                <?php if (isset($hash_acesso['GFE'])): ?>
                    <li class="sub-menu">
                        <a href="javascript:;"<?php echo(in_array($this->uri->rsegment(1), array('icom/sessoes_libras')) ? ' class="active"' : ''); ?>>
                            <i class="fa fa-history"></i>
                            <span>Gestão Administrativa</span>
                        </a>
                        <ul class="sub">
                            <?php if (isset($hash_acesso['GFE']) and in_array('131', $hash_acesso['GFE'])): ?>
                                <li<?php echo($this->uri->uri_string(1) === 'sessoes_libras' ? ' class="active"' : ''); ?>>
                                    <a href="<?= site_url('icom/sessoes_libras'); ?>">Gerenciar eventos</a>
                                </li>
                            <?php endif; ?>
                            <?php if (isset($hash_acesso['GFE']) and in_array('132', $hash_acesso['GFE'])): ?>
                                <li>
                                    <a href="<?= site_url('icom/produtos'); ?>">Gerenciar produtos</a>
                                </li>
                            <?php endif; ?>
                            <?php if (isset($hash_acesso['GFE']) and in_array('133', $hash_acesso['GFE'])): ?>
                                <li>
                                    <a href="<?= site_url('icom/clientes'); ?>">Gerenciar pacientes</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </li>
                <?php endif; ?>
                <li>
                    <a href="<?= site_url('home'); ?>"
                       class="<?= (in_array($this->uri->rsegment(2), array('', 'home')) ? 'active' : ''); ?>">
                        <i class="fa fa-home"></i>
                        <span>Agenda de atendimentos</span>
                    </a>
                </li>
                <!--<li>
                    <a href="javascript:void(0);" data-toggle="modal" data-target="#modal-ajuda">
                        <i class="fa fa-question-circle"></i>
                        <span>Ajuda</span>
                    </a>
                </li>-->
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

                <?php if (isset($hash_acesso['APP']) and in_array('12', $hash_acesso['APP']) and in_array($this->session->userdata('nivel'), [7, 8, 9, 18])): ?>
                    <li class="sub-menu">
                        <a href="javascript:void(0);"
                            <?= (in_array($this->uri->rsegment(2), array('estruturas', 'cargo_funcao')) ? ' class="active"' : ''); ?>>
                            <i class="fa fa-industry"> </i>
                            <span>Estrutura Organizacional</span>
                        </a>
                        <ul class="sub">
                            <li class="<?php echo(in_array($this->uri->rsegment(2), array('estruturas')) ? 'active' : ''); ?>">
                                <a href="<?= site_url('estruturas'); ?>">Gerenciar Estruturas</a>
                            </li>
                            <li class="<?php echo(in_array($this->uri->rsegment(2), array('cargo_funcao')) ? 'active' : ''); ?>">
                                <a href="<?= site_url('cargo_funcao'); ?>">Gerenciar Cargos/Funções</a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>

                <?php if (isset($hash_acesso['JOBD'])): ?>
                    <li class="sub-menu">
                        <a href="javascript:void(0);"
                            <?= (in_array($this->uri->rsegment(2), array('job_descriptor')) ? ' class="active"' : ''); ?>>
                            <i class="glyphicons glyphicons-nameplate"> </i>
                            <span>Job Descriptor</span>
                        </a>
                        <ul class="sub">
                            <?php if (in_array('131', $hash_acesso['JOBD'])): ?>
                                <li>
                                    <a href="<?= site_url('job_descriptor'); ?>">Gerenciar Descritivos</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array('132', $hash_acesso['JOBD'])): ?>
                                <li>
                                    <a href="<?= site_url('job_descriptor_respondentes'); ?>">Job Descriptor
                                        Respondente</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </li>
                <?php endif; ?>

                <?php if (isset($hash_acesso['FNC']) and in_array($this->session->userdata('nivel'), [7, 8, 9, 18])): ?>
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
                                <li class="<?= (in_array($this->uri->rsegment(1), array('importacao_funcionarios')) ? 'active' : ''); ?>">
                                    <a href="<?= site_url('importacao_funcionarios'); ?>">Importar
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

                <?php /*if (isset($hash_acesso['APP']) and in_array('14', $hash_acesso['APP']) and in_array($this->session->userdata('nivel'), [7, 8, 9, 18])): */ ?><!--
                    <li class="sub-menu">
                        <a href="javascript:void(0);"
                            <? /*= (in_array($this->uri->rsegment(2), array('home', 'funcionarios', 'cursosfuncionario', 'novocursofuncionario', 'novofuncionario', 'editarfuncionario')) ? ' class="active"' : ''); */ ?>>
                            <i class="fa fa-users"></i>
                            <span>Gestão de Pessoas</span>
                        </a>
                        <ul class="sub">
                            <li class="<? /*= (in_array($this->uri->rsegment(2), array('novofuncionario')) ? 'active' : ''); */ ?>">
                                <a href="<?php /*echo site_url('funcionario/novo'); */ ?>">Adicionar colaborador (CLT/PJ)</a>
                            </li>
                            <li class="<? /*= (in_array($this->uri->rsegment(2), array('funcionarios', 'cursosfuncionario', 'novocursofuncionario', 'editarfuncionario')) ? 'active' : ''); */ ?>">
                                <a href="<?php /*echo site_url('home/funcionarios1'); */ ?>">Gerenciar colaboradores
                                    (CLT/PJ)</a>
                            </li>
                            <li class="<? /*= (in_array($this->uri->rsegment(1), array('importacao_funcionarios')) ? 'active' : ''); */ ?>">
                                <a href="<?php /*echo site_url('importacao_funcionarios'); */ ?>">Importar
                                    colaboradores (CLT)</a>
                            </li>
                            <li style="border-bottom: solid 1px rgba(255,255,255,0.2);">
                                <a href="<?php /*echo site_url('gestao_de_pessoal'); */ ?>">Relatórios de Gestão GP</a>
                            </li>

                            <li>
                                <a href="<?php /*echo site_url('exames_periodicos'); */ ?>">Relatório de Exames Periódicos</a>
                            </li>
                            <li>
                                <a href="<?php /*echo site_url('usuario_afastamentos'); */ ?>">Relatório de Afastamentos</a>
                            </li>
                            <li>
                                <a href="<?php /*echo site_url('usuario_demissoes'); */ ?>">Relatório de Demissões</a>
                            </li>
                            <li>
                                <a href="<?php /*echo site_url('funcionario/aniversariantes'); */ ?>">Lista de
                                    Aniversariantes</a>
                            </li>
                            <li <? /*= (in_array($this->uri->rsegment(2), array('status')) ? ' class="active"' : ''); */ ?>>
                                <a href="<?php /*echo site_url('ead/funcionarios'); */ ?>">Gerenciar alocação
                                    treinamentos</a>
                            </li>
                            <li><a href="<?php /*echo site_url('avaliacaoexp_avaliados/status/2'); */ ?>">Status Avaliações
                                    Experiência</a></li>
                            <li style="border-bottom: solid 1px rgba(255,255,255,0.2);"><a
                                        href="<?php /*echo site_url('avaliacaoexp_avaliados/status/1'); */ ?>">Status
                                    Avaliações
                                    Periódicas</a></li>

                            <li style="border-bottom: solid 1px rgba(255,255,255,0.2);"><a
                                        href="<?php /*echo site_url('home/funcionarios'); */ ?>">PDIs - Planos Desenv.
                                    Individuais</a></li>
                        </ul>
                    </li>
                --><?php /*endif; */ ?>

                <?php

                if (isset($hash_acesso['SEL']) and (in_array($usuariox->nivel_acesso, array(0, 1, 4, 7, 8, 9, 10, 18, 19)) or $usuariox->depto == 'Gestão de Pessoas')): ?>
                    <li class="sub-menu">
                        <a href="javascript:;" class="active">
                            <i class="fa fa-user-plus"></i>
                            <span>Gestão Processos Seletivos</span>
                        </a>
                        <ul class="sub">
                            <?php if (in_array($this->session->userdata('nivel'), [4, 7, 8, 18])): ?>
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
                                    <li><a href="<?= site_url('requisicao_pessoal_candidatos'); ?>">Relatório de
                                            Gestão</a>
                                    </li>
                                <?php endif; ?>
                                <?php if (in_array('107', $hash_acesso['SEL'])): ?>
                                    <li><a href="<?= site_url('requisicao_pessoal_estagios'); ?>">Texto e-mails
                                            apoio</a>
                                    </li>
                                <?php endif; ?>
                            <?php endif; ?>
                        </ul>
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

                <?php if (isset($hash_acesso['APP']) and in_array('18', $hash_acesso['APP'])): ?>
                    <li class="sub-menu">
                        <a href="javascript:void(0);">
                            <i class="fa fa-files-o"></i>
                            <span>Gestão de Documentos</span>
                        </a>
                        <ul class="sub">
                            <li>
                                <a href="<?= site_url('documentos/organizacao/gerenciar'); ?>"
                                    <?= (in_array($this->uri->rsegment(1), array('documentos')) && in_array($this->uri->rsegment(2), array('organizacao')) && in_array($this->uri->rsegment(3), array('gerenciar')) ? ' class="active"' : ''); ?>>
                                    Documentos Organizacionais
                                </a>
                            </li>
                            <li>
                                <a href="<?= site_url('documentos/colaborador/gerenciar/' . $this->session->userdata('id')); ?>"
                                    <?= (in_array($this->uri->rsegment(1), array('documentos')) && in_array($this->uri->rsegment(2), array('colaborador')) && in_array($this->uri->rsegment(3), array('gerenciar')) ? ' class="active"' : ''); ?>>
                                    Meus Documentos
                                </a>
                            </li>
                        </ul>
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
                                <?php /*if ($this->session->userdata('nivel') != '4'): */ ?><!--
                                <li<? /*= (in_array($this->uri->rsegment(2), array('status')) ? ' class="active"' : ''); */ ?>>
                                    <a href="<?php /*echo site_url('ead/funcionarios'); */ ?>">Gerenciar alocação
                                        treinamentos</a>
                                </li>
                            --><?php /*endif; */ ?>
                            <?php endif; ?>
                        </ul>
                    </li>
                <?php endif; ?>
                <!--<li<? /*= (in_array($this->uri->rsegment(2), array('entrada')) ? ' class="active"' : ''); */ ?>>
                    <a href="<?php /*echo site_url('email/entrada'); */ ?>">
                        <i class="fa fa-envelope"></i>
                        <span>Mensagens</span>
                    </a>
                </li>-->


                <?php if (isset($hash_acesso['ASS'])): ?>
                    <li class="sub-menu">
                        <a href="javascript:void(0);"
                            <?= (in_array($this->uri->rsegment(2), array('home', 'funcionarios', 'cursosfuncionario', 'novocursofuncionario', 'novofuncionario', 'editarfuncionario')) ? ' class="active"' : ''); ?>>
                            <i class="glyphicons glyphicons-charts"> </i>
                            <span>Ferramentas de Assessment</span>
                        </a>
                        <ul class="sub">
                            <?php if (in_array('190', $hash_acesso['ASS'])): ?>
                                <li>
                                    <a href="<?= site_url('pesquisa_lifo'); ?>">Personalidade - LIFO</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array('191', $hash_acesso['ASS'])): ?>
                                <li>
                                    <a href="<?= site_url('pesquisa_jung'); ?>">Personalidade - Jung</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array('192', $hash_acesso['ASS'])): ?>
                                <li>
                                    <a href="<?= site_url('pesquisa_eneagrama'); ?>">Personalidade -
                                        Eneagrama</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array('193', $hash_acesso['ASS'])): ?>
                                <li>
                                    <a href="<?= site_url('home/manutencao'); ?>">Potencial - NineBox</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </li>
                <?php endif; ?>

                <?php if (isset($hash_acesso['DES'])): ?>
                    <li class="sub-menu">
                        <a href="javascript:;">
                            <i class="fa fa-institution"></i>
                            <span>Gestão de Desempenho</span>
                        </a>
                        <ul class="sub">
                            <?php if (in_array('180', $hash_acesso['DES'])): ?>
                                <li>
                                    <a href="<?= site_url('competencias/cargos'); ?>">Mapeamento de
                                        Competências</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array('181', $hash_acesso['DES'])): ?>
                                <li>
                                    <a href="<?= site_url('competencias/avaliacao'); ?>">Avaliações por
                                        Competências</a>
                                </li>

                            <?php endif; ?>
                            <?php if (in_array('182', $hash_acesso['DES'])): ?>
                                <li>
                                    <a href="<?= site_url('avaliacaoexp_modelos'); ?>">Modelos de Avaliações</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array('183', $hash_acesso['DES'])): ?>
                                <li>
                                    <a href="<?= site_url('home/funcionarios'); ?>">Avaliações Período
                                        Experiência</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array('184', $hash_acesso['DES'])): ?>
                                <li style="border-bottom: solid 1px rgba(255,255,255,0.2);">
                                    <a href="<?= site_url('avaliacaoexp'); ?>">Avaliações Periódicas
                                        Desempenho</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array('200', $hash_acesso['DES'])): ?>
                                <li>
                                    <a href="<?= site_url('avaliacaoexp_avaliador/periodo'); ?>">Avaliação
                                        Período
                                        Experiência</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array('201', $hash_acesso['DES']) and in_array($this->session->userdata('nivel'), [7, 8, 9, 10, 11])): ?>
                                <li>
                                    <a href="<?= site_url('avaliacaoexp_avaliados/status/2'); ?>">Status
                                        Avaliações
                                        Experiência</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array('202', $hash_acesso['DES'])): ?>
                                <li>
                                    <a href="<?= site_url('avaliacaoexp_avaliador/avaliacoes_periodicas'); ?>">Avaliações
                                        Periódicas</a>
                                </li>

                            <?php endif; ?>
                            <?php if (in_array('203', $hash_acesso['DES'])): ?>
                                <li>
                                    <a href="<?= site_url('avaliacaoexp_avaliador/desempenho'); ?>">Avaliações de
                                        Desempenho</a>
                                </li>

                            <?php endif; ?>
                            <?php if (in_array('204', $hash_acesso['DES']) and in_array($this->session->userdata('nivel'), [7, 8, 9, 10, 11])): ?>
                                <li style="border-bottom: solid 1px rgba(255,255,255,0.2);">
                                    <a href="<?= site_url('avaliacaoexp_avaliados/status/1'); ?>">Status
                                        Avaliações
                                        Periódicas</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array('205', $hash_acesso['DES'])): ?>
                                <li>
                                    <a href="<?= site_url('competencias/avaliador'); ?>">Avaliação Por
                                        Competências</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </li>
                <?php endif; ?>

                <?php if (isset($hash_acesso['PES'])): ?>
                    <li class="sub-menu">
                        <a href="javascript:;">
                            <i class="fa fa-institution"></i>
                            <span>Gestão de Pesquisas</span>
                        </a>
                        <ul class="sub">
                            <?php if (in_array('210', $hash_acesso['PES'])): ?>
                                <li>
                                    <a href="<?= site_url('pesquisa_clima'); ?>">Clima Organizacional</a>
                                </li>
                            <?php endif; ?>
                            <!--<li>
                            <a href="<?php /*echo site_url('pesquisa_modelos/personalidade'); */ ?>">Personalidade -
                                Eneagrama</a>
                        </li>-->
                            <?php if (in_array('211', $hash_acesso['PES'])): ?>
                                <li>
                                    <a href="<?= site_url('pesquisa_perfil'); ?>">Perfil Profissional -
                                        Pessoal</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </li>
                <?php endif; ?>

                <?php if (isset($hash_acesso['FAC']) and in_array($this->session->userdata('nivel'), array(7, 8, 9, 10, 17, 18))): ?>
                    <li class="sub-menu">
                        <a href="javascript:;">
                            <i class="fa fa-institution"></i>
                            <span>Gestão de Facilities</span>
                        </a>
                        <ul class="sub">
                            <?php if (in_array(820, $hash_acesso['FAC']) or $this->session->userdata('nivel') == 17): ?>
                                <li>
                                    <a href="<?= site_url('facilities/empresas'); ?>">Itens de
                                        Vistoria/Manutenção</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array(821, $hash_acesso['FAC']) or in_array($this->session->userdata('nivel'), array(7, 8, 17, 18))): ?>
                                <li>
                                    <a href="<?= site_url('facilities/estruturas'); ?>">Cadastro
                                        Estrutural</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array(822, $hash_acesso['FAC']) or in_array($this->session->userdata('nivel'), array(7, 8, 17, 18))): ?>
                                <li>
                                    <a href="<?= site_url('facilities/modelos'); ?>">Modelos de
                                        Vistorias/Manutenções</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array(823, $hash_acesso['FAC']) or in_array($this->session->userdata('nivel'), array(7, 8, 17, 18))): ?>
                                <li>
                                    <a href="<?= site_url('facilities/vistorias'); ?>">Gerenciar
                                        Vistorias</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array(824, $hash_acesso['FAC']) or in_array($this->session->userdata('nivel'), array(7, 8, 17, 18))): ?>
                                <li>
                                    <a href="<?= site_url('facilities/manutencoes'); ?>">Gerenciar
                                        Manutenções</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array(825, $hash_acesso['FAC']) or $this->session->userdata('nivel') == 17): ?>
                                <li>
                                    <a href="<?= site_url('facilities/contas_mensais'); ?>">Contas Mensais
                                        Facilities</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array(826, $hash_acesso['FAC']) or in_array($this->session->userdata('nivel'), array(7, 8, 17, 18))): ?>
                                <li>
                                    <a href="<?= site_url('compras/fornecedores_prestadores'); ?>">Gerenciar
                                        fornecedores</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </li>
                <?php endif; ?>

                <?php if (isset($hash_acesso['ORC'])): ?>
                    <li class="sub-menu">
                        <a href="javascript:;">
                            <i class="fa fa-institution"></i>
                            <span>Gestão de Compras</span>
                        </a>
                        <ul class="sub">
                            <?php if (in_array(850, $hash_acesso['ORC'])): ?>
                                <li>
                                    <a href="<?= site_url('compras/fornecedores_prestadores'); ?>">Gerenciar
                                        fornecedores</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array(851, $hash_acesso['ORC'])): ?>
                                <li>
                                    <a href="<?= site_url('compras/orcamentos_entregas'); ?>">Gerenciar
                                        orçamentos/entregas</a>
                                </li>
                            <?php endif; ?>
                            <?php if (in_array(852, $hash_acesso['ORC'])): ?>
                                <li>
                                    <a href="<?= site_url('compras/requisicoes_orcamentos'); ?>">Requisições
                                        compras/orçamentos</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </li>
                <?php endif; ?>

                <?php if (isset($hash_acesso['APP']) and in_array('22', $hash_acesso['APP']) and !in_array($this->session->userdata('nivel'), [4, 14, 16])): ?>
                    <li>
                        <a href="<?= site_url('facilities/ordens_servico'); ?>">
                            <i class="fa fa-sticky-note-o"></i>
                            <span>Gestão de Ordens de Serviço</span>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (isset($hash_acesso['COM']) and in_array($this->session->userdata('nivel'), [0, 7, 8, 9, 10, 16, 18, 19])): ?>
                    <li class="sub-menu">
                        <a href="javascript:;">
                            <i class="fa fa-institution"></i>
                            <span>Gestão Comercial</span>
                        </a>
                        <ul class="sub">
                            <?php if (in_array(809, $hash_acesso['COM'])): ?>
                                <li><a href="<?= site_url('icom/produtos'); ?>">Gerenciar produtos</a></li>
                            <?php endif; ?>
                            <?php if (in_array(810, $hash_acesso['COM'])): ?>
                                <li><a href="<?= site_url('icom/clientes'); ?>">Gerenciar clientes</a></li>
                            <?php endif; ?>
                            <?php if (in_array(811, $hash_acesso['COM'])): ?>
                                <li><a href="<?= site_url('icom/propostas'); ?>">Gerenciar propostas</a></li>
                            <?php endif; ?>
                            <?php if (in_array(812, $hash_acesso['COM'])): ?>
                                <li><a href="<?= site_url('icom/contratos'); ?>">Gerenciar contratos</a></li>
                            <?php endif; ?>
                            <?php if (in_array(813, $hash_acesso['COM'])): ?>
                                <li><a href="<?= site_url('manutencao'); ?>">Modelos de propostas</a></li>
                            <?php endif; ?>
                            <?php if (in_array(814, $hash_acesso['COM'])): ?>
                                <li><a href="<?= site_url('icom/recursos_apoio_cml'); ?>">Portal ICOM</a></li>
                            <?php endif; ?>
                        </ul>
                    </li>
                <?php endif; ?>

                <!-- coordenador, gerente, diretor e presidente -->
                <?php if (isset($hash_acesso['RG']) and in_array($this->session->userdata('nivel'), [7, 8, 9, 18])): ?>
                    <!--					--><?php //if (isset($hash_acesso['RG'])): ?>
                    <li>
                        <a href="<?= site_url('relatorios_gestao'); ?>">
                            <i class="glyphicons glyphicons-list"> </i>
                            <span>Relatórios de Gestão</span>
                        </a>
                    </li>
                    <!--					--><?php //endif; ?>
                <?php endif; ?>

                <!-- coordenador, gerente, diretor, supervisor e presidente -->
                <?php if (isset($hash_acesso['APP']) and in_array('24', $hash_acesso['APP']) and in_array($this->session->userdata('nivel'), [7, 8, 9, 10, 18])): ?>
                    <li>
                        <a href="<?= site_url('pj/colaboradores'); ?>">
                            <i class="fa fa-user-plus"> </i>
                            <span>Gestão de PJs</span>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (in_array($this->uri->rsegment(2), array('acessarcurso'))): ?>
                    <li class="sub-menu" id="menu-curso">
                        <a href="javascript:;"
                            <?= (in_array($this->uri->rsegment(2), array('acessarcurso')) ? ' class="active"' : ''); ?>>
                            <i class="fa fa-book"></i>
                            <span><?= $curso->curso; ?></span>
                        </a>
                        <ul class="sub">
                            <?php foreach ($paginas->result() as $p => $rowpagina): ?>
                                <li <?= (in_array($p, array($this->uri->rsegment(4))) ? ' class="active"' : ''); ?>>
                                    <a target="_blank"
                                       href="<?= site_url('home/acessarcurso/' . $this->uri->rsegment(3) . '/' . $p); ?>">
                                        <?= $rowpagina->titulo; ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                <?php endif; ?>


                <?php if ($this->session->userdata('empresa') == 78): ?>
                    <?php if (isset($hash_acesso['ST'])): ?>
                        <li class="sub-menu">
                            <a href="javascript:;"<?php echo(in_array($this->uri->rsegment(1), array('apontamento')) ? ' class="active"' : ''); ?>>
                                <i class="fa fa-history"></i>
                                <span>Gestão Operacional ST</span>
                            </a>
                            <ul class="sub">
                                <?php /*if (in_array(401, $hash_acesso['ST'])): */ ?><!--
                                    <li>
                                        <a href="<?php /*echo site_url('manutencao'); */ ?>">Gestão de Contratos</a>
                                    </li>
                                --><?php /*endif; */ ?>
                                <?php if (in_array(410, $hash_acesso['ST'])): ?>
                                    <li>
                                        <a href="<?= site_url('st/apontamento'); ?>">Gerenciar apontamentos</a>
                                    </li>
                                    <!--<li><a href="<?php /*echo site_url('requisicao_pessoal/st'); */ ?>">Requisição de
                                            pessoal</a>
                                    </li>-->
                                <?php endif; ?>
                            </ul>
                        </li>
                    <?php endif; ?>

                    <?php if (isset($hash_acesso['CD'])): ?>
                        <li class="sub-menu">
                            <a href="javascript:;"<?php echo(in_array($this->uri->rsegment(1), array('apontamento')) ? ' class="active"' : ''); ?>>
                                <i class="fa fa-history"></i>
                                <span>Gestão Operacional CD</span>
                            </a>
                            <ul class="sub">
                                <?php if (in_array(610, $hash_acesso['CD'])): ?>
                                    <li>
                                        <a href="<?= site_url('cd/apontamento'); ?>">Gerenciar
                                            apontamentos</a>
                                    </li>
                                    <!--<li><a href="<?php /*echo site_url('requisicao_pessoal/cd'); */ ?>">Requisição de
                                            pessoal</a>
                                    </li>-->
                                <?php endif; ?>
                            </ul>
                        </li>
                    <?php endif; ?>

                    <?php if (isset($hash_acesso['EI'])): ?>
                        <li class="sub-menu">
                            <a href="javascript:;"<?php echo(in_array($this->uri->rsegment(1), array('apontamento')) ? ' class="active"' : ''); ?>>
                                <i class="fa fa-history"></i>
                                <span>Gestão Operacional EI</span>
                            </a>
                            <ul class="sub">
                                <?php if (in_array(710, $hash_acesso['EI'])): ?>
                                    <li>
                                        <a href="<?= site_url('ei/apontamento'); ?>">Gerenciar
                                            apontamentos</a>
                                    </li>
                                    <li><a href="<?= site_url('requisicao_pessoal/ei'); ?>">Requisição de
                                            pessoal</a>
                                    </li>
                                <?php endif; ?>
                                <?php if (in_array(711, $hash_acesso['EI'])): ?>
                                    <li>
                                        <a href="<?= site_url('ei/medicao_livro_ata'); ?>">Painel prestadores</a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </li>
                    <?php endif; ?>

                    <?php /*if ($this->session->userdata('tipo') == 'funcionario' and $usuariox->depto == 'Educação Inclusiva'): */ ?><!--
                        <li>
                            <a href="<?php /*echo site_url('ei/medicao_livro_ata'); */ ?>">
                                <i class="fa fa-history"></i>
                                <span>Gestão Operacional EI</span>
                            </a>
                        </li>
                    --><?php /*endif; */ ?>

                    <?php if (isset($hash_acesso['PAPD'])): ?>
                        <li class="sub-menu">
                            <a href="javascript:;"<?php echo(in_array($this->uri->rsegment(1), array('apontamento')) ? ' class="active"' : ''); ?>>
                                <i class="fa fa-hospital-o"></i>
                                <span>Gestão Operacional PAPD</span>
                            </a>
                            <ul class="sub">
                                <?php if (in_array(510, $hash_acesso['PAPD'])): ?>
                                    <li<?php echo($this->uri->ruri_string() == 'papd/atendimento' ? ' class="active"' : ''); ?>>
                                        <a href="<?= site_url('papd/atendimento'); ?>">Gerenciar Meus
                                            Atendimentos</a>
                                    </li>
                                <?php endif; ?>
                                <?php if (in_array(501, $hash_acesso['PAPD'])): ?>
                                    <li<?php echo($this->uri->ruri_string() == 'papd/pacientes' ? ' class="active"' : ''); ?>>
                                        <a href="<?= site_url('papd/pacientes'); ?>">Gerenciar Pacientes</a>
                                    </li>
                                <?php endif; ?>
                                <?php if (in_array(502, $hash_acesso['PAPD'])): ?>
                                    <li<?php echo($this->uri->ruri_string() == 'papd/atividades_deficiencias' ? ' class="active"' : ''); ?>>
                                        <a href="<?= site_url('papd/atividades_deficiencias'); ?>">Gerenciar
                                            Atividades/Deficiências</a>
                                    </li>
                                <?php endif; ?>
                                <?php if (in_array(503, $hash_acesso['PAPD'])): ?>
                                    <li<?php echo($this->uri->ruri_string() == 'papd/relatorios/medicao_mensal' ? ' class="active"' : ''); ?>>
                                        <a href="<?= site_url('papd/relatorios/medicao_mensal'); ?>">Relatório
                                            de
                                            medição
                                            (individual)</a>
                                    </li>
                                    <li<?php echo($this->uri->ruri_string() == 'papd/relatorios/medicao_consolidada' ? ' class="active"' : ''); ?>>
                                        <a href="<?= site_url('papd/relatorios/medicao_consolidada'); ?>">Relatório
                                            de medição
                                            (equipe)</a>
                                    </li>
                                    <li<?php echo($this->uri->ruri_string() == 'papd/relatorios/medicao_anual' ? ' class="active"' : ''); ?>>
                                        <a href="<?= site_url('papd/relatorios/medicao_anual'); ?>">Relatório
                                            de
                                            medição
                                            (consolidado)</a>
                                    </li>
                                <?php endif; ?>
                                <?php if (in_array(504, $hash_acesso['PAPD'])): ?>
                                    <li><a href="<?= site_url('requisicao_pessoal/papd'); ?>">Gerenciar
                                            Requisição de Pessoal</a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </li>
                    <?php endif; ?>
                    <?php if (isset($hash_acesso['LIBRAS'])): ?>
                        <li class="sub-menu">
                            <a href="javascript:;"<?php echo(in_array($this->uri->rsegment(1), array('sessoes_libras')) ? ' class="active"' : ''); ?>>
                                <i class="fa fa-history"></i>
                                <span>Gestão Operacional Libras</span>
                            </a>
                            <ul class="sub">
                                <li><a href="<?= site_url('icom/sessoes_libras'); ?>">Gerenciar eventos</a></li>
                                <li>
                                    <a href="<?= site_url('icom/produtos'); ?>">Gerenciar produtos</a>
                                </li>
                                <li>
                                    <a href="<?= site_url('icom/clientes'); ?>">Gerenciar clientes</a>
                                </li>
                            </ul>
                        </li>
                    <?php endif; ?>
                    <?php if (isset($hash_acesso['ICOM'])): ?>
                        <li class="sub-menu">
                            <a href="javascript:;"<?php echo(in_array($this->uri->rsegment(1), ['apontamento', 'recursos_apoio_sp', 'recursos_apoio_op']) ? ' class="active"' : ''); ?>>
                                <i class="fa fa-history"></i>
                                <span>Gestão Operacional ICOM</span>
                            </a>
                            <ul class="sub">
                                <?php if (in_array('805', $hash_acesso['ICOM'])): ?>
                                    <li<?php echo($this->uri->uri_string() === 'icom/apontamento' ? ' class="active"' : ''); ?>>
                                        <a href="<?= site_url('icom/apontamento'); ?>">Gerenciar apontamentos</a>
                                    </li>
                                <?php endif; ?>
                                <?php if (in_array('806', $hash_acesso['ICOM'])): ?>
                                    <li>
                                        <a href="<?= site_url('requisicao_pessoal/icom'); ?>">Requisição de
                                            pessoal</a>
                                    </li>
                                <?php endif; ?>
                                <?php if (in_array('807', $hash_acesso['ICOM'])): ?>
                                    <li<?php echo($this->uri->uri_string() === 'icom/recursos_apoio_sp' ? ' class="active"' : ''); ?>>
                                        <a href="<?= site_url('icom/recursos_apoio_sp'); ?>">Portal ICOM SP
                                            SP</a>
                                    </li>
                                <?php endif; ?>
                                <?php if (in_array('808', $hash_acesso['ICOM'])): ?>
                                    <li<?php echo($this->uri->uri_string() === 'icom/recursos_apoio_op' ? ' class="active"' : ''); ?>>
                                        <a href="<?= site_url('icom/recursos_apoio_op'); ?>">Portal ICOM OP
                                            OP</a>
                                    </li>
                                <?php endif; ?>
                                <?php if (in_array('809', $hash_acesso['ICOM'])): ?>
                                    <li<?php echo($this->uri->uri_string() === 'icom/dimensoes_avaliacao' ? ' class="active"' : ''); ?>>
                                        <a href="<?= site_url('icom/dimensoes_avaliacao'); ?>">Config. Pesos</a>
                                    </li>
                                <?php endif; ?>
                                <?php if (in_array('810', $hash_acesso['ICOM'])): ?>
                                    <li<?php echo($this->uri->uri_string() === 'icom/parametros_comportamentais' ? ' class="active"' : ''); ?>>
                                        <a href="<?= site_url('icom/parametros_comportamentais'); ?>">Config. Parâmetros
                                            Comportamentais</a>
                                    </li>
                                <?php endif; ?>
                                <?php if (in_array('811', $hash_acesso['ICOM'])): ?>
                                    <li<?php echo($this->uri->uri_string() === 'icom/parametros_qualificativos' ? ' class="active"' : ''); ?>>
                                        <a href="<?= site_url('icom/parametros_qualificativos'); ?>">Config. Parâmetros
                                            Qualificativos</a>
                                    </li>
                                <?php endif; ?>
                                <?php if (in_array('812', $hash_acesso['ICOM'])): ?>
                                    <li<?php echo($this->uri->uri_string() === 'icom/parametros_quantitativos' ? ' class="active"' : ''); ?>>
                                        <a href="<?= site_url('icom/parametros_quantitativos'); ?>">Config. Parâmetros
                                            Quantitativos</a>
                                    </li>
                                <?php endif; ?>
                                <?php if ($this->session->userdata('tipo') == 'funcionario' and $usuariox->depto == 'ICOM'): ?>
                                    <li<?php echo($this->uri->uri_string() === 'icom/medicao_notas' ? ' class="active"' : ''); ?>>
                                        <a href="<?= site_url('icom/medicao_notas'); ?>">Medição/Notas</a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>


                <?php if (in_array($this->session->userdata('nivel'), array(7, 8, 18))): ?>
                    <li class="sub-menu">
                        <a href="javascript:;"<?php echo(in_array($this->uri->rsegment(1), array('backup', 'log_usuarios', 'paginas_visitadas')) ? ' class="active"' : ''); ?>>
                            <i class="fa fa-server"></i>
                            <span>Gestão da Plataforma</span>
                        </a>
                        <ul class="sub">
                            <!--                            <li>-->
                            <!--                                <a href="-->
                            <?php //echo site_url('backup'); ?><!--">Backup/Restore de DBase</a>-->
                            <!--                            </li>-->
                            <li>
                                <a href="<?= site_url('log_usuarios'); ?>">Log de usuários</a>
                            </li>
                            <li>
                                <a href="<?= site_url('paginas_visitadas'); ?>">Páginas visitadas</a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>

            </ul>
        </div>

        <!-- sidebar menu end-->

    </div>
</aside>

<!--sidebar end-->
