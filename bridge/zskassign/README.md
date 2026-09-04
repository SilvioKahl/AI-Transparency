# Assign submission bridge (`assignsubmission_zskassign`)

Bundled source for the assignment submission bridge used by **`local_zsk_ai_generated`**.

## Do not copy to `moodle/mod/zskassign/`

This is an **assignsubmission** plugin, not a course activity module. Moodle only accepts it under:

`moodle/mod/assign/submission/zskassign/`

That path is created automatically when you install or upgrade **`local_zsk_ai_generated`**.

If you see:

> Plugin 'assignsubmission_zskassign' was installed at the wrong location `mod/zskassign`

then delete the folder **`moodle/mod/zskassign/`** on the server (FTP/SSH), open **Site administration → Notifications** again, and complete the upgrade.

## Editing

Change files in this directory (`local/zsk_ai_generated/bridge/zskassign/`). They are deployed on plugin install/upgrade.
