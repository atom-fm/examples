CREATE TABLE product (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    description TEXT NOT NULL,
    price_cents INTEGER NOT NULL CHECK (price_cents >= 0)
);

INSERT INTO product (name, description, price_cents) VALUES
    ('Steel ruler', '30 cm workshop ruler', 895),
    ('Claw hammer', 'Ash handle', 1995);
