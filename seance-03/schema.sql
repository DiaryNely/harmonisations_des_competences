PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS prets;
DROP TABLE IF EXISTS equipements;

CREATE TABLE equipements (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    reference   TEXT NOT NULL UNIQUE,
    designation TEXT NOT NULL,
    etat        TEXT NOT NULL DEFAULT 'Disponible'
                CHECK (etat IN ('Disponible', 'Prêté', 'En panne'))
);

CREATE TABLE prets (
    id                    INTEGER PRIMARY KEY AUTOINCREMENT,
    equipement_id         INTEGER NOT NULL REFERENCES equipements(id),
    emprunteur            TEXT NOT NULL,
    email                 TEXT NOT NULL,
    date_sortie           TEXT NOT NULL,
    date_retour_prevue    TEXT NOT NULL,
    date_retour_effective TEXT,
    remarques             TEXT
);

INSERT INTO equipements (reference, designation, etat) VALUES
    ('VP-001', 'Vidéoprojecteur',     'Disponible'),
    ('PC-014', 'Ordinateur portable', 'Prêté'),
    ('RP-003', 'Raspberry Pi 4',      'Disponible'),
    ('CA-007', 'Caméra',              'En panne');

INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, date_retour_effective, remarques) VALUES
    (1, 'Rakoto', 'rakoto@example.com', '2026-11-12', '2026-11-14', '2026-11-14', NULL),
    (1, 'Rasoa',  'rasoa@example.com',  '2026-11-03', '2026-11-05', '2026-11-05', 'Câble HDMI fourni'),
    (2, 'Hery',   'hery@example.com',   '2026-12-01', '2026-12-20', NULL,         NULL);