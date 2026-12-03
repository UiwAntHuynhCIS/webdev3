# TFT Field Guide

TFT Field Guide is an unofficial Teamfight Tactics fan site based on the Into the Arcane roster from the original project. Champion artwork belongs to Riot Games. The gallery uses 512 × 512 champion artwork from [CommunityDragon’s patch 15.4 archive](https://raw.communitydragon.org/15.4/cdragon/tft/en_us.json).

## Presentation demo

1. Open Home and follow the Into the Arcane banner to Gallery.
2. Search for Jinx, open the portrait, and close it.
3. Open Guide from the main menu and show the Enforcer example.
4. Open Team Builder and drag Steb, Loris, and Maddie into the team area. The shared Enforcer count reaches three. Save the composition, reset the board, and load it again.
5. In the Gallery, open any champion portrait and choose Easy (3×3), Normal (4×4), or Hard (5×5). Back to portrait returns to the full-size image.
6. In Joomla Administrator, show Content → Articles, Components → Banners, Content → Site Modules, and System → Site Template Styles.

[Phoca Gallery](https://www.phoca.cz/phocagallery) supplies the Gallery page. Manage its portraits and category under Components → Phoca Gallery. The Team Builder article embeds the original standalone PHP app, which stores compositions in the Joomla project database. Cassiopeia is the default site template. It displays the Phoca component and uses its standard module positions for the menu, banner, search controls, and soundtrack. Cassiopeia’s user.css provides styling for the banner, gallery, and builder frame. Joomla's Banners component and module supply the homepage banner.

[Geek Sliding Puzzle](https://www.joomlageek.com/free-product/module-geek-puzzle) powers the sliding puzzle inside the Gallery’s portrait viewer. The Portrait Puzzle Controls module reads Phoca’s image link and title, opens the full-size local original, and passes that URL and the selected grid size to Geek Puzzle.

Regular Labs’ [What? Nothing!](https://regularlabs.com/whatnothing) plugin is installed and enabled. It intentionally adds no visible feature.

[JT Playlist](https://joomlatema.net/free-extensions/jt-playlist.html) plays the Field Guide Soundtrack on Home and Gallery. Playback starts when the visitor presses Play, selects a track, or enables the player’s Autoplay control. Edit it under Content → Site Modules.

The soundtrack uses all seven MP3s supplied in the WD2 Midterm project archive.

## Local workspace preview

Open http://127.0.0.1:8091/ while the project preview is running. The administrator login is at http://127.0.0.1:8091/administrator/ for the local site. Sign in as `admin` with password `admin`.

If those local processes have stopped, run `powershell -ExecutionPolicy Bypass -File .\Start-FieldGuide.ps1` from the workspace. It reuses the project-local database and PHP binaries from Wamp.

## Restore the project ZIP

1. Extract the archive. Its `joomla` directory is the site root. Serve it using Apache with PHP 8.3 or a compatible Joomla 6 environment.
2. Create a fresh MySQL or MariaDB database, then import `database.sql` into it. Keep the imported `tft_` table prefix.
3. Copy `joomla/configuration.php.example` to `joomla/configuration.php`. Set `host`, `user`, `password`, and `db` to the database connection values. Set `secret` to a fresh random string. The configuration derives the log and temporary locations from the site directory.
4. Open Joomla Administrator at `/administrator/`. Sign in as `admin` with password `admin`.
5. Open the location where Apache serves the site, for example `http://localhost/joomla/` if `joomla` is under the web root.

The backup contains Joomla 6.2.1, the installed extensions, champion images, and the database content. It uses query-string routing so it works without Apache rewrite rules.
