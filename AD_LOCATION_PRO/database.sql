USE live_ad_tracker;

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS ad_clicks (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,

    clicked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    latitude DECIMAL(10,7) NULL,
    longitude DECIMAL(10,7) NULL,
    accuracy DECIMAL(10,2) NULL,

    location_status ENUM(
        'pending',
        'allowed',
        'denied',
        'error'
    ) DEFAULT 'pending',

    user_agent TEXT NULL,
    platform VARCHAR(255) NULL,
    browser_language VARCHAR(100) NULL,
    timezone VARCHAR(100) NULL,

    screen_width INT NULL,
    screen_height INT NULL,

    maps_link VARCHAR(600) NULL,
    ip_address VARCHAR(45) NULL
);

INSERT INTO admins (username, password)
SELECT 'admin', 'admin123'
WHERE NOT EXISTS (
    SELECT 1
    FROM admins
    WHERE username = 'admin'
);