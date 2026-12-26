-- Reconstructed from the application's models, controllers and old migrations.
-- This is a fresh database, not a restoration of the original data.
CREATE TABLE users (
  id_user INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_user VARCHAR(100) NOT NULL, username VARCHAR(100) NOT NULL UNIQUE,
  password_user VARCHAR(255) NOT NULL, hak_akses TEXT, foto TEXT,
  created_at DATETIME, update_at DATETIME, deleted_at DATETIME
);
CREATE TABLE bagan_org (
  id_bo INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_bagan VARCHAR(100) NOT NULL, kode_bagan VARCHAR(50) NOT NULL,
  updated_at DATETIME
);
CREATE TABLE surat (
  id_surat INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_surat VARCHAR(100) NOT NULL, kode_surat VARCHAR(50) NOT NULL,
  updated_at DATETIME
);
CREATE TABLE jenis_surat (
  id_jns_srt INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_jenis VARCHAR(100) NOT NULL, kode_jenis VARCHAR(50) NOT NULL,
  updated_at DATETIME
);
CREATE TABLE hst_kbo (
  id_hkbo INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, id_bo INT UNSIGNED NOT NULL,
  kode_bagan VARCHAR(50) NOT NULL, start_date DATETIME, end_date DATETIME,
  FOREIGN KEY (id_bo) REFERENCES bagan_org(id_bo)
);
CREATE TABLE hst_surat (
  id_hsurat INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, id_surat INT UNSIGNED NOT NULL,
  kode_surat VARCHAR(50) NOT NULL, start_date DATETIME, end_date DATETIME,
  FOREIGN KEY (id_surat) REFERENCES surat(id_surat)
);
CREATE TABLE hst_jenis (
  id_hjenis INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, id_jns_srt INT UNSIGNED NOT NULL,
  kode_jenis VARCHAR(50) NOT NULL, start_date DATETIME, end_date DATETIME,
  FOREIGN KEY (id_jns_srt) REFERENCES jenis_surat(id_jns_srt)
);
CREATE TABLE h_names_kbo (
  id_h INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, id_bo INT UNSIGNED NOT NULL,
  nama_kbo VARCHAR(100), start_date DATETIME, end_date DATETIME,
  FOREIGN KEY (id_bo) REFERENCES bagan_org(id_bo)
);
CREATE TABLE berita_acara (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT UNIQUE,
  No_Surat VARCHAR(255) PRIMARY KEY, id_surat INT UNSIGNED, id_jns_srt INT UNSIGNED,
  tanggal DATE, pihakpertama INT UNSIGNED, pihak_nama TEXT, pihakkedua TEXT,
  perihal TEXT, keterangan TEXT, lampiran TEXT, dokumen TEXT, pic TEXT, created_at DATETIME
);
CREATE TABLE work_order LIKE berita_acara;
CREATE TABLE project_charter LIKE berita_acara;
CREATE TABLE pks LIKE berita_acara;
CREATE TABLE fpsti LIKE berita_acara;
CREATE TABLE notulen_rapat (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT UNIQUE,
  No_Surat VARCHAR(255) PRIMARY KEY, id_surat INT UNSIGNED, id_jns_srt INT UNSIGNED,
  tanggal DATE, menyetujui INT UNSIGNED, setuju_nama TEXT, ditujukan TEXT,
  perihal TEXT, keterangan TEXT, lampiran TEXT, dokumen TEXT, pic TEXT, created_at DATETIME
);
CREATE TABLE spk (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT UNIQUE,
  No_Surat VARCHAR(255) PRIMARY KEY, id_surat INT UNSIGNED, id_jns_srt INT UNSIGNED,
  Tanggal DATE, id_menyetujui INT UNSIGNED, Menyetujui TEXT, Ditujukan TEXT,
  Perihal TEXT, Nominal DECIMAL(20,2), Keterangan TEXT, Lampiran TEXT,
  dokumen TEXT, pic TEXT, currency VARCHAR(20), created_at DATETIME
);
CREATE TABLE sp3 (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT UNIQUE, no_sp3 VARCHAR(255) PRIMARY KEY,
  id_surat INT UNSIGNED, id_jns_srt INT UNSIGNED, tanggal DATE,
  ditujukan INT UNSIGNED, ditujukan_nama TEXT, dari INT UNSIGNED, dari_nama TEXT,
  gl_account VARCHAR(100), po VARCHAR(100), sa VARCHAR(100), cost_ctr VARCHAR(100),
  no_kontrak VARCHAR(255), inf_byr TEXT, user_sp3 TEXT, tot_sp3 DECIMAL(20,2),
  lampiran TEXT, hc_give DATETIME, keterangan TEXT, dokumen TEXT, pic TEXT,
  currency VARCHAR(20), created_at DATETIME
);

-- Initial local login. Change the password before sharing the application.
INSERT INTO users (nama_user, username, password_user, hak_akses, foto, created_at)
SELECT 'admin', 'admin', '$2y$12$O53nmzYHveVF0if1jmjhSOBwsYZN5a.4193TUG8eAje7Csqn7nE5q', 'Admin', 'user.png', NOW()
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'admin');

INSERT INTO bagan_org (id_bo, nama_bagan, kode_bagan) VALUES
  (1, 'Senior Manager IT', 'PHI53100'),
  (2, 'Manager IT Planning, Rel., Gov. & Security', 'PHI53110'),
  (3, 'Manager IT Business Solutions', 'PHI53120');
INSERT INTO jenis_surat (id_jns_srt, nama_jenis, kode_jenis) VALUES
  (1, 'Umum', 'S0'), (2, 'Keuangan', 'S4');
-- IDs come from the forms. Empty codes should be set in the app's settings.
INSERT INTO surat (id_surat, nama_surat, kode_surat) VALUES
  (1, 'Berita Acara', ''), (2, 'Notulen Rapat', 'NR-IT'),
  (3, 'Surat Permintaan Proses Pembayaran', ''), (4, 'Surat Perintah Kerja', ''),
  (5, 'Work Order', ''), (6, 'Project Charter', ''),
  (7, 'Perjanjian Kerja Sama', ''), (8, 'FPSTI', '');
