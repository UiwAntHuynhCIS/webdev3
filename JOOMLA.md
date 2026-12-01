# TFT Field Guide

TFT Field Guide is an unofficial Teamfight Tactics fan site based on the Into the Arcane roster from the original project. Champion artwork belongs to Riot Games.

## Presentation demo

1. Open Home and follow the Into the Arcane banner to Gallery.
2. Search for Jinx, open the portrait, and close it.
3. Open Guide from the main menu and show the Enforcer example.
4. Open Team Builder and select Steb, Loris, and Maddie. The shared Enforcer count reaches three. Try an origin filter and clear the team.
5. In Joomla Administrator, show Content → Articles, Components → Banners, Content → Site Modules, and System → Site Template Styles.

The gallery and the builder are custom Joomla modules. Field Guide is the active custom site template. Joomla's Banners component and module supply the homepage banner.

## Local workspace preview

Open http://127.0.0.1:8091/ while the project preview is running. The administrator login is at http://127.0.0.1:8091/administrator/ with username `fieldguide-admin`. The generated local password is in the workspace file `.joomla-db/.joomla-admin.txt`.

If those local processes have stopped, run `powershell -ExecutionPolicy Bypass -File .\Start-FieldGuide.ps1` from the workspace. It reuses the project-local database and PHP binaries from Wamp.

## Restore the project ZIP

1. Extract the archive. Its `joomla` directory is the site root. Serve it using Apache with PHP 8.3 or a compatible Joomla 5 environment.
2. Create a fresh MySQL or MariaDB database, then import `database.sql` into it. Keep the imported `tft_` table prefix.
3. Copy `joomla/configuration.php.example` to `joomla/configuration.php`. Set `host`, `user`, `password`, and `db` to the database connection values. Set `secret` to a fresh random string. The configuration derives the log and temporary locations from the site directory.
4. To open the administrator dashboard, reset the bundled administrator account from the site directory using `php cli/joomla.php user:reset-password`. Select `fieldguide-admin` and enter a new password when prompted. The public site can be demonstrated without an administrator login.
5. Open the location where Apache serves the site, for example `http://localhost/joomla/` if `joomla` is under the web root.

The backup contains Joomla 5.4.11, the installed extensions, champion images, and the database content. It uses query-string routing so it works without Apache rewrite rules.
