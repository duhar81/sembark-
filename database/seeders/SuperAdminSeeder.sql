-- SuperAdminSeeder.sql
-- Raw SQL to insert roles, a company and a SuperAdmin user.
-- Adjust password hash to match your app's hashing (example hash is for 'password')
BEGIN TRANSACTION;

INSERT INTO roles (id, name, created_at, updated_at) VALUES (1, 'SuperAdmin', datetime('now'), datetime('now'));
INSERT INTO roles (id, name, created_at, updated_at) VALUES (2, 'Admin', datetime('now'), datetime('now'));
INSERT INTO roles (id, name, created_at, updated_at) VALUES (3, 'Member', datetime('now'), datetime('now'));
INSERT INTO roles (id, name, created_at, updated_at) VALUES (4, 'Sales', datetime('now'), datetime('now'));
INSERT INTO roles (id, name, created_at, updated_at) VALUES (5, 'Manager', datetime('now'), datetime('now'));

INSERT INTO companies (id, name, slug, created_at, updated_at) VALUES (1, 'DefaultCorp', 'defaultcorp', datetime('now'), datetime('now'));

-- NOTE: Laravel bcrypt('password') for sqlite example hash below (use your own hashed password)
INSERT INTO users (id, name, email, password, company_id, role_id, created_at, updated_at)
VALUES (1, 'Super Admin', 'superadmin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 1, datetime('now'), datetime('now'));

COMMIT;
