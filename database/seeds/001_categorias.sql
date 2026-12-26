-- Seed 001: Categorias iniciais de ativos de TI (idempotente)
INSERT IGNORE INTO categorias (nome, descricao) VALUES
    ('Notebooks', 'Notebooks e laptops corporativos'),
    ('Monitores', 'Monitores e telas externas'),
    ('Periféricos', 'Mouses, teclados, headsets e webcams'),
    ('Servidores', 'Servidores físicos e infraestrutura'),
    ('Rede', 'Switches, roteadores e access points'),
    ('Áudio e Vídeo', 'Projetores, caixas de som e equipamentos de sala');
