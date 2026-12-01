# TFT Field Guide

An unofficial Teamfight Tactics fan site built with Joomla 6.2.1. It includes Into the Arcane champion portraits and sliding puzzles, the original drag-and-drop team builder, and a seven-track playlist.

## Run the site on another computer

1. Download [the complete Joomla project ZIP](TFT%20Field%20Guide%20-%20Joomla%20Project.zip) and extract it.
2. Serve the extracted `joomla` directory with PHP 8.3 or newer and a Joomla-compatible web server. Create a MySQL or MariaDB database and import the included `database.sql`.
3. In the extracted site, copy `joomla/configuration.php.example` to `joomla/configuration.php`. Enter the new database connection details and set a fresh Joomla secret. See the [restore guide](JOOMLA.md#restore-the-project-zip) for the field names and login instructions.
4. Open the URL where you served the site. Add `/administrator/` to open the Joomla dashboard.

The ZIP includes Joomla core, the database export, installed extensions, images, and music. GitHub stores the project files. Running the site requires a PHP server and database.

## Presentation

[Download the slide PDF](output/pdf/TFT%20Field%20Guide%20-%20Presentation.pdf) with spaces for website screenshots.
