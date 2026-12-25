
USE mediatheque;



INSERT INTO categories (libelle, description) VALUES
('Roman', 'Romans classiques et contemporains'),
('Informatique', 'Programmation et technologies informatiques'),
('Science', 'Sciences naturelles et physiques'),
('Histoire', 'Histoire du Maroc et du monde'),
('Developpement personnel', 'Livres de developpement personnel'),
('Economie', 'Economie, gestion et finance');


INSERT INTO ouvrages
(titre, auteur, isbn, annee_publication, nbr_exemplaire)
VALUES
('Le Petit Prince', 'Antoine de Saint-Exupery', '9782070612758', 1943, 5),
('L Etranger', 'Albert Camus', '9782070360024', 1942, 3),
('La Peste', 'Albert Camus', '9782070360420', 1947, 4),
('Clean Code', 'Robert C. Martin', '9780132350884', 2008, 3),
('JavaScript The Good Parts', 'Douglas Crockford', '9780596517748', 2008, 2),
('PHP et MySQL', 'Luke Welling', '9781492093824', 2022, 4),
('Une breve histoire du temps', 'Stephen Hawking', '9780553380163', 1988, 3),
('Histoire du Maroc', 'Bernard Lugan', '9782262022799', 2011, 2),
('Les 7 habitudes', 'Stephen Covey', '9782253184493', 1989, 4),
('L art de la simplicite', 'Dominique Loreau', '9782266188799', 2005, 3),
('Pere riche pere pauvre', 'Robert Kiyosaki', '9782892256448', 1997, 5),
('L economie pour les nuls', 'Michel Musolino', '9782412043660', 2018, 2);



INSERT INTO adherents
(nom, prenom, email, tel, date_inscription, statut)
VALUES
('Alaoui', 'Youssef', 'youssef.alaoui@example.com', '0612345678', '2026-01-10', 'actif'),
('Bennani', 'Salma', 'salma.bennani@example.com', '0623456789', '2026-02-15', 'actif'),
('Amrani', 'Omar', 'omar.amrani@example.com', '0634567890', '2026-03-20', 'actif'),
('Idrissi', 'Fatima', 'fatima.idrissi@example.com', '0645678901', '2026-04-05', 'actif'),
('El Fassi', 'Mehdi', 'mehdi.elfassi@example.com', '0656789012', '2026-05-12', 'suspendu'),
('Bouzid', 'Nour', 'nour.bouzid@example.com', '0667890123', '2026-06-18', 'actif'),
('Chakir', 'Hamza', 'hamza.chakir@example.com', '0678901234', '2026-07-22', 'actif'),
('Mansouri', 'Sara', 'sara.mansouri@example.com', '0689012345', '2026-08-30', 'actif');



INSERT INTO prets
(id_adherent, id_ouvrage, date_sortie, date_retour_prevue, date_retour_reelle)
VALUES
(1, 1, '2026-12-01', '2026-12-15', '2026-12-12'),
(2, 4, '2026-12-03', '2026-12-17', NULL),
(3, 2, '2026-12-05', '2026-12-19', NULL),
(4, 7, '2026-11-20', '2026-12-04', '2026-12-03'),
(6, 5, '2026-12-08', '2026-12-22', NULL),
(7, 8, '2026-11-25', '2026-12-09', '2026-12-08'),
(8, 9, '2026-12-10', '2026-12-24', NULL),
(1, 3, '2026-12-12', '2026-12-26', NULL),
(3, 6, '2026-11-15', '2026-11-29', '2026-12-02'),
(4, 10, '2026-12-15', '2026-12-29', NULL),
(2, 11, '2026-12-16', '2026-12-30', NULL),
(8, 12, '2026-12-17', '2026-12-31', NULL);
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe)
VALUES (
    'Boudallaa',
    'Ahmed',
    'admin@gmail.com',
    '$2a$12$Mfp0cZgM7FMxw..Mi9XjG.zae4T8BpBEvblDba6Xl8CHqu9yzridO'
);

INSERT INTO ouvrage_categorie (id_ouvrage, id_categorie)
VALUES
(1, 2),
(2, 2),
(2, 3),
(3, 2),
(3, 6),
(4, 5),
(4, 6),
(5, 5),
(5, 6),
(6, 1),
(7, 4),
(8, 1),
(8, 2),
(9, 6),
(10, 1),
(11,3);
