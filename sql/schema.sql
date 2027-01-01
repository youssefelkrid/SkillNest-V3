DROP DATABASE IS EXISTS skillnest ;
CREATE DATABASE skillnest ;
USE skillnest;

CREATE TABLE categories (
    id  INT AUTO_INCREMENT PRIMARY KEY ,
    nom VARCHAR(100) NOT NULL UNIQUE ,
      description TEXT,
    created_at DATE DEFAULT (CURRENT_DATE) 
);

CREATE TABLE coursees (
    id INT AUTO_INCREMENT PRIMARY KEY,

    titre VARCHAR(100) NOT NULL,
    description VARCHAR(100) NOT NULL,
    formateur VARCHAR(100) NOT NULL,

    niveau ENUM("debutant" ,"intermediaire","avance") NOT NULL,
    langue ENUM("fr" ,"ar" ,"en") NOT NULL DEFAULT 'fr',
    duree_heures DECIMAL(5,1) NOT NULL,

    prix DECIMAL(10,2) NOT NULL DEFAULT 0,
    note DECIMAL(2,1),
    nombre_inscrits INT NOT NULL DEFAULT 0,

    statut ENUM("publie","brouillon") NOT NULL DEFAULT 'brouillon',
    date_publication DATE,
     
    category_id INT NOT NULL,

    CHECK (niveau IN ('debutant', 'intermediaire', 'avance')),
    CHECK (langue IN ('fr', 'ar', 'en')),
    CHECK (duree_heures > 0),
    CHECK (prix >= 0),
    CHECK (note BETWEEN 0 AND 5),
    CHECK (nombre_inscrits >= 0),
    CHECK (statut IN ('publie', 'brouillon')),

    FOREIGN KEY (category_id)
    REFERENCES categories(id)
    ON DELETE RESTRICT
   ON UPDATE CASCADE;
);


CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'apprenant',
    created_at DATE DEFAULT (CURRENT_DATE),

    CHECK (role IN ('apprenant', 'admin'))
);



CREATE TABLE lessons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    coursees_id INT NOT NULL,
    titre VARCHAR(150) NOT NULL,
    position INT NOT NULL,
    duree_minutes INT NOT NULL,

    UNIQUE (coursees_id, position),

    CHECK (duree_minutes > 0),

    FOREIGN KEY (coursees_id)
        REFERENCES coursees(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);



CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    coursees_id INT NOT NULL,
    enrolled_at DATE DEFAULT (CURRENT_DATE),
    progress INT NOT NULL DEFAULT 0,

    UNIQUE (user_id, coursees_id),

    CHECK (progress BETWEEN 0 AND 100),

    FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    FOREIGN KEY (coursees_id)
        REFERENCES coursees(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);
