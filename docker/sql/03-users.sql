CREATE TABLE IF NOT EXISTS `users` (
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `login` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(100) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` VARCHAR(20) NOT NULL DEFAULT 'user'
);

INSERT INTO `users` (`login`, `email`, `password`, `role`) VALUES
('admin', 'admin@test.com', '$2y$10$YSO1LfHd.8o1bRYYz6ehju8TvriUM0S/APLe/C01.68Z4299opbn2', 'admin'),
('pouzivatel', 'pouzivatel@test.sk', '$2y$10$ZPhvN0s0dgjNwMcHZF13EuE4OPkHYF0ODwFqBS7PeJRhhlJA8qzGm', 'user');