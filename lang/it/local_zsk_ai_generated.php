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

$string['pluginname'] = 'Etichettatura ZSK AI per i corsi';
$string['admin_category'] = 'Etichettatura ZSK AI per i corsi';
$string['settings'] = 'Impostazioni';
$string['settings_intro'] = 'Contrassegna i corsi e le singole attività che contengono contenuti generati dall\'intelligenza artificiale nelle pagine dei corsi, nelle pagine delle attività e negli elenchi dei corsi.';
$string['settings_heading'] = 'Etichettatura AI per i corsi';
$string['settings_enabled'] = 'Abilita l\'etichettatura AI';
$string['settings_enabled_desc'] = 'Permette di contrassegnare corsi e singole attività come generati dall\'intelligenza artificiale e mostra un badge nelle pagine pertinenti e nell\'elenco dei corsi.';
$string['settings_badgelabel'] = 'Testo del distintivo';
$string['settings_badgelabel_info'] = 'L\'etichetta del badge viene presa dai pacchetti lingua del plugin (stringa <code>badge_default</code>) e segue la lingua di visualizzazione dell\'utente. Personalizzalo in <strong>Amministrazione sito → Lingua → Personalizzazione lingua</strong>: componente <code>local_zsk_ai_generated</code>, identificatore stringa <code>badge_default</code>. Questo si adatta a qualsiasi numero di lingue installate senza campi aggiuntivi in ​​queste impostazioni.';
$string['settings_badgepartial'] = 'Badge per etichettatura AI parziale';
$string['settings_badgepartial_desc'] = 'Mostra il badge sui riquadri del corso quando solo le singole attività (non l\'intero corso) sono contrassegnate come generate dall\'intelligenza artificiale.';
$string['badge_default'] = 'Generato dall\'intelligenza artificiale';
$string['badge_tooltip'] = 'Alcune parti di questo corso sono state create con il supporto dell\'intelligenza artificiale. Potrebbe trattarsi della struttura, di un\'immagine o di parte del testo.';
$string['activity_badge_tooltip'] = 'Questa attività o materiale è stato creato con il supporto dell\'intelligenza artificiale.';
$string['form_heading'] = 'Etichettatura dell\'IA';
$string['form_label'] = 'Contenuti generati dall\'intelligenza artificiale';
$string['form_help'] = 'Se abilitato, viene mostrato un badge visibile sulla pagina del corso e negli elenchi dei corsi. Le singole attività possono essere contrassegnate separatamente nelle impostazioni delle attività.';
$string['form_limit_reached'] = 'È stato raggiunto il limite gratuito di voti {$a} (corsi e attività combinati). Per contrassegni aggiuntivi è necessaria una chiave di licenza con il prefisso ZSK-AI-.';
$string['activity_form_heading'] = 'Etichettatura dell\'IA';
$string['activity_form_label'] = 'Contenuti generati dall\'intelligenza artificiale';
$string['activity_form_help'] = 'Se abilitato, viene visualizzato un badge verde nella pagina delle attività e nella panoramica del corso.';
$string['activity_form_course_flagged'] = 'L\'intero corso è già contrassegnato come generato dall\'intelligenza artificiale. Le attività individuali non necessitano di una marcatura separata.';
$string['course_notice'] = 'Questo corso contiene contenuti generati utilizzando l\'intelligenza artificiale.';
$string['activity_notice'] = 'Questa attività o materiale è stato generato utilizzando l\'intelligenza artificiale.';
$string['license_settings_title'] = 'Licenza di etichettatura ZSK AI';
$string['license_heading_desc'] = 'Inserisci una chiave di licenza premium (prefisso ZSK-AI-). Senza chiave sono consentiti fino a {$a} contrassegni (corsi e attività conteggiati insieme).';
$string['license_server_url'] = 'URL del server delle licenze';
$string['license_server_url_desc'] = 'URL completo dell\'endpoint di verifica, ad es. https://license.example.com/api/v1/verify.php';
$string['license_grace_days'] = 'Periodo di grazia (giorni)';
$string['license_grace_days_desc'] = 'Giorni in cui le funzionalità premium rimangono attive dopo una verifica fallita.';
$string['license_key'] = 'Chiave di licenza';
$string['license_key_desc'] = 'Chiave di licenza Premium con prefisso ZSK-AI-.';
$string['license_status'] = 'Stato della licenza';
$string['license_status_free'] = 'Versione gratuita attiva (contrassegni {$a->used}/{$a->max}).';
$string['license_status_premium'] = 'Licenza Premium attiva.';
$string['license_status_premium_slots'] = 'Licenza Premium attiva (siti {$a->used}/{$a->max}).';
$string['license_status_grace'] = 'Premio nel periodo di grazia ({$a} giorni).';
$string['license_status_key_no_server'] = 'Chiave di licenza salvata ma nessun URL del server configurato.';
$string['license_status_key_unverified'] = 'Impossibile verificare la chiave di licenza.';
$string['license_error_no_server'] = 'Configura l\'URL del server delle licenze.';
$string['license_error_network'] = 'Server delle licenze irraggiungibile.';
$string['license_error_invalid'] = 'Chiave di licenza non valida.';
$string['license_error_expired'] = 'La chiave di licenza è scaduta.';
$string['license_error_inactive'] = 'Chiave di licenza disattivata.';
$string['license_error_site_limit'] = 'Limite sito raggiunto (massimo {$a}).';
$string['license_error_site_mismatch'] = 'URL del sito senza licenza.';
$string['license_error_plugin_mismatch'] = 'Chiave di licenza non valida per questo plugin.';
$string['task_verify_license'] = 'Etichettatura ZSK AI: verificare la licenza';
$string['settings_meta_heading'] = 'Metadati di trasparenza';
$string['settings_meta_heading_desc'] = 'Campi aggiuntivi facoltativi durante la valutazione di corsi e attività. Tutti i campi sono facoltativi e possono essere abilitati o disabilitati individualmente.';
$string['settings_meta_ampel'] = 'Mostra quota AI (semaforo)';
$string['settings_meta_ampel_desc'] = 'Consente di indicare se il contenuto è per lo più creato dall\'uomo, assistito dall\'intelligenza artificiale o prevalentemente generato dall\'intelligenza artificiale.';
$string['settings_meta_tool'] = 'Mostra lo strumento AI';
$string['settings_meta_tool_desc'] = 'Permette di selezionare lo strumento AI utilizzato (ChatGPT, Claude, Gemini, Copilot o Altro).';
$string['settings_meta_reviewer'] = 'Mostra revisore';
$string['settings_meta_reviewer_desc'] = 'Consente di assegnare una persona revisore da Moodle.';
$string['settings_meta_disclaimer'] = 'Mostra disclaimer';
$string['settings_meta_disclaimer_desc'] = 'Consente di selezionare un testo di disclaimer predefinito per gli studenti.';
$string['settings_learner_notice'] = 'Avviso per lo studente';
$string['settings_learner_notice_desc'] = 'Avviso aggiuntivo sulle pagine dei corsi e delle attività per gli studenti. Lascia vuoto per utilizzare il testo predefinito.';
$string['learner_notice_default'] = 'Rivedi in modo critico i contenuti generati dall\'intelligenza artificiale e contatta il tuo insegnante se hai domande.';
$string['meta_form_intro'] = 'Dettagli sulla trasparenza facoltativi (tutti i campi facoltativi):';
$string['meta_level'] = 'Condivisione dell\'IA';
$string['meta_level_human'] = 'Per lo più creato dall\'uomo';
$string['meta_level_assisted'] = 'Assistito dall\'intelligenza artificiale';
$string['meta_level_mostly_ai'] = 'Per lo più generato dall\'intelligenza artificiale';
$string['meta_tool'] = 'Strumento di intelligenza artificiale';
$string['meta_tool_chatgpt'] = 'ChatGPT';
$string['meta_tool_claude'] = 'Claudio';
$string['meta_tool_gemini'] = 'Gemelli';
$string['meta_tool_copilot'] = 'Microsoft Copilot';
$string['meta_tool_other'] = 'Altro';
$string['meta_tool_other_label'] = 'Altro strumento (testo libero)';
$string['meta_reviewer'] = 'Recensore';
$string['meta_disclaimer'] = 'Disclaimer';
$string['meta_disclaimer_none'] = 'Nessun testo aggiuntivo';
$string['meta_disclaimer_generated'] = 'Generato dall\'intelligenza artificiale';
$string['meta_disclaimer_assisted'] = 'Assistito dall\'intelligenza artificiale e modificato';
$string['meta_disclaimer_reviewed'] = 'Generato e rivisto dall\'intelligenza artificiale';
$string['meta_disclaimer_validated'] = 'Generato dall\'intelligenza artificiale, rivisto e approvato';
$string['meta_disclaimer_text_generated'] = 'Questo contenuto è stato creato con l\'aiuto dell\'intelligenza artificiale.';
$string['meta_disclaimer_text_assisted'] = 'Questo contenuto è stato creato con il supporto dell\'intelligenza artificiale e modificato da esseri umani.';
$string['meta_disclaimer_text_reviewed'] = 'Questo contenuto è stato creato con l\'intelligenza artificiale e revisionato da una persona qualificata.';
$string['meta_disclaimer_text_validated'] = 'Questo contenuto è stato creato con l\'intelligenza artificiale, rivisto e approvato.';
$string['meta_aicreated'] = 'Data di creazione';
$string['activity_course_meta_summary'] = 'Mostra la trasparenza dell\'IA';
$string['settings_meta_course_activity'] = 'Metadati dell\'attività nella pagina del corso';
$string['settings_meta_course_activity_desc'] = 'Controlla se i metadati per le attività etichettate individualmente vengono visualizzati nella panoramica del corso. Non utilizzato quando l\'intero corso è etichettato.';
$string['settings_meta_course_activity_off'] = 'Disattivato (solo badge)';
$string['settings_meta_course_activity_no_view'] = 'Solo senza pagina di follow-up (consigliato)';
$string['settings_meta_course_activity_always'] = 'Sempre nella pagina del corso';
$string['privacy:metadata'] = 'Il plugin memorizza per corso e per attività se il contenuto è contrassegnato come generato dall\'intelligenza artificiale. Facoltativamente, vengono archiviati i metadati di trasparenza, inclusi il revisore e l\'ultimo editore. Le modifiche possono essere registrate nel registro di controllo.';
$string['privacy:metadata:meta'] = 'Metadati di trasparenza opzionali per corsi e attività contrassegnati dall\'intelligenza artificiale.';
$string['privacy:metadata:humanreviewer'] = 'L\'ID utente della persona elencata come revisore.';
$string['privacy:metadata:usermodified'] = 'L\'ID utente della persona che ha salvato per ultima i metadati.';
$string['privacy:metadata:audit'] = 'Controlla le voci del registro per le modifiche all\'etichettatura e ai metadati.';
$string['privacy:metadata:audit_userid'] = 'L\'ID utente della persona che ha apportato la modifica.';
$string['viewcompliance'] = 'Visualizza il dashboard di conformità e il registro di controllo';
$string['dashboard_title'] = 'Etichettatura AI: dashboard di conformità';
$string['auditlog_title'] = 'Etichettatura AI: registro di controllo';
$string['dashboard_summary_heading'] = 'Panoramica';
$string['dashboard_summary_courses'] = 'Corsi contrassegnati';
$string['dashboard_summary_activities'] = 'Attività segnalate';
$string['dashboard_summary_total'] = 'Marcature totali';
$string['dashboard_summary_meta'] = 'Voci con metadati';
$string['dashboard_summary_audit'] = 'Voci di controllo (30 giorni)';
$string['dashboard_col_target'] = 'Livello';
$string['dashboard_col_course'] = 'Corso';
$string['dashboard_col_activity'] = 'Attività';
$string['dashboard_col_modified'] = 'Ultima modifica';
$string['dashboard_col_links'] = 'Collegamenti';
$string['dashboard_target_course'] = 'Corso';
$string['dashboard_target_activity'] = 'Attività';
$string['dashboard_link_course'] = 'Pagina del corso';
$string['dashboard_link_settings'] = 'Impostazioni';
$string['dashboard_link_activity'] = 'Attività';
$string['dashboard_no_results'] = 'Nessun corso o attività segnalata trovata.';
$string['dashboard_unknown_course'] = 'Corso sconosciuto';
$string['dashboard_unknown_activity'] = 'Attività sconosciuta';
$string['dashboard_unknown_user'] = 'Utente sconosciuto';
$string['audit_col_time'] = 'Tempo';
$string['audit_col_user'] = 'Utente';
$string['audit_col_action'] = 'Azione';
$string['audit_col_details'] = 'Dettagli';
$string['audit_action_flag_set'] = 'Insieme di marcatura';
$string['audit_action_flag_cleared'] = 'Contrassegno cancellato';
$string['audit_action_meta_saved'] = 'Metadati salvati';
$string['audit_action_meta_cleared'] = 'Metadati cancellati';
$string['audit_action_target_deleted'] = 'Obiettivo eliminato';
$string['audit_action_submission_saved'] = 'Trasparenza dell\'invio salvata';
$string['audit_deleted_activity'] = 'Attività eliminata: {$a->name}';
$string['audit_submission_itemid'] = 'Articolo n.{$a->id}';
$string['audit_submission_itemlabel'] = 'Articolo: {$a->label}';
$string['audit_submission_owner'] = 'Inserito da: {$a->name}';
$string['audit_no_results'] = 'Nessuna voce di controllo trovata.';
$string['audit_disabled_notice'] = 'Il registro di controllo è disabilitato nelle impostazioni del plugin. Non verranno scritte nuove voci.';
$string['settings_compliance_heading'] = 'Conformità e governance';
$string['settings_compliance_heading_desc'] = 'Dashboard e registro di controllo per la tracciabilità dell\'etichettatura AI.';
$string['settings_audit_log_enabled'] = 'Abilita registro di controllo';
$string['settings_audit_log_enabled_desc'] = 'Contrassegni dei registri, metadati degli insegnanti e trasparenza degli invii degli studenti. Le voci esistenti rimangono quando disabilitate.';
$string['filter_datefrom'] = 'Da';
$string['filter_dateto'] = 'A';
$string['filter_search'] = 'Ricerca';
$string['filter_any'] = 'Qualunque';
$string['filter_apply'] = 'Applica filtro';
$string['export_csv'] = 'Esporta come CSV';
$string['settings_submission_heading'] = 'Trasparenza dell\'intelligenza artificiale per gli invii';
$string['settings_submission_heading_desc'] = 'Consente agli studenti di documentare l\'utilizzo dell\'intelligenza artificiale nelle proprie consegne. Supportato: Compiti, Forum, Glossario, Wiki, Database, Workshop.';
$string['settings_submission_core_patch_status'] = 'Integrazione principale (Forum, Glossario, Wiki, Database, Workshop)';
$string['core_patch_status_ok'] = 'I file principali per la trasparenza dell\'invio sono integrati.';
$string['core_patch_status_missing'] = 'Integrazione principale incompleta: {$a}';
$string['core_patch_status_help_upgrade'] = 'Esegui l\'aggiornamento del plugin o lo script CLI php local/zsk_ai_generated/cli/apply_core_patches.php.';
$string['core_patch_status_help_manual'] = 'Riapplicare dopo gli aggiornamenti principali di Moodle, se necessario. Richiede l\'accesso in scrittura a mod/forum, mod/glossario, mod/wiki, mod/workshop e mod/data.';
$string['submission_activity_heading'] = 'Trasparenza dell\'intelligenza artificiale per la presentazione degli studenti';
$string['settings_submission_transparency_enabled'] = 'Abilita la trasparenza dell\'intelligenza artificiale per gli invii';
$string['settings_submission_transparency_enabled_desc'] = 'Abilita la dichiarazione di presentazione delle attività sostenute. La modalità è configurata per attività.';
$string['settings_submission_default_mode'] = 'Predefinito per le nuove attività';
$string['settings_submission_default_mode_desc'] = 'Si applica a forum, glossario, wiki, ecc. finché un\'attività non salva la propria modalità. Senza una modalità non disabilitata, i campi KI rimangono nascosti.';
$string['settings_submission_bridge_status'] = 'Assegna lo stato del bridge';
$string['bridge_status_ok'] = 'Il bridge Assegna è installato su {$a}.';
$string['bridge_status_not_deployed'] = 'Manca il bridge assegnato su {$a}. La tipologia di presentazione “Dichiarazione di trasparenza AI” non è quindi disponibile.';
$string['bridge_status_no_source'] = 'La sorgente del bridge manca nel plugin locale su {$a}. Si prega di ricaricare completamente il plugin v2.2.4+.';
$string['bridge_status_no_assign'] = 'Il modulo mod_assign di Moodle non è presente.';
$string['bridge_status_help_source'] = 'Sorgente (all\'interno del plugin locale): {$a}';
$string['bridge_status_help_target'] = 'Target (creato automaticamente): {$a}';
$string['bridge_status_help_upgrade'] = 'Correzione: esegui Notifiche o CLI: php local/zsk_ai_generated/cli/deploy_assign_bridge.php – quindi esegui nuovamente Notifiche.';
$string['submission_mode_label'] = 'Trasparenza dell\'IA';
$string['submission_mode_disabled'] = 'Disabilitato';
$string['submission_mode_optional'] = 'Opzionale';
$string['submission_mode_required'] = 'Necessario';
$string['submission_mode_help'] = 'Controlla se gli studenti possono o devono dichiarare l\'utilizzo dell\'intelligenza artificiale quando inviano il lavoro.';
$string['submission_form_heading'] = 'Assistenza dell\'IA';
$string['submission_ai_used'] = 'IA utilizzata';
$string['submission_ai_used_no'] = 'NO';
$string['submission_ai_used_yes'] = 'SÌ';
$string['submission_usage_heading'] = 'Ambito di utilizzo';
$string['submission_usage_brainstorming'] = 'Brainstorming';
$string['submission_usage_outline'] = 'Contorno';
$string['submission_usage_language'] = 'Correzione della lingua';
$string['submission_usage_translation'] = 'Traduzione';
$string['submission_usage_draft'] = 'Bozza di testo';
$string['submission_usage_code'] = 'Codice del programma';
$string['submission_usage_other'] = 'Altro';
$string['submission_tool'] = 'Attrezzo';
$string['submission_description'] = 'Descrizione';
$string['submission_display_heading'] = 'Assistenza dell\'IA';
$string['submission_display_used'] = 'Usato:';
$string['submission_display_tool'] = 'Attrezzo:';
$string['submission_display_usage'] = 'Ambito:';
$string['submission_display_description'] = 'Descrizione:';
$string['submission_list_badge_label'] = 'AI';
$string['submission_list_badge_tooltip'] = 'Creato con l\'assistenza dell\'intelligenza artificiale.';
$string['submission_error_usage_required'] = 'Seleziona almeno un ambito di utilizzo quando è stata utilizzata l\'intelligenza artificiale.';
$string['submission_error_tool_required'] = 'Specificare lo strumento utilizzato quando è stata utilizzata l\'intelligenza artificiale.';
$string['submission_error_description_required'] = 'Fornisci una descrizione di quando è stata utilizzata l\'intelligenza artificiale.';
$string['privacy:metadata:submission'] = 'Dichiarazioni di trasparenza dell\'IA per le presentazioni';
$string['privacy:metadata:submission_userid'] = 'Utente che ha effettuato la dichiarazione';
$string['privacy:metadata:submission_aiused'] = 'Se è stata utilizzata l\'intelligenza artificiale';
$string['privacy:metadata:submission_tool'] = 'Strumento utilizzato';
$string['privacy:metadata:submission_description'] = 'Descrizione dell\'uso dell\'IA';
