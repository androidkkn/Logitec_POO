CREATE TABLE IF NOT EXISTS chamados (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    titulo VARCHAR(255) NOT NULL,
    descricao TEXT NOT NULL,
    prioridade ENUM('Baixa', 'Media', 'Alta') NOT NULL DEFAULT 'Media',
    status ENUM('Aberto', 'Em Andamento', 'Concluido') NOT NULL DEFAULT 'Aberto',
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
