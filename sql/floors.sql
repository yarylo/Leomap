-- Поверхи. Виконати один раз.
CREATE TABLE IF NOT EXISTS `floors` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `image` VARCHAR(255) NOT NULL DEFAULT '',   -- відносний шлях до схеми, напр. uploads/floors/floor_xxx.jpg
  `width` INT NOT NULL DEFAULT 3277,           -- розмір схеми в пікселях (рахується при завантаженні)
  `height` INT NOT NULL DEFAULT 2892,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Поточна схема (img/ff.jpg) стає поверхом №1.
-- Колонка device.floor тепер зберігає id поверху (раніше за замовчуванням було 1).
INSERT INTO `floors` (`id`, `name`, `image`, `width`, `height`)
VALUES (1, '1 поверх', 'img/ff.jpg', 3277, 2892)
ON DUPLICATE KEY UPDATE `id` = `id`;

-- Обладнання без поверху відносимо до поверху 1.
UPDATE `device` SET `floor` = 1 WHERE `floor` IS NULL OR `floor` = '' OR `floor` = 0;
