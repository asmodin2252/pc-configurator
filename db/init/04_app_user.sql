-- РГР. Окремий обліковий запис застосунку з мінімальними правами (не root).
-- Застосунок працює з БД тільки через нього: читання і зміна даних (CRUD) у своїй базі,
-- без права DROP, CREATE, ALTER, FILE та доступу до інших баз. Якщо застосунок зламають,
-- зловмисник отримає тільки CRUD над pcshop, а не повний контроль над сервером.
CREATE USER IF NOT EXISTS 'app_sec'@'%' IDENTIFIED BY 'AppSec#Pass2026';
GRANT SELECT, INSERT, UPDATE, DELETE ON pcshop.* TO 'app_sec'@'%';
FLUSH PRIVILEGES;
