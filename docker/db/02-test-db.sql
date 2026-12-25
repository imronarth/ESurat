CREATE DATABASE newsurat_test;
CREATE USER 'esurat_test'@'%' IDENTIFIED BY 'esurat_test_local';
GRANT ALL PRIVILEGES ON `newsurat\_test`.* TO 'esurat_test'@'%';
USE newsurat_test;
SOURCE /docker-entrypoint-initdb.d/01-schema.sql;
