CREATE TABLE IF NOT EXISTS eventos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nome_evento VARCHAR(120) NOT NULL,
    nome_estabelecimento VARCHAR(120) NOT NULL,
    nome_participantes VARCHAR(255) NOT NULL,
    atividade TEXT NOT NULL,
    data_base DATE NOT NULL,
    hora_evento TIME NOT NULL DEFAULT '00:00:00',
    recorrencia ENUM('nenhuma', 'semanal', 'mensal') NOT NULL DEFAULT 'nenhuma',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_eventos_user_data (user_id, data_base, hora_evento),
    CONSTRAINT fk_eventos_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
