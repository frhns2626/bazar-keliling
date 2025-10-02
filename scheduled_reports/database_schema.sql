-- Database Schema untuk Scheduled Reports System
-- Jalankan script ini untuk membuat tabel yang diperlukan

-- Tabel untuk menyimpan scheduled reports
CREATE TABLE IF NOT EXISTS scheduled_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    report_type ENUM('daily_summary', 'weekly_summary', 'monthly_summary', 'location_performance', 'commodity_analysis', 'schedule_overview') NOT NULL,
    schedule_type ENUM('daily', 'weekly', 'monthly', 'custom') NOT NULL,
    schedule_value INT DEFAULT NULL COMMENT 'Hanya untuk custom schedule',
    email_recipients TEXT NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    last_run DATETIME DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel untuk log email yang dikirim
CREATE TABLE IF NOT EXISTS report_email_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_id INT NOT NULL,
    recipients TEXT NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    sent_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (report_id) REFERENCES scheduled_reports(id) ON DELETE CASCADE
);

-- Tabel untuk menyimpan hasil report yang di-generate
CREATE TABLE IF NOT EXISTS report_files (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_id INT NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size INT NOT NULL,
    file_format ENUM('pdf', 'excel', 'csv', 'json') NOT NULL,
    generated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (report_id) REFERENCES scheduled_reports(id) ON DELETE CASCADE
);

-- Insert sample data
INSERT INTO scheduled_reports (name, report_type, schedule_type, email_recipients, is_active) VALUES
('Laporan Harian Otomatis', 'daily_summary', 'daily', 'admin@bazarkeliling.com', 1),
('Laporan Mingguan Performa', 'weekly_summary', 'weekly', 'admin@bazarkeliling.com,manager@bazarkeliling.com', 1),
('Analisis Komoditas Bulanan', 'commodity_analysis', 'monthly', 'admin@bazarkeliling.com', 1);

-- Buat direktori reports jika belum ada
-- Pastikan direktori reports/ ada di root project
