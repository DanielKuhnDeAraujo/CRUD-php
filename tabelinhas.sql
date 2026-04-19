CREATE TABLE tb_clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    primeiro_nome VARCHAR(50) NOT NULL,
    sobre_nome VARCHAR(50) NOT NULL,
    email VARCHAR(100),
    celular VARCHAR(20)
);

INSERT INTO tb_clientes (primeiro_nome, sobre_nome, email, celular)
VALUES
('João', 'Silva', 'joao.silva@email.com', '9999-1234'),
('Maria', 'Oliveira', 'maria.oliveira@email.com', '9888-5678'),
('Pedro', 'Santos', 'pedro.santos@email.com', '9777-9101');