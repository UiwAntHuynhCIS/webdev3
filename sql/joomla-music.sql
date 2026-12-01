START TRANSACTION;
SET @playlist = (SELECT MIN(id) FROM tft_modules WHERE module = 'mod_jt_playlist' AND client_id = 0);
UPDATE tft_modules
SET title = 'Field Guide Soundtrack', position = 'field-tools', ordering = 0, published = 1, showtitle = 0,
    params = JSON_OBJECT(
        'modulepadding', '0', 'PlayListPadding', '16px', 'PlayListBorderRad', '10px',
        'modulestyle', 'customstyle', 'modulebackground', '#10171c', 'PlayListBorder', '1px solid #36464c',
        'PlayListBg1', '#19242b', 'PlayListBg2', '#19242b',
        'ButtonBg1', '#25343b', 'ButtonBg2', '#36464c', 'ButtonTextColor', '#88ded1',
        'ButtonBorderRad', '6px', 'ProgressbarbG', '#36464c', 'ProgressbG', '#88ded1',
        'PlaylistItemBorderBottom', '1px solid #36464c', 'PlaylistActiveBg', '#26373f',
        'PlaylistActiveColor', '#f4f1e7', 'PlaylistActiveBorder', '0', 'PlaylistActiveBorderRad', '4px',
        'text_color', '#f4f1e7', 'PlaylistHeight', 'auto',
        'ShowShuffle', '1', 'ShowPrev', '1', 'ShowNext', '1', 'ShowRepeat', '1', 'ShowStop', '0',
        'ShowAutoplay', '1', 'ShowProgressBar', '1', 'ShowDuration', '1',
        'ShowAudioImage', '0', 'ShowAudioInfo', '0', 'ShowAudiDesc', '0',
        'ShowAlbumInfo', '1', 'AlbumInfo', '<strong>Field Guide Soundtrack</strong>',
        'cache', '0',
        'music_items', JSON_OBJECT(
            'music_items0', JSON_OBJECT('title', 'People Watching', 'source', 'images/music/people-watching.mp3'),
            'music_items1', JSON_OBJECT('title', 'Freakin’ Bad', 'source', 'images/music/freakin-bad.mp3'),
            'music_items2', JSON_OBJECT('title', 'K-Rock Sample', 'source', 'images/music/k-rock-sample.mp3'),
            'music_items3', JSON_OBJECT('title', 'Save Me', 'source', 'images/music/save-me.mp3'),
            'music_items4', JSON_OBJECT('title', 'Wannabe', 'source', 'images/music/wannabe.mp3'),
            'music_items5', JSON_OBJECT('title', 'Grenade', 'source', 'images/music/grenade.mp3'),
            'music_items6', JSON_OBJECT('title', 'Mirrors', 'source', 'images/music/mirrors.mp3')
        )
    )
WHERE id = @playlist;
DELETE FROM tft_modules_menu WHERE moduleid = @playlist;
INSERT INTO tft_modules_menu (moduleid, menuid) VALUES (@playlist, 101), (@playlist, 202);
COMMIT;
