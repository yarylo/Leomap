-- Типи пристроїв окремо для кожного заводу. Виконати один раз ПЕРЕД оновленням коду
-- (після plants.sql). Наявні типи належать заводу 1; для кожного іншого існуючого
-- заводу створюється їхня копія, а пристрої цих заводів переключаються на копії.
ALTER TABLE `devicetype` ADD COLUMN `plant_id` INT NOT NULL DEFAULT 1;
ALTER TABLE `devicetype` ADD INDEX `idx_devicetype_plant` (`plant_id`);

INSERT INTO `devicetype` (`name`, `port_quantity`, `icon`, `size_w`, `size_h`, `ping`, `browser_conf`, `selectable`, `cabinet`, `description`, `color`, `plant_id`)
SELECT t.`name`, t.`port_quantity`, t.`icon`, t.`size_w`, t.`size_h`, t.`ping`, t.`browser_conf`, t.`selectable`, t.`cabinet`, t.`description`, t.`color`, p.`id`
FROM `devicetype` t JOIN `plants` p ON p.`id` <> 1
WHERE t.`plant_id` = 1;

UPDATE `device` d
JOIN `floors` f ON f.`id` = d.`floor`
JOIN `devicetype` o ON o.`id` = d.`device_type_id` AND o.`plant_id` = 1
JOIN `devicetype` n ON n.`plant_id` = f.`plant_id` AND n.`name` = o.`name` AND n.`port_quantity` <=> o.`port_quantity`
SET d.`device_type_id` = n.`id`
WHERE f.`plant_id` <> 1;
