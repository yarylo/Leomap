-- Логіни та назви груп AD довші за 8 символів: розширюємо users.name (було varchar(8)).
-- Виконати один раз ПЕРЕД оновленням коду.
ALTER TABLE `users` MODIFY `name` VARCHAR(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL;
