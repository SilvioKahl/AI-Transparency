# Roadmap: KI-Transparenz nach Aktivitätstyp

**Dokumentation:** [INSTALLATION_ADMIN.md](INSTALLATION_ADMIN.md) · [TESTPLAN_KI_TRANSPARENZ.md](TESTPLAN_KI_TRANSPARENZ.md)

Grundlage: Dokument **„Aktivitätstypen für KI“** sowie die bestehende Architektur in
`local_zsk_ai_generated` (generische Metadaten + modulspezifische Adapter).

## Architekturprinzip (für alle Typen gleich)

| Schicht | Aufgabe | Bereits vorhanden |
|---------|---------|-------------------|
| **Datenmodell** | `local_zsk_ai_generated_item_meta` (`contextid`, `component`, `itemid`, `userid`, …) | Ja |
| **Konfiguration** | `local_zsk_ai_generated_cm_config` (Modus: deaktiviert / optional / verpflichtend) | Ja |
| **API** | `transparency_service` (get / save / delete / validate) | Ja |
| **Formular & Anzeige** | `assign_adapter`, `{mod}_adapter`, `renderer`, `usage_types` | Assign + Forum, Glossar, Wiki, Datenbank, Workshop |
| **Integration** | Moodle-spezifische Bridge (Hook, Subplugin, Form-Callback) | Assign (Subplugin) + Core-Patches für übrige Typen |

Jeder neue Aktivitätstyp erhält:

1. Konstante `COMPONENT_*` in `transparency_service`
2. Adapter-Klasse `{mod}_adapter.php` (Formular, Speichern, Anzeige)
3. Technische Bridge (wo Moodle es verlangt) oder Hook in `lib.php` / `db/hooks.php`
4. Eintrag in der Aktivitäts-Einstellung (Modus pro Kursmodul)
5. Testfälle im Testplan (siehe `TESTPLAN_KI_TRANSPARENZ.md`)

---

## Priorisierung laut PDF

### Stufe 1 – Erledigt

| Aktivität | PDF-Bezug | Integration | `itemid` |
|-----------|-----------|-------------|----------|
| **Aufgabe** (Datei + Online-Text) | Aufgabe (Dateiupload / Online-Text) | `assignsubmission_zskassign` → `assign_adapter` | Submission-ID |

---

### Stufe 2 – Core-Aktivitäten (erledigt in 2.3.0)

| Aktivität | PDF | Integration | `itemid` | Status |
|-----------|-----|-------------|----------|--------|
| **Forum** | Forum | Core-Patch `post.php` + `discussion_list.php` + Events | `postid` | Verfügbar |
| **Glossar** | Glossar | Core-Patch `edit.php` + Events | `entryid` | Verfügbar |
| **Wiki** | Wiki | Core-Patch `edit_form.php` + Events | `pageid` | Verfügbar |
| **Datenbank** | Datenbank | Core-Patch `edit.php` | `recordid` | Verfügbar |

**Gemeinsame Einstellung:** Modus in Aktivitäts-Einstellungen (wie bei Assign), über
`coursemodule_standard_elements` + modulspezifische Erweiterung beim Speichern.

---

### Stufe 3 – Workshop (erledigt in 2.3.0)

| Aktivität | PDF | Integration | `itemid` | Status |
|-----------|-----|-------------|----------|--------|
| **Workshop** | Workshop | Core-Patch `submission_form.php` + Events | `submissionid` | Verfügbar |

---

### Stufe 4 – Journal / Portfolio / Reflexion

| Aktivität | PDF | Hinweis |
|-----------|-----|---------|
| **Journal-Plugins** (z. B. `mod_journal`, `mod_ejournal`) | Journal/Portfolio | Pro Plugin eigener Adapter; oft ähnliche Formular-API |
| **Reflection-Plugins** | Reflexionen | Hoher KI-Bezug laut PDF – fachlich wichtig |

Vorgehen: Plugin pro Installation identifizieren → Adapter + ggf. dünne Bridge.

---

### Stufe 5 – H5P

| Aktivität | PDF | Hinweis |
|-----------|-----|---------|
| **H5P** (Studierende erstellen Inhalte) | H5P | Nur relevant, wenn Studierende **eigene** H5P-Inhalte anlegen dürfen; sonst Dozenten-Inhalt |

Integrationspunkt: abhängig von `mod_hvp` / `mod_h5pactivity` und Berechtigungen.

---

### Stufe 6 – Externe / optionale Plugins (API)

PDF nennt u. a.: E-Portfolio, Mahara, Etherpad, OnlyOffice, Collabora, BBB-Uploads, Learning Journals.

**Vorgehen:** Öffentliche API in `transparency_service` dokumentieren; externe Plugins rufen
`save_submission_metadata()` / `get_submission_metadata()` mit passendem `component`-String auf
(z. B. `mod_etherpad`, `local_mahara`).

Kein Core-Code in `local_zsk_ai_generated` pro Plugin – nur SDK + Beispiel.

---

## Nächster konkreter Schritt (Empfehlung)

1. **Forum** (`mod_forum`) – häufigste Abgabe neben Assign  
2. **Glossar** – einfacher Einstieg, wenig Sonderlogik  
3. **Datenbank** – strukturiert ähnlich Glossar  
4. **Wiki** – Versionierung beachten  
5. **Workshop** – nach Erfahrung aus Stufe 2–4  

---

## Was pro Stufe geliefert werden muss

- [ ] Adapter-Klasse + Lang-Strings  
- [ ] Aktivitäts-Einstellung (Modus)  
- [ ] Formular-Integration (Moodle Forms API)  
- [ ] Anzeige für Lehrende (getrennt vom Inhalt)  
- [ ] Privacy-Provider erweitern  
- [ ] Observer (Löschen von Posts/Einträgen)  
- [ ] Testplan-Abschnitt + manuelle Tests  
- [ ] Backup/Restore-Vorbereitung  
- [ ] Doku (Installation nur wenn zusätzliche Bridge nötig)  

---

## Abgrenzung zur Dozenten-KI-Kennzeichnung

Die **bestehende** Kennzeichnung von Kursinhalten durch Dozenten (`local_zsk_ai_generated`,
Badges, Metadaten in `local_zsk_ai_generated_meta`) bleibt **unverändert**.

Studenten-KI-Transparenz nutzt **ausschließlich** `local_zsk_ai_generated_item_meta`.
