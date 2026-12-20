USE rezervimi_terreneve;

-- 1. users: shtohen vete nga faqja register.php ose me poshte
-- Shembull (nese deshiron me SQL, zevendeso vlerat me te tuat):
-- INSERT INTO users (username, password, role) VALUES ('username_yt', 'hash_ose_fjalekalimi', 'admin');

-- 2. terrenet
INSERT INTO terrenet (emri_terrenit, lloji_sportit, kapaciteti, cmimi_per_ore) VALUES
('Arena Dardania 5x5', 'Futboll', 10, 35.00),
('Stadiumi Ulpiana 7x7', 'Futboll', 14, 50.00),
('Korti Qendra Basket', 'Basketboll', 10, 25.00),
('Tenis Club Germia', 'Tenis', 4, 20.00),
('Salla Volejboll Bregu', 'Volejboll', 12, 30.00);

-- 3. terminet
INSERT INTO terminet (terreni_id, data, ora, statusi, rezervuesi) VALUES
(1, '2026-12-21', '18:00:00', 'I rezervuar', 'Arben Krasniqi'),
(1, '2026-12-21', '19:00:00', 'I lire', ''),
(2, '2026-12-22', '20:00:00', 'I rezervuar', 'Blerta Berisha'),
(3, '2026-12-22', '17:00:00', 'I lire', ''),
(4, '2026-12-23', '16:00:00', 'I rezervuar', 'Driton Gashi'),
(5, '2026-12-23', '18:00:00', 'I lire', '');

-- 4. rezervimet (bosh ne fillim ose shtohen nga dashboard-i i userit)
