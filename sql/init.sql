CREATE TABLE IF NOT EXISTS livres (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    titre           VARCHAR(255) NOT NULL,
    auteur          VARCHAR(255) NOT NULL,
    genre           VARCHAR(100) DEFAULT 'Autre',
    annee           INT,
    dans_collection TINYINT(1)  DEFAULT 0
);

INSERT INTO livres (titre, auteur, genre, annee, dans_collection) VALUES
-- Informatique / Technique
('Clean Code',                    'Robert C. Martin',  'Autre',          2008, 0),
('The Pragmatic Programmer',      'David Thomas',      'Autre',          2019, 0),
('Design Patterns',               'Gang of Four',      'Autre',          1994, 0),
('You Don''t Know JS',            'Kyle Simpson',      'Autre',          2015, 0),
('The Phoenix Project',           'Gene Kim',          'Thriller',       2013, 0),
('Docker Deep Dive',              'Nigel Poulton',     'Autre',          2023, 0),
('Learning PHP MySQL JavaScript', 'Robin Nixon',       'Autre',          2021, 0),
('The Linux Command Line',        'William Shotts',    'Autre',          2019, 0),
-- Fantasy
('Le Seigneur des Anneaux',       'J.R.R. Tolkien',   'Fantasy',        1954, 0),
('Harry Potter à l''école des sorciers', 'J.K. Rowling', 'Fantasy',     1997, 0),
('Le Nom du Vent',                'Patrick Rothfuss',  'Fantasy',        2007, 0),
('Les Chroniques de l''Imaginaire','Neil Gaiman',      'Fantasy',        2001, 0),
('Eragon',                        'Christopher Paolini','Fantasy',       2003, 0),
('La Roue du Temps',              'Robert Jordan',     'Fantasy',        1990, 0),
-- Science-Fiction
('Dune',                          'Frank Herbert',     'Science-Fiction',1965, 0),
('Foundation',                    'Isaac Asimov',      'Science-Fiction',1951, 0),
('1984',                          'George Orwell',     'Science-Fiction',1949, 0),
('Fahrenheit 451',                'Ray Bradbury',      'Science-Fiction',1953, 0),
('Le Meilleur des Mondes',        'Aldous Huxley',     'Science-Fiction',1932, 0),
('Ender''s Game',                 'Orson Scott Card',  'Science-Fiction',1985, 0),
('Neuromancer',                   'William Gibson',    'Science-Fiction',1984, 0),
-- Thriller
('Le Da Vinci Code',              'Dan Brown',         'Thriller',       2003, 0),
('Gone Girl',                     'Gillian Flynn',     'Thriller',       2012, 0),
('The Girl with the Dragon Tattoo','Stieg Larsson',    'Thriller',       2005, 0),
('Before I Go to Sleep',          'S.J. Watson',       'Thriller',       2011, 0),
('The Silent Patient',            'Alex Michaelides',  'Thriller',       2019, 0),
('In the Woods',                  'Tana French',       'Thriller',       2007, 0),
-- Roman
('L''Étranger',                   'Albert Camus',      'Roman',          1942, 0),
('Les Misérables',                'Victor Hugo',       'Roman',          1862, 0),
('Madame Bovary',                 'Gustave Flaubert',  'Roman',          1857, 0),
('Le Petit Prince',               'Antoine de Saint-Exupéry','Roman',   1943, 0),
('L''Alchimiste',                 'Paulo Coelho',      'Roman',          1988, 0),
('Crime et Châtiment',            'Fiodor Dostoïevski','Roman',          1866, 0),
('Anna Karénine',                 'Léon Tolstoï',      'Roman',          1878, 0),
('Orgueil et Préjugés',           'Jane Austen',       'Roman',          1813, 0),
-- Biographie
('Steve Jobs',                    'Walter Isaacson',   'Biographie',     2011, 0),
('Elon Musk',                     'Walter Isaacson',   'Biographie',     2023, 0),
('Long Walk to Freedom',          'Nelson Mandela',    'Biographie',     1994, 0),
('The Diary of a Young Girl',     'Anne Frank',        'Biographie',     1947, 0),
('I Know Why the Caged Bird Sings','Maya Angelou',     'Biographie',     1969, 0),
('Open',                          'Andre Agassi',      'Biographie',     2009, 0),
-- Histoire
('Sapiens',                       'Yuval Noah Harari', 'Histoire',       2011, 0),
('Homo Deus',                     'Yuval Noah Harari', 'Histoire',       2015, 0),
('21 Leçons pour le XXIe siècle', 'Yuval Noah Harari', 'Histoire',       2018, 0),
('Le Monde d''hier',              'Stefan Zweig',      'Histoire',       1942, 0),
('Guns, Germs, and Steel',        'Jared Diamond',     'Histoire',       1997, 0),
('The Silk Roads',                'Peter Frankopan',   'Histoire',       2015, 0);
