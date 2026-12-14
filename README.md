# Config Switch

Enable ZIP uploads for one admin session, install a trusted module, then restore your site settings. Config Switch puts four switches at the top of **Modules → New**. It never writes to `site/config.php`.

**0.1.2 beta** · by **Unplugged** · English and Swedish

## Installation

1. Extract the archive and place the module folder in `site/modules/ConfigSwitch/`. The file `ConfigSwitch.module.php` should be directly inside that folder.
2. As a superuser, open **Modules → Refresh**, find **Config Switch** and select **Install**.
3. Go to **Modules → New**. If the controls do not appear after an upgrade, reload the page without cached files.

Use manual installation for the first install if uploads are disabled. The module declares ProcessWire 3.0.210+ and PHP 7.4+. The beta has been checked against core classes from ProcessWire 3.0.261 (master, 95f4766) and 3.0.278 dev (755747f) with PHP 8.3.37. The minimum versions have not been tested.

## How to use it

Each click submits your choice and reloads the New tab. No separate save step is required.

| Switch | Effect |
| --- | --- |
| Debug | Changes the runtime debug flag for your admin requests from the module ready stage onwards. |
| Directory | Allows installation from the ProcessWire modules directory. |
| URL | Allows installation from a ZIP download URL. |
| Upload | Allows a local ZIP upload. |

For a ZIP install, turn on **Upload** only. Install the module using ProcessWire's own upload form. Return to **New** and press **Reset** to restore the site's settings.

**Turn all off** explicitly disables all four switches for this session. **Reset** removes the overrides, so options enabled by your site may turn back on. Logging out ends the overrides. An option set to `debug` in the site configuration follows the Debug switch until you override that option separately.

## Scope and precautions

- Only superusers can see or change these settings. The changes apply to the current account and session, including other tabs in the same browser session.
- Installation methods can be enabled even when disabled in site configuration. Do not install Config Switch where those restrictions must be enforced. Only install code from sources you trust.
- The switches show the configuration flags. ProcessWire still checks filesystem permissions, ZIP support and other server requirements.
- Debug does not reconfigure early startup, PHP error reporting or public page requests. If site-wide debug is already on, switching it off here does not turn it off for visitors.
- The switches use Swedish when the admin theme reports Swedish and English otherwise. JavaScript is required.

## Removal

Click **Reset** if shown. Uninstall Config Switch from Modules, then remove its folder. No database tables or configuration files need cleanup.

## Reporting issues

Include your ProcessWire version, PHP version, admin theme, the switch you used and the result you expected. Remove credentials, tokens and private site information from screenshots and logs.
