
CREATE TABLE client (
    id VARCHAR(50) PRIMARY KEY,
    login VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    telephone VARCHAR(20),
    adresse TEXT,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    firebase_uid VARCHAR(128) UNIQUE
);



CREATE TABLE type_vehicule (
    id VARCHAR(50) PRIMARY KEY,
    marque VARCHAR(50) NOT NULL,
    modele VARCHAR(50),
    UNIQUE(marque, modele)
);

CREATE TABLE couleur (
    id VARCHAR(50) PRIMARY KEY,
    nom VARCHAR(50) UNIQUE NOT NULL,
    code_hex VARCHAR(7)
);

CREATE TABLE vehicule (
    id VARCHAR(50) PRIMARY KEY,
    immatriculation VARCHAR(20) UNIQUE NOT NULL,
    id_type_vehicule VARCHAR(50) REFERENCES type_vehicule(id),
    id_client VARCHAR(128) REFERENCES client(firebase_uid),
    id_couleur VARCHAR(50) REFERENCES couleur(id),
    annee INTEGER,
    date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);




CREATE TABLE type_intervention (
    id VARCHAR(50) PRIMARY KEY,
    nom VARCHAR(100) UNIQUE NOT NULL,
    description TEXT
);
ALTER TABLE type_intervention
ADD COLUMN duree INTEGER;


CREATE TABLE tarif_intervention (
    id VARCHAR(50) PRIMARY KEY,
    id_type_vehicule VARCHAR(50) REFERENCES type_vehicule(id),
    id_type_intervention VARCHAR(50) REFERENCES type_intervention(id),
    prix DECIMAL(10,2) NOT NULL CHECK (prix > 0),
    UNIQUE(id_type_vehicule, id_type_intervention)
);



CREATE TABLE slot_garage (
    id VARCHAR(50) PRIMARY KEY,
    numero INTEGER UNIQUE NOT NULL,
    type_slot INTEGER NOT NULL CHECK (type_slot IN (0, 1)),
    est_occupe BOOLEAN DEFAULT FALSE,
    CONSTRAINT check_slots_reparation CHECK (
        type_slot = 0 OR (type_slot = 1 AND numero IN (1, 2))
    )
);

CREATE TABLE reparation (
    id VARCHAR(50) PRIMARY KEY,
    id_vehicule VARCHAR(50) REFERENCES vehicule(id),
    id_slot_garage VARCHAR(50) REFERENCES slot_garage(id),
    statut INTEGER DEFAULT 0,
    date_debut TIMESTAMP,
    date_fin TIMESTAMP
);

CREATE TABLE intervention_reparation (
    id VARCHAR(50) PRIMARY KEY,
    id_reparation VARCHAR(50) REFERENCES reparation(id),
    id_type_intervention VARCHAR(50) REFERENCES type_intervention(id),
    statut INTEGER DEFAULT 0,
    unite_travail_requise INTEGER NOT NULL,
    UNIQUE(id_reparation, id_type_intervention)
);



CREATE TABLE mecanicien (
    id VARCHAR(50) PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
);

CREATE TABLE competence_mecanicien (
    id VARCHAR(50) PRIMARY KEY,
    id_mecanicien VARCHAR(50) REFERENCES mecanicien(id),
    id_type_intervention VARCHAR(50) REFERENCES type_intervention(id),
    niveau INTEGER DEFAULT 1 CHECK (niveau >= 1 AND niveau <= 5),
    vitesse_base INTEGER NOT NULL,
    UNIQUE(id_mecanicien, id_type_intervention)
);


CREATE TABLE intervention_mecanicien (
    id VARCHAR(50) PRIMARY KEY,
    id_intervention_reparation VARCHAR(50) REFERENCES intervention_reparation(id),
    id_mecanicien VARCHAR(50) REFERENCES mecanicien(id),
    unite_travail_completee INTEGER DEFAULT 0,
    date_attribution TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE facture (
    id VARCHAR(50) PRIMARY KEY,
    id_reparation VARCHAR(50) REFERENCES reparation(id),
    montant DECIMAL(10,2) NOT NULL,
    statut INTEGER DEFAULT 0,
    date_paiement TIMESTAMP,
    transaction_id VARCHAR(100)
);

CREATE TABLE historique_intervention (
    id VARCHAR(50) PRIMARY KEY,
    id_reparation VARCHAR(50) REFERENCES reparation(id),
    id_type_intervention VARCHAR(50) REFERENCES type_intervention(id),
    id_mecanicien VARCHAR(50) REFERENCES mecanicien(id),
    id_slot_garage VARCHAR(50),
    date_debut TIMESTAMP,
    date_fin TIMESTAMP,
    unite_travail_utilisee INTEGER NOT NULL
);

---test donne sans synchronisation

INSERT INTO client (id, login, email, mot_de_passe, firebase_uid)
VALUES
('c1', 'alice', 'alice@mail.com', 'hash', 'firebase_1'),
('c2', 'bob', 'bob@mail.com', 'hash', 'firebase_2');
INSERT INTO type_vehicule (id, marque, modele)
VALUES
('tv1', 'Toyota', 'Corolla'),
('tv2', 'Peugeot', '208');
INSERT INTO couleur (id, nom, code_hex)
VALUES
('col1', 'Rouge', '#FF0000'),
('col2', 'Noir', '#000000');

INSERT INTO vehicule (id, immatriculation, id_type_vehicule, id_client, id_couleur, annee)
VALUES
('v1', 'AA-111-AA', 'tv1', 'firebase_1', 'col1', 2020),
('v2', 'BB-222-BB', 'tv2', 'firebase_2', 'col2', 2021);
INSERT INTO type_intervention (id, nom, description, duree)
VALUES
('i1', 'Vidange', 'Changement huile moteur', 60),
('i2', 'Freinage', 'Remplacement plaquettes', 90);
INSERT INTO tarif_intervention (id, id_type_vehicule, id_type_intervention, prix)
VALUES
('t1', 'tv1', 'i1', 80.00),
('t2', 'tv1', 'i2', 150.00),
('t3', 'tv2', 'i1', 75.00),
('t4', 'tv2', 'i2', 140.00);
INSERT INTO slot_garage (id, numero, type_slot, est_occupe)
VALUES
('s1', 1, 1, FALSE),
('s2', 2, 1, FALSE),
('s3', 3, 0, FALSE);
INSERT INTO reparation (id, id_vehicule, id_slot_garage, statut, date_debut, date_fin)
VALUES
('r1', 'v1', 's1', 2, '2024-01-10 08:00', '2024-01-10 12:00'),
('r2', 'v2', 's2', 2, '2024-01-15 09:00', '2024-01-15 14:00'),
('r3', 'v1', 's1', 2, '2024-02-05 08:30', '2024-02-05 11:30'),
('r4', 'v2', 's2', 2, '2024-02-20 10:00', '2024-02-20 16:00'),
('r5', 'v1', 's3', 2, '2024-03-02 09:00', '2024-03-02 13:00');
INSERT INTO intervention_reparation (id, id_reparation, id_type_intervention, statut, unite_travail_requise)
VALUES
-- r1
('ir1', 'r1', 'i1', 2, 1),
('ir2', 'r1', 'i2', 2, 1),
-- r2
('ir3', 'r2', 'i1', 2, 1),
-- r3
('ir4', 'r3', 'i2', 2, 1),
-- r4
('ir5', 'r4', 'i1', 2, 1),
('ir6', 'r4', 'i2', 2, 1),-- r5
('ir7', 'r5', 'i1', 2, 1);


INSERT INTO facture (id, id_reparation, montant, statut, date_paiement, transaction_id)
VALUES
('f1', 'r1', 230.00, 1, '2024-01-10 12:30', 'tx_001'), -- r1: Vidange (80) + Freinage (150)
('f2', 'r2', 75.00, 1, '2024-01-15 14:30', 'tx_002'),   -- r2: Vidange (75)
('f3', 'r3', 150.00, 1, '2024-02-05 12:00', 'tx_003'),  -- r3: Freinage (150)
('f4', 'r4', 215.00, 1, '2024-02-20 16:30', 'tx_004'),  -- r4: Vidange (75) + Freinage (140)
('f5', 'r5', 80.00, 0, NULL, NULL);                     -- r5: Vidange (80), non payée
