CREATE DATABASE IF NOT EXISTS webdailyjournal;
USE webdailyjournal;

CREATE TABLE IF NOT EXISTS user (
  username VARCHAR(50) PRIMARY KEY,
  password VARCHAR(32) NOT NULL
);

-- Akun default: username admin, password 123456
INSERT INTO user (username, password) VALUES ('admin', MD5('123456'))
  ON DUPLICATE KEY UPDATE password = VALUES(password);
