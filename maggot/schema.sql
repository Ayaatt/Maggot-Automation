-- Struktur tabel untuk backend maggot

CREATE TABLE IF NOT EXISTS biopond (
    id INT AUTO_INCREMENT PRIMARY KEY,
    esp32_id VARCHAR(64) NOT NULL,
    name VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS sensor_data (
    id INT AUTO_INCREMENT PRIMARY KEY,
    biopond_id INT NOT NULL,
    suhu FLOAT,
    kelembaban FLOAT,
    waktu DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (biopond_id) REFERENCES biopond(id)
);

CREATE TABLE IF NOT EXISTS feeding_schedule (
    id INT AUTO_INCREMENT PRIMARY KEY,
    biopond_id INT NOT NULL,
    jadwal_json TEXT,
    waktu_update DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (biopond_id) REFERENCES biopond(id)
);
