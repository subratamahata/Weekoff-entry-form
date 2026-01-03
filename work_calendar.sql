-- First, drop existing tables if they exist (use carefully in production)
-- DROP TABLE IF EXISTS work_calendar;
-- DROP TABLE IF EXISTS calendar_settings;

-- Create work_calendar table
CREATE TABLE IF NOT EXISTS work_calendar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  day_name VARCHAR(20) NOT NULL,
  week_no VARCHAR(10) NOT NULL,
  is_working TINYINT(1) DEFAULT 0,
  half_type VARCHAR(20) DEFAULT 'Full Day',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_day_week (day_name, week_no)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create index for better performance
CREATE INDEX IF NOT EXISTS idx_day_week ON work_calendar(day_name, week_no);

-- Create calendar_settings table
CREATE TABLE IF NOT EXISTS calendar_settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  setting_name VARCHAR(50) UNIQUE NOT NULL,
  setting_value TEXT,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default settings
INSERT IGNORE INTO calendar_settings (setting_name, setting_value) VALUES 
('half_day_enabled', '0'),
('calendar_version', '1.0'),
('last_updated', NOW());

-- Optional: Create a stored procedure for clearing old data
DELIMITER $$
CREATE PROCEDURE IF NOT EXISTS ClearCalendarData()
BEGIN
    TRUNCATE TABLE work_calendar;
    UPDATE calendar_settings SET setting_value = NOW() WHERE setting_name = 'last_cleared';
END$$
DELIMITER ;