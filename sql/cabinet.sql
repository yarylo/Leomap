-- Параметр типу пристрою "Шафа (ящик)". Виконати один раз.
ALTER TABLE `devicetype` ADD COLUMN `cabinet` TINYINT(1) NOT NULL DEFAULT 0;
