CREATE TABLE product (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    description TEXT NOT NULL,
    price_cents INTEGER NOT NULL CHECK (price_cents >= 0)
);

INSERT INTO product (name, description, price_cents) VALUES
    ('Steel ruler', '30 cm workshop ruler', 895),
    ('Claw hammer', 'Ash handle', 1995),
    ('Utility knife', 'Retractable steel blade', 1295),
    ('Bench brush', 'Natural bristles and beech handle', 750),
    ('Tape measure', '5 m locking steel tape', 1495),
    ('Spirit level', 'Lightweight aluminium frame', 2450),
    ('Hex key set', 'Nine metric steel keys', 1695),
    ('Wood mallet', 'Solid beech head and handle', 2200),
    ('Safety glasses', 'Clear impact-resistant lenses', 650);
