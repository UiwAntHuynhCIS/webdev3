START TRANSACTION;
UPDATE tft_menu SET published = 0 WHERE id = 204 AND alias = 'puzzles';
UPDATE tft_content SET state = 0 WHERE id = 105 AND alias = 'arcane-puzzles';
UPDATE tft_modules SET published = 0 WHERE module = 'mod_geekpuzzle' AND client_id = 0;
COMMIT;
