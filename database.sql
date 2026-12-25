
USE mediatheque;

CREATE TABLE utilisateurs (
    id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL
);

CREATE TABLE ouvrages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(100) NOT NULL,
    auteur VARCHAR(100) NOT NULL,
    isbn VARCHAR(20) UNIQUE,
    annee_publication YEAR NOT NULL,
    nbr_exemplaire INT NOT NULL DEFAULT 0,

    CONSTRAINT chk_nbr_exemplaire
    CHECK (nbr_exemplaire >= 0)
) ;



CREATE TABLE adherents (
    id_adherent INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    tel VARCHAR(20),
    date_inscription DATE NOT NULL,
    statut ENUM('actif', 'suspendu')
    NOT NULL DEFAULT 'actif'
) ;


CREATE TABLE categories (
    id_categorie INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL UNIQUE,
    description TEXT
) ;




CREATE TABLE prets (
    id_pret INT AUTO_INCREMENT PRIMARY KEY,
    id_adherent INT NOT NULL,
    id_ouvrage INT NOT NULL,
    date_sortie DATE NOT NULL,
    date_retour_prevue DATE NOT NULL,
    date_retour_reelle DATE DEFAULT NULL,

    CONSTRAINT fk_pret_adherent
    FOREIGN KEY (id_adherent)
    REFERENCES adherents(id_adherent)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,

    CONSTRAINT fk_pret_ouvrage
    FOREIGN KEY (id_ouvrage)
    REFERENCES ouvrages(id)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,

    CONSTRAINT chk_date_retour_prevue
    CHECK (date_retour_prevue >= date_sortie),

    CONSTRAINT chk_date_retour_reelle
    CHECK (
        date_retour_reelle IS NULL
        OR date_retour_reelle >= date_sortie
    )
);

CREATE TABLE ouvrage_categorie (
    id_ouvrage INT NOT NULL,
    id_categorie INT NOT NULL,

    PRIMARY KEY (id_ouvrage, id_categorie),

    CONSTRAINT fk_oc_ouvrage
    FOREIGN KEY (id_ouvrage)
    REFERENCES ouvrages(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,

    CONSTRAINT fk_oc_categorie
    FOREIGN KEY (id_categorie)
    REFERENCES categories(id_categorie)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);


CREATE INDEX idx_pret_date_sortie
ON prets(date_sortie);

CREATE INDEX idx_pret_date_retour
ON prets(date_retour_prevue);
