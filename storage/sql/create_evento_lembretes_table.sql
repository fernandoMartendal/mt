CREATE TABLE IF NOT EXISTS evento_lembretes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    evento_id INT NOT NULL,
    ocorrencia_data_hora DATETIME NOT NULL,
    tipo ENUM('day_before', 'hour_before') NOT NULL,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_evento_ocorrencia_tipo (evento_id, ocorrencia_data_hora, tipo),
    INDEX idx_evento_lembretes_sent_at (sent_at),
    CONSTRAINT fk_evento_lembretes_evento FOREIGN KEY (evento_id) REFERENCES eventos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

