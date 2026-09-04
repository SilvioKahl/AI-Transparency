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
 * German language strings for local_zsk_ai_generated.
 *
 * @package    local_zsk_ai_generated
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'ZSK KI-Kennzeichnung für Kurse';
$string['admin_category'] = 'ZSK KI-Kennzeichnung für Kurse';
$string['settings'] = 'Einstellungen';
$string['settings_intro'] = 'Kennzeichnung von Kursen und einzelnen Aktivitäten mit KI-generierten Inhalten auf Kursseiten, Aktivitätsseiten und in Kurslisten.';
$string['settings_heading'] = 'KI-Kennzeichnung für Kurse';
$string['settings_enabled'] = 'KI-Kennzeichnung aktivieren';
$string['settings_enabled_desc'] = 'Ermöglicht die Markierung von Kursen und einzelnen Aktivitäten als KI-generiert und zeigt das Kennzeichen auf den jeweiligen Seiten und in Kurslisten.';
$string['settings_badgelabel'] = 'Kennzeichen-Text';
$string['settings_badgelabel_info'] = 'Der Badge-Text kommt aus den Sprachdateien des Plugins (String <code>badge_default</code>) und folgt der Anzeigesprache des Nutzers. Anpassen unter <strong>Website-Administration → Sprache → Sprachanpassung</strong>: Komponente <code>local_zsk_ai_generated</code>, String-ID <code>badge_default</code>. So skaliert die Pflege mit beliebig vielen installierten Sprachen, ohne zusätzliche Felder in diesen Einstellungen.';
$string['settings_badgepartial'] = 'Badge bei teilweiser KI-Kennzeichnung';
$string['settings_badgepartial_desc'] = 'Zeigt das Kennzeichen auch auf der Kurskachel, wenn nur einzelne Aktivitäten (nicht der gesamte Kurs) als KI-generiert markiert sind.';
$string['badge_default'] = 'KI generiert';
$string['badge_tooltip'] = 'Einige Teile dieses Kurses wurden mit KI-Unterstützung erstellt. Das kann die Gliederung, ein Bild oder ein Teil des Textes sein.';
$string['activity_badge_tooltip'] = 'Diese Aktivität bzw. dieses Material wurde mit KI-Unterstützung erstellt.';
$string['form_heading'] = 'KI-Kennzeichnung';
$string['form_label'] = 'Mit KI generiert';
$string['form_help'] = 'Wenn aktiviert, wird auf der Kursseite und in Kurslisten ein sichtbares Kennzeichen angezeigt. Einzelne Aktivitäten können separat in den Aktivitätseinstellungen markiert werden.';
$string['form_limit_reached'] = 'Das Free-Limit von {$a} Kennzeichnungen (Kurse und Aktivitäten zusammen) ist erreicht. Für weitere Kennzeichnungen ist ein Lizenzschlüssel mit Präfix ZSK-AI- erforderlich.';
$string['activity_form_heading'] = 'KI-Kennzeichnung';
$string['activity_form_label'] = 'Mit KI generiert';
$string['activity_form_help'] = 'Wenn aktiviert, wird auf der Aktivitätsseite und in der Kursübersicht ein grünes Kennzeichen angezeigt.';
$string['activity_form_course_flagged'] = 'Der gesamte Kurs ist bereits als KI-generiert gekennzeichnet. Einzelne Aktivitäten müssen nicht extra markiert werden.';
$string['course_notice'] = 'Dieser Kurs enthält Inhalte, die mit KI generiert wurden.';
$string['activity_notice'] = 'Diese Aktivität bzw. dieses Material wurde mit KI generiert.';
$string['license_settings_title'] = 'ZSK KI-Kennzeichnung Lizenz';
$string['license_heading_desc'] = 'Premium-Lizenzschlüssel eingeben (Präfix ZSK-AI-). Ohne Schlüssel sind bis zu {$a} Kennzeichnungen möglich (Kurse und Aktivitäten zusammen gezählt).';
$string['license_server_url'] = 'Lizenzserver-URL';
$string['license_server_url_desc'] = 'Vollständige URL zum Verify-Endpunkt, z. B. https://license.example.com/api/v1/verify.php';
$string['license_grace_days'] = 'Karenzzeit (Tage)';
$string['license_grace_days_desc'] = 'Tage, in denen Premium-Funktionen nach fehlgeschlagener Prüfung weiter gelten.';
$string['license_key'] = 'Lizenzschlüssel';
$string['license_key_desc'] = 'Premium-Lizenzschlüssel mit Präfix ZSK-AI-.';
$string['license_status'] = 'Lizenzstatus';
$string['license_status_free'] = 'Free-Version aktiv ({$a->used}/{$a->max} Kennzeichnungen).';
$string['license_status_premium'] = 'Premium-Lizenz aktiv.';
$string['license_status_premium_slots'] = 'Premium-Lizenz aktiv ({$a->used}/{$a->max} Systeme).';
$string['license_status_grace'] = 'Premium in Karenzzeit ({$a} Tage).';
$string['license_status_key_no_server'] = 'Lizenzschlüssel gespeichert, aber keine Server-URL konfiguriert.';
$string['license_status_key_unverified'] = 'Lizenzschlüssel konnte nicht verifiziert werden.';
$string['license_error_no_server'] = 'Bitte die Lizenzserver-URL konfigurieren.';
$string['license_error_network'] = 'Lizenzserver nicht erreichbar.';
$string['license_error_invalid'] = 'Ungültiger Lizenzschlüssel.';
$string['license_error_expired'] = 'Lizenzschlüssel abgelaufen.';
$string['license_error_inactive'] = 'Lizenzschlüssel deaktiviert.';
$string['license_error_site_limit'] = 'Systemlimit erreicht (max. {$a}).';
$string['license_error_site_mismatch'] = 'Site-URL nicht lizenziert.';
$string['license_error_plugin_mismatch'] = 'Lizenzschlüssel nicht für dieses Plugin gültig.';
$string['task_verify_license'] = 'ZSK KI-Kennzeichnung: Lizenz prüfen';
$string['settings_meta_heading'] = 'Transparenz-Metadaten';
$string['settings_meta_heading_desc'] = 'Optionale Zusatzfelder beim Kennzeichnen von Kursen und Aktivitäten. Alle Felder sind optional und können einzeln ein- oder ausgeschaltet werden.';
$string['settings_meta_ampel'] = 'KI-Anteil (Ampel) anzeigen';
$string['settings_meta_ampel_desc'] = 'Ermöglicht die Angabe, ob Inhalte überwiegend menschlich, KI-unterstützt oder überwiegend KI-generiert sind.';
$string['settings_meta_tool'] = 'KI-Tool anzeigen';
$string['settings_meta_tool_desc'] = 'Ermöglicht die Auswahl des verwendeten KI-Tools (ChatGPT, Claude, Gemini, Copilot oder Sonstiges).';
$string['settings_meta_reviewer'] = 'Prüfer/in anzeigen';
$string['settings_meta_reviewer_desc'] = 'Ermöglicht die Zuordnung einer prüfenden Person aus Moodle.';
$string['settings_meta_disclaimer'] = 'Disclaimer anzeigen';
$string['settings_meta_disclaimer_desc'] = 'Ermöglicht die Auswahl eines vordefinierten Disclaimer-Textes für Lernende.';
$string['settings_learner_notice'] = 'Lernhinweis';
$string['settings_learner_notice_desc'] = 'Zusätzlicher Hinweis auf Kurs- und Aktivitätsseiten für Lernende. Leer lassen für den Standardtext.';
$string['learner_notice_default'] = 'Bitte prüfen Sie KI-generierte Inhalte kritisch und wenden Sie sich bei Fragen an Ihre Lehrperson.';
$string['meta_form_intro'] = 'Optionale Transparenz-Angaben (alle Felder optional):';
$string['meta_level'] = 'KI-Anteil';
$string['meta_level_human'] = 'Überwiegend menschlich erstellt';
$string['meta_level_assisted'] = 'KI-unterstützt';
$string['meta_level_mostly_ai'] = 'Überwiegend KI-generiert';
$string['meta_tool'] = 'KI-Tool';
$string['meta_tool_chatgpt'] = 'ChatGPT';
$string['meta_tool_claude'] = 'Claude';
$string['meta_tool_gemini'] = 'Gemini';
$string['meta_tool_copilot'] = 'Microsoft Copilot';
$string['meta_tool_other'] = 'Sonstiges';
$string['meta_tool_other_label'] = 'Sonstiges Tool (Freitext)';
$string['meta_reviewer'] = 'Prüfer/in';
$string['meta_disclaimer'] = 'Disclaimer';
$string['meta_disclaimer_none'] = 'Kein zusätzlicher Text';
$string['meta_disclaimer_generated'] = 'KI-generiert';
$string['meta_disclaimer_assisted'] = 'KI-unterstützt und bearbeitet';
$string['meta_disclaimer_reviewed'] = 'KI-generiert und geprüft';
$string['meta_disclaimer_validated'] = 'KI-generiert, geprüft und freigegeben';
$string['meta_disclaimer_text_generated'] = 'Dieser Inhalt wurde mit Hilfe von KI erstellt.';
$string['meta_disclaimer_text_assisted'] = 'Dieser Inhalt wurde mit KI-Unterstützung erstellt und von Menschen bearbeitet.';
$string['meta_disclaimer_text_reviewed'] = 'Dieser Inhalt wurde mit KI erstellt und von einer qualifizierten Person geprüft.';
$string['meta_disclaimer_text_validated'] = 'Dieser Inhalt wurde mit KI erstellt, geprüft und freigegeben.';
$string['meta_aicreated'] = 'Erstellungsdatum';
$string['activity_course_meta_summary'] = 'KI-Transparenz anzeigen';
$string['settings_meta_course_activity'] = 'Aktivitäts-Metadaten auf der Kursseite';
$string['settings_meta_course_activity_desc'] = 'Steuert, ob Metadaten einzeln gekennzeichneter Aktivitäten direkt in der Kursübersicht angezeigt werden. Bei ganzer Kurs-Kennzeichnung entfällt dies.';
$string['settings_meta_course_activity_off'] = 'Aus (nur Badge)';
$string['settings_meta_course_activity_no_view'] = 'Nur ohne Folgeseite (empfohlen)';
$string['settings_meta_course_activity_always'] = 'Immer auf der Kursseite';
$string['privacy:metadata'] = 'Das Plugin speichert pro Kurs und pro Aktivität, ob Inhalte als KI-generiert gekennzeichnet sind. Optional werden Transparenz-Metadaten gespeichert, darunter Prüfer/in und letzte Bearbeitung. Änderungen können im Audit-Log protokolliert werden.';
$string['privacy:metadata:meta'] = 'Optionale Transparenz-Metadaten zu KI-gekennzeichneten Kursen und Aktivitäten.';
$string['privacy:metadata:humanreviewer'] = 'Die User-ID der als Prüfer/in angegebenen Person.';
$string['privacy:metadata:usermodified'] = 'Die User-ID der Person, die die Metadaten zuletzt gespeichert hat.';
$string['privacy:metadata:audit'] = 'Audit-Log-Einträge zu Kennzeichnungs- und Metadatenänderungen.';
$string['privacy:metadata:audit_userid'] = 'Die User-ID der Person, die die Änderung vorgenommen hat.';
$string['viewcompliance'] = 'Compliance-Dashboard und Audit-Log anzeigen';
$string['dashboard_title'] = 'KI-Kennzeichnung: Compliance-Dashboard';
$string['auditlog_title'] = 'KI-Kennzeichnung: Audit-Log';
$string['dashboard_summary_heading'] = 'Übersicht';
$string['dashboard_summary_courses'] = 'Gekennzeichnete Kurse';
$string['dashboard_summary_activities'] = 'Gekennzeichnete Aktivitäten';
$string['dashboard_summary_total'] = 'Kennzeichnungen gesamt';
$string['dashboard_summary_meta'] = 'Einträge mit Metadaten';
$string['dashboard_summary_audit'] = 'Audit-Einträge (30 Tage)';
$string['dashboard_col_target'] = 'Ebene';
$string['dashboard_col_course'] = 'Kurs';
$string['dashboard_col_activity'] = 'Aktivität';
$string['dashboard_col_modified'] = 'Zuletzt geändert';
$string['dashboard_col_links'] = 'Links';
$string['dashboard_target_course'] = 'Kurs';
$string['dashboard_target_activity'] = 'Aktivität';
$string['dashboard_link_course'] = 'Kursseite';
$string['dashboard_link_settings'] = 'Einstellungen';
$string['dashboard_link_activity'] = 'Aktivität';
$string['dashboard_no_results'] = 'Keine gekennzeichneten Kurse oder Aktivitäten gefunden.';
$string['dashboard_unknown_course'] = 'Unbekannter Kurs';
$string['dashboard_unknown_activity'] = 'Unbekannte Aktivität';
$string['dashboard_unknown_user'] = 'Unbekannter Benutzer';
$string['audit_col_time'] = 'Zeitpunkt';
$string['audit_col_user'] = 'Benutzer';
$string['audit_col_action'] = 'Aktion';
$string['audit_col_details'] = 'Details';
$string['audit_action_flag_set'] = 'Kennzeichnung gesetzt';
$string['audit_action_flag_cleared'] = 'Kennzeichnung entfernt';
$string['audit_action_meta_saved'] = 'Metadaten gespeichert';
$string['audit_action_meta_cleared'] = 'Metadaten entfernt';
$string['audit_action_target_deleted'] = 'Ziel gelöscht';
$string['audit_action_submission_saved'] = 'Abgabe-Transparenz gespeichert';
$string['audit_deleted_activity'] = 'Gelöschte Aktivität: {$a->name}';
$string['audit_submission_itemid'] = 'Eintrag #{$a->id}';
$string['audit_submission_itemlabel'] = 'Eintrag: {$a->label}';
$string['audit_submission_owner'] = 'Abgegeben von: {$a->name}';
$string['audit_no_results'] = 'Keine Audit-Einträge gefunden.';
$string['audit_disabled_notice'] = 'Das Audit-Log ist in den Plugin-Einstellungen deaktiviert. Es werden keine neuen Einträge geschrieben.';
$string['settings_compliance_heading'] = 'Compliance & Governance';
$string['settings_compliance_heading_desc'] = 'Dashboard und Audit-Log für Nachvollziehbarkeit von KI-Kennzeichnungen.';
$string['settings_audit_log_enabled'] = 'Audit-Log aktivieren';
$string['settings_audit_log_enabled_desc'] = 'Protokolliert Kennzeichnungen, Lehrer-Metadaten und Studierenden-Abgaben (KI-Transparenz). Bestehende Einträge bleiben erhalten, wenn deaktiviert.';
$string['filter_datefrom'] = 'Von';
$string['filter_dateto'] = 'Bis';
$string['filter_search'] = 'Suche';
$string['filter_any'] = 'Alle';
$string['filter_apply'] = 'Filter anwenden';
$string['export_csv'] = 'Als CSV exportieren';

$string['settings_submission_heading'] = 'KI-Transparenz bei Abgaben';
$string['settings_submission_heading_desc'] = 'Ermöglicht Studierenden, den Einsatz von KI bei eigenen Abgaben zu dokumentieren. Unterstützt: Aufgaben, Forum, Glossar, Wiki, Datenbank, Workshop.';
$string['settings_submission_core_patch_status'] = 'Core-Integration (Forum, Glossar, Wiki, Datenbank, Workshop)';
$string['core_patch_status_ok'] = 'Core-Dateien für KI-Transparenz sind integriert.';
$string['core_patch_status_missing'] = 'Core-Integration unvollständig: {$a}';
$string['core_patch_status_help_upgrade'] = 'Plugin-Upgrade ausführen oder CLI-Skript php local/zsk_ai_generated/cli/apply_core_patches.php starten.';
$string['core_patch_status_help_manual'] = 'Nach Moodle-Core-Updates ggf. erneut anwenden. Schreibzugriff auf mod/forum, mod/glossary, mod/wiki, mod/workshop und mod/data erforderlich.';
$string['submission_activity_heading'] = 'KI-Transparenz bei Studierenden-Abgaben';
$string['settings_submission_transparency_enabled'] = 'KI-Transparenz bei Abgaben aktivieren';
$string['settings_submission_transparency_enabled_desc'] = 'Aktiviert die Abgabe-Erklärung für unterstützte Aktivitäten. Der Modus wird pro Aktivität konfiguriert.';
$string['settings_submission_default_mode'] = 'Standard für neue Aktivitäten';
$string['settings_submission_default_mode_desc'] = 'Gilt für Forum, Glossar, Wiki usw., solange in den Aktivitätseinstellungen kein eigener Modus gespeichert wurde. Ohne diese Einstellung bleiben KI-Felder unsichtbar.';
$string['settings_submission_bridge_status'] = 'Assign-Bridge Status';

$string['bridge_status_ok'] = 'Assign-Bridge ist installiert unter {$a}.';
$string['bridge_status_not_deployed'] = 'Assign-Bridge fehlt unter {$a}. Der Abgabetyp „KI-Transparenz-Erklärung“ ist deshalb nicht verfügbar.';
$string['bridge_status_no_source'] = 'Bridge-Quellcode fehlt im Local-Plugin unter {$a}. Bitte Plugin v2.2.4+ vollständig neu hochladen.';
$string['bridge_status_no_assign'] = 'Das Moodle-Modul mod_assign ist nicht vorhanden.';
$string['bridge_status_help_source'] = 'Quelle (im Local-Plugin): {$a}';
$string['bridge_status_help_target'] = 'Ziel (wird automatisch angelegt): {$a}';
$string['bridge_status_help_upgrade'] = 'Lösung: Benachrichtigungen ausführen oder CLI: php local/zsk_ai_generated/cli/deploy_assign_bridge.php – danach erneut Benachrichtigungen.';

$string['submission_mode_label'] = 'KI-Transparenz';
$string['submission_mode_disabled'] = 'Deaktiviert';
$string['submission_mode_optional'] = 'Optional';
$string['submission_mode_required'] = 'Verpflichtend';
$string['submission_mode_help'] = 'Legt fest, ob Studierende bei Abgaben eine KI-Erklärung abgeben müssen oder können.';

$string['submission_form_heading'] = 'KI-Unterstützung';
$string['submission_ai_used'] = 'KI verwendet';
$string['submission_ai_used_no'] = 'Nein';
$string['submission_ai_used_yes'] = 'Ja';
$string['submission_usage_heading'] = 'Umfang der Nutzung';
$string['submission_usage_brainstorming'] = 'Brainstorming';
$string['submission_usage_outline'] = 'Gliederung';
$string['submission_usage_language'] = 'Sprachkorrektur';
$string['submission_usage_translation'] = 'Übersetzung';
$string['submission_usage_draft'] = 'Textentwurf';
$string['submission_usage_code'] = 'Programmcode';
$string['submission_usage_other'] = 'Sonstiges';
$string['submission_tool'] = 'Werkzeug';
$string['submission_description'] = 'Beschreibung';

$string['submission_display_heading'] = 'KI-Unterstützung';
$string['submission_display_used'] = 'Verwendet:';
$string['submission_display_tool'] = 'Werkzeug:';
$string['submission_display_usage'] = 'Umfang:';
$string['submission_display_description'] = 'Beschreibung:';

$string['submission_list_badge_label'] = 'KI';
$string['submission_list_badge_tooltip'] = 'Mit KI-Unterstützung erstellt.';

$string['submission_error_usage_required'] = 'Bitte geben Sie mindestens einen Nutzungsumfang an, wenn KI verwendet wurde.';
$string['submission_error_tool_required'] = 'Bitte geben Sie das verwendete Werkzeug an, wenn KI verwendet wurde.';
$string['submission_error_description_required'] = 'Bitte geben Sie eine Beschreibung an, wenn KI verwendet wurde.';

$string['privacy:metadata:submission'] = 'KI-Transparenz-Angaben bei Abgaben';
$string['privacy:metadata:submission_userid'] = 'Nutzer, der die Angaben gemacht hat';
$string['privacy:metadata:submission_aiused'] = 'Ob KI verwendet wurde';
$string['privacy:metadata:submission_tool'] = 'Verwendetes Werkzeug';
$string['privacy:metadata:submission_description'] = 'Beschreibung der KI-Nutzung';
