-- РГР. Відомі паролі для демонстраційних облікових записів (для входу в систему).
-- Паролі (bcrypt, згенеровано функцією password_hash у PHP):
--   admin@pcshop.test   / admin123    — роль admin (повний доступ)
--   manager@pcshop.test / manager123  — роль content_manager (редагує каталог)
--   andriy@pcshop.test  / user123     — роль user (лише перегляд)
USE pcshop;

UPDATE users SET password_hash = '$2y$10$dFy6Q8DhjAo1nVvztTeP/e51fBzwnvbVUx9Q2mqnjsqPxdqisoG3u' WHERE email = 'admin@pcshop.test';
UPDATE users SET password_hash = '$2y$10$XlMczQDE.iu5oCyJuh7TKOkODX2nzF177F8T4F4wDb7Tx1oP26mYS' WHERE email = 'manager@pcshop.test';
UPDATE users SET password_hash = '$2y$10$uOli5I3QUFf83tU5A.nfE.VyjGD0uRYNtPHeY9r7R7z7DFwUXXo5S' WHERE email = 'andriy@pcshop.test';
