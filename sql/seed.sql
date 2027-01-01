INSERT INTO categories (nom)
VALUES

('Web Development'),
('Base de données'),
('Design'),
('Marketing'),
('Programmation'),
('Cybersécurité');


INSERT INTO coursees (
    titre,
    description,
    formateur,
    niveau,
    langue,
    duree_heures,
    prix,
    note,
    nombre_inscrits,
    statut,
    date_publication,
    category_id
)
VALUES
('HTML5', 'Introduction au HTML', 'Ahmed', 'debutant', 'fr', 10, 0, 4.5, 120, 'publie', '2026-01-10', 12),
('CSS3', 'Apprendre le CSS', 'Youssef', 'debutant', 'fr', 12, 100, 4.2, 80, 'publie', '2026-01-15', 12),
('JavaScript', 'JS', 'Sara', 'intermediaire', 'fr', 20, 150, 4.8, 200, 'publie', '2026-02-05', 11),
('PHP', 'Developpement PHP', 'Mohamed', 'debutant', 'fr', 15, 0, 4.0, 90, 'publie', '2026-02-12', 11),
('Python', 'Apprendre Python', 'Fatima', 'avance', 'en', 25, 200, 4.7, 150, 'publie', '2026-03-01', 11),
('Java', 'Java enguler', 'Omar', 'intermediaire', 'ar', 18, 180, 4.3, 75, 'publie', '2026-03-10', 11),
('MySQL', 'Bases de donnees SQL', 'Salma', 'debutant', 'fr', 14, 0, 4.6, 130, 'publie', '2026-04-02', 13),
('PostgreSQL', 'Gestion PostgreSQL', 'Hamza', 'avance', 'en', 20, 160, 4.4, 65, 'publie', '2026-04-15', 13),
('MongoDB', 'Base NoSQL MongoDB', 'Ahmed', 'intermediaire', 'ar', 12, 120, 4.1, 55, 'publie', '2026-05-01', 13),
('SQL Avance', 'Requetes SQL avancees', 'Youssef', 'avance', 'fr', 16, 190, 4.9, 110, 'publie', '2026-05-12', 13),
('Photoshop', 'Design graphique', 'Sara', 'debutant', 'fr', 10, 0, 4.3, 60, 'publie', '2026-06-01', 14),
('Illustrator', 'Creation graphique', 'Mohamed', 'intermediaire', 'en', 15, 140, 4.5, 45, 'publie', '2026-06-10', 14),
('UI Design', 'Design interfaces', 'Fatima', 'avance', 'ar', 18, 170, 4.8, 95, 'publie', '2026-07-01', 14),
('Figma', 'Prototypage Figma', 'Omar', 'debutant', 'fr', 8, 90, 4.2, 40, 'publie', '2026-07-15', 14),
('Marketing Digital', 'Marketing en ligne', 'Salma', 'debutant', 'fr', 12, 0, 4.6, 100, 'publie', '2026-08-01', 15),
('SEO', 'Referencement web', 'Hamza', 'intermediaire', 'en', 14, 130, 4.4, 70, 'publie', '2026-08-12', 15),
('Social Media', 'Reseaux sociaux', 'Ahmed', 'avance', 'ar', 10, 110, 4.1, 50, 'publie', '2026-09-01', 15),
('Google Ads', 'Publicite digitale', 'Youssef', 'intermediaire', 'fr', 9, 150, 4.7, 85, 'publie', '2026-09-15', 15),
('Cybersecurite', 'Securite informatique', 'Sara', 'avance', 'en', 25, 0, 4.9, 160, 'publie', '2026-10-01', 16),
('Linux Security', 'Securite Linux', 'Mohamed', 'intermediaire', 'ar', 20, 220, 4.5, 90, 'publie', '2026-10-15', 16),
('Ethical Hacking', 'Introduction hacking', 'Fatima', 'avance', 'en', 30, 250, 4.8, 140, 'brouillon', NULL, 16),
('React JS', 'Introduction React', 'Omar', 'debutant', 'fr', 20, 180, 4.5, 0, 'brouillon', NULL, 12),
('Laravel', 'Framework PHP', 'Salma', 'intermediaire', 'fr', 25, 200, 4.3, 0, 'brouillon', NULL, 12),
('Docker', 'Conteneurisation Docker', 'Hamza', 'avance', 'en', 15, 170, 4.7, 0, 'brouillon', NULL, 13),
('Cloud Computing', 'Introduction Cloud', 'Ahmed', 'intermediaire', 'ar', 18, 190, 4.2, 0, 'brouillon', NULL, 16);

INSERT INTO users (nom, email, password, role)
VALUES
('Admin SkillNest', 'admin@skillnest.com', '$2y$10$lHw2e0n6AjL2NAiusaYpoOVCDLcyKLVZMUbhEAzb6OqyInX6Estm2', 'admin'),
('Ahmed', 'ahmed@gmail.com', '$2y$10$wxkilMFS6KI56byEXNp3VOdexyIIYTrlRO3MUSVBzpuWKH.l2lkie', 'apprenant'),
('Sara', 'sara@gmail.com', '$2y$10$wxkilMFS6KI56byEXNp3VOdexyIIYTrlRO3MUSVBzpuWKH.l2lkie', 'apprenant'),
('Youssef', 'youssef@gmail.com', '$2y$10$wxkilMFS6KI56byEXNp3VOdexyIIYTrlRO3MUSVBzpuWKH.l2lkie', 'apprenant'),
('Hamza', 'hamza@gmail.com', '$2y$10$wxkilMFS6KI56byEXNp3VOdexyIIYTrlRO3MUSVBzpuWKH.l2lkie', 'apprenant'),
('Salma', 'salma@gmail.com', '$2y$10$wxkilMFS6KI56byEXNp3VOdexyIIYTrlRO3MUSVBzpuWKH.l2lkie', 'apprenant'),
('Omar', 'omar@gmail.com', '$2y$10$wxkilMFS6KI56byEXNp3VOdexyIIYTrlRO3MUSVBzpuWKH.l2lkie', 'apprenant'),
('Imane', 'imane@gmail.com', '$2y$10$wxkilMFS6KI56byEXNp3VOdexyIIYTrlRO3MUSVBzpuWKH.l2lkie', 'apprenant'),
('Mehdi', 'mehdi@gmail.com', '$2y$10$wxkilMFS6KI56byEXNp3VOdexyIIYTrlRO3MUSVBzpuWKH.l2lkie', 'apprenant');

INSERT INTO lessons (coursees_id, titre, position, duree_minutes)
VALUES

(1, 'Introduction au HTML', 1, 20),
(1, 'Les balises HTML', 2, 30),
(1, 'Creation d une page HTML', 3, 40),


(3, 'Introduction au JavaScript', 1, 25),
(3, 'Variables et conditions', 2, 35),
(3, 'Les fonctions JavaScript', 3, 40),


(4, 'Introduction au PHP', 1, 20),
(4, 'Variables et tableaux PHP', 2, 35),
(4, 'Fonctions PHP', 3, 45),


(5, 'Introduction au Python', 1, 20),
(5, 'Variables et types de donnees', 2, 30),
(5, 'Les boucles en Python', 3, 40),


(6, 'Introduction au Java', 1, 25),
(6, 'Les variables en Java', 2, 35),
(6, 'Les conditions en Java', 3, 45),


(11, 'Introduction a Photoshop', 1, 25),
(11, 'Les outils de selection', 2, 35),
(11, 'Retouche photo', 3, 45);


INSERT INTO enrollments (user_id, coursees_id, progress)
VALUES

(11, 1, 100),
(11, 3, 60),
(11, 4, 20),


(12, 1, 100),
(12, 5, 80),
(12, 7, 30),


(13, 3, 50),
(13, 4, 100),
(13, 6, 40),


(14, 5, 70),
(14, 6, 20),
(14, 7, 0),


(15, 1, 90),
(15, 11, 50),
(15, 12, 10),


(16, 3, 100),
(16, 7, 80),
(16, 8, 30),


(17, 4, 60),
(17, 5, 40),
(17, 11, 0),


(18, 6, 100),
(18, 8, 70),
(18, 19, 20);

-- En tant qu'apprenant, je veux voir les cours publiés avec le nom de leur catégorie, les leçons d'un cours dans l'ordre et la liste de mes cours avec ma progression.

SELECT
    c.id,
    c.titre,
    cat.nom AS categorie
FROM coursees c
INNER JOIN categories cat
    ON c.category_id = cat.id
WHERE c.statut = 'publie';
-- +----+-----------------------+-----------------+
-- | id | titre                 | categorie       |
-- +----+-----------------------+-----------------+
-- |  1 | HTML5                 | Web Development |
-- |  3 | JavaScript            | Programmation   |
-- |  4 | PHP                   | Programmation   |
-- |  5 | Python                | Programmation   |
-- |  6 | Java                  | Programmation   |
-- |  7 | MySQL                 | Base de donnes  |
-- |  8 | PostgreSQL            | Base de donnes  |
-- |  9 | MongoDB               | Base de donnes  |
-- | 10 | SQL Avance            | Base de donnes  |
-- | 11 | Photoshop             | Design          |
-- | 12 | Illustrator           | Design          |
-- | 13 | UI Design             | Design          |
-- | 14 | Figma                 | Design          |
-- | 15 | Marketing Digital     | Marketing       |
-- | 16 | SEO                   | Marketing       |
-- | 17 | Social Media          | Marketing       |
-- | 18 | Google Ads            | Marketing       |
-- | 19 | Cybersecurite         | Cyberscurit     |
-- | 20 | Linux Security        | Cyberscurit     |
-- | 26 | Python pour debutants | Programmation   |
-- +----+-----------------------+-----------------+

-- les leçons d'un cours dans l'ordre et la liste de mes cours avec ma progression
SELECT
    id,
    titre,
    position,
    duree_minutes
FROM lessons
WHERE coursees_id = 4
ORDER BY position ASC;
-- +----+---------------------------+----------+---------------+
-- | id | titre                     | position | duree_minutes |
-- +----+---------------------------+----------+---------------+
-- | 25 | Introduction au PHP       |        1 |            20 |
-- | 26 | Variables et tableaux PHP |        2 |            35 |
-- | 27 | Fonctions PHP             |        3 |            45 |
-- +----+---------------------------+----------+---------------+