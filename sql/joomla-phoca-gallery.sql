START TRANSACTION;
INSERT INTO tft_phocagallery_categories
    (title, name, alias, description, date, published, approved, access, ordering, language)
SELECT 'Champion gallery', 'Champion gallery', 'arcane-champions',
       '<p>Browse the Into the Arcane portraits and open any champion to play a sliding puzzle.</p>',
       NOW(), 1, 1, 1, 1, '*'
WHERE NOT EXISTS (SELECT 1 FROM tft_phocagallery_categories WHERE alias = 'arcane-champions');
SET @category = (SELECT MIN(id) FROM tft_phocagallery_categories WHERE alias = 'arcane-champions');
CREATE TEMPORARY TABLE fieldguide_phoca_portraits LIKE tft_phocagallery;
INSERT INTO fieldguide_phoca_portraits (catid, title, alias, filename, date, published, approved, ordering, language) VALUES
    (@category, 'Akali', 'akali', 'arcane/Akali.png', NOW(), 1, 1, 1, '*'),
    (@category, 'Ambessa', 'ambessa', 'arcane/Ambessa.png', NOW(), 1, 1, 2, '*'),
    (@category, 'Amumu', 'amumu', 'arcane/Amumu.png', NOW(), 1, 1, 3, '*'),
    (@category, 'Blitzcrank', 'blitzcrank', 'arcane/Blitzcrank.png', NOW(), 1, 1, 4, '*'),
    (@category, 'Caitlyn', 'caitlyn', 'arcane/Caitlyn.png', NOW(), 1, 1, 5, '*'),
    (@category, 'Camille', 'camille', 'arcane/Camille.png', NOW(), 1, 1, 6, '*'),
    (@category, 'Cassiopeia', 'cassiopeia', 'arcane/Cassiopeia.png', NOW(), 1, 1, 7, '*'),
    (@category, 'Corki', 'corki', 'arcane/Corki.png', NOW(), 1, 1, 8, '*'),
    (@category, 'Darius', 'darius', 'arcane/Darius.png', NOW(), 1, 1, 9, '*'),
    (@category, 'Draven', 'draven', 'arcane/Draven.png', NOW(), 1, 1, 10, '*'),
    (@category, 'Dr. Mundo', 'dr-mundo', 'arcane/DrMundo.png', NOW(), 1, 1, 11, '*'),
    (@category, 'Ekko', 'ekko', 'arcane/Ekko.png', NOW(), 1, 1, 12, '*'),
    (@category, 'Elise', 'elise', 'arcane/Elise.png', NOW(), 1, 1, 13, '*'),
    (@category, 'Ezreal', 'ezreal', 'arcane/Ezreal.png', NOW(), 1, 1, 14, '*'),
    (@category, 'Gangplank', 'gangplank', 'arcane/Gangplank.png', NOW(), 1, 1, 15, '*'),
    (@category, 'Garen', 'garen', 'arcane/Garen.png', NOW(), 1, 1, 16, '*'),
    (@category, 'Heimerdinger', 'heimerdinger', 'arcane/Heimerdinger.png', NOW(), 1, 1, 17, '*'),
    (@category, 'Illaoi', 'illaoi', 'arcane/Illaoi.png', NOW(), 1, 1, 18, '*'),
    (@category, 'Irelia', 'irelia', 'arcane/Irelia.png', NOW(), 1, 1, 19, '*'),
    (@category, 'Jayce', 'jayce', 'arcane/Jayce.png', NOW(), 1, 1, 20, '*'),
    (@category, 'Jinx', 'jinx', 'arcane/Jinx.png', NOW(), 1, 1, 21, '*'),
    (@category, 'Kog''Maw', 'kog-maw', 'arcane/KogMaw.png', NOW(), 1, 1, 22, '*'),
    (@category, 'LeBlanc', 'leblanc', 'arcane/LeBlanc.png', NOW(), 1, 1, 23, '*'),
    (@category, 'Leona', 'leona', 'arcane/Leona.png', NOW(), 1, 1, 24, '*'),
    (@category, 'Loris', 'loris', 'arcane/Loris.png', NOW(), 1, 1, 25, '*'),
    (@category, 'Lux', 'lux', 'arcane/Lux.png', NOW(), 1, 1, 26, '*'),
    (@category, 'Maddie', 'maddie', 'arcane/Maddie.png', NOW(), 1, 1, 27, '*'),
    (@category, 'Malzahar', 'malzahar', 'arcane/Malzahar.png', NOW(), 1, 1, 28, '*'),
    (@category, 'Mordekaiser', 'mordekaiser', 'arcane/Mordekaiser.png', NOW(), 1, 1, 29, '*'),
    (@category, 'Morgana', 'morgana', 'arcane/Morgana.png', NOW(), 1, 1, 30, '*'),
    (@category, 'Nami', 'nami', 'arcane/Nami.png', NOW(), 1, 1, 31, '*'),
    (@category, 'Nocturne', 'nocturne', 'arcane/Nocturne.png', NOW(), 1, 1, 32, '*'),
    (@category, 'Nunu & Willump', 'nunu-willump', 'arcane/NunuWillump.png', NOW(), 1, 1, 33, '*'),
    (@category, 'Powder', 'powder', 'arcane/Powder.png', NOW(), 1, 1, 34, '*'),
    (@category, 'Rell', 'rell', 'arcane/Rell.png', NOW(), 1, 1, 35, '*'),
    (@category, 'Renata Glasc', 'renata-glasc', 'arcane/RenataGlasc.png', NOW(), 1, 1, 36, '*'),
    (@category, 'Renni', 'renni', 'arcane/Renni.png', NOW(), 1, 1, 37, '*'),
    (@category, 'Rumble', 'rumble', 'arcane/Rumble.png', NOW(), 1, 1, 38, '*'),
    (@category, 'Scar', 'scar', 'arcane/Scar.png', NOW(), 1, 1, 39, '*'),
    (@category, 'Sett', 'sett', 'arcane/Sett.png', NOW(), 1, 1, 40, '*'),
    (@category, 'Sevika', 'sevika', 'arcane/Sevika.png', NOW(), 1, 1, 41, '*'),
    (@category, 'Silco', 'silco', 'arcane/Silco.png', NOW(), 1, 1, 42, '*'),
    (@category, 'Singed', 'singed', 'arcane/Singed.png', NOW(), 1, 1, 43, '*'),
    (@category, 'Smeech', 'smeech', 'arcane/Smeech.png', NOW(), 1, 1, 44, '*'),
    (@category, 'Steb', 'steb', 'arcane/Steb.png', NOW(), 1, 1, 45, '*'),
    (@category, 'Swain', 'swain', 'arcane/Swain.png', NOW(), 1, 1, 46, '*'),
    (@category, 'Tristana', 'tristana', 'arcane/Tristana.png', NOW(), 1, 1, 47, '*'),
    (@category, 'Trundle', 'trundle', 'arcane/Trundle.png', NOW(), 1, 1, 48, '*'),
    (@category, 'Twisted Fate', 'twisted-fate', 'arcane/TwistedFate.png', NOW(), 1, 1, 49, '*'),
    (@category, 'Twitch', 'twitch', 'arcane/Twitch.png', NOW(), 1, 1, 50, '*'),
    (@category, 'Urgot', 'urgot', 'arcane/Urgot.png', NOW(), 1, 1, 51, '*'),
    (@category, 'Vander', 'vander', 'arcane/Vander.png', NOW(), 1, 1, 52, '*'),
    (@category, 'Vex', 'vex', 'arcane/Vex.png', NOW(), 1, 1, 53, '*'),
    (@category, 'Vi', 'vi', 'arcane/Vi.png', NOW(), 1, 1, 54, '*'),
    (@category, 'Violet', 'violet', 'arcane/Violet.png', NOW(), 1, 1, 55, '*'),
    (@category, 'Vladimir', 'vladimir', 'arcane/Vladimir.png', NOW(), 1, 1, 56, '*'),
    (@category, 'Zeri', 'zeri', 'arcane/Zeri.png', NOW(), 1, 1, 57, '*'),
    (@category, 'Ziggs', 'ziggs', 'arcane/Ziggs.png', NOW(), 1, 1, 58, '*'),
    (@category, 'Zoe', 'zoe', 'arcane/Zoe.png', NOW(), 1, 1, 59, '*'),
    (@category, 'Zyra', 'zyra', 'arcane/Zyra.png', NOW(), 1, 1, 60, '*');
INSERT INTO tft_phocagallery (catid, title, alias, filename, date, published, approved, ordering, language)
SELECT portrait.catid, portrait.title, portrait.alias, portrait.filename, portrait.date, portrait.published,
       portrait.approved, portrait.ordering, portrait.language
FROM fieldguide_phoca_portraits AS portrait
WHERE NOT EXISTS (SELECT 1 FROM tft_phocagallery AS existing WHERE existing.catid = portrait.catid AND existing.filename = portrait.filename);
DROP TEMPORARY TABLE fieldguide_phoca_portraits;
UPDATE tft_extensions
SET params = JSON_SET(COALESCE(NULLIF(params, ''), '{}'), '$.default_pagination_category', '0')
WHERE type = 'component' AND element = 'com_phocagallery';
SET @extension = (SELECT extension_id FROM tft_extensions WHERE type = 'component' AND element = 'com_phocagallery');
UPDATE tft_menu
SET link = CONCAT('index.php?option=com_phocagallery&view=category&id=', @category),
    component_id = @extension,
    params = '{"detail_window":"14","display_name":"1","display_icon_detail":"0","display_icon_download":"0","display_feed":"0","show_ordering_images":"0","show_pagination_category":"0","show_pagination_limit_category":"0"}'
WHERE id = 202 AND alias = 'gallery';
UPDATE tft_modules SET title = 'Portrait Puzzle Controls', position = 'main-top'
WHERE module = 'mod_fieldgallery' AND id = 201;
UPDATE tft_modules SET params = REPLACE(params, 'images/champions/gallery/', 'images/phocagallery/arcane/')
WHERE module = 'mod_geekpuzzle' AND client_id = 0;
COMMIT;
