CREATE TABLE among (
    id INT AUTO_INCREMENT NOT NULL,
    
    /*Tipo de Amongs: T (Tripulante) ou I (Impostor)*/
    tipo VARCHAR(1) NOT NULL,
    
    nome VARCHAR(70) NOT NULL,
    task VARCHAR(70) NOT NULL,
    
    cor VARCHAR(70),
    objetivo VARCHAR(30),
    razao_social VARCHAR(70),
    cnpj VARCHAR(30),
    
    CONSTRAINT pk_clientes PRIMARY KEY (id)
);