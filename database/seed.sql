USE `capstone_archive`;

-- Default admin user (password: admin123)
INSERT INTO `users` (`email`, `password`, `first_name`, `last_name`, `role`, `status`) VALUES
('admin@capstone.local', '$2y$10$Mpa4HGXWXusvXvYlrGbeW.J331C1Oam6bMvG/b.P9IlsIXZYHjfPy', 'System', 'Administrator', 'admin', 1);

-- Default settings
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('site_name', 'Capstone Archive System'),
('max_upload_size', '10'),
('similarity_threshold', '70'),
('allowed_file_types', 'pdf'),
('academic_year', '2025-2026'),
('current_semester', '2nd');

-- Sample departments
INSERT INTO `departments` (`code`, `name`) VALUES
('CCS', 'College of Computer Studies'),
('COE', 'College of Engineering'),
('CBA', 'College of Business Administration'),
('CAS', 'College of Arts and Sciences');

-- Sample programs
INSERT INTO `programs` (`department_id`, `code`, `name`) VALUES
(1, 'BSIT', 'Bachelor of Science in Information Technology'),
(1, 'BSCS', 'Bachelor of Science in Computer Science'),
(2, 'BSCE', 'Bachelor of Science in Civil Engineering'),
(2, 'BSEE', 'Bachelor of Science in Electrical Engineering'),
(3, 'BSBA', 'Bachelor of Science in Business Administration'),
(4, 'BSED', 'Bachelor of Science in Education');
