# Testplan: KI-Transparenz bei Studierenden-Abgaben

**Plugin:** `local_zsk_ai_generated` (+ Assign-Bridge `assignsubmission_zskassign`)  
**Stand:** Stufe 1–3 produktiv (Aufgabe, Forum, Glossar, Wiki, Datenbank, Workshop); weitere Typen siehe [ROADMAP_AKTIVITAETSTYPEN.md](ROADMAP_AKTIVITAETSTYPEN.md)  
**Installation:** [INSTALLATION_ADMIN.md](INSTALLATION_ADMIN.md) · [INSTALLATION_ABGABEN.md](INSTALLATION_ABGABEN.md)  
**Ziel:** Nachweis, dass KI-Angaben korrekt erfasst, gespeichert, angezeigt und geschützt werden – ohne Regression der Dozenten-KI-Kennzeichnung.

---

## 1. Testumgebung

| Feld | Wert |
|------|------|
| Moodle-Version | 4.1+ (getestet auf: _____) |
| Plugin-Version | local ≥ 2.4.0, assignsubmission deployt |
| Browser | Chrome / Firefox / Edge |
| Sprache | DE (optional EN-Stichprobe) |

### Rollen

| Rolle | Testnutzer | Kurzname |
|-------|------------|----------|
| Site-Admin | | T-Admin |
| Lehrende/r | | T-Doz |
| Studierende/r A | | T-Std-A |
| Studierende/r B | | T-Std-B |

### Testkurs

- Ein Kurz **„Test KI-Transparenz“** mit mindestens einer **Aufgabe** und (später) weiteren Aktivitäten laut Roadmap.

---

## 2. Installations- und Infrastrukturtests

| ID | Test | Schritte | Erwartung | OK |
|----|------|----------|-----------|-----|
| I-01 | Local-Plugin installiert | `local/zsk_ai_generated/version.php` vorhanden | Version ≥ 2.4.0 | ☐ |
| I-02 | Bridge deployt | Prüfen: `mod/assign/submission/zskassign/version.php` | Ordner existiert | ☐ |
| I-03 | Kein falscher Ordner | Prüfen: `mod/zskassign/` | **Existiert nicht** | ☐ |
| I-04 | DB-Tabellen | Nach Upgrade | `local_zsk_ai_generated_item_meta`, `_cm_config` vorhanden | ☐ |
| I-05 | Abgabetyp sichtbar | Admin → Plugins → Aufgabe → Abgabetypen | „KI-Transparenz-Erklärung“ gelistet & aktivierbar | ☐ |
| I-06 | Bridge-Status | Local-Plugin → Einstellungen → Assign-Bridge Status | „Installiert“ (grün) | ☐ |
| I-07 | Upgrade ohne Fehler | Benachrichtigungen nach Update | Kein PHP-Fehler | ☐ |

---

## 3. Globale Einstellungen

| ID | Test | Schritte | Erwartung | OK |
|----|------|----------|-----------|-----|
| G-01 | Plugin aktiv | Einstellungen → KI-Kennzeichnung aktivieren = Ja | Dozenten-Funktionen weiter nutzbar | ☐ |
| G-02 | Abgaben aktiv | KI-Transparenz bei Abgaben = Ja | Assign-Abgabetyp nutzbar | ☐ |
| G-03 | Abgaben aus | KI-Transparenz bei Abgaben = Nein | Kein KI-Bereich bei Abgabe; Abgabetyp inaktiv | ☐ |
| G-04 | Regression Badge | Kurs als KI-generiert markieren | Badge/Hinweis wie vorher | ☐ |

---

## 4. Aufgabe (mod_assign) – Konfiguration

| ID | Test | Schritte | Erwartung | OK |
|----|------|----------|-----------|-----|
| A-C01 | Abgabetypen sichtbar | Aufgabe bearbeiten → Abgabetypen | Checkbox „KI-Transparenz-Erklärung“ + Dropdown Modus | ☐ |
| A-C02 | Modus Deaktiviert | Modus = Deaktiviert, speichern | Student sieht keinen KI-Bereich | ☐ |
| A-C03 | Modus Optional | Modus = Optional | KI-Bereich sichtbar, Abgabe ohne Angabe möglich | ☐ |
| A-C04 | Modus Verpflichtend | Modus = Verpflichtend | Siehe Abschnitt 5 (Validierung) | ☐ |
| A-C05 | Mit Online-Text | Online-Text + KI-Transparenz aktiv | Beide Bereiche im Abgabeformular | ☐ |
| A-C06 | Mit Datei | Dateiabgabe + KI-Transparenz aktiv | Beide Bereiche im Abgabeformular | ☐ |
| A-C07 | Speichern Dozent | modedit.php speichern | **Kein** PHP-Fehler | ☐ |

---

## 5. Aufgabe – Studierenden-Abgabe (Funktion)

### 5.1 Formular

| ID | Test | Schritte | Erwartung | OK |
|----|------|----------|-----------|-----|
| A-S01 | Bereich sichtbar | Als T-Std-A → Abgabe bearbeiten | Header „KI-Unterstützung“ | ☐ |
| A-S02 | KI = Nein | „Nein“ wählen, abgeben | Keine Pflichtfelder Umfang/Werkzeug | ☐ |
| A-S03 | KI = Ja, Felder | „Ja“ → Umfang (Mehrfach), Werkzeug, Beschreibung | Felder ein-/ausblendbar; Mehrfachauswahl Umfang | ☐ |
| A-S04 | Nicht im Abgabetext | Abgabe mit KI-Angaben | Online-Text enthält **keine** KI-Metadaten | ☐ |

### 5.2 Validierung (Modus Verpflichtend)

| ID | Test | Schritte | Erwartung | OK |
|----|------|----------|-----------|-----|
| A-V01 | Ja ohne Umfang | Ja, Umfang leer | Abgabe blockiert / Fehlermeldung | ☐ |
| A-V02 | Ja ohne Werkzeug | Umfang ok, Werkzeug leer | Abgabe blockiert | ☐ |
| A-V03 | Ja vollständig | Umfang + Werkzeug + Beschreibung | Abgabe erfolgreich | ☐ |
| A-V04 | Nein | „Nein“ bei verpflichtendem Modus | Abgabe **erlaubt** | ☐ |

### 5.3 Bearbeiten

| ID | Test | Schritte | Erwartung | OK |
|----|------|----------|-----------|-----|
| A-E01 | Nachträglich ändern | Solange Abgabe offen: Angaben ändern | Neue Werte gespeichert | ☐ |
| A-E02 | Nach Frist | Nach Abgabeschluss | Keine Bearbeitung (Moodle-Standard) | ☐ |

---

## 6. Aufgabe – Anzeige & Berechtigungen

| ID | Test | Schritte | Erwartung | OK |
|----|------|----------|-----------|-----|
| A-A01 | Dozent beim Bewerten | Einreichung prüfen | KI-Box getrennt vom Lösungstext | ☐ |
| A-A02 | Inhalt korrekt | KI=Ja mit Testdaten | Verwendet, Umfang (Liste), Werkzeug, Beschreibung | ☐ |
| A-A03 | KI=Nein | Student wählte Nein | Anzeige „Verwendet: Nein“ | ☐ |
| A-A04 | Student eigene | T-Std-A sieht eigene Abgabe | Eigene KI-Angaben sichtbar | ☐ |
| A-A05 | Student fremd | T-Std-B sieht Abgabe von A | **Keine** KI-Angaben von A (sofern nicht bewertend) | ☐ |
| A-A06 | Admin | Als Admin bewerten | Alle Angaben sichtbar | ☐ |

---

## 7. Datenspeicherung (optional, Admin/DB)

| ID | Test | Prüfung | Erwartung | OK |
|----|------|---------|-----------|-----|
| D-01 | Metadaten-Tabelle | Eintrag nach Abgabe | Zeile in `local_zsk_ai_generated_item_meta` | ☐ |
| D-02 | Zuordnung | Felder prüfen | `component=mod_assign`, `itemid`=Submission-ID, `userid` korrekt | ☐ |
| D-03 | Config | Modus gespeichert | Eintrag in `local_zsk_ai_generated_cm_config` für cmid | ☐ |
| D-04 | Löschen Submission | Abgabe löschen | Metadaten-Zeile entfernt | ☐ |
| D-05 | Löschen Aktivität | Aufgabe löschen | Metadaten + cm_config bereinigt | ☐ |

---

## 8. Datenschutz (Privacy API)

| ID | Test | Schritte | Erwartung | OK |
|----|------|----------|-----------|-----|
| P-01 | Export | Datenschutz-Export für T-Std-A | KI-Angaben im Export enthalten | ☐ |
| P-02 | Löschung | Löschantrag für Nutzer | KI-Metadaten des Nutzers entfernt/anonymisiert | ☐ |

---

## 9. Regression – Dozenten-KI-Kennzeichnung

| ID | Test | Erwartung | OK |
|----|------|-----------|-----|
| R-01 | Kurs als KI markieren | Unverändert zu vorher | ☐ |
| R-02 | Aktivität als KI markieren | Unverändert | ☐ |
| R-03 | Compliance-Dashboard | Weiter erreichbar | ☐ |
| R-04 | Audit-Log | Weiter funktionsfähig | ☐ |

---

## 10. Vorlage für künftige Aktivitätstypen (Forum, Wiki, …)

Für jeden neuen Typ aus der Roadmap dieselben Blöcke abarbeiten:

| Block | Prüfpunkte |
|-------|------------|
| **Installation** | Eigene Bridge nötig? Ordnerpfad korrekt? |
| **Konfiguration** | Modus in Aktivitätseinstellungen |
| **Formular** | KI-Bereich beim Erstellen/Bearbeiten des Beitrags |
| **Validierung** | Optional vs. Verpflichtend |
| **Anzeige Lehrende** | Getrennte KI-Box |
| **Berechtigungen** | Nur eigene vs. alle (Lehrende) |
| **itemid** | Korrekte ID (Post, Entry, Record, …) |
| **Löschen** | Metadaten mit Inhalt entfernt |
| **Regression** | Bestehende Assign-Tests weiter grün |

### Forum (Stufe 2 – Vorschlag)

| ID | Test | Erwartung |
|----|------|-----------|
| F-01 | Neues Diskussionsthema | KI-Bereich im Formular |
| F-02 | Antwort auf Beitrag | KI-Bereich im Antwortformular |
| F-03 | Dozent liest Thread | KI-Angaben pro Beitrag sichtbar |

*(Implementierung folgt – Tests vorbereitet.)*

---

## 11. Abnahmekriterien Stufe 1 (Aufgabe)

Die Stufe 1 gilt als **bestanden**, wenn:

- [ ] Alle Tests **I-01 bis I-07** bestanden  
- [ ] Alle Tests **G-01, G-02, G-04** bestanden  
- [ ] Alle Tests **A-C01 bis A-C07** bestanden  
- [ ] Alle Tests **A-S01 bis A-S04** bestanden  
- [ ] Alle Tests **A-V01 bis A-V04** bestanden (Modus Verpflichtend)  
- [ ] Alle Tests **A-A01 bis A-A06** bestanden  
- [ ] Alle Tests **R-01 bis R-04** bestanden  
- [ ] Keine offenen **Blocker**-Bugs  

Optional für Release: **D-***, **P-***, **A-E***.

---

## 12. Testprotokoll

| Datum | Tester | Moodle-Version | Plugin-Version | Ergebnis | Anmerkungen |
|-------|--------|----------------|----------------|----------|-------------|
| | | | | ☐ bestanden ☐ mit Auflagen ☐ nicht bestanden | |

---

## Anhang: Typische Fehlerbilder

| Symptom | Ursache | Lösung |
|---------|---------|--------|
| Nur Text + Datei, kein KI-Typ | Bridge fehlt | `mod/assign/submission/zskassign/` deployen |
| PHP undefined function | Alte Plugin-Version | ≥ 2.2.8, `transparency_service.php` aktualisieren |
| Fehler „falscher Ort mod/zskassign“ | Falsch kopiert | `mod/zskassign/` löschen |
| modedit.php Fehler | Siehe oben | Plugin aktualisieren |

Siehe auch: [INSTALLATION_ABGABEN.md](INSTALLATION_ABGABEN.md)
