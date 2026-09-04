# Test plan: AI transparency for student submissions

**Plugin:** `local_zsk_ai_generated` (+ Assign bridge `assignsubmission_zskassign`)  
**Status:** Stages 1–3 in production (Assignment, Forum, Glossary, Wiki, Database, Workshop); further types see [ROADMAP_ACTIVITY_TYPES.md](ROADMAP_ACTIVITY_TYPES.md)  
**Installation:** [INSTALLATION_ADMIN.md](INSTALLATION_ADMIN.md) · [INSTALLATION_SUBMISSIONS.md](INSTALLATION_SUBMISSIONS.md)  
**Goal:** Verify that AI declarations are captured, stored, displayed, and protected correctly – without regression of teacher AI labelling.

---

## 1. Test environment

| Field | Value |
|-------|-------|
| Moodle version | 4.1+ (tested on: _____) |
| Plugin version | local ≥ 2.4.0, assignsubmission deployed |
| Browser | Chrome / Firefox / Edge |
| Language | DE (optional EN spot check) |

### Roles

| Role | Test user | Short name |
|------|-----------|------------|
| Site admin | | T-Admin |
| Teacher | | T-Tch |
| Student A | | T-Std-A |
| Student B | | T-Std-B |

### Test course

- One short course **“Test AI transparency”** with at least one **assignment** and (later) further activities per roadmap.

---

## 2. Installation and infrastructure tests

| ID | Test | Steps | Expected | OK |
|----|------|-------|----------|-----|
| I-01 | Local plugin installed | `local/zsk_ai_generated/version.php` exists | Version ≥ 2.4.0 | ☐ |
| I-02 | Bridge deployed | Check: `mod/assign/submission/zskassign/version.php` | Folder exists | ☐ |
| I-03 | No wrong folder | Check: `mod/zskassign/` | **Does not exist** | ☐ |
| I-04 | DB tables | After upgrade | `local_zsk_ai_generated_item_meta`, `_cm_config` exist | ☐ |
| I-05 | Submission type visible | Admin → Plugins → Assignment → Submission types | “AI transparency declaration” listed & enableable | ☐ |
| I-06 | Bridge status | Local plugin → Settings → Assign bridge status | “Installed” (green) | ☐ |
| I-07 | Upgrade without error | Notifications after update | No PHP error | ☐ |

---

## 3. Global settings

| ID | Test | Steps | Expected | OK |
|----|------|-------|----------|-----|
| G-01 | Plugin active | Settings → Enable AI labelling = Yes | Teacher features still usable | ☐ |
| G-02 | Submissions active | AI transparency for submissions = Yes | Assign submission type usable | ☐ |
| G-03 | Submissions off | AI transparency for submissions = No | No AI section on submission; submission type inactive | ☐ |
| G-04 | Badge regression | Mark course as AI-generated | Badge/notice as before | ☐ |

---

## 4. Assignment (mod_assign) – configuration

| ID | Test | Steps | Expected | OK |
|----|------|-------|----------|-----|
| A-C01 | Submission types visible | Edit assignment → Submission types | Checkbox “AI transparency declaration” + mode dropdown | ☐ |
| A-C02 | Mode Disabled | Mode = Disabled, save | Student sees no AI section | ☐ |
| A-C03 | Mode Optional | Mode = Optional | AI section visible, submission without declaration possible | ☐ |
| A-C04 | Mode Required | Mode = Required | See section 5 (validation) | ☐ |
| A-C05 | With online text | Online text + AI transparency active | Both areas in submission form | ☐ |
| A-C06 | With file | File submission + AI transparency active | Both areas in submission form | ☐ |
| A-C07 | Teacher save | Save modedit.php | **No** PHP error | ☐ |

---

## 5. Assignment – student submission (function)

### 5.1 Form

| ID | Test | Steps | Expected | OK |
|----|------|-------|----------|-----|
| A-S01 | Section visible | As T-Std-A → Edit submission | Header “AI assistance” | ☐ |
| A-S02 | AI = No | Choose “No”, submit | No mandatory scope/tool fields | ☐ |
| A-S03 | AI = Yes, fields | “Yes” → scope (multi), tool, description | Fields show/hide; multi-select scope | ☐ |
| A-S04 | Not in submission text | Submit with AI data | Online text contains **no** AI metadata | ☐ |

### 5.2 Validation (Required mode)

| ID | Test | Steps | Expected | OK |
|----|------|-------|----------|-----|
| A-V01 | Yes without scope | Yes, scope empty | Submission blocked / error message | ☐ |
| A-V02 | Yes without tool | Scope ok, tool empty | Submission blocked | ☐ |
| A-V03 | Yes complete | Scope + tool + description | Submission successful | ☐ |
| A-V04 | No | “No” in required mode | Submission **allowed** | ☐ |

### 5.3 Edit

| ID | Test | Steps | Expected | OK |
|----|------|-------|----------|-----|
| A-E01 | Change later | While submission open: change data | New values saved | ☐ |
| A-E02 | After deadline | After due date | No edit (Moodle standard) | ☐ |

---

## 6. Assignment – display & permissions

| ID | Test | Steps | Expected | OK |
|----|------|-------|----------|-----|
| A-A01 | Teacher grading | Review submission | AI box separate from solution text | ☐ |
| A-A02 | Content correct | AI=Yes with test data | Used, scope (list), tool, description | ☐ |
| A-A03 | AI=No | Student chose No | Display “Used: No” | ☐ |
| A-A04 | Student own | T-Std-A sees own submission | Own AI data visible | ☐ |
| A-A05 | Student other | T-Std-B sees A’s submission | **No** AI data from A (unless grading) | ☐ |
| A-A06 | Admin | Grade as admin | All data visible | ☐ |

---

## 7. Data storage (optional, admin/DB)

| ID | Test | Check | Expected | OK |
|----|------|-------|----------|-----|
| D-01 | Metadata table | Row after submission | Entry in `local_zsk_ai_generated_item_meta` | ☐ |
| D-02 | Mapping | Check fields | `component=mod_assign`, `itemid`=submission ID, `userid` correct | ☐ |
| D-03 | Config | Mode saved | Entry in `local_zsk_ai_generated_cm_config` for cmid | ☐ |
| D-04 | Delete submission | Delete submission | Metadata row removed | ☐ |
| D-05 | Delete activity | Delete assignment | Metadata + cm_config cleaned | ☐ |

---

## 8. Privacy (Privacy API)

| ID | Test | Steps | Expected | OK |
|----|------|-------|----------|-----|
| P-01 | Export | Privacy export for T-Std-A | AI data included in export | ☐ |
| P-02 | Deletion | Deletion request for user | User’s AI metadata removed/anonymised | ☐ |

---

## 9. Regression – teacher AI labelling

| ID | Test | Expected | OK |
|----|------|----------|-----|
| R-01 | Mark course as AI | Unchanged from before | ☐ |
| R-02 | Mark activity as AI | Unchanged | ☐ |
| R-03 | Compliance dashboard | Still reachable | ☐ |
| R-04 | Audit log | Still functional | ☐ |

---

## 10. Template for future activity types (Forum, Wiki, …)

For each new type from the roadmap, run the same blocks:

| Block | Checkpoints |
|-------|-------------|
| **Installation** | Own bridge needed? Correct folder path? |
| **Configuration** | Mode in activity settings |
| **Form** | AI section when creating/editing post |
| **Validation** | Optional vs. Required |
| **Teacher display** | Separate AI box |
| **Permissions** | Own only vs. all (teachers) |
| **itemid** | Correct ID (post, entry, record, …) |
| **Delete** | Metadata removed with content |
| **Regression** | Existing assignment tests still pass |

### Forum (Stage 2 – example)

| ID | Test | Expected |
|----|------|----------|
| F-01 | New discussion topic | AI section in form |
| F-02 | Reply to post | AI section in reply form |
| F-03 | Teacher reads thread | AI data per post visible |

*(Implementation complete – tests prepared.)*

---

## 11. Acceptance criteria Stage 1 (Assignment)

Stage 1 is **passed** when:

- [ ] All tests **I-01 to I-07** passed  
- [ ] All tests **G-01, G-02, G-04** passed  
- [ ] All tests **A-C01 to A-C07** passed  
- [ ] All tests **A-S01 to A-S04** passed  
- [ ] All tests **A-V01 to A-V04** passed (Required mode)  
- [ ] All tests **A-A01 to A-A06** passed  
- [ ] All tests **R-01 to R-04** passed  
- [ ] No open **blocker** bugs  

Optional for release: **D-***, **P-***, **A-E***.

---

## 12. Test log

| Date | Tester | Moodle version | Plugin version | Result | Notes |
|------|--------|----------------|----------------|--------|-------|
| | | | | ☐ passed ☐ with conditions ☐ failed | |

---

## Appendix: Typical issues

| Symptom | Cause | Solution |
|---------|-------|----------|
| Only text + file, no AI type | Bridge missing | Deploy `mod/assign/submission/zskassign/` |
| PHP undefined function | Old plugin version | ≥ 2.2.8, update `transparency_service.php` |
| Error “wrong location mod/zskassign” | Copied incorrectly | Delete `mod/zskassign/` |
| modedit.php error | See above | Update plugin |

See also: [INSTALLATION_SUBMISSIONS.md](INSTALLATION_SUBMISSIONS.md)
