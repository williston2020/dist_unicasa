UPDATE users SET role_id = (SELECT role_id FROM roles WHERE role_name = 'administrador') WHERE username = 'admin';
UPDATE users SET role_id = (SELECT role_id FROM roles WHERE role_name = 'operador') WHERE username = 'invitado';

