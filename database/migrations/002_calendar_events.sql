SET NAMES utf8mb4;
SET time_zone = '+00:00';

CREATE TABLE IF NOT EXISTS calendar_events (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  title VARCHAR(200) NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NULL,
  category VARCHAR(40) NOT NULL,
  campus VARCHAR(120) NOT NULL DEFAULT 'All campuses',
  blurb TEXT NULL,
  academic_year VARCHAR(20) NOT NULL DEFAULT '2026–2027',
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY calendar_events_start_date_index (start_date),
  KEY calendar_events_category_index (category),
  KEY calendar_events_academic_year_index (academic_year)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
