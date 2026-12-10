-- Run this after importing the legacy sosmedBackupSQL.sql dump.
-- Both legacy demo usernames are intentionally merged into the requested username.
UPDATE `user`
SET `username` = 'akuncobadisini'
WHERE `username` IN ('akuncobadisini', 'ferdi123');

UPDATE `comment`
SET `username` = 'akuncobadisini'
WHERE `username` IN ('akuncobadisini', 'ferdi123');

UPDATE `posting`
SET `username` = 'akuncobadisini'
WHERE `username` IN ('akuncobadisini', 'ferdi123');
