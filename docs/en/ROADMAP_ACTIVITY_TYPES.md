# Roadmap: AI transparency by activity type

**Documentation:** [INSTALLATION_ADMIN.md](INSTALLATION_ADMIN.md) · [TESTPLAN_AI_TRANSPARENCY.md](TESTPLAN_AI_TRANSPARENCY.md)

Based on the document **“Activity types for AI”** and the existing architecture in
`local_zsk_ai_generated` (generic metadata + module-specific adapters).

## Architecture principle (same for all types)

| Layer | Task | Already available |
|-------|------|-------------------|
| **Data model** | `local_zsk_ai_generated_item_meta` (`contextid`, `component`, `itemid`, `userid`, …) | Yes |
| **Configuration** | `local_zsk_ai_generated_cm_config` (mode: disabled / optional / required) | Yes |
| **API** | `transparency_service` (get / save / delete / validate) | Yes |
| **Form & display** | `assign_adapter`, `{mod}_adapter`, `renderer`, `usage_types` | Assign + Forum, Glossary, Wiki, Database, Workshop |
| **Integration** | Moodle-specific bridge (hook, subplugin, form callback) | Assign (subplugin) + core patches for other types |

Each new activity type receives:

1. Constant `COMPONENT_*` in `transparency_service`
2. Adapter class `{mod}_adapter.php` (form, save, display)
3. Technical bridge (where Moodle requires it) or hook in `lib.php` / `db/hooks.php`
4. Entry in activity settings (mode per course module)
5. Test cases in the test plan (see `TESTPLAN_AI_TRANSPARENCY.md`)

---

## Prioritisation

### Stage 1 – Complete

| Activity | Reference | Integration | `itemid` |
|----------|-----------|-------------|----------|
| **Assignment** (file + online text) | Assignment | `assignsubmission_zskassign` → `assign_adapter` | Submission ID |

---

### Stage 2 – Core activities (complete in 2.3.0)

| Activity | Integration | `itemid` | Status |
|----------|-------------|----------|--------|
| **Forum** | Core patch `post.php` + `discussion_list.php` + events | `postid` | Available |
| **Glossary** | Core patch `edit.php` + events | `entryid` | Available |
| **Wiki** | Core patch `edit_form.php` + events | `pageid` | Available |
| **Database** | Core patch `edit.php` | `recordid` | Available |

**Shared setting:** Mode in activity settings (as for Assign), via
`coursemodule_standard_elements` + module-specific extension on save.

---

### Stage 3 – Workshop (complete in 2.3.0)

| Activity | Integration | `itemid` | Status |
|----------|-------------|----------|--------|
| **Workshop** | Core patch `submission_form.php` + events | `submissionid` | Available |

---

### Stage 4 – Journal / portfolio / reflection

| Activity | Note |
|----------|------|
| **Journal plugins** (e.g. `mod_journal`, `mod_ejournal`) | Separate adapter per plugin; often similar form API |
| **Reflection plugins** | High AI relevance – important pedagogically |

Approach: identify plugin per installation → adapter + thin bridge if needed.

---

### Stage 5 – H5P

| Activity | Note |
|----------|------|
| **H5P** (students create content) | Relevant only when students may **create their own** H5P content; otherwise teacher content |

Integration point: depends on `mod_hvp` / `mod_h5pactivity` and permissions.

---

### Stage 6 – External / optional plugins (API)

PDF mentions e.g.: e-portfolio, Mahara, Etherpad, OnlyOffice, Collabora, BBB uploads, learning journals.

**Approach:** Document public API in `transparency_service`; external plugins call
`save_submission_metadata()` / `get_submission_metadata()` with appropriate `component` string
(e.g. `mod_etherpad`, `local_mahara`).

No core code in `local_zsk_ai_generated` per plugin – SDK + example only.

---

## Next concrete step (recommendation)

1. **Forum** (`mod_forum`) – most common submission besides Assign  
2. **Glossary** – simple entry point, little special logic  
3. **Database** – structured similarly to Glossary  
4. **Wiki** – note versioning  
5. **Workshop** – after experience from stages 2–4  

---

## Deliverables per stage

- [ ] Adapter class + language strings  
- [ ] Activity setting (mode)  
- [ ] Form integration (Moodle Forms API)  
- [ ] Display for teachers (separate from content)  
- [ ] Extend privacy provider  
- [ ] Observer (delete posts/entries)  
- [ ] Test plan section + manual tests  
- [ ] Backup/restore preparation  
- [ ] Documentation (installation only if extra bridge needed)  

---

## Distinction from teacher AI labelling

**Existing** labelling of course content by teachers (`local_zsk_ai_generated`,
badges, metadata in `local_zsk_ai_generated_meta`) remains **unchanged**.

Student AI transparency uses **only** `local_zsk_ai_generated_item_meta`.
