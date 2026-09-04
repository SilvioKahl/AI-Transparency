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

$string['pluginname'] = 'Маркировка ZSK AI для курсов';
$string['admin_category'] = 'Маркировка ZSK AI для курсов';
$string['settings'] = 'Настройки';
$string['settings_intro'] = 'Отмечайте курсы и отдельные занятия, содержащие контент, созданный искусственным интеллектом, на страницах курсов, страницах занятий и в списках курсов.';
$string['settings_heading'] = 'Маркировка курсов с помощью ИИ';
$string['settings_enabled'] = 'Включить маркировку AI';
$string['settings_enabled_desc'] = 'Позволяет помечать курсы и отдельные мероприятия как созданные искусственным интеллектом и отображать значок на соответствующих страницах и в списках курсов.';
$string['settings_badgelabel'] = 'Текст значка';
$string['settings_badgelabel_info'] = 'Метка значка берется из языковых пакетов плагина (строка <code>badge_default</code>) и соответствует языку отображения пользователя. Настройте его в разделе <strong>Администрирование сайта → Язык → Настройка языка</strong>: компонент <code>local_zsk_ai_generated</code>, строковый идентификатор <code>badge_default</code>. Это масштабируется для любого количества установленных языков без дополнительных полей в этих настройках.';
$string['settings_badgepartial'] = 'Значок для частичной маркировки AI';
$string['settings_badgepartial_desc'] = 'Показывает значок на плитках курса, когда только отдельные действия (а не весь курс) помечены как созданные искусственным интеллектом.';
$string['badge_default'] = 'ИИ сгенерировал';
$string['badge_tooltip'] = 'Некоторые части этого курса были созданы при поддержке искусственного интеллекта. Это может быть контур, изображение или часть текста.';
$string['activity_badge_tooltip'] = 'Это занятие или материал были созданы при поддержке искусственного интеллекта.';
$string['form_heading'] = 'Маркировка ИИ';
$string['form_label'] = 'Контент, созданный искусственным интеллектом';
$string['form_help'] = 'Если этот параметр включен, на странице курса и в списках курсов отображается видимый значок. Отдельные действия можно отметить отдельно в настройках действий.';
$string['form_limit_reached'] = 'Достигнут бесплатный лимит отметок {$a} (курсы и мероприятия вместе взятые). Для дополнительной маркировки необходим лицензионный ключ с префиксом ZSK-AI-.';
$string['activity_form_heading'] = 'Маркировка ИИ';
$string['activity_form_label'] = 'Контент, созданный искусственным интеллектом';
$string['activity_form_help'] = 'Если эта функция включена, на странице активности и в обзоре курса отображается зеленый значок.';
$string['activity_form_course_flagged'] = 'Весь курс уже помечен как созданный искусственным интеллектом. Отдельные виды деятельности не нуждаются в отдельной маркировке.';
$string['course_notice'] = 'Этот курс содержит контент, созданный с использованием искусственного интеллекта.';
$string['activity_notice'] = 'Это действие или материал были созданы с использованием искусственного интеллекта.';
$string['license_settings_title'] = 'Лицензия ZSK AI на маркировку';
$string['license_heading_desc'] = 'Введите премиум-лицензионный ключ (префикс ZSK-AI-). Без ключа допускается маркировка до {$a} (курсы и мероприятия считаются вместе).';
$string['license_server_url'] = 'URL-адрес сервера лицензий';
$string['license_server_url_desc'] = 'Полный URL-адрес конечной точки проверки, например. https://license.example.com/api/v1/verify.php';
$string['license_grace_days'] = 'Льготный период (дни)';
$string['license_grace_days_desc'] = 'Премиум-функции Days остаются активными после неудачной проверки.';
$string['license_key'] = 'Лицензионный ключ';
$string['license_key_desc'] = 'Премиум-лицензионный ключ с префиксом ZSK-AI-.';
$string['license_status'] = 'Статус лицензии';
$string['license_status_free'] = 'Активна бесплатная версия (маркировка {$a->used}/{$a->max}).';
$string['license_status_premium'] = 'Премиум-лицензия активна.';
$string['license_status_premium_slots'] = 'Премиум-лицензия активна (сайты {$a->used}/{$a->max}).';
$string['license_status_grace'] = 'Премиум в льготный период ({$a} дней).';
$string['license_status_key_no_server'] = 'Лицензионный ключ сохранен, но URL-адрес сервера не настроен.';
$string['license_status_key_unverified'] = 'Лицензионный ключ не удалось проверить.';
$string['license_error_no_server'] = 'Настройте URL-адрес сервера лицензий.';
$string['license_error_network'] = 'Сервер лицензий недоступен.';
$string['license_error_invalid'] = 'Неверный лицензионный ключ.';
$string['license_error_expired'] = 'Срок действия лицензионного ключа истек.';
$string['license_error_inactive'] = 'Лицензионный ключ деактивирован.';
$string['license_error_site_limit'] = 'Достигнут предел количества сайтов (макс. {$a}).';
$string['license_error_site_mismatch'] = 'URL-адрес сайта не лицензирован.';
$string['license_error_plugin_mismatch'] = 'Лицензионный ключ недействителен для этого плагина.';
$string['task_verify_license'] = 'Маркировка ZSK AI: проверка лицензии';
$string['settings_meta_heading'] = 'Метаданные прозрачности';
$string['settings_meta_heading_desc'] = 'Необязательные дополнительные поля при обозначении курсов и мероприятий. Все поля являются необязательными и могут быть включены или отключены индивидуально.';
$string['settings_meta_ampel'] = 'Показать долю AI (светофор)';
$string['settings_meta_ampel_desc'] = 'Позволяет указать, является ли контент в основном созданным человеком, с помощью ИИ или в основном созданным ИИ.';
$string['settings_meta_tool'] = 'Показать инструмент искусственного интеллекта';
$string['settings_meta_tool_desc'] = 'Позволяет выбрать используемый инструмент искусственного интеллекта (ChatGPT, Claude, Gemini, Copilot или другое).';
$string['settings_meta_reviewer'] = 'Показать рецензента';
$string['settings_meta_reviewer_desc'] = 'Позволяет назначить проверяющего человека из Moodle.';
$string['settings_meta_disclaimer'] = 'Показать отказ от ответственности';
$string['settings_meta_disclaimer_desc'] = 'Позволяет выбрать заранее заданный текст заявления об отказе от ответственности для учащихся.';
$string['settings_learner_notice'] = 'Уведомление учащегося';
$string['settings_learner_notice_desc'] = 'Дополнительное уведомление на страницах курса и мероприятий для учащихся. Оставьте пустым, чтобы использовать текст по умолчанию.';
$string['learner_notice_default'] = 'Пожалуйста, критически просмотрите контент, созданный искусственным интеллектом, и свяжитесь со своим учителем, если у вас есть вопросы.';
$string['meta_form_intro'] = 'Дополнительные сведения о прозрачности (все поля необязательны):';
$string['meta_level'] = 'доля ИИ';
$string['meta_level_human'] = 'В основном создано человеком';
$string['meta_level_assisted'] = 'с помощью искусственного интеллекта';
$string['meta_level_mostly_ai'] = 'В основном создано искусственным интеллектом';
$string['meta_tool'] = 'инструмент искусственного интеллекта';
$string['meta_tool_chatgpt'] = 'ЧатGPT';
$string['meta_tool_claude'] = 'Клод';
$string['meta_tool_gemini'] = 'Близнецы';
$string['meta_tool_copilot'] = 'Microsoft второй пилот';
$string['meta_tool_other'] = 'Другой';
$string['meta_tool_other_label'] = 'Другой инструмент (свободный текст)';
$string['meta_reviewer'] = 'Рецензент';
$string['meta_disclaimer'] = 'Отказ от ответственности';
$string['meta_disclaimer_none'] = 'Без дополнительного текста';
$string['meta_disclaimer_generated'] = 'созданный искусственным интеллектом';
$string['meta_disclaimer_assisted'] = 'С помощью искусственного интеллекта и редактирования';
$string['meta_disclaimer_reviewed'] = 'Создано и проверено ИИ';
$string['meta_disclaimer_validated'] = 'Сгенерировано, проверено и одобрено с помощью ИИ';
$string['meta_disclaimer_text_generated'] = 'Этот контент был создан с помощью искусственного интеллекта.';
$string['meta_disclaimer_text_assisted'] = 'Этот контент был создан при поддержке искусственного интеллекта и отредактирован людьми.';
$string['meta_disclaimer_text_reviewed'] = 'Этот контент был создан с помощью искусственного интеллекта и проверен квалифицированным специалистом.';
$string['meta_disclaimer_text_validated'] = 'Этот контент был создан с помощью искусственного интеллекта, проверен и одобрен.';
$string['meta_aicreated'] = 'Дата создания';
$string['activity_course_meta_summary'] = 'Показать прозрачность ИИ';
$string['settings_meta_course_activity'] = 'Метаданные активности на странице курса';
$string['settings_meta_course_activity_desc'] = 'Определяет, отображаются ли метаданные для индивидуально помеченных действий в обзоре курса. Не используется, если маркирован весь курс.';
$string['settings_meta_course_activity_off'] = 'Выкл. (только значок)';
$string['settings_meta_course_activity_no_view'] = 'Только без страницы отслеживания (рекомендуется)';
$string['settings_meta_course_activity_always'] = 'Всегда на странице курса';
$string['privacy:metadata'] = 'Плагин сохраняет для каждого курса и каждого вида деятельности, помечен ли контент как созданный искусственным интеллектом. При необходимости сохраняются метаданные прозрачности, включая рецензента и последнего редактора. Изменения могут регистрироваться в журнале аудита.';
$string['privacy:metadata:meta'] = 'Дополнительные метаданные прозрачности для курсов и мероприятий с маркировкой AI.';
$string['privacy:metadata:humanreviewer'] = 'Идентификатор пользователя человека, указанного в качестве рецензента.';
$string['privacy:metadata:usermodified'] = 'Идентификатор пользователя, который последним сохранил метаданные.';
$string['privacy:metadata:audit'] = 'Аудит записей журнала на предмет изменений маркировки и метаданных.';
$string['privacy:metadata:audit_userid'] = 'Идентификатор пользователя человека, внесшего изменение.';
$string['viewcompliance'] = 'Просмотр панели соответствия и журнала аудита';
$string['dashboard_title'] = 'Маркировка AI: информационная панель соответствия';
$string['auditlog_title'] = 'Маркировка AI: журнал аудита';
$string['dashboard_summary_heading'] = 'Обзор';
$string['dashboard_summary_courses'] = 'Помеченные курсы';
$string['dashboard_summary_activities'] = 'Помеченные действия';
$string['dashboard_summary_total'] = 'Общая маркировка';
$string['dashboard_summary_meta'] = 'Записи с метаданными';
$string['dashboard_summary_audit'] = 'Записи аудита (30 дней)';
$string['dashboard_col_target'] = 'Уровень';
$string['dashboard_col_course'] = 'Курс';
$string['dashboard_col_activity'] = 'Активность';
$string['dashboard_col_modified'] = 'Последнее изменение';
$string['dashboard_col_links'] = 'Ссылки';
$string['dashboard_target_course'] = 'Курс';
$string['dashboard_target_activity'] = 'Активность';
$string['dashboard_link_course'] = 'Страница курса';
$string['dashboard_link_settings'] = 'Настройки';
$string['dashboard_link_activity'] = 'Активность';
$string['dashboard_no_results'] = 'Помеченных курсов или мероприятий не найдено.';
$string['dashboard_unknown_course'] = 'Неизвестный курс';
$string['dashboard_unknown_activity'] = 'Неизвестная активность';
$string['dashboard_unknown_user'] = 'Неизвестный пользователь';
$string['audit_col_time'] = 'Время';
$string['audit_col_user'] = 'Пользователь';
$string['audit_col_action'] = 'Действие';
$string['audit_col_details'] = 'Подробности';
$string['audit_action_flag_set'] = 'Маркировочный набор';
$string['audit_action_flag_cleared'] = 'Маркировка удалена';
$string['audit_action_meta_saved'] = 'Метаданные сохранены.';
$string['audit_action_meta_cleared'] = 'Метаданные удалены';
$string['audit_action_target_deleted'] = 'Цель удалена.';
$string['audit_action_submission_saved'] = 'Прозрачность отправки сохранена.';
$string['audit_deleted_activity'] = 'Удалено действие: {$a->name}';
$string['audit_submission_itemid'] = 'Товар №{$a->id}';
$string['audit_submission_itemlabel'] = 'Товар: {$a->label}';
$string['audit_submission_owner'] = 'Прислал: {$a->name}';
$string['audit_no_results'] = 'Записи аудита не найдены.';
$string['audit_disabled_notice'] = 'Журнал аудита отключен в настройках плагина. Новые записи писаться не будут.';
$string['settings_compliance_heading'] = 'Соблюдение требований и управление';
$string['settings_compliance_heading_desc'] = 'Панель мониторинга и журнал аудита для отслеживания маркировки AI.';
$string['settings_audit_log_enabled'] = 'Включить журнал аудита';
$string['settings_audit_log_enabled_desc'] = 'Регистрирует отметки, метаданные учителей и прозрачность представлений учащихся. Существующие записи остаются при отключении.';
$string['filter_datefrom'] = 'От';
$string['filter_dateto'] = 'К';
$string['filter_search'] = 'Поиск';
$string['filter_any'] = 'Любой';
$string['filter_apply'] = 'Применить фильтр';
$string['export_csv'] = 'Экспортировать в формате CSV';
$string['settings_submission_heading'] = 'Прозрачность AI для подачи заявок';
$string['settings_submission_heading_desc'] = 'Позволяет учащимся документировать использование ИИ в своих материалах. Поддерживается: Задания, Форум, Глоссарий, Wiki, База данных, Мастерская.';
$string['settings_submission_core_patch_status'] = 'Основная интеграция (форум, глоссарий, Wiki, база данных, мастерская)';
$string['core_patch_status_ok'] = 'Основные файлы для прозрачности подачи интегрированы.';
$string['core_patch_status_missing'] = 'Основная интеграция не завершена: {$a}';
$string['core_patch_status_help_upgrade'] = 'Запустите обновление плагина или скрипт CLI php local/zsk_ai_generated/cli/apply_core_patches.php.';
$string['core_patch_status_help_manual'] = 'При необходимости повторно подайте заявку после обновления ядра Moodle. Требуется доступ для записи в мод/форум, мод/глоссарий, мод/вики, мод/мастерскую и мод/данные.';
$string['submission_activity_heading'] = 'Прозрачность AI, представленная студентами';
$string['settings_submission_transparency_enabled'] = 'Включить прозрачность AI для отправки';
$string['settings_submission_transparency_enabled_desc'] = 'Включает декларацию отправки для поддерживаемых действий. Режим настраивается для каждого действия.';
$string['settings_submission_default_mode'] = 'По умолчанию для новых действий';
$string['settings_submission_default_mode_desc'] = 'Применяется к форуму, глоссарию, вики и т. д., пока действие не сохранит свой собственный режим. Без неотключенного режима поля KI остаются скрытыми.';
$string['settings_submission_bridge_status'] = 'Назначить статус моста';
$string['bridge_status_ok'] = 'Мост Assign установлен по адресу {$a}.';
$string['bridge_status_not_deployed'] = 'Назначенный мост отсутствует в {$a}. Таким образом, тип подачи «Декларация прозрачности ИИ» недоступен.';
$string['bridge_status_no_source'] = 'Исходный код моста отсутствует в локальном плагине по адресу {$a}. Пожалуйста, полностью перезалейте плагин v2.2.4+.';
$string['bridge_status_no_assign'] = 'Модуль mod_assign в Moodle отсутствует.';
$string['bridge_status_help_source'] = 'Источник (внутри локального плагина): {$a}';
$string['bridge_status_help_target'] = 'Цель (создается автоматически): {$a}';
$string['bridge_status_help_upgrade'] = 'Исправление: запустите «Уведомления» или CLI: php local/zsk_ai_generated/cli/deploy_assign_bridge.php – затем снова запустите «Уведомления».';
$string['submission_mode_label'] = 'Прозрачность ИИ';
$string['submission_mode_disabled'] = 'Неполноценный';
$string['submission_mode_optional'] = 'Необязательный';
$string['submission_mode_required'] = 'Необходимый';
$string['submission_mode_help'] = 'Определяет, могут или должны ли учащиеся заявлять об использовании ИИ при отправке работы.';
$string['submission_form_heading'] = 'AI-помощь';
$string['submission_ai_used'] = 'ИИ используется';
$string['submission_ai_used_no'] = 'Нет';
$string['submission_ai_used_yes'] = 'Да';
$string['submission_usage_heading'] = 'Область использования';
$string['submission_usage_brainstorming'] = 'Мозговой штурм';
$string['submission_usage_outline'] = 'Контур';
$string['submission_usage_language'] = 'Языковая коррекция';
$string['submission_usage_translation'] = 'Перевод';
$string['submission_usage_draft'] = 'Черновой текст';
$string['submission_usage_code'] = 'Программный код';
$string['submission_usage_other'] = 'Другой';
$string['submission_tool'] = 'Инструмент';
$string['submission_description'] = 'Описание';
$string['submission_display_heading'] = 'AI-помощь';
$string['submission_display_used'] = 'Использовал:';
$string['submission_display_tool'] = 'Инструмент:';
$string['submission_display_usage'] = 'Объем:';
$string['submission_display_description'] = 'Описание:';
$string['submission_list_badge_label'] = 'ИИ';
$string['submission_list_badge_tooltip'] = 'Создано с помощью ИИ.';
$string['submission_error_usage_required'] = 'Пожалуйста, выберите хотя бы одну сферу использования, когда использовался ИИ.';
$string['submission_error_tool_required'] = 'Пожалуйста, укажите инструмент, который использовался при использовании ИИ.';
$string['submission_error_description_required'] = 'Пожалуйста, дайте описание, когда использовался ИИ.';
$string['privacy:metadata:submission'] = 'Заявления о прозрачности ИИ для подачи заявок';
$string['privacy:metadata:submission_userid'] = 'Пользователь, подавший заявление';
$string['privacy:metadata:submission_aiused'] = 'Использовался ли ИИ';
$string['privacy:metadata:submission_tool'] = 'Используемый инструмент';
$string['privacy:metadata:submission_description'] = 'Описание использования ИИ';
