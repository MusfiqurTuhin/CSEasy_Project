-- New install: create the members table.
CREATE TABLE IF NOT EXISTS `registered_member` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `Fullname` varchar(255) NOT NULL,
  `Email` varchar(191) NOT NULL,
  `Password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `Email` (`Email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Existing install: run these two lines instead. The first makes room for the hash,
-- the second removes the second plain-text copy of every password.
-- ALTER TABLE `registered_member` MODIFY `Password` varchar(255) NOT NULL;
-- ALTER TABLE `registered_member` DROP COLUMN `rewrite_password`;
