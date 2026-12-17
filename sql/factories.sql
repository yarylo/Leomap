-- Заводи, ролі користувачів і доступ до заводів. Виконати один раз (після floors.sql).

-- Заводи
CREATE TABLE IF NOT EXISTS `factories` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_factories_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Наявні поверхи (а разом із ними й обладнання) переходять до заводу №1. Назву можна змінити на сторінці адміністрування.
INSERT INTO `factories` (`id`, `name`) VALUES (1, 'Завод 1')
ON DUPLICATE KEY UPDATE `id` = `id`;

-- Поверх належить заводу
ALTER TABLE `floors` ADD COLUMN `factory_id` INT NOT NULL DEFAULT 1;
ALTER TABLE `floors` ADD KEY `idx_floors_factory` (`factory_id`);

-- Роль користувача: superadmin / admin (адмін заводу) / user (лише перегляд)
ALTER TABLE `users` ADD COLUMN `role` VARCHAR(20) NOT NULL DEFAULT 'user';

-- Які заводи бачить користувач (для адміна - ще й керує ними). Супер-адмін бачить усі заводи без запису тут.
CREATE TABLE IF NOT EXISTS `user_factories` (
  `user_id` INT NOT NULL,
  `factory_id` INT NOT NULL,
  PRIMARY KEY (`user_id`, `factory_id`),
  KEY `idx_uf_factory` (`factory_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Усі наявні користувачі зберігають право редагування: стають адмінами заводу №1.
-- Потім потрібним користувачам роль можна змінити на "Користувач" на сторінці адміністрування.
UPDATE `users` SET `role` = 'admin' WHERE `id` > 0;
INSERT IGNORE INTO `user_factories` (`user_id`, `factory_id`) SELECT `id`, 1 FROM `users`;

-- Перший супер-адмін
INSERT INTO `users` (`name`, `role`)
SELECT 'hyya5002', 'superadmin' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `users` WHERE `name` = 'hyya5002');
UPDATE `users` SET `role` = 'superadmin' WHERE `name` = 'hyya5002';
