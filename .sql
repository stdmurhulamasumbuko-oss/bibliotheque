CREATE DATABASE IF NOT EXISTS bibliomanager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bibliomanager;

CREATE TABLE IF NOT EXISTS livres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    auteur VARCHAR(255) NOT NULL,
    genre VARCHAR(100) NOT NULL,
    annee INT NOT NULL,
    isbn VARCHAR(50) DEFAULT NULL,
    pages INT DEFAULT 0,
    statut ENUM('disponible', 'emprunte', 'premium') DEFAULT 'disponible',
    langue VARCHAR(50) DEFAULT 'Français',
    description TEXT DEFAULT NULL,
    date_ajout DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertion des données d'exemple
INSERT INTO livres (titre, auteur, genre, annee, isbn, pages, statut, langue, description, date_ajout) VALUES
('Le Petit Prince', 'Antoine de Saint-Exupéry', 'Jeunesse', 1943, '978-2-07-040850-4', 96, 'disponible', 'Français', 'Récit poétique et philosophique sous forme de conte.', '2024-01-10'),
('1984', 'George Orwell', 'Science-fiction', 1949, '978-2-07-036822-8', 328, 'emprunte', 'Français', 'Dystopie politique dans un futur totalitaire.', '2024-01-15'),
("L'Étranger", 'Albert Camus', 'Roman', 1942, '978-2-07-036024-6', 192, 'disponible', 'Français', "Un homme face à l'absurdité de l'existence.", '2024-02-01'),
('Sapiens', 'Yuval Noah Harari', 'Histoire', 2011, '978-2-07-273578-2', 512, 'premium', 'Français', 'Brève histoire de l''humanité.', '2024-02-12'),
('Dune', 'Frank Herbert', 'Science-fiction', 1965, '978-2-07-036633-0', 688, 'disponible', 'Français', 'Épopée interstellarire sur la planète Arrakis.', '2024-03-05'),
('Les Misérables', 'Victor Hugo', 'Roman', 1862, '978-2-07-040834-4', 1664, 'emprunte', 'Français', 'Fresque sociale de la France du XIXe siècle.', '2024-03-18'),
('Le Seigneur des Anneaux', 'J.R.R. Tolkien', 'Fantastique', 1954, '978-2-26-700965-4', 1264, 'premium', 'Français', 'La quête pour détruire l''Anneau unique.', '2024-04-02'),
('Harry Potter', 'J.K. Rowling', 'Fantastique', 1997, '978-2-07-054090-1', 320, 'disponible', 'Français', 'Les aventures du jeune sorcier Harry Potter.', '2024-04-10'),
('Cosmos', 'Carl Sagan', 'Sciences', 1980, '978-2-07-046467-8', 412, 'premium', 'Français', 'Une exploration poétique de l''univers.', '2024-05-01'),
('L''Alchimiste', 'Paulo Coelho', 'Roman', 1988, '978-2-26-700551-9', 224, 'emprunte', 'Français', 'Un berger andalou en quête de trésor.', '2024-05-15'),
('Le Meilleur des mondes', 'Aldous Huxley', 'Science-fiction', 1932, '978-2-07-036210-3', 288, 'disponible', 'Français', 'Société utopique du futur.', '2024-06-01'),
('Philosophie pour tous', 'Christian Godin', 'Philosophie', 2007, '978-2-75-400015-7', 448, 'disponible', 'Français', 'Introduction accessible à la philosophie.', '2024-06-10');