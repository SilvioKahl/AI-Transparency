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

$string['pluginname'] = 'Étiquetage ZSK AI pour les cours';
$string['admin_category'] = 'Étiquetage ZSK AI pour les cours';
$string['settings'] = 'Paramètres';
$string['settings_intro'] = 'Marquez les cours et les activités individuelles qui contiennent du contenu généré par l\'IA sur les pages de cours, les pages d\'activités et dans les listes de cours.';
$string['settings_heading'] = 'Étiquetage IA pour les cours';
$string['settings_enabled'] = 'Activer l\'étiquetage IA';
$string['settings_enabled_desc'] = 'Permet de marquer les cours et les activités individuelles comme générés par l\'IA et d\'afficher un badge sur les pages concernées et dans les listes de cours.';
$string['settings_badgelabel'] = 'Texte du badge';
$string['settings_badgelabel_info'] = 'L\'étiquette du badge est extraite des packs de langue du plugin (chaîne <code>badge_default</code>) et suit la langue d\'affichage de l\'utilisateur. Personnalisez-le sous <strong>Administration du site → Langue → Personnalisation de la langue</strong> : composant <code>local_zsk_ai_generated</code>, identifiant de chaîne <code>badge_default</code>. Cela s\'adapte à n\'importe quel nombre de langues installées sans champs supplémentaires dans ces paramètres.';
$string['settings_badgepartial'] = 'Badge pour la labellisation partielle de l\'IA';
$string['settings_badgepartial_desc'] = 'Affiche le badge sur les vignettes du cours lorsque seules les activités individuelles (et non l\'ensemble du cours) sont marquées comme générées par l\'IA.';
$string['badge_default'] = 'IA générée';
$string['badge_tooltip'] = 'Certaines parties de ce cours ont été créées avec le support de l\'IA. Il peut s\'agir du plan, d\'une image ou d\'une partie du texte.';
$string['activity_badge_tooltip'] = 'Cette activité ou ce matériel a été créé avec le support de l\'IA.';
$string['form_heading'] = 'Étiquetage de l\'IA';
$string['form_label'] = 'Contenu généré par l\'IA';
$string['form_help'] = 'Lorsqu\'il est activé, un badge visible est affiché sur la page du cours et dans les listes de cours. Les activités individuelles peuvent être marquées séparément dans les paramètres d\'activité.';
$string['form_limit_reached'] = 'La limite gratuite de notation {$a} (cours et activités confondus) est atteinte. Une clé de licence avec le préfixe ZSK-AI- est requise pour des marquages ​​supplémentaires.';
$string['activity_form_heading'] = 'Étiquetage de l\'IA';
$string['activity_form_label'] = 'Contenu généré par l\'IA';
$string['activity_form_help'] = 'Lorsqu\'il est activé, un badge vert s\'affiche sur la page d\'activité et dans l\'aperçu du cours.';
$string['activity_form_course_flagged'] = 'L\'ensemble du cours est déjà marqué comme généré par l\'IA. Les activités individuelles ne nécessitent pas de marquage séparé.';
$string['course_notice'] = 'Ce cours contient du contenu généré à l\'aide de l\'IA.';
$string['activity_notice'] = 'Cette activité ou ce matériel a été généré à l’aide de l’IA.';
$string['license_settings_title'] = 'Licence d\'étiquetage ZSK AI';
$string['license_heading_desc'] = 'Saisissez une clé de licence premium (préfixe ZSK-AI-). Sans clé, des marquages ​​jusqu\'à {$a} sont autorisés (cours et activités comptés ensemble).';
$string['license_server_url'] = 'URL du serveur de licences';
$string['license_server_url_desc'] = 'URL complète vers le point de terminaison de vérification, par ex. https://license.example.com/api/v1/verify.php';
$string['license_grace_days'] = 'Délai de grâce (jours)';
$string['license_grace_days_desc'] = 'Jours où les fonctionnalités premium restent actives après l’échec d’une vérification.';
$string['license_key'] = 'Clé de licence';
$string['license_key_desc'] = 'Clé de licence Premium avec préfixe ZSK-AI-.';
$string['license_status'] = 'Statut de la licence';
$string['license_status_free'] = 'Version gratuite active (marquages ​​{$a->used}/{$a->max}).';
$string['license_status_premium'] = 'Licence Premium active.';
$string['license_status_premium_slots'] = 'Licence Premium active (sites {$a->used}/{$a->max}).';
$string['license_status_grace'] = 'Prime en période de grâce ({$a} jours).';
$string['license_status_key_no_server'] = 'Clé de licence enregistrée mais aucune URL de serveur configurée.';
$string['license_status_key_unverified'] = 'La clé de licence n\'a pas pu être vérifiée.';
$string['license_error_no_server'] = 'Veuillez configurer l\'URL du serveur de licences.';
$string['license_error_network'] = 'Serveur de licence inaccessible.';
$string['license_error_invalid'] = 'Clé de licence invalide.';
$string['license_error_expired'] = 'La clé de licence a expiré.';
$string['license_error_inactive'] = 'Clé de licence désactivée.';
$string['license_error_site_limit'] = 'Limite du site atteinte (max. {$a}).';
$string['license_error_site_mismatch'] = 'URL du site sans licence.';
$string['license_error_plugin_mismatch'] = 'Clé de licence non valide pour ce plugin.';
$string['task_verify_license'] = 'Étiquetage ZSK AI : vérifier la licence';
$string['settings_meta_heading'] = 'Métadonnées de transparence';
$string['settings_meta_heading_desc'] = 'Champs supplémentaires facultatifs lors du marquage des cours et des activités. Tous les champs sont facultatifs et peuvent être activés ou désactivés individuellement.';
$string['settings_meta_ampel'] = 'Afficher le partage IA (feu tricolore)';
$string['settings_meta_ampel_desc'] = 'Permet d\'indiquer si le contenu est principalement créé par l\'homme, assisté par l\'IA ou généré principalement par l\'IA.';
$string['settings_meta_tool'] = 'Afficher l\'outil IA';
$string['settings_meta_tool_desc'] = 'Permet de sélectionner l\'outil d\'IA utilisé (ChatGPT, Claude, Gemini, Copilot ou Autre).';
$string['settings_meta_reviewer'] = 'Afficher le réviseur';
$string['settings_meta_reviewer_desc'] = 'Permet d\'affecter une personne réviseure à partir de Moodle.';
$string['settings_meta_disclaimer'] = 'Afficher la clause de non-responsabilité';
$string['settings_meta_disclaimer_desc'] = 'Permet de sélectionner un texte de clause de non-responsabilité prédéfini pour les apprenants.';
$string['settings_learner_notice'] = 'Avis à l\'apprenant';
$string['settings_learner_notice_desc'] = 'Mention supplémentaire sur les pages de cours et d\'activités pour les apprenants. Laissez vide pour utiliser le texte par défaut.';
$string['learner_notice_default'] = 'Veuillez examiner d\'un œil critique le contenu généré par l\'IA et contacter votre enseignant si vous avez des questions.';
$string['meta_form_intro'] = 'Détails de transparence facultatifs (tous les champs sont facultatifs) :';
$string['meta_level'] = 'Partage IA';
$string['meta_level_human'] = 'Créé principalement par l\'homme';
$string['meta_level_assisted'] = 'Assisté par l\'IA';
$string['meta_level_mostly_ai'] = 'Principalement généré par l\'IA';
$string['meta_tool'] = 'outil d\'IA';
$string['meta_tool_chatgpt'] = 'ChatGPT';
$string['meta_tool_claude'] = 'Claude';
$string['meta_tool_gemini'] = 'Gémeaux';
$string['meta_tool_copilot'] = 'Copilote Microsoft';
$string['meta_tool_other'] = 'Autre';
$string['meta_tool_other_label'] = 'Autre outil (texte libre)';
$string['meta_reviewer'] = 'Critique';
$string['meta_disclaimer'] = 'Clause de non-responsabilité';
$string['meta_disclaimer_none'] = 'Pas de texte supplémentaire';
$string['meta_disclaimer_generated'] = 'Généré par l\'IA';
$string['meta_disclaimer_assisted'] = 'Assisté et édité par l\'IA';
$string['meta_disclaimer_reviewed'] = 'Généré et examiné par l\'IA';
$string['meta_disclaimer_validated'] = 'Généré par l\'IA, examiné et approuvé';
$string['meta_disclaimer_text_generated'] = 'Ce contenu a été créé avec l\'aide de l\'IA.';
$string['meta_disclaimer_text_assisted'] = 'Ce contenu a été créé avec le support de l\'IA et édité par des humains.';
$string['meta_disclaimer_text_reviewed'] = 'Ce contenu a été créé avec l\'IA et révisé par une personne qualifiée.';
$string['meta_disclaimer_text_validated'] = 'Ce contenu a été créé avec l\'IA, examiné et approuvé.';
$string['meta_aicreated'] = 'Date de création';
$string['activity_course_meta_summary'] = 'Afficher la transparence de l\'IA';
$string['settings_meta_course_activity'] = 'Métadonnées d\'activité sur la page du cours';
$string['settings_meta_course_activity_desc'] = 'Contrôle si les métadonnées des activités étiquetées individuellement sont affichées dans l\'aperçu du cours. Non utilisé lorsque l\'ensemble du cours est étiqueté.';
$string['settings_meta_course_activity_off'] = 'Désactivé (badge uniquement)';
$string['settings_meta_course_activity_no_view'] = 'Uniquement sans page de suivi (recommandé)';
$string['settings_meta_course_activity_always'] = 'Toujours sur la page du cours';
$string['privacy:metadata'] = 'Le plugin stocke par cours et par activité si le contenu est marqué comme généré par l\'IA. En option, les métadonnées de transparence sont stockées, y compris le réviseur et le dernier éditeur. Les modifications peuvent être enregistrées dans le journal d\'audit.';
$string['privacy:metadata:meta'] = 'Métadonnées de transparence facultatives pour les cours et activités labellisés IA.';
$string['privacy:metadata:humanreviewer'] = 'L\'ID utilisateur de la personne répertoriée comme réviseur.';
$string['privacy:metadata:usermodified'] = 'ID utilisateur de la dernière personne qui a enregistré les métadonnées.';
$string['privacy:metadata:audit'] = 'Entrées du journal d’audit pour les modifications d’étiquetage et de métadonnées.';
$string['privacy:metadata:audit_userid'] = 'L\'ID utilisateur de la personne qui a effectué la modification.';
$string['viewcompliance'] = 'Afficher le tableau de bord de conformité et le journal d\'audit';
$string['dashboard_title'] = 'Étiquetage IA : tableau de bord de conformité';
$string['auditlog_title'] = 'Étiquetage IA : journal d’audit';
$string['dashboard_summary_heading'] = 'Aperçu';
$string['dashboard_summary_courses'] = 'Cours signalés';
$string['dashboard_summary_activities'] = 'Activités signalées';
$string['dashboard_summary_total'] = 'Marquages ​​totaux';
$string['dashboard_summary_meta'] = 'Entrées avec métadonnées';
$string['dashboard_summary_audit'] = 'Entrées d\'audit (30 jours)';
$string['dashboard_col_target'] = 'Niveau';
$string['dashboard_col_course'] = 'Cours';
$string['dashboard_col_activity'] = 'Activité';
$string['dashboard_col_modified'] = 'Dernière modification';
$string['dashboard_col_links'] = 'Links';
$string['dashboard_target_course'] = 'Cours';
$string['dashboard_target_activity'] = 'Activité';
$string['dashboard_link_course'] = 'Page du cours';
$string['dashboard_link_settings'] = 'Paramètres';
$string['dashboard_link_activity'] = 'Activité';
$string['dashboard_no_results'] = 'Aucun cours ou activité signalé n\'a été trouvé.';
$string['dashboard_unknown_course'] = 'Cours inconnu';
$string['dashboard_unknown_activity'] = 'Activité inconnue';
$string['dashboard_unknown_user'] = 'Utilisateur inconnu';
$string['audit_col_time'] = 'Temps';
$string['audit_col_user'] = 'Utilisateur';
$string['audit_col_action'] = 'Action';
$string['audit_col_details'] = 'Détails';
$string['audit_action_flag_set'] = 'Jeu de marquage';
$string['audit_action_flag_cleared'] = 'Marquage effacé';
$string['audit_action_meta_saved'] = 'Métadonnées enregistrées';
$string['audit_action_meta_cleared'] = 'Métadonnées effacées';
$string['audit_action_target_deleted'] = 'Cible supprimée';
$string['audit_action_submission_saved'] = 'Transparence de la soumission enregistrée';
$string['audit_deleted_activity'] = 'Activité supprimée : {$a->name}';
$string['audit_submission_itemid'] = 'Article n°{$a->id}';
$string['audit_submission_itemlabel'] = 'Article : {$a->label}';
$string['audit_submission_owner'] = 'Soumis par : {$a->name}';
$string['audit_no_results'] = 'Aucune entrée d\'audit trouvée.';
$string['audit_disabled_notice'] = 'Le journal d\'audit est désactivé dans les paramètres du plugin. Aucune nouvelle entrée ne sera écrite.';
$string['settings_compliance_heading'] = 'Conformité et gouvernance';
$string['settings_compliance_heading_desc'] = 'Tableau de bord et journal d\'audit pour la traçabilité de l\'étiquetage IA.';
$string['settings_audit_log_enabled'] = 'Activer le journal d\'audit';
$string['settings_audit_log_enabled_desc'] = 'Enregistre les notes, les métadonnées des enseignants et la transparence des soumissions des étudiants. Les entrées existantes restent lorsqu\'elles sont désactivées.';
$string['filter_datefrom'] = 'Depuis';
$string['filter_dateto'] = 'À';
$string['filter_search'] = 'Recherche';
$string['filter_any'] = 'N\'importe lequel';
$string['filter_apply'] = 'Appliquer le filtre';
$string['export_csv'] = 'Exporter au format CSV';
$string['settings_submission_heading'] = 'Transparence de l\'IA pour les soumissions';
$string['settings_submission_heading_desc'] = 'Permet aux étudiants de documenter l\'utilisation de l\'IA dans leurs propres soumissions. Pris en charge : devoirs, forum, glossaire, wiki, base de données, atelier.';
$string['settings_submission_core_patch_status'] = 'Intégration de base (Forum, Glossaire, Wiki, Base de données, Atelier)';
$string['core_patch_status_ok'] = 'Les fichiers de base pour la transparence des soumissions sont intégrés.';
$string['core_patch_status_missing'] = 'Intégration de base incomplète : {$a}';
$string['core_patch_status_help_upgrade'] = 'Exécutez la mise à niveau du plugin ou le script CLI php local/zsk_ai_generated/cli/apply_core_patches.php.';
$string['core_patch_status_help_manual'] = 'Réappliquez après les mises à jour principales de Moodle si nécessaire. Nécessite un accès en écriture au mod/forum, mod/glossaire, mod/wiki, mod/workshop et mod/data.';
$string['submission_activity_heading'] = 'Transparence de l\'IA dans les soumissions des étudiants';
$string['settings_submission_transparency_enabled'] = 'Activer la transparence de l\'IA pour les soumissions';
$string['settings_submission_transparency_enabled_desc'] = 'Active la déclaration de soumission pour les activités prises en charge. Le mode est configuré par activité.';
$string['settings_submission_default_mode'] = 'Par défaut pour les nouvelles activités';
$string['settings_submission_default_mode_desc'] = 'S\'applique au forum, au glossaire, au wiki, etc. jusqu\'à ce qu\'une activité enregistre son propre mode. Sans mode non désactivé, les champs KI restent masqués.';
$string['settings_submission_bridge_status'] = 'Attribuer le statut du pont';
$string['bridge_status_ok'] = 'Le pont d\'attribution est installé à {$a}.';
$string['bridge_status_not_deployed'] = 'Le pont d\'attribution est manquant à {$a}. Le type de soumission « Déclaration de transparence IA » n\'est donc pas disponible.';
$string['bridge_status_no_source'] = 'La source du pont est manquante dans le plugin local à {$a}. Veuillez ré-télécharger complètement le plugin v2.2.4+.';
$string['bridge_status_no_assign'] = 'Le module Moodle mod_assign n\'est pas présent.';
$string['bridge_status_help_source'] = 'Source (dans le plugin local) : {$a}';
$string['bridge_status_help_target'] = 'Cible (créée automatiquement) : {$a}';
$string['bridge_status_help_upgrade'] = 'Correctif : exécutez les notifications ou CLI : php local/zsk_ai_generated/cli/deploy_assign_bridge.php – puis exécutez à nouveau les notifications.';
$string['submission_mode_label'] = 'Transparence de l\'IA';
$string['submission_mode_disabled'] = 'Désactivé';
$string['submission_mode_optional'] = 'Facultatif';
$string['submission_mode_required'] = 'Requis';
$string['submission_mode_help'] = 'Contrôle si les étudiants peuvent ou doivent déclarer leur utilisation de l\'IA lors de la soumission de leurs travaux.';
$string['submission_form_heading'] = 'Assistance IA';
$string['submission_ai_used'] = 'IA utilisée';
$string['submission_ai_used_no'] = 'Non';
$string['submission_ai_used_yes'] = 'Oui';
$string['submission_usage_heading'] = 'Domaine d\'utilisation';
$string['submission_usage_brainstorming'] = 'Remue-méninges';
$string['submission_usage_outline'] = 'Contour';
$string['submission_usage_language'] = 'Correction de la langue';
$string['submission_usage_translation'] = 'Traduction';
$string['submission_usage_draft'] = 'Projet de texte';
$string['submission_usage_code'] = 'Code du programme';
$string['submission_usage_other'] = 'Autre';
$string['submission_tool'] = 'Outil';
$string['submission_description'] = 'Description';
$string['submission_display_heading'] = 'Assistance IA';
$string['submission_display_used'] = 'Utilisé:';
$string['submission_display_tool'] = 'Outil:';
$string['submission_display_usage'] = 'Portée:';
$string['submission_display_description'] = 'Description:';
$string['submission_list_badge_label'] = 'IA';
$string['submission_list_badge_tooltip'] = 'Créé avec l\'aide de l\'IA.';
$string['submission_error_usage_required'] = 'Veuillez sélectionner au moins un domaine d\'utilisation lorsque l\'IA a été utilisée.';
$string['submission_error_tool_required'] = 'Veuillez préciser l\'outil utilisé lorsque l\'IA a été utilisée.';
$string['submission_error_description_required'] = 'Veuillez fournir une description du moment où l’IA a été utilisée.';
$string['privacy:metadata:submission'] = 'Déclarations de transparence de l\'IA pour les soumissions';
$string['privacy:metadata:submission_userid'] = 'Utilisateur ayant fait la déclaration';
$string['privacy:metadata:submission_aiused'] = 'Si l\'IA a été utilisée';
$string['privacy:metadata:submission_tool'] = 'Outil utilisé';
$string['privacy:metadata:submission_description'] = 'Description de l\'utilisation de l\'IA';
