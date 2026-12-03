START TRANSACTION;
UPDATE tft_template_styles SET home = '0' WHERE client_id = 0 AND home = '1';
UPDATE tft_template_styles
SET home = '1', params = JSON_SET(COALESCE(NULLIF(params, ''), '{}'), '$.brand', '1', '$.siteTitle', 'TFT Field Guide')
WHERE client_id = 0 AND template = 'cassiopeia' AND title = 'Cassiopeia - Default';
UPDATE tft_menu SET template_style_id = 0 WHERE client_id = 0;
UPDATE tft_modules
SET position = 'main-bottom'
WHERE client_id = 0 AND module IN ('mod_fieldgallery', 'mod_jt_playlist');
UPDATE tft_modules
SET params = JSON_SET(params, '$.layout', 'cassiopeia:collapse-metismenu')
WHERE id = 1 AND module = 'mod_menu';
UPDATE tft_modules SET published = 0
WHERE client_id = 0 AND ((id = 16 AND module = 'mod_login') OR (id = 17 AND module = 'mod_breadcrumbs'));
INSERT INTO tft_modules (title, content, ordering, position, published, module, access, showtitle, params, client_id, language)
SELECT 'Field Guide attribution', '<p>Unofficial TFT fan project. Champion artwork belongs to Riot Games.</p>',
       1, 'footer', 1, 'mod_custom', 1, 0, '{}', 0, '*'
WHERE NOT EXISTS (SELECT 1 FROM tft_modules WHERE title = 'Field Guide attribution' AND module = 'mod_custom' AND client_id = 0);
INSERT IGNORE INTO tft_modules_menu (moduleid, menuid)
SELECT id, 0 FROM tft_modules WHERE title = 'Field Guide attribution' AND module = 'mod_custom' AND client_id = 0;
COMMIT;
