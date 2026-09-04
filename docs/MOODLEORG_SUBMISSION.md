# moodle.org plugins directory – submission guide

Checklist and copy-paste texts for registering **local_zsk_ai_generated**.

## Before you submit

- [ ] Build ZIP: `dist/local_zsk_ai_generated.zip` (see below)
- [ ] Test install on a clean Moodle 4.1 and Moodle 4.4+ site
- [ ] Test uninstall (no errors)
- [ ] Screenshots ready (see below)
- [ ] moodle.org account created and [Plugins directory policy](https://moodle.org/plugins/about) read
- [ ] Optional local check on a dev Moodle: `php admin/tool/plugins/cli/check_plugin.php --name=local_zsk_ai_generated`

## Plugin registration fields

| Field | Value |
|-------|--------|
| **Plugin type** | `local` |
| **Frankenstyle name** | `local_zsk_ai_generated` |
| **Plugin directory name** | `zsk_ai_generated` |
| **Version control** | Git (recommended) or None |
| **Supported Moodle versions** | 4.1 – 4.5 (test on your target versions) |
| **Supported PHP** | Match your tested Moodle PHP requirement (typically 8.0+) |
| **License** | GPL v3 or later |

## Short description (≈ 255 characters)

Copy for the plugins directory **summary** field:

```text
Label courses and activities with AI-generated content. Show badges in listings, learner notices, optional transparency metadata, compliance dashboard and audit log. No dependencies. GDPR privacy provider included.
```

## Full description (English)

Copy for the **description** field on moodle.org:

```text
AI labelling for courses helps Moodle administrators and teachers mark courses and individual activities that contain AI-generated content, and make that visible to learners.

WHAT IT DOES
• Mark entire courses or single activities as AI-generated
• Display badges in course lists, dashboards, and on the course page
• Show a learner notice on flagged course and activity pages
• Optional transparency metadata: AI level, tool used, human reviewer, disclaimer, creation date
• Compliance dashboard: filterable overview of all flagged items with CSV export
• Audit log: automatic history of who changed markings or metadata
• Multilingual (EN/DE included); badge text via standard Moodle language customisation

WHO IT IS FOR
Schools, universities, and organisations that need visible AI transparency on their Moodle site – without depending on a specific theme or commercial tile plugin.

TECHNICAL
• Moodle 4.1+ (4.4+ recommended)
• Standalone local plugin – no other plugins required
• Assignment integration: bundled assign bridge auto-installs on upgrade (no second moodle.org plugin)
• Privacy API provider included
• Free tier: 25 markings; optional premium license (fully optional, external verification URL configurable by the site admin)

INSTALLATION
Upload the ZIP via Site administration → Plugins → Install plugins, or copy the folder to /local/zsk_ai_generated and visit Notifications.

Author: Silvio Kuhn
```

## German description (optional, for your website)

```text
Das Plugin „KI-Kennzeichnung für Kurse“ markiert Kurse und einzelne Aktivitäten mit KI-generierten Inhalten. Lernende sehen Badges und Hinweistexte; Administratoren optional ein Compliance-Dashboard und Audit-Log. Mehrsprachig (DE/EN), ohne Abhängigkeiten von anderen Plugins.
```

## Suggested screenshots

Prepare 3–5 PNG images (width ≈ 1200 px):

1. Course edit form – AI labelling section with metadata
2. Course page – learner notice box
3. Dashboard / course listing with badges
4. Compliance dashboard (admin)
5. Audit log (admin)

Upload via the plugin entry on moodle.org after initial registration.

## Source control & support URLs

| Field | Example |
|-------|---------|
| **Source control URL** | `https://github.com/YOURORG/moodle-local_zsk_ai_generated` |
| **Bug tracker URL** | GitHub Issues URL of the same repository |
| **Documentation** | Link to README in repository |

If you do not use public Git yet, choose **None** for VCS and upload ZIP releases manually until a repository is available.

## Submit to moodle.org

1. Open [Register a new plugin](https://moodle.org/plugins/registerplugin.php).
2. Fill in plugin metadata (see fields above).
3. Upload `dist/local_zsk_ai_generated.zip` as the first version.
4. moodle.org runs **automatic code prechecks** on the uploaded ZIP (syntax, coding style, PHPdoc, savepoints, etc.). Fix reported issues and upload a new ZIP if needed.
5. After prechecks pass, the plugin enters **manual review** by a plugins guardian (typically within a few working days).
6. If status is **Needs more work**, fix the feedback and use **Schedule this plugin for re-approval** in the developer zone.

See also: [Plugin contribution checklist](https://moodledev.io/general/community/plugincontribution/checklist) and [Code prechecks](https://moodledev.io/general/community/plugincontribution/codeprechecks).

## Build the ZIP

From the plugin root (`local/zsk_ai_generated/`):

**Windows:**

```powershell
.\tools\build-moodlezip.ps1
```

**Linux/macOS:**

```bash
chmod +x tools/build-moodlezip.sh
./tools/build-moodlezip.sh
```

Upload `dist/local_zsk_ai_generated.zip` when registering the plugin or adding a new version on moodle.org.

## Code prechecks – common fixes

After upload, moodle.org runs automatic prechecks. Typical formal issues:

| Issue | Fix |
|-------|-----|
| Wrong ZIP structure | ZIP must contain folder `zsk_ai_generated/`, not loose files |
| Missing `lang/en` | Included: `lang/en/local_zsk_ai_generated.php` |
| Privacy provider | Included: `classes/privacy/provider.php` |
| GPL headers | All PHP files include standard Moodle GPL header |
| `version.php` component mismatch | Component `local_zsk_ai_generated`, folder `zsk_ai_generated` |

CLI check (on a Moodle dev install with the plugin in `local/`):

```bash
php admin/tool/plugins/cli/check_plugin.php --name=local_zsk_ai_generated
```

## After approval

1. Tag release in Git: `v2.1.0`
2. Upload ZIP to moodle.org plugin version page
3. Set maturity to **Stable** (already `MATURITY_STABLE` in `version.php`)
4. Announce in [Moodle plugins forum](https://moodle.org/mod/forum/view.php?id=46) if desired

## Notes for reviewers

- **Optional license feature**: Premium limits are enforced only when a license key is entered. Without configuration, the plugin works with 25 free markings and no outbound calls.
- **Scheduled task**: `verify_license_task` runs only when a license server URL and key are configured.
- **No hardcoded vendor URLs** in the plugin code.
