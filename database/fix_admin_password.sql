-- Run in phpMyAdmin if admin login fails (password: admin123)
USE `Ecommerce`;

INSERT INTO `users` (`username`, `pass`, `user_type`) VALUES
('admin', '$2y$10$uSkmm0hNuty3heeEKo7cnuh2f4bhTOgSPE7f7elLJyNmv3eghws2y', 'admin')
ON DUPLICATE KEY UPDATE
  `pass` = VALUES(`pass`),
  `user_type` = 'admin';
