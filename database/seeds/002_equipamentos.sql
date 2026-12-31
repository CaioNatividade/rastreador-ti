-- Seed 002: Equipamentos fictícios para desenvolvimento e testes (idempotente)
-- Os status 'em_uso' e 'manutencao' correspondem às movimentações criadas em scripts/seed.php.
INSERT IGNORE INTO equipamentos (nome, marca, modelo, numero_serie, categoria_id, status, data_aquisicao, observacoes)
SELECT 'Notebook Dell Latitude 5440', 'Dell', 'Latitude 5440', 'RTI-NB-001', id, 'disponivel', '2026-02-10', 'Unidade de demonstração com carregador 65W.'
FROM categorias WHERE nome = 'Notebooks' LIMIT 1;

INSERT IGNORE INTO equipamentos (nome, marca, modelo, numero_serie, categoria_id, status, data_aquisicao, observacoes)
SELECT 'Notebook Lenovo ThinkPad E14', 'Lenovo', 'ThinkPad E14 Gen 5', 'RTI-NB-002', id, 'em_uso', '2026-01-18', 'Empréstimo ativo no prazo (seed).'
FROM categorias WHERE nome = 'Notebooks' LIMIT 1;

INSERT IGNORE INTO equipamentos (nome, marca, modelo, numero_serie, categoria_id, status, data_aquisicao, observacoes)
SELECT 'Notebook HP ProBook 450', 'HP', 'ProBook 450 G10', 'RTI-NB-003', id, 'em_uso', '2025-11-05', 'Empréstimo ativo com devolução atrasada (seed).'
FROM categorias WHERE nome = 'Notebooks' LIMIT 1;

INSERT IGNORE INTO equipamentos (nome, marca, modelo, numero_serie, categoria_id, status, data_aquisicao, observacoes)
SELECT 'Monitor LG UltraFine 27"', 'LG', '27UP650-W', 'RTI-MN-001', id, 'disponivel', '2026-03-12', 'Cabo DisplayPort incluído.'
FROM categorias WHERE nome = 'Monitores' LIMIT 1;

INSERT IGNORE INTO equipamentos (nome, marca, modelo, numero_serie, categoria_id, status, data_aquisicao, observacoes)
SELECT 'Monitor Dell UltraSharp 24"', 'Dell', 'U2424H', 'RTI-MN-002', id, 'disponivel', '2026-04-01', 'Uso em estação fixa.'
FROM categorias WHERE nome = 'Monitores' LIMIT 1;

INSERT IGNORE INTO equipamentos (nome, marca, modelo, numero_serie, categoria_id, status, data_aquisicao, observacoes)
SELECT 'Teclado Mecânico Keychron K2', 'Keychron', 'K2 V2', 'RTI-PR-001', id, 'disponivel', '2026-05-20', 'Sem histórico — apto para teste de exclusão.'
FROM categorias WHERE nome = 'Periféricos' LIMIT 1;

INSERT IGNORE INTO equipamentos (nome, marca, modelo, numero_serie, categoria_id, status, data_aquisicao, observacoes)
SELECT 'Headset Logitech Zone Vibe', 'Logitech', 'Zone Vibe 100', 'RTI-PR-002', id, 'disponivel', '2025-10-14', 'Já possui empréstimo devolvido no histórico.'
FROM categorias WHERE nome = 'Periféricos' LIMIT 1;

INSERT IGNORE INTO equipamentos (nome, marca, modelo, numero_serie, categoria_id, status, data_aquisicao, observacoes)
SELECT 'Switch Cisco Catalyst 24p', 'Cisco', 'C9200L-24P', 'RTI-RD-001', id, 'manutencao', '2024-08-09', 'Aguardando troca de fonte interna (seed).'
FROM categorias WHERE nome = 'Rede' LIMIT 1;

INSERT IGNORE INTO equipamentos (nome, marca, modelo, numero_serie, categoria_id, status, data_aquisicao, observacoes)
SELECT 'Servidor Dell PowerEdge T150', 'Dell', 'PowerEdge T150', 'RTI-SV-001', id, 'disponivel', '2024-03-22', 'Sala técnica — rack principal.'
FROM categorias WHERE nome = 'Servidores' LIMIT 1;

INSERT IGNORE INTO equipamentos (nome, marca, modelo, numero_serie, categoria_id, status, data_aquisicao, observacoes)
SELECT 'Projetor Epson PowerLite', 'Epson', 'E20', 'RTI-AV-001', id, 'baixado', '2021-06-15', 'Equipamento baixado por obsolescência e falha na lâmpada.'
FROM categorias WHERE nome = 'Áudio e Vídeo' LIMIT 1;
