-- Заводи, ролі користувачів і доступ до заводів. Виконати один раз ПЕРЕД оновленням коду.

-- 1. Заводи
CREATE TABLE IF NOT EXISTS `plants` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Існуючі поверхи й пристрої стають заводом №1 (назву можна змінити на сторінці адміністрування)
INSERT INTO `plants` (`id`, `name`) VALUES (1, 'Завод 1')
ON DUPLICATE KEY UPDATE `id` = `id`;

-- 2. Поверх належить заводу (пристрої належать заводу через поверх)
ALTER TABLE `floors` ADD COLUMN `plant_id` INT NOT NULL DEFAULT 1, ADD INDEX `plant_id` (`plant_id`);

-- 3. Користувачі: роль і основний завод
--    role: superadmin - усі заводи й адміністрування; admin - адмін свого заводу; user - перегляд
ALTER TABLE `users` ADD COLUMN `role` VARCHAR(20) NOT NULL DEFAULT 'user', ADD COLUMN `plant_id` INT NULL;

-- 4. Додаткові заводи, які може бачити звичайний користувач (крім основного)
CREATE TABLE IF NOT EXISTS `user_plants` (
  `user_id` INT NOT NULL,
  `plant_id` INT NOT NULL,
  PRIMARY KEY (`user_id`, `plant_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 5. Початкові ролі.
--    Усі наявні користувачі стають адмінами заводу №1, щоб зберегти можливість редагування,
--    яка в них була до цього; змінити роль можна на сторінці адміністрування.
UPDATE `users` SET `plant_id` = 1, `role` = 'admin';

-- Супер-адмін
INSERT INTO `users` (`name`, `role`, `plant_id`)
SELECT 'hyya5002', 'superadmin', 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `users` WHERE `name` = 'hyya5002');
UPDATE `users` SET `role` = 'superadmin' WHERE `name` = 'hyya5002';
