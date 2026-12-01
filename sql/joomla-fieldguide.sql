START TRANSACTION;
SET @author = (SELECT MIN(id) FROM tft_users);
SET @content = (SELECT extension_id FROM tft_extensions WHERE element = 'com_content');

INSERT INTO tft_content
    (id, title, alias, introtext, `fulltext`, state, catid, created, created_by, modified, images, urls, attribs, metadesc, access, metadata, language)
VALUES
    (101, 'Explore the roster', 'home',
     '<p>Explore champion portraits from Into the Arcane and see which classes and origins your lineup shares.</p><div class="intro-links"><a href="index.php?Itemid=201">Read the team-building guide</a><a href="index.php?Itemid=203">Open the team builder</a></div>',
     '', 1, 2, NOW(), @author, NOW(), '{}', '{}', '{}', '', 1, '{}', '*'),
    (102, 'How to build a TFT team', 'team-building-guide',
     '<p>Start with a champion you want to build around, then pick allies who share a class or origin. A shared trait can help you form the core of a team.</p><h2>Give each champion a job</h2><p>Use durable champions up front and give your damage dealers time to attack from behind them. Look for gaps in your lineup before adding more of the same role.</p><h2>Try an Enforcer lineup</h2><p>Open the Team Builder and select Steb, Loris and Maddie. Compare their Enforcer count, then look at the Bruiser, Sentinel and Sniper classes they bring to the team.</p><p><a href="index.php?Itemid=203">Try the Team Builder</a></p>',
     '', 1, 2, NOW(), @author, NOW(), '{}', '{}', '{}', '', 1, '{}', '*'),
    (103, 'Champion gallery', 'champion-gallery',
     '<p>Browse the Into the Arcane portraits. Search by name and select a portrait to open a larger view.</p>',
     '', 1, 2, NOW(), @author, NOW(), '{}', '{}', '{}', '', 1, '{}', '*'),
    (104, 'Team builder', 'team-builder',
     '<p>Select champion portraits to build a lineup and count shared classes and origins. Use the filters to narrow the roster while keeping your selected champions.</p>',
     '', 1, 2, NOW(), @author, NOW(), '{}', '{}', '{}', '', 1, '{}', '*');

SET @categoryAsset = (SELECT asset_id FROM tft_categories WHERE id = 2);
SET @assetEdge = (SELECT rgt FROM tft_assets WHERE id = @categoryAsset);
UPDATE tft_assets SET rgt = rgt + 8 WHERE rgt >= @assetEdge;
UPDATE tft_assets SET lft = lft + 8 WHERE lft >= @assetEdge;
INSERT INTO tft_assets (parent_id, lft, rgt, level, name, title, rules)
    SELECT @categoryAsset, @assetEdge + (id - 101) * 2, @assetEdge + (id - 101) * 2 + 1, 3,
           CONCAT('com_content.article.', id), title, '{}' FROM tft_content WHERE id BETWEEN 101 AND 104;
UPDATE tft_content c JOIN tft_assets a ON a.name = CONCAT('com_content.article.', c.id)
    SET c.asset_id = a.id WHERE c.id BETWEEN 101 AND 104;

SET @display = '{"show_title":"1","show_author":"0","show_category":"0","show_parent_category":"0","show_publish_date":"0","show_create_date":"0","show_modify_date":"0","show_hits":"0","show_print_icon":"0","show_email_icon":"0","show_page_heading":"0","show_item_navigation":"0"}';
UPDATE tft_menu SET link = 'index.php?option=com_content&view=article&id=101', params = @display WHERE id = 101;
SET @edge = (SELECT rgt FROM tft_menu WHERE id = 1);
UPDATE tft_menu SET rgt = rgt + 6 WHERE id = 1;
INSERT INTO tft_menu
    (id, menutype, title, alias, path, link, type, published, parent_id, level, component_id, access, img, params, lft, rgt, language, client_id)
VALUES
    (201, 'mainmenu', 'Guide', 'guide', 'guide', 'index.php?option=com_content&view=article&id=102', 'component', 1, 1, 1, @content, 1, '', @display, @edge, @edge+1, '*', 0),
    (202, 'mainmenu', 'Gallery', 'gallery', 'gallery', 'index.php?option=com_content&view=article&id=103', 'component', 1, 1, 1, @content, 1, '', @display, @edge+2, @edge+3, '*', 0),
    (203, 'mainmenu', 'Team Builder', 'team-builder', 'team-builder', 'index.php?option=com_content&view=article&id=104', 'component', 1, 1, 1, @content, 1, '', @display, @edge+4, @edge+5, '*', 0);

UPDATE tft_modules SET position = 'menu', showtitle = 0 WHERE id = 1;
DELETE mm FROM tft_modules_menu mm JOIN tft_modules m ON m.id = mm.moduleid
    WHERE m.module IN ('mod_fieldgallery', 'mod_fieldbuilder') AND m.client_id = 0;
DELETE FROM tft_modules WHERE module IN ('mod_fieldgallery', 'mod_fieldbuilder') AND client_id = 0;
INSERT INTO tft_modules (id, title, ordering, position, published, module, access, showtitle, params, client_id, language) VALUES
    (201, 'Champion Gallery', 1, 'field-tools', 1, 'mod_fieldgallery', 1, 0, '{}', 0, '*'),
    (202, 'Team Builder', 1, 'field-tools', 1, 'mod_fieldbuilder', 1, 0, '{}', 0, '*'),
    (203, 'Into the Arcane Banner', 1, 'banner', 1, 'mod_banners', 1, 0, '{"count":1,"catid":["3"],"randomise":0,"header_text":"","footer_text":"","cache":0}', 0, '*');
INSERT INTO tft_modules_menu (moduleid, menuid) VALUES (201,202), (202,203), (203,101);

INSERT INTO tft_banners (type, name, alias, state, catid, description, custombannercode, ordering, params, created, modified, language, created_by, track_clicks, track_impressions, purchase_type)
VALUES (1, 'Into the Arcane', 'into-the-arcane', 1, 3, 'Homepage banner linking to the champion gallery',
   '<a class="banner-lead" href="index.php?Itemid=202"><span class="banner-art" aria-hidden="true"></span><strong>Into the Arcane</strong><span>Browse champion portraits</span></a>',
   1, '{}', NOW(), NOW(), '*', @author, 0, 0, 3);

UPDATE tft_template_styles SET home = '0' WHERE client_id = 0;
UPDATE tft_template_styles SET home = '1' WHERE client_id = 0 AND template = 'fieldguide';
COMMIT;
