CREATE TABLE IF NOT EXISTS jobs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    queue VARCHAR(255) NOT NULL,
    payload LONGTEXT NOT NULL,
    attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
    reserved_at INT UNSIGNED NULL,
    available_at INT UNSIGNED NOT NULL,
    created_at INT UNSIGNED NOT NULL,
    failed_at INT UNSIGNED NULL,
    exception TEXT NULL,
    INDEX idx_queue_reserved (queue, reserved_at),
    INDEX idx_available (available_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
