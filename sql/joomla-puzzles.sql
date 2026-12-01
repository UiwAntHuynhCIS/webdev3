START TRANSACTION;
SET @author = (SELECT MIN(id) FROM tft_users);
SET @categoryAsset = (SELECT asset_id FROM tft_categories WHERE id = 2);
SET @assetEdge = (SELECT rgt FROM tft_assets WHERE id = @categoryAsset);
UPDATE tft_assets SET rgt = rgt + 2 WHERE rgt >= @assetEdge;
UPDATE tft_assets SET lft = lft + 2 WHERE lft >= @assetEdge;
INSERT INTO tft_assets (parent_id, lft, rgt, level, name, title, rules)
VALUES (@categoryAsset, @assetEdge, @assetEdge + 1, 3, 'com_content.article.105', 'Into the Arcane puzzles', '{}');
SET @articleAsset = LAST_INSERT_ID();

INSERT INTO tft_content
    (id, asset_id, title, alias, introtext, `fulltext`, state, catid, created, created_by, modified, images, urls, attribs, metadesc, access, metadata, language)
VALUES
    (105, @articleAsset, 'Into the Arcane puzzles', 'arcane-puzzles',
     '<p>Slide a tile next to the empty square to rebuild a portrait of Jinx, Vi, or Ekko. Use the reference image to check your progress. Reload the page for a chance at a different portrait.</p>',
     '', 1, 2, NOW(), @author, NOW(), '{}', '{}', '{}', '', 1, '{}', '*');

SET @edge = (SELECT rgt FROM tft_menu WHERE id = 1);
SET @content = (SELECT extension_id FROM tft_extensions WHERE element = 'com_content' AND type = 'component');
SET @display = (SELECT params FROM tft_menu WHERE id = 202);
UPDATE tft_menu SET rgt = rgt + 2 WHERE id = 1;
INSERT INTO tft_menu
    (id, menutype, title, alias, path, link, type, published, parent_id, level, component_id, access, img, params, lft, rgt, language, client_id)
VALUES
    (204, 'mainmenu', 'Puzzles', 'puzzles', 'puzzles', 'index.php?option=com_content&view=article&id=105',
      'component', 1, 1, 1, @content, 1, '', @display, @edge, @edge + 1, '*', 0);

SET @puzzle = (SELECT MIN(id) FROM tft_modules WHERE module = 'mod_geekpuzzle' AND client_id = 0);
UPDATE tft_modules
SET title = 'Into the Arcane Puzzle', position = 'field-tools', published = 1, showtitle = 0,
    params = '{"level":"3","width":"512","height":"512","border":"1","empty_tile_color":"#19242B","message":"You solved the Into the Arcane puzzle!","source_mode":"select","image1":"images/champions/gallery/Jinx.png","image2":"images/champions/gallery/Vi.png","image3":"images/champions/gallery/Ekko.png","cache":"0"}'
WHERE id = @puzzle;
DELETE FROM tft_modules_menu WHERE moduleid = @puzzle;
INSERT INTO tft_modules_menu (moduleid, menuid) VALUES (@puzzle, 204);
COMMIT;
