# AI labelling for courses (`local_zsk_ai_generated`)

Mark Moodle courses and individual activities as containing AI-generated content. Display visible badges, learner notices, optional transparency metadata, and compliance reports for administrators.

## Features

- **Course labelling** – checkbox in the course edit form
- **Activity labelling** – checkbox in activity settings (when the whole course is not already labelled)
- **Visible badges** – course lists, dashboards, category pages, and activity links on the course page
- **Learner notices** – notice box on flagged course and activity pages
- **Transparency metadata** (optional, configurable) – AI level, tool used, reviewer, disclaimer, creation date
- **Compliance dashboard** – overview of all flagged courses and activities with metadata
- **Audit log** – automatic logging of marking and metadata changes
- **Multilingual** – English and German language packs included; badge text via language strings
- **Privacy API** – GDPR-ready export and deletion of reviewer/editor metadata
- **Freemium** – up to 25 markings (courses + activities) without a license key; optional premium license support

No other Moodle plugins are required.

## Requirements

| Requirement | Version |
|-------------|---------|
| Moodle | 4.1 or later |
| PHP | 8.0+ (same as your Moodle version) |
| Database | MySQL, MariaDB, PostgreSQL, or SQL Server (standard Moodle) |

Moodle **4.4+** is recommended for hook-based course form integration. Moodle 4.1–4.3 use legacy callback support included in the plugin.

## Installation

1. Download or clone this repository.
2. Copy the folder `zsk_ai_generated` to `moodle/local/zsk_ai_generated`.
3. Log in as administrator and open **Site administration → Notifications** to run the upgrade.
4. Configure the plugin under **Site administration → Plugins → Local plugins → ZSK AI course labelling**.

Course backup and restore includes AI flags, transparency metadata, and per-activity submission settings.

**Detailed guides:** [docs/de/INSTALLATION_ADMIN.md](docs/de/INSTALLATION_ADMIN.md) (German) · [docs/en/INSTALLATION_ADMIN.md](docs/en/INSTALLATION_ADMIN.md) (English)  
**All documentation:** [docs/de/README.md](docs/de/README.md) · [docs/en/README.md](docs/en/README.md)

### ZIP layout (important)

After extracting the ZIP, the path must be:

```text
moodle/local/zsk_ai_generated/version.php
```

The ZIP must contain the folder `zsk_ai_generated/`, not the plugin files directly at the archive root.

## Quick start

1. Edit a course (**Course administration → Edit settings**).
2. Open the section **AI labelling**.
3. Enable **AI-generated content** and optionally fill in transparency metadata.
4. Save the course.

Flagged courses show a notice box on the course page and badges in standard course listings. Hover over a badge to read the tooltip.

To label a single activity, edit the activity settings and use the **AI labelling** section (unless the whole course is already labelled).

## Badge text (multilingual)

The badge label uses the language string `badge_default` from the plugin language packs. It follows each user's display language.

To customise site-wide without editing code:

**Site administration → Language → Language customisation**

- Component: `local_zsk_ai_generated`
- String identifier: `badge_default`

Add more languages by contributing `lang/xx/local_zsk_ai_generated.php` files.

## Administration

| Page | Path | Purpose |
|------|------|---------|
| Settings | Site administration → ZSK AI course labelling → Settings | Enable/disable features, metadata fields, audit log |
| License | Site administration → ZSK AI course labelling → License | Optional premium license (not required for basic use) |
| Compliance dashboard | `/local/zsk_ai_generated/dashboard.php` | Overview of all flagged items |
| Audit log | `/local/zsk_ai_generated/auditlog.php` | Change history |

Access to the dashboard and audit log requires the capability `local/zsk_ai_generated:viewcompliance` (managers by default, or assign at system level).

## Settings overview

| Setting | Description |
|---------|-------------|
| Enable AI labelling | Turn the feature on or off site-wide |
| Badge on partial labelling | Show course tile badge when only some activities are flagged |
| Transparency metadata | Enable optional fields: AI level, tool, reviewer, disclaimer |
| Learner notice | Custom notice text on course/activity pages |
| Activity metadata on course page | Show expandable metadata under flagged activities |
| Audit log | Log marking and metadata changes automatically |

## Optional premium license

The plugin works without any external service. The free tier allows **25 markings** (courses and activities combined).

An optional license key removes the limit. License verification uses a configurable HTTPS endpoint that you operate yourself or obtain from your vendor. Leave the license fields empty if you do not use premium.

## Dynamic course lists

If your theme loads course cards after the page renders, trigger a badge refresh:

```javascript
document.dispatchEvent(new CustomEvent('local-zsk-ai-generated-refresh'));
```

## Privacy

The plugin stores:

- One AI flag per course and per activity (no personal data)
- Optional transparency metadata (may include a reviewer user ID)
- Audit log entries (user ID of who made each change)

See the privacy provider (`classes/privacy/provider.php`) for export and deletion support.

## Uninstallation

Uninstalling the plugin removes all plugin tables and configuration. Course and activity content in Moodle is not affected.

## Development

### Local checks (optional)

On a Moodle development install with the plugin in `local/`:

```bash
php admin/tool/plugins/cli/check_plugin.php --name=local_zsk_ai_generated
```

Formal checks after upload to moodle.org are described in [Code prechecks](https://moodledev.io/general/community/plugincontribution/codeprechecks).

### Build ZIP for distribution

```powershell
# Windows (from plugin directory)
.\tools\build-moodlezip.ps1
```

```bash
# Linux/macOS
./tools/build-moodlezip.sh
```

Output: `dist/local_zsk_ai_generated.zip`

## License

GNU GPL v3 or later. See [LICENSE](LICENSE).

## Author

Silvio Kuhn – [die-schulungsexperten.de](https://die-schulungsexperten.de)

## Changelog

See [CHANGELOG.md](CHANGELOG.md).
