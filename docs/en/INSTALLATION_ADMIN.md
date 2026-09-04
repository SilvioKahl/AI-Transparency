# Installation guide for administrators

**Plugin:** `local_zsk_ai_generated` (ZSK AI course labelling)  
**Audience:** System administrators and Moodle managers  
**Version:** Plugin 2.4.x

---

## What the plugin does

The plugin enables:

- **Teacher labelling:** Mark courses and individual activities as AI-generated (badge, notice box, optional metadata)
- **Student transparency:** Document personal AI use in submissions (Assignment, Forum, Glossary, Wiki, Database, Workshop)
- **Compliance:** Dashboard and audit log for traceability

**No other Moodle plugins** are required as dependencies. For assignment submissions, an additional **Assign bridge** is needed (see below).

---

## System requirements

| Requirement | Version |
|-------------|---------|
| Moodle | 4.1 or later (recommended: 4.4+) |
| PHP | As required by your Moodle version (min. 8.0) |
| Database | MySQL, MariaDB, PostgreSQL, or SQL Server (standard Moodle) |
| Write access | to `moodle/local/`; for submission transparency also to selected `mod/*` files (core integration) |

**Freemium:** Without a licence key, up to **25 markings** are available (courses and activities combined). Details in [SETTINGS.md](SETTINGS.md) → Licence.

---

## Step 1: Deploy plugin files

### ZIP layout (important)

After extracting, the path must be:

```text
moodle/local/zsk_ai_generated/version.php
```

The ZIP must contain the folder `zsk_ai_generated/`, **not** the plugin files directly at the archive root.

### Installation

1. Copy the folder `zsk_ai_generated` to `moodle/local/zsk_ai_generated/` (FTP, Git, or ZIP upload).
2. Verify that `bridge/zskassign/version.php` exists in the local plugin (for the Assign bridge later).

---

## Step 2: Run upgrade

1. Log in as administrator.
2. Open **Site administration → Notifications**.
3. Run the upgrade until you see “Database is up to date” (you may need to open Notifications twice).

---

## Step 3: Check basic settings

**Site administration → ZSK AI course labelling → Settings**

Enable at minimum:

| Setting | Recommendation |
|---------|----------------|
| **Enable AI labelling** | Yes |
| **Enable AI transparency for submissions** | Yes (if students should document AI use) |
| **Enable audit log** | Yes (compliance) |

Full explanation of all options: [SETTINGS.md](SETTINGS.md).

---

## Step 4: Assign bridge (assignments only)

For the submission type **AI transparency declaration** in `mod_assign`, a second folder is required on the server:

| Role | Path |
|------|------|
| Main plugin | `moodle/local/zsk_ai_generated/` |
| Assign bridge | `moodle/mod/assign/submission/zskassign/` |

**Do not** copy to `moodle/mod/zskassign/`.

Detailed guide: [INSTALLATION_SUBMISSIONS.md](INSTALLATION_SUBMISSIONS.md)

Quick steps:

1. Copy the bridge from `local/zsk_ai_generated/bridge/zskassign/` to `mod/assign/submission/zskassign/` – or use CLI:
   ```bash
   cd /path/to/moodle
   php local/zsk_ai_generated/cli/deploy_assign_bridge.php
   ```
2. Run **Notifications** again.
3. **Site administration → Plugins → Activity modules → Assignment → Submission types** → enable **AI transparency declaration**.
4. In plugin settings, **Assign bridge status** should show “installed”.

---

## Step 5: Core integration (Forum, Glossary, Wiki, Database, Workshop)

Moodle does not provide a plugin API for submission forms in these activities. On plugin upgrade, **minimal callback lines** are inserted into core files.

Check status under **Settings → Core integration**.

If incomplete (no write access to `mod/`):

```bash
php admin/cli/upgrade.php
# or
php local/zsk_ai_generated/cli/apply_core_patches.php
php local/zsk_ai_generated/cli/apply_core_patches.php --status
```

**After every Moodle core update**, re-check integration and re-apply patches if needed.

Emergency if forum files are broken:

```bash
php local/zsk_ai_generated/cli/restore_forum_post.php
php local/zsk_ai_generated/cli/apply_core_patches.php
php admin/cli/purge_caches.php
```

---

## Step 6: Permissions

| Capability | Default | Purpose |
|------------|---------|---------|
| `local/zsk_ai_generated:viewcompliance` | Manager | Compliance dashboard and audit log |

Assign under **Site administration → Users → Permissions → Define roles** or via a custom role.

Pages:

- Dashboard: `/local/zsk_ai_generated/dashboard.php`
- Audit log: `/local/zsk_ai_generated/auditlog.php`

---

## Step 7: Functional test

1. Create a test course.
2. **Course settings → AI labelling** → enable checkbox → Save.
3. Check course page and course list: notice box and badge (hover → tooltip).
4. Optional: test activity with mode **Optional** for submission transparency; submit as a student.

Structured test plan: [TESTPLAN_AI_TRANSPARENCY.md](TESTPLAN_AI_TRANSPARENCY.md)

---

## Updates

1. Deploy new plugin ZIP to `local/zsk_ai_generated/` (replace files).
2. Run **Notifications**.
3. Re-check **Assign bridge status** and **Core integration**.
4. **Site administration → Development → Purge caches** (recommended after major updates).

---

## Uninstallation

Under **Site administration → Plugins → Manage plugins → Local plugins**, uninstall the plugin.

- Plugin tables and configuration are removed.
- Course and activity content in Moodle is unchanged.
- Core patches in `mod/forum` etc. may remain – check manually or use `cli/remove_core_patches.php` for full removal.

---

## Common issues

| Symptom | Solution |
|---------|----------|
| Plugin does not appear | Check path `local/zsk_ai_generated/version.php` |
| Submission type missing in assignments | Deploy bridge, see [INSTALLATION_SUBMISSIONS.md](INSTALLATION_SUBMISSIONS.md) |
| No AI form in forum/wiki | Apply core integration, purge caches |
| Badge without tooltip | Clear browser cache and Moodle caches |
| Tooltip in wrong language | Since v2.4.20, badge and tooltip follow the **session language** (language menu), not only profile language |
| Free limit reached | Enter licence key under **ZSK AI course labelling → Licence** |
| Wrong folder `mod/zskassign/` | Delete folder, install bridge correctly under `mod/assign/submission/zskassign/` |

---

## Further documentation

| Document | Content |
|----------|---------|
| [SETTINGS.md](SETTINGS.md) | All admin settings in detail |
| [INSTALLATION_SUBMISSIONS.md](INSTALLATION_SUBMISSIONS.md) | Assign bridge and submission type |
| [TEACHER_GUIDE.md](TEACHER_GUIDE.md) | Guide for teachers |
| [STUDENT_GUIDE.md](STUDENT_GUIDE.md) | Guide for students |
| [TESTPLAN_AI_TRANSPARENCY.md](TESTPLAN_AI_TRANSPARENCY.md) | QA checklist |
| [ROADMAP_ACTIVITY_TYPES.md](ROADMAP_ACTIVITY_TYPES.md) | Planned activity types |

---

*Silvio Kuhn / [die-schulungsexperten.de](https://die-schulungsexperten.de)*
