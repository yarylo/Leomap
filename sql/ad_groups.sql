-- Групи Active Directory як записи користувачів. Виконати один раз ПЕРЕД оновленням коду.
-- is_group = 0 - окремий користувач (name = логін), is_group = 1 - група AD (name = назва групи).
ALTER TABLE `users` ADD COLUMN `is_group` TINYINT(1) NOT NULL DEFAULT 0;
