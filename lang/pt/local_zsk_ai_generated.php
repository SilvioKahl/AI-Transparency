<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * English language strings for local_zsk_ai_generated.
 *
 * @package    local_zsk_ai_generated
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Rotulagem ZSK AI para cursos';
$string['admin_category'] = 'Rotulagem ZSK AI para cursos';
$string['settings'] = 'Configurações';
$string['settings_intro'] = 'Marque cursos e atividades individuais que contenham conteúdo gerado por IA nas páginas dos cursos, nas páginas de atividades e nas listas de cursos.';
$string['settings_heading'] = 'Rotulagem de IA para cursos';
$string['settings_enabled'] = 'Ativar rotulagem de IA';
$string['settings_enabled_desc'] = 'Permite marcar cursos e atividades individuais como gerados por IA e mostra um selo nas páginas relevantes e nas listas de cursos.';
$string['settings_badgelabel'] = 'Texto do selo';
$string['settings_badgelabel_info'] = 'O rótulo do emblema é retirado dos pacotes de idiomas do plugin (string <code>badge_default</code>) e segue o idioma de exibição do usuário. Personalize-o em <strong>Administração do site → Idioma → Personalização do idioma</strong>: componente <code>local_zsk_ai_generated</code>, identificador de string <code>badge_default</code>. Isso pode ser dimensionado para qualquer número de idiomas instalados sem campos extras nessas configurações.';
$string['settings_badgepartial'] = 'Selo para rotulagem parcial de IA';
$string['settings_badgepartial_desc'] = 'Mostra o selo nos blocos do curso quando apenas atividades individuais (não o curso inteiro) são marcadas como geradas por IA.';
$string['badge_default'] = 'IA gerada';
$string['badge_tooltip'] = 'Algumas partes deste curso foram criadas com suporte de IA. Pode ser o esboço, uma imagem ou parte do texto.';
$string['activity_badge_tooltip'] = 'Esta atividade ou material foi criado com suporte de IA.';
$string['form_heading'] = 'Rotulagem de IA';
$string['form_label'] = 'Conteúdo gerado por IA';
$string['form_help'] = 'Quando ativado, um selo visível é mostrado na página do curso e nas listagens de cursos. As atividades individuais podem ser marcadas separadamente nas configurações de atividades.';
$string['form_limit_reached'] = 'O limite gratuito de marcações {$a} (cursos e atividades combinadas) foi atingido. Uma chave de licença com o prefixo ZSK-AI- é necessária para marcações adicionais.';
$string['activity_form_heading'] = 'Rotulagem de IA';
$string['activity_form_label'] = 'Conteúdo gerado por IA';
$string['activity_form_help'] = 'Quando ativado, um selo verde é mostrado na página de atividades e na visão geral do curso.';
$string['activity_form_course_flagged'] = 'Todo o curso já está marcado como gerado por IA. As atividades individuais não necessitam de marcação separada.';
$string['course_notice'] = 'Este curso contém conteúdo gerado usando IA.';
$string['activity_notice'] = 'Esta atividade ou material foi gerado usando IA.';
$string['license_settings_title'] = 'Licença de rotulagem ZSK AI';
$string['license_heading_desc'] = 'Insira uma chave de licença premium (prefixo ZSK-AI-). Sem chave são permitidas marcações de até {$a} (cursos e atividades contados em conjunto).';
$string['license_server_url'] = 'URL do servidor de licença';
$string['license_server_url_desc'] = 'URL completo para o endpoint de verificação, por exemplo. https://license.example.com/api/v1/verify.php';
$string['license_grace_days'] = 'Período de carência (dias)';
$string['license_grace_days_desc'] = 'Os recursos premium permanecem ativos após uma falha na verificação.';
$string['license_key'] = 'Chave de licença';
$string['license_key_desc'] = 'Chave de licença premium com prefixo ZSK-AI-.';
$string['license_status'] = 'Status da licença';
$string['license_status_free'] = 'Versão gratuita ativa (marcações {$a->used}/{$a->max}).';
$string['license_status_premium'] = 'Licença premium ativa.';
$string['license_status_premium_slots'] = 'Licença premium ativa (sites {$a->used}/{$a->max}).';
$string['license_status_grace'] = 'Prêmio em período de carência ({$a} dias).';
$string['license_status_key_no_server'] = 'Chave de licença salva, mas nenhum URL do servidor configurado.';
$string['license_status_key_unverified'] = 'A chave de licença não pôde ser verificada.';
$string['license_error_no_server'] = 'Configure o URL do servidor de licença.';
$string['license_error_network'] = 'Servidor de licença inacessível.';
$string['license_error_invalid'] = 'Chave de licença inválida.';
$string['license_error_expired'] = 'A chave de licença expirou.';
$string['license_error_inactive'] = 'Chave de licença desativada.';
$string['license_error_site_limit'] = 'Limite de site atingido (máx. {$a}).';
$string['license_error_site_mismatch'] = 'URL do site não licenciado.';
$string['license_error_plugin_mismatch'] = 'A chave de licença não é válida para este plugin.';
$string['task_verify_license'] = 'Rotulagem ZSK AI: verificar licença';
$string['settings_meta_heading'] = 'Metadados de transparência';
$string['settings_meta_heading_desc'] = 'Campos adicionais opcionais na marcação de cursos e atividades. Todos os campos são opcionais e podem ser habilitados ou desabilitados individualmente.';
$string['settings_meta_ampel'] = 'Mostrar compartilhamento de IA (semáforo)';
$string['settings_meta_ampel_desc'] = 'Permite indicar se o conteúdo é principalmente criado por humanos, assistido por IA ou gerado principalmente por IA.';
$string['settings_meta_tool'] = 'Mostrar ferramenta de IA';
$string['settings_meta_tool_desc'] = 'Permite selecionar a ferramenta de IA utilizada (ChatGPT, Claude, Gemini, Copilot ou Outro).';
$string['settings_meta_reviewer'] = 'Mostrar revisor';
$string['settings_meta_reviewer_desc'] = 'Permite atribuir um revisor do Moodle.';
$string['settings_meta_disclaimer'] = 'Mostrar isenção de responsabilidade';
$string['settings_meta_disclaimer_desc'] = 'Permite selecionar um texto de isenção de responsabilidade predefinido para os alunos.';
$string['settings_learner_notice'] = 'Aviso ao aluno';
$string['settings_learner_notice_desc'] = 'Aviso adicional nas páginas do curso e das atividades para os alunos. Deixe em branco para usar o texto padrão.';
$string['learner_notice_default'] = 'Revise criticamente o conteúdo gerado por IA e entre em contato com seu professor se tiver dúvidas.';
$string['meta_form_intro'] = 'Detalhes opcionais de transparência (todos os campos são opcionais):';
$string['meta_level'] = 'Compartilhamento de IA';
$string['meta_level_human'] = 'Principalmente criado pelo homem';
$string['meta_level_assisted'] = 'Assistido por IA';
$string['meta_level_mostly_ai'] = 'Principalmente gerado por IA';
$string['meta_tool'] = 'Ferramenta de IA';
$string['meta_tool_chatgpt'] = 'Bate-papoGPT';
$string['meta_tool_claude'] = 'Cláudio';
$string['meta_tool_gemini'] = 'Gêmeos';
$string['meta_tool_copilot'] = 'Copiloto da Microsoft';
$string['meta_tool_other'] = 'Outro';
$string['meta_tool_other_label'] = 'Outra ferramenta (texto livre)';
$string['meta_reviewer'] = 'Revisor';
$string['meta_disclaimer'] = 'Isenção de responsabilidade';
$string['meta_disclaimer_none'] = 'Nenhum texto adicional';
$string['meta_disclaimer_generated'] = 'Gerado por IA';
$string['meta_disclaimer_assisted'] = 'Assistido e editado por IA';
$string['meta_disclaimer_reviewed'] = 'Gerado e revisado por IA';
$string['meta_disclaimer_validated'] = 'Gerado, revisado e aprovado por IA';
$string['meta_disclaimer_text_generated'] = 'Este conteúdo foi criado com a ajuda de IA.';
$string['meta_disclaimer_text_assisted'] = 'Este conteúdo foi criado com suporte de IA e editado por humanos.';
$string['meta_disclaimer_text_reviewed'] = 'Este conteúdo foi criado com IA e revisado por uma pessoa qualificada.';
$string['meta_disclaimer_text_validated'] = 'Este conteúdo foi criado com IA, revisado e aprovado.';
$string['meta_aicreated'] = 'Data de criação';
$string['activity_course_meta_summary'] = 'Mostrar transparência de IA';
$string['settings_meta_course_activity'] = 'Metadados de atividades na página do curso';
$string['settings_meta_course_activity_desc'] = 'Controla se os metadados para atividades rotuladas individualmente são mostrados na visão geral do curso. Não usado quando todo o curso está rotulado.';
$string['settings_meta_course_activity_off'] = 'Desativado (somente selo)';
$string['settings_meta_course_activity_no_view'] = 'Somente sem página de acompanhamento (recomendado)';
$string['settings_meta_course_activity_always'] = 'Sempre na página do curso';
$string['privacy:metadata'] = 'O plugin armazena por curso e por atividade se o conteúdo é marcado como gerado por IA. Opcionalmente, os metadados de transparência são armazenados, incluindo o revisor e o último editor. As alterações podem ser registradas no log de auditoria.';
$string['privacy:metadata:meta'] = 'Metadados de transparência opcionais para cursos e atividades com rótulo de IA.';
$string['privacy:metadata:humanreviewer'] = 'O ID do usuário da pessoa listada como revisor.';
$string['privacy:metadata:usermodified'] = 'O ID do usuário da pessoa que salvou os metadados pela última vez.';
$string['privacy:metadata:audit'] = 'Entradas de log de auditoria para alterações de rotulagem e metadados.';
$string['privacy:metadata:audit_userid'] = 'O ID do usuário da pessoa que fez a alteração.';
$string['viewcompliance'] = 'Visualize o painel de conformidade e o registro de auditoria';
$string['dashboard_title'] = 'Rotulagem de IA: painel de conformidade';
$string['auditlog_title'] = 'Rotulagem de IA: registro de auditoria';
$string['dashboard_summary_heading'] = 'Visão geral';
$string['dashboard_summary_courses'] = 'Cursos sinalizados';
$string['dashboard_summary_activities'] = 'Atividades sinalizadas';
$string['dashboard_summary_total'] = 'Marcações totais';
$string['dashboard_summary_meta'] = 'Entradas com metadados';
$string['dashboard_summary_audit'] = 'Entradas de auditoria (30 dias)';
$string['dashboard_col_target'] = 'Nível';
$string['dashboard_col_course'] = 'Curso';
$string['dashboard_col_activity'] = 'Atividade';
$string['dashboard_col_modified'] = 'Última modificação';
$string['dashboard_col_links'] = 'Ligações';
$string['dashboard_target_course'] = 'Curso';
$string['dashboard_target_activity'] = 'Atividade';
$string['dashboard_link_course'] = 'Página do curso';
$string['dashboard_link_settings'] = 'Configurações';
$string['dashboard_link_activity'] = 'Atividade';
$string['dashboard_no_results'] = 'Nenhum curso ou atividade sinalizada encontrada.';
$string['dashboard_unknown_course'] = 'Curso desconhecido';
$string['dashboard_unknown_activity'] = 'Atividade desconhecida';
$string['dashboard_unknown_user'] = 'Usuário desconhecido';
$string['audit_col_time'] = 'Tempo';
$string['audit_col_user'] = 'Usuário';
$string['audit_col_action'] = 'Ação';
$string['audit_col_details'] = 'Detalhes';
$string['audit_action_flag_set'] = 'Conjunto de marcação';
$string['audit_action_flag_cleared'] = 'Marcação apagada';
$string['audit_action_meta_saved'] = 'Metadados salvos';
$string['audit_action_meta_cleared'] = 'Metadados apagados';
$string['audit_action_target_deleted'] = 'Destino excluído';
$string['audit_action_submission_saved'] = 'Transparência de envio salva';
$string['audit_deleted_activity'] = 'Atividade excluída: {$a->name}';
$string['audit_submission_itemid'] = 'Item #{$a->id}';
$string['audit_submission_itemlabel'] = 'Artigo: {$a->label}';
$string['audit_submission_owner'] = 'Enviado por: {$a->name}';
$string['audit_no_results'] = 'Nenhuma entrada de auditoria encontrada.';
$string['audit_disabled_notice'] = 'O log de auditoria está desabilitado nas configurações do plugin. Nenhuma nova entrada será escrita.';
$string['settings_compliance_heading'] = 'Conformidade e governança';
$string['settings_compliance_heading_desc'] = 'Painel e registro de auditoria para rastreabilidade da rotulagem de IA.';
$string['settings_audit_log_enabled'] = 'Habilitar log de auditoria';
$string['settings_audit_log_enabled_desc'] = 'Marcações de registros, metadados de professores e transparência de envio de alunos. As entradas existentes permanecem quando desativadas.';
$string['filter_datefrom'] = 'De';
$string['filter_dateto'] = 'Para';
$string['filter_search'] = 'Procurar';
$string['filter_any'] = 'Qualquer';
$string['filter_apply'] = 'Aplicar filtro';
$string['export_csv'] = 'Exportar como CSV';
$string['settings_submission_heading'] = 'Transparência de IA para envios';
$string['settings_submission_heading_desc'] = 'Permite que os alunos documentem o uso de IA em seus próprios envios. Suportado: Tarefas, Fórum, Glossário, Wiki, Banco de Dados, Workshop.';
$string['settings_submission_core_patch_status'] = 'Integração central (Fórum, Glossário, Wiki, Banco de Dados, Workshop)';
$string['core_patch_status_ok'] = 'Os arquivos principais para transparência de envio são integrados.';
$string['core_patch_status_missing'] = 'Integração principal incompleta: {$a}';
$string['core_patch_status_help_upgrade'] = 'Execute a atualização do plugin ou script CLI php local/zsk_ai_generated/cli/apply_core_patches.php.';
$string['core_patch_status_help_manual'] = 'Aplique novamente após as atualizações principais do Moodle, se necessário. Requer acesso de gravação a mod/fórum, mod/glossário, mod/wiki, mod/workshop e mod/dados.';
$string['submission_activity_heading'] = 'Transparência de IA de envio de alunos';
$string['settings_submission_transparency_enabled'] = 'Habilite a transparência da IA ​​para envios';
$string['settings_submission_transparency_enabled_desc'] = 'Habilita a declaração de submissão para atividades apoiadas. O modo é configurado por atividade.';
$string['settings_submission_default_mode'] = 'Padrão para novas atividades';
$string['settings_submission_default_mode_desc'] = 'Aplica-se a fórum, glossário, wiki, etc. até que uma atividade salve seu próprio modo. Sem um modo não desabilitado, os campos KI permanecem ocultos.';
$string['settings_submission_bridge_status'] = 'Atribuir status de ponte';
$string['bridge_status_ok'] = 'A ponte de atribuição está instalada em {$a}.';
$string['bridge_status_not_deployed'] = 'A ponte de atribuição está faltando em {$a}. O tipo de submissão “Declaração de transparência de IA” está, portanto, indisponível.';
$string['bridge_status_no_source'] = 'A fonte da ponte está faltando no plugin local em {$a}. Por favor, reenvie o plugin v2.2.4+ completamente.';
$string['bridge_status_no_assign'] = 'O módulo mod_assign do Moodle não está presente.';
$string['bridge_status_help_source'] = 'Fonte (dentro do plugin local): {$a}';
$string['bridge_status_help_target'] = 'Destino (criado automaticamente): {$a}';
$string['bridge_status_help_upgrade'] = 'Correção: execute Notificações ou CLI: php local/zsk_ai_generated/cli/deploy_assign_bridge.php – em seguida, execute Notificações novamente.';
$string['submission_mode_label'] = 'Transparência de IA';
$string['submission_mode_disabled'] = 'Desabilitado';
$string['submission_mode_optional'] = 'Opcional';
$string['submission_mode_required'] = 'Obrigatório';
$string['submission_mode_help'] = 'Controla se os alunos podem ou devem declarar o uso de IA ao enviar trabalhos.';
$string['submission_form_heading'] = 'Assistência de IA';
$string['submission_ai_used'] = 'IA usada';
$string['submission_ai_used_no'] = 'Não';
$string['submission_ai_used_yes'] = 'Sim';
$string['submission_usage_heading'] = 'Escopo de uso';
$string['submission_usage_brainstorming'] = 'Brainstorming';
$string['submission_usage_outline'] = 'Contorno';
$string['submission_usage_language'] = 'Correção de idioma';
$string['submission_usage_translation'] = 'Tradução';
$string['submission_usage_draft'] = 'Rascunho de texto';
$string['submission_usage_code'] = 'Código do programa';
$string['submission_usage_other'] = 'Outro';
$string['submission_tool'] = 'Ferramenta';
$string['submission_description'] = 'Descrição';
$string['submission_display_heading'] = 'Assistência de IA';
$string['submission_display_used'] = 'Usado:';
$string['submission_display_tool'] = 'Ferramenta:';
$string['submission_display_usage'] = 'Escopo:';
$string['submission_display_description'] = 'Descrição:';
$string['submission_list_badge_label'] = 'IA';
$string['submission_list_badge_tooltip'] = 'Criado com assistência de IA.';
$string['submission_error_usage_required'] = 'Selecione pelo menos um escopo de uso quando a IA foi usada.';
$string['submission_error_tool_required'] = 'Especifique a ferramenta usada quando a IA foi usada.';
$string['submission_error_description_required'] = 'Forneça uma descrição de quando a IA foi usada.';
$string['privacy:metadata:submission'] = 'Declarações de transparência de IA para envios';
$string['privacy:metadata:submission_userid'] = 'Usuário que fez a declaração';
$string['privacy:metadata:submission_aiused'] = 'Se a IA foi usada';
$string['privacy:metadata:submission_tool'] = 'Ferramenta usada';
$string['privacy:metadata:submission_description'] = 'Descrição do uso de IA';
