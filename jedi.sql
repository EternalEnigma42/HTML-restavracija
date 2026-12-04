USE restavracija;

-- Jedi z jedilnika (izbira v rezervaciji)
CREATE TABLE IF NOT EXISTS jedi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ime VARCHAR(150) NOT NULL,
    kategorija VARCHAR(50) NOT NULL,
    cena DECIMAL(10,2) NOT NULL
);

-- Izbrane jedi za posamezno rezervacijo (cena shranjena ob naročilu)
CREATE TABLE IF NOT EXISTS rezervacija_jedi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rezervacija_id INT NOT NULL,
    jed_id INT NOT NULL,
    kolicina INT NOT NULL,
    cena DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (rezervacija_id) REFERENCES rezervacije(id) ON DELETE CASCADE,
    FOREIGN KEY (jed_id) REFERENCES jedi(id)
);

-- Primeri jedi (zamenjajte s svojim jedilnikom)
INSERT INTO jedi (ime, kategorija, cena) VALUES
('Pizza Margherita', 'Pizze', 7.50),
('Domača goveja juha', 'Juhe', 4.50),
('Testenine s omako', 'Testenine', 8.90),
('Čevapi z lepinjo', 'Mesne jedi', 11.00),
('Riba na žaru', 'Morske jedi', 13.50),
('Solata Cesar', 'Solate', 6.90),
('Piščančji medaljoni', 'Jedi za najmlajše', 5.50),
('Domači štrukelj', 'Sladice', 3.90),
('Pivo 0,5 l', 'Pivo', 2.80);
