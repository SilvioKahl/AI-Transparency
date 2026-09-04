# Klickanleitung für Dozenten

**Plugin:** `local_zsk_ai_generated` (ZSK KI-Kennzeichnung für Kurse)  
**Ziel:** Kurse und Aktivitäten als KI-generiert kennzeichnen; Studenten bei Abgaben zur KI-Dokumentation verpflichten oder dazu einladen.

**Weitere Dokumentation:** [Installationsanleitung](INSTALLATION_ADMIN.md) · [Einstellungen](EINSTELLUNGEN.md) · [Studenten-Anleitung](KLICKANLEITUNG_STUDENTEN.md)

---

## Voraussetzungen

Der **Systembetreuer** hat das Plugin installiert und unter **Website-Administration → Plugins → Lokale Plugins → ZSK KI-Kennzeichnung für Kurse → Einstellungen** mindestens aktiviert:

- **KI-Kennzeichnung aktivieren** = Ja  
- **KI-Transparenz bei Abgaben aktivieren** = Ja (falls Sie Abgabe-Erklärungen nutzen wollen)

Für **Aufgaben** (`mod_assign`) muss zusätzlich der Abgabetyp **KI-Transparenz-Erklärung** unter **Website-Administration → Plugins → Aktivitäten → Aufgabe → Abgabetypen** aktiv sein. Details: [INSTALLATION_ABGABEN.md](INSTALLATION_ABGABEN.md).

**Mehrsprachigkeit:** Badge-Text und Tooltips folgen der Sprache, die der Nutzer im Moodle-Sprachmenü gewählt hat (nicht nur der Profilsprache).

---

## Teil A: Kurs oder Aktivität als „KI generiert“ markieren (Dozenten-Inhalte)

Das betrifft **von Ihnen erstelltes Kursmaterial** (nicht die KI-Erklärung der Studenten bei Abgaben).

### A1 – Gesamten Kurs kennzeichnen

1. Kurs öffnen  
2. **Kursadministration** (Zahnrad) → **Kurseinstellungen**  
3. Abschnitt **KI-Kennzeichnung** aufklappen  
4. Häkchen **Mit KI generiert** setzen  
5. Optional: Transparenz-Metadaten ausfüllen (KI-Anteil, Werkzeug, Prüfer, Hinweis)  
6. **Speichern**

**Ergebnis:** Hinweisbox auf der Kursseite, Badge in Kurslisten; alle Aktivitäten gelten als vom Kurs abgedeckt (kein Extra-Badge pro Aktivität nötig).

### A2 – Nur eine einzelne Aktivität kennzeichnen

*(Nur sinnvoll, wenn der **gesamte Kurs nicht** bereits als KI-generiert markiert ist.)*

1. Kurs öffnen  
2. Aktivität bearbeiten: Zahnrad an der Aktivität → **Einstellungen bearbeiten**  
   – oder: Aktivität anklicken → **Einstellungen** (Tab)  
3. Abschnitt **KI-Kennzeichnung**  
4. Häkchen **Mit KI generiert** setzen  
5. Optional: Metadaten ausfüllen  
6. **Speichern und zum Kurs**

**Ergebnis:** Grünes Badge **„KI generiert“** neben dem Aktivitätsnamen auf der Kursseite; Hinweis auf der Aktivitätsseite. Mouseover auf dem Badge zeigt Details im Tooltip.

### A3 – Kennzeichnung aufheben

Gleicher Weg wie A1 oder A2 → Häkchen **Mit KI generiert** entfernen → Speichern.

---

## Teil B: KI-Transparenz bei Studenten-Abgaben

Damit **Studenten** bei einer Abgabe angeben, ob und wie sie KI genutzt haben.

Unterstützte Aktivitäten: **Aufgabe, Forum, Glossar, Wiki, Datenbank, Workshop**

### B1 – Modus pro Aktivität einstellen

1. Aktivität bearbeiten (wie bei A2)  
2. Abschnitt **KI-Transparenz bei Studenten-Abgaben** (bzw. **KI-Transparenz**)  
3. Modus wählen:

| Modus | Bedeutung |
|--------|-----------|
| **Deaktiviert** | Kein KI-Formular für Studenten |
| **Optional** | Studenten *können* KI angeben, müssen aber nicht |
| **Verpflichtend** | Bei „KI verwendet: Ja“ sind Werkzeug, Umfang und Beschreibung Pflicht |

4. **Speichern und zum Kurs**

**Hinweis:** Der **Standardmodus für neue Aktivitäten** wird vom Systembetreuer global gesetzt (gleiche Plugin-Einstellungsseite → **Standard für neue Aktivitäten**).

### B2 – Aufgabe (`mod_assign`) zusätzlich konfigurieren

1. Aufgabe bearbeiten  
2. Abschnitt **Abgabetypen**  
3. Häkchen **KI-Transparenz-Erklärung** setzen  
4. **KI-Transparenz:** Optional oder Verpflichtend wählen  
5. Mindestens **einen weiteren** Abgabetyp aktivieren (Online-Text und/oder Dateiabgabe)  
6. Speichern

Ohne aktivierten Abgabetyp erscheint das KI-Formular in der Aufgabe nicht.

### B3 – Wo Sie Abgabe-Badges der Studenten sehen

| Aktivität | Wo das Badge erscheint |
|-----------|-------------------------|
| Forum | Neben dem Betreff des Beitrags |
| Glossar | Neben dem Begriff |
| Wiki | Neben dem Seitentitel |
| Datenbank | Neben dem Eintrag (Liste und Einzelansicht) |
| Workshop | Bei geöffneter Einreichung (URL mit `submissionid=…`) |
| Aufgabe | In der Abgabeübersicht / Bewertungsansicht beim Einreichungstext |

Badge-Text: **„KI generiert“** (bzw. **„KI“** in Listen). Mouseover zeigt Werkzeug, Umfang, Beschreibung.

**Als Dozent** sehen Sie alle Abgabe-Badges in Ihrem Kurs. **Studenten** sehen Badges bei Forum, Glossar, Wiki und Datenbank auch an **fremden** öffentlichen Beiträgen. Bei **Aufgaben** und **Workshop** gelten engere Regeln (siehe Klickanleitung Studenten).

---

## Teil C: Übersicht und Nachvollziehbarkeit (optional)

### Compliance-Dashboard

**Website-Administration** oder direkt: `/local/zsk_ai_generated/dashboard.php`  
*(Berechtigung `viewcompliance` – typisch Manager/Systembetreuer, kann zugewiesen werden)*

Übersicht aller gekennzeichneten Kurse und Aktivitäten mit Metadaten.

### Audit-Log

`/local/zsk_ai_generated/auditlog.php`

Protokolliert u. a.:

- Kennzeichnungen am Kurs/Aktivität  
- gespeicherte KI-Angaben bei Abgaben  
- Löschungen

---

## Kurz-Checkliste vor Semesterstart

- [ ] Plugin und Core-Integration vom Systembetreuer bestätigt  
- [ ] Global: KI-Kennzeichnung + Abgabe-Transparenz aktiv  
- [ ] Pro Aktivität: Modus **Optional** oder **Verpflichtend** gesetzt  
- [ ] Bei Aufgaben: Abgabetyp **KI-Transparenz-Erklärung** aktiv  
- [ ] Stichprobe: als Test-Student einreichen und Badge prüfen

---

## Häufige Fragen

**Der gesamte Kurs ist markiert – muss ich jede Aktivität einzeln markieren?**  
Nein. Die Kurs-Kennzeichnung gilt für das Dozenten-Material überall. Abgabe-Transparenz ist trotzdem **pro Aktivität** separat einzustellen (Teil B).

**Student sieht kein KI-Formular.**  
Modus auf **Optional** oder **Verpflichtend** stellen; bei Aufgaben zusätzlich den Abgabetyp aktivieren.

**Badge auf der Kursseite ohne Tooltip.**  
Browser-Cache leeren; nach Plugin-Update **Caches leeren** (Systembetreuer).

**Tooltip in falscher Sprache.**  
Seit Plugin v2.4.20 folgen Badge und Tooltip der **Session-Sprache** (Sprachmenü). Profilsprache und Anzeigesprache können abweichen – zum Testen die Sprache im Footer/Menü wechseln.

---

*Stand: Plugin-Version 2.4.20 – Silvio Kuhn / die-schulungsexperten.de*
