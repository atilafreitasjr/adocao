-- Consulta combinada para contar animais disponíveis para adoção e perdidos
SELECT
    COUNT(CASE WHEN type = 'adoption' THEN 1 END) AS total_para_adocao,
    COUNT(CASE WHEN type = 'lost' THEN 1 END) AS total_perdidos
FROM dogs;

-- Consulta total de animais por raça
SELECT breed, COUNT(*) AS total_por_raca FROM dogs GROUP BY breed;
