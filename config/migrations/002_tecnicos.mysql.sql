-- Execute uma vez no banco MySQL que já contém a tabela chamados.
CREATE TABLE IF NOT EXISTS tecnicos (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    especialidade VARCHAR(120) NOT NULL,
    ativo BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE chamados
    ADD COLUMN tecnico_id INT UNSIGNED NULL,
    ADD CONSTRAINT fk_chamados_tecnico
        FOREIGN KEY (tecnico_id) REFERENCES tecnicos (id) ON DELETE SET NULL;
