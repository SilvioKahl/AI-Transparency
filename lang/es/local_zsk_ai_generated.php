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

$string['pluginname'] = 'Etiquetado ZSK AI para cursos';
$string['admin_category'] = 'Etiquetado ZSK AI para cursos';
$string['settings'] = 'Ajustes';
$string['settings_intro'] = 'Marque cursos y actividades individuales que contengan contenido generado por IA en páginas de cursos, páginas de actividades y listados de cursos.';
$string['settings_heading'] = 'Etiquetado de IA para cursos';
$string['settings_enabled'] = 'Habilitar el etiquetado de IA';
$string['settings_enabled_desc'] = 'Permite marcar cursos y actividades individuales como generados por IA y muestra una insignia en las páginas relevantes y en las listas de cursos.';
$string['settings_badgelabel'] = 'Texto de la insignia';
$string['settings_badgelabel_info'] = 'La etiqueta de la insignia se toma de los paquetes de idiomas del complemento (cadena <code>badge_default</code>) y sigue el idioma de visualización del usuario. Personalícelo en <strong>Administración del sitio → Idioma → Personalización del idioma</strong>: componente <code>local_zsk_ai_generated</code>, identificador de cadena <code>badge_default</code>. Esto se escala a cualquier número de idiomas instalados sin campos adicionales en estas configuraciones.';
$string['settings_badgepartial'] = 'Insignia para etiquetado parcial de IA';
$string['settings_badgepartial_desc'] = 'Muestra la insignia en los mosaicos del curso cuando solo las actividades individuales (no todo el curso) están marcadas como generadas por IA.';
$string['badge_default'] = 'IA generada';
$string['badge_tooltip'] = 'Algunas partes de este curso se crearon con soporte de IA. Podría ser el esquema, una imagen o parte del texto.';
$string['activity_badge_tooltip'] = 'Esta actividad o material fue creado con soporte de IA.';
$string['form_heading'] = 'etiquetado de IA';
$string['form_label'] = 'Contenido generado por IA';
$string['form_help'] = 'Cuando está habilitado, se muestra una insignia visible en la página del curso y en las listas de cursos. Las actividades individuales se pueden marcar por separado en la configuración de actividades.';
$string['form_limit_reached'] = 'Se ha alcanzado el límite gratuito de {$a} calificaciones (cursos y actividades combinados). Para marcas adicionales se necesita una clave de licencia con el prefijo ZSK-AI-.';
$string['activity_form_heading'] = 'etiquetado de IA';
$string['activity_form_label'] = 'Contenido generado por IA';
$string['activity_form_help'] = 'Cuando está habilitado, se muestra una insignia verde en la página de actividad y en la descripción general del curso.';
$string['activity_form_course_flagged'] = 'Todo el curso ya está marcado como generado por IA. Las actividades individuales no necesitan calificación por separado.';
$string['course_notice'] = 'Este curso contiene contenido generado utilizando IA.';
$string['activity_notice'] = 'Esta actividad o material se generó utilizando IA.';
$string['license_settings_title'] = 'Licencia de etiquetado ZSK AI';
$string['license_heading_desc'] = 'Ingrese una clave de licencia premium (prefijo ZSK-AI-). Sin clave, se permiten hasta {$a} calificaciones (cursos y actividades contabilizados juntos).';
$string['license_server_url'] = 'URL del servidor de licencias';
$string['license_server_url_desc'] = 'URL completa al punto final de verificación, p. https://license.example.com/api/v1/verify.php';
$string['license_grace_days'] = 'Periodo de gracia (días)';
$string['license_grace_days_desc'] = 'Las funciones premium de días permanecen activas después de una verificación fallida.';
$string['license_key'] = 'Clave de licencia';
$string['license_key_desc'] = 'Clave de licencia premium con prefijo ZSK-AI-.';
$string['license_status'] = 'Estado de la licencia';
$string['license_status_free'] = 'Versión gratuita activa (marcas {$a->used}/{$a->max}).';
$string['license_status_premium'] = 'Licencia premium activa.';
$string['license_status_premium_slots'] = 'Licencia premium activa (sitios {$a->used}/{$a->max}).';
$string['license_status_grace'] = 'Prima en periodo de gracia ({$a} días).';
$string['license_status_key_no_server'] = 'La clave de licencia se guardó pero no se configuró la URL del servidor.';
$string['license_status_key_unverified'] = 'No se pudo verificar la clave de licencia.';
$string['license_error_no_server'] = 'Configure la URL del servidor de licencias.';
$string['license_error_network'] = 'Servidor de licencias inalcanzable.';
$string['license_error_invalid'] = 'Clave de licencia no válida.';
$string['license_error_expired'] = 'La clave de licencia expiró.';
$string['license_error_inactive'] = 'Clave de licencia desactivada.';
$string['license_error_site_limit'] = 'Se alcanzó el límite del sitio (máx. {$a}).';
$string['license_error_site_mismatch'] = 'URL del sitio sin licencia.';
$string['license_error_plugin_mismatch'] = 'Clave de licencia no válida para este complemento.';
$string['task_verify_license'] = 'Etiquetado ZSK AI: verificar la licencia';
$string['settings_meta_heading'] = 'Metadatos de transparencia';
$string['settings_meta_heading_desc'] = 'Campos adicionales opcionales al marcar cursos y actividades. Todos los campos son opcionales y se pueden habilitar o deshabilitar individualmente.';
$string['settings_meta_ampel'] = 'Mostrar participación de IA (semáforo)';
$string['settings_meta_ampel_desc'] = 'Permite indicar si el contenido es principalmente creado por humanos, asistido por IA o generado principalmente por IA.';
$string['settings_meta_tool'] = 'Mostrar herramienta de IA';
$string['settings_meta_tool_desc'] = 'Permite seleccionar la herramienta de IA utilizada (ChatGPT, Claude, Gemini, Copilot u Otra).';
$string['settings_meta_reviewer'] = 'Mostrar revisor';
$string['settings_meta_reviewer_desc'] = 'Permite asignar una persona revisora ​​desde Moodle.';
$string['settings_meta_disclaimer'] = 'Mostrar descargo de responsabilidad';
$string['settings_meta_disclaimer_desc'] = 'Permite seleccionar un texto de exención de responsabilidad predefinido para los estudiantes.';
$string['settings_learner_notice'] = 'aviso de aprendizaje';
$string['settings_learner_notice_desc'] = 'Aviso adicional en las páginas de cursos y actividades para estudiantes. Déjelo vacío para usar el texto predeterminado.';
$string['learner_notice_default'] = 'Revise críticamente el contenido generado por IA y comuníquese con su maestro si tiene preguntas.';
$string['meta_form_intro'] = 'Detalles de transparencia opcionales (todos los campos opcionales):';
$string['meta_level'] = 'compartir IA';
$string['meta_level_human'] = 'Mayormente creado por humanos';
$string['meta_level_assisted'] = 'asistido por IA';
$string['meta_level_mostly_ai'] = 'Mayormente generado por IA';
$string['meta_tool'] = 'herramienta de inteligencia artificial';
$string['meta_tool_chatgpt'] = 'ChatGPT';
$string['meta_tool_claude'] = 'claudio';
$string['meta_tool_gemini'] = 'Géminis';
$string['meta_tool_copilot'] = 'Copiloto de Microsoft';
$string['meta_tool_other'] = 'Otro';
$string['meta_tool_other_label'] = 'Otra herramienta (texto libre)';
$string['meta_reviewer'] = 'Crítico';
$string['meta_disclaimer'] = 'Descargo de responsabilidad';
$string['meta_disclaimer_none'] = 'Sin texto adicional';
$string['meta_disclaimer_generated'] = 'generado por IA';
$string['meta_disclaimer_assisted'] = 'Asistida y editada por IA';
$string['meta_disclaimer_reviewed'] = 'Generado y revisado por IA';
$string['meta_disclaimer_validated'] = 'Generado, revisado y aprobado por IA';
$string['meta_disclaimer_text_generated'] = 'Este contenido fue creado con la ayuda de IA.';
$string['meta_disclaimer_text_assisted'] = 'Este contenido fue creado con soporte de IA y editado por humanos.';
$string['meta_disclaimer_text_reviewed'] = 'Este contenido fue creado con IA y revisado por una persona calificada.';
$string['meta_disclaimer_text_validated'] = 'Este contenido fue creado con IA, revisado y aprobado.';
$string['meta_aicreated'] = 'Fecha de creación';
$string['activity_course_meta_summary'] = 'Mostrar transparencia de IA';
$string['settings_meta_course_activity'] = 'Metadatos de actividad en la página del curso.';
$string['settings_meta_course_activity_desc'] = 'Controla si los metadatos de las actividades etiquetadas individualmente se muestran en la descripción general del curso. No se utiliza cuando todo el curso está etiquetado.';
$string['settings_meta_course_activity_off'] = 'Desactivado (solo insignia)';
$string['settings_meta_course_activity_no_view'] = 'Sólo sin página de seguimiento (recomendado)';
$string['settings_meta_course_activity_always'] = 'Siempre en la página del curso.';
$string['privacy:metadata'] = 'El complemento almacena por curso y por actividad si el contenido está marcado como generado por IA. Opcionalmente, se almacenan metadatos de transparencia, incluido el revisor y el último editor. Los cambios pueden registrarse en el registro de auditoría.';
$string['privacy:metadata:meta'] = 'Metadatos de transparencia opcionales para cursos y actividades etiquetados con IA.';
$string['privacy:metadata:humanreviewer'] = 'El ID de usuario de la persona que figura como revisor.';
$string['privacy:metadata:usermodified'] = 'El ID de usuario de la persona que guardó los metadatos por última vez.';
$string['privacy:metadata:audit'] = 'Entradas de registro de auditoría para cambios de etiquetado y metadatos.';
$string['privacy:metadata:audit_userid'] = 'El ID de usuario de la persona que realizó el cambio.';
$string['viewcompliance'] = 'Ver el panel de cumplimiento y el registro de auditoría';
$string['dashboard_title'] = 'Etiquetado con IA: panel de cumplimiento';
$string['auditlog_title'] = 'Etiquetado de IA: registro de auditoría';
$string['dashboard_summary_heading'] = 'Descripción general';
$string['dashboard_summary_courses'] = 'Cursos marcados';
$string['dashboard_summary_activities'] = 'Actividades marcadas';
$string['dashboard_summary_total'] = 'Marcas totales';
$string['dashboard_summary_meta'] = 'Entradas con metadatos';
$string['dashboard_summary_audit'] = 'Entradas de auditoría (30 días)';
$string['dashboard_col_target'] = 'Nivel';
$string['dashboard_col_course'] = 'Curso';
$string['dashboard_col_activity'] = 'Actividad';
$string['dashboard_col_modified'] = 'Última modificación';
$string['dashboard_col_links'] = 'Campo de golf';
$string['dashboard_target_course'] = 'Curso';
$string['dashboard_target_activity'] = 'Actividad';
$string['dashboard_link_course'] = 'página del curso';
$string['dashboard_link_settings'] = 'Ajustes';
$string['dashboard_link_activity'] = 'Actividad';
$string['dashboard_no_results'] = 'No se encontraron cursos o actividades marcados.';
$string['dashboard_unknown_course'] = 'Curso desconocido';
$string['dashboard_unknown_activity'] = 'Actividad desconocida';
$string['dashboard_unknown_user'] = 'Usuario desconocido';
$string['audit_col_time'] = 'Tiempo';
$string['audit_col_user'] = 'Usuario';
$string['audit_col_action'] = 'Acción';
$string['audit_col_details'] = 'Detalles';
$string['audit_action_flag_set'] = 'Conjunto de marcado';
$string['audit_action_flag_cleared'] = 'Marcado borrado';
$string['audit_action_meta_saved'] = 'Metadatos guardados';
$string['audit_action_meta_cleared'] = 'Metadatos borrados';
$string['audit_action_target_deleted'] = 'Objetivo eliminado';
$string['audit_action_submission_saved'] = 'Transparencia del envío guardada';
$string['audit_deleted_activity'] = 'Actividad eliminada: {$a->name}';
$string['audit_submission_itemid'] = 'Artículo #{$a->id}';
$string['audit_submission_itemlabel'] = 'Artículo: {$a->label}';
$string['audit_submission_owner'] = 'Enviado por: {$a->name}';
$string['audit_no_results'] = 'No se encontraron entradas de auditoría.';
$string['audit_disabled_notice'] = 'El registro de auditoría está deshabilitado en la configuración del complemento. No se escribirán nuevas entradas.';
$string['settings_compliance_heading'] = 'Cumplimiento y gobernanza';
$string['settings_compliance_heading_desc'] = 'Panel de control y registro de auditoría para la trazabilidad del etiquetado con IA.';
$string['settings_audit_log_enabled'] = 'Habilitar registro de auditoría';
$string['settings_audit_log_enabled_desc'] = 'Marcas de registros, metadatos de profesores y transparencia de envío de estudiantes. Las entradas existentes permanecen cuando están deshabilitadas.';
$string['filter_datefrom'] = 'From';
$string['filter_dateto'] = 'A';
$string['filter_search'] = 'Buscar';
$string['filter_any'] = 'Cualquier';
$string['filter_apply'] = 'Aplicar filtro';
$string['export_csv'] = 'Exportar como CSV';
$string['settings_submission_heading'] = 'Transparencia de IA para envíos';
$string['settings_submission_heading_desc'] = 'Permite a los estudiantes documentar el uso de la IA en sus propias presentaciones. Compatible: Tareas, Foro, Glosario, Wiki, Base de datos, Taller.';
$string['settings_submission_core_patch_status'] = 'Integración central (foro, glosario, wiki, base de datos, taller)';
$string['core_patch_status_ok'] = 'Se integran archivos principales para la transparencia del envío.';
$string['core_patch_status_missing'] = 'Integración central incompleta: {$a}';
$string['core_patch_status_help_upgrade'] = 'Ejecute la actualización del complemento o el script CLI php local/zsk_ai_generated/cli/apply_core_patches.php.';
$string['core_patch_status_help_manual'] = 'Vuelva a aplicar después de las actualizaciones principales de Moodle si es necesario. Requiere acceso de escritura a mod/foro, mod/glosario, mod/wiki, mod/taller y mod/datos.';
$string['submission_activity_heading'] = 'Transparencia de IA en la presentación de estudiantes';
$string['settings_submission_transparency_enabled'] = 'Habilite la transparencia de IA para los envíos';
$string['settings_submission_transparency_enabled_desc'] = 'Habilita la declaración de presentación de actividades apoyadas. El modo se configura por actividad.';
$string['settings_submission_default_mode'] = 'Predeterminado para nuevas actividades';
$string['settings_submission_default_mode_desc'] = 'Se aplica al foro, glosario, wiki, etc. hasta que una actividad guarde su propio modo. Sin un modo no deshabilitado, los campos KI permanecen ocultos.';
$string['settings_submission_bridge_status'] = 'Asignar estado del puente';
$string['bridge_status_ok'] = 'El puente de asignación está instalado en {$a}.';
$string['bridge_status_not_deployed'] = 'Falta el puente de asignación en {$a}. Por lo tanto, el tipo de envío "Declaración de transparencia de IA" no está disponible.';
$string['bridge_status_no_source'] = 'Falta la fuente del puente en el complemento local en {$a}. Vuelva a cargar el complemento v2.2.4+ por completo.';
$string['bridge_status_no_assign'] = 'El módulo mod_assign de Moodle no está presente.';
$string['bridge_status_help_source'] = 'Fuente (dentro del complemento local): {$a}';
$string['bridge_status_help_target'] = 'Objetivo (creado automáticamente): {$a}';
$string['bridge_status_help_upgrade'] = 'Solución: ejecute Notificaciones o CLI: php local/zsk_ai_generated/cli/deploy_assign_bridge.php; luego ejecute Notificaciones nuevamente.';
$string['submission_mode_label'] = 'Transparencia de la IA';
$string['submission_mode_disabled'] = 'Desactivado';
$string['submission_mode_optional'] = 'Opcional';
$string['submission_mode_required'] = 'Requerido';
$string['submission_mode_help'] = 'Controla si los estudiantes pueden o deben declarar el uso de IA al enviar trabajos.';
$string['submission_form_heading'] = 'asistencia de IA';
$string['submission_ai_used'] = 'IA utilizada';
$string['submission_ai_used_no'] = 'No';
$string['submission_ai_used_yes'] = 'Sí';
$string['submission_usage_heading'] = 'Ámbito de uso';
$string['submission_usage_brainstorming'] = 'Reunión creativa';
$string['submission_usage_outline'] = 'Describir';
$string['submission_usage_language'] = 'Corrección de idioma';
$string['submission_usage_translation'] = 'Traducción';
$string['submission_usage_draft'] = 'Borrador de texto';
$string['submission_usage_code'] = 'código de programa';
$string['submission_usage_other'] = 'Otro';
$string['submission_tool'] = 'Herramienta';
$string['submission_description'] = 'Descripción';
$string['submission_display_heading'] = 'asistencia de IA';
$string['submission_display_used'] = 'Usado:';
$string['submission_display_tool'] = 'Herramienta:';
$string['submission_display_usage'] = 'Alcance:';
$string['submission_display_description'] = 'Descripción:';
$string['submission_list_badge_label'] = 'AI';
$string['submission_list_badge_tooltip'] = 'Creado con asistencia de IA.';
$string['submission_error_usage_required'] = 'Seleccione al menos un ámbito de uso cuando se utilizó IA.';
$string['submission_error_tool_required'] = 'Especifique la herramienta utilizada cuando se utilizó IA.';
$string['submission_error_description_required'] = 'Proporcione una descripción de cuándo se utilizó IA.';
$string['privacy:metadata:submission'] = 'Declaraciones de transparencia de IA para presentaciones';
$string['privacy:metadata:submission_userid'] = 'Usuario que realizó la declaración';
$string['privacy:metadata:submission_aiused'] = 'Si se utilizó IA';
$string['privacy:metadata:submission_tool'] = 'herramienta utilizada';
$string['privacy:metadata:submission_description'] = 'Descripción del uso de la IA';
