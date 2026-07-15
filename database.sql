-- ============================================
-- JAAL Riad Resort — Base de données
-- Plateforme de gestion des avis clients
-- ============================================

CREATE DATABASE IF NOT EXISTS jaal_reviews CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jaal_reviews;

-- Table des administrateurs
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table des clients de l'hôtel
-- - Les clients "pré-enregistrés" existent déjà (ajoutés par l'hôtel après un séjour),
--   ils n'ont pas encore de mot de passe (password_hash = NULL).
-- - Quand un client sans compte veut laisser un avis, il doit "s'inscrire"
--   (choisir un mot de passe), ce qui met à jour sa ligne existante ou en crée une nouvelle.
CREATE TABLE IF NOT EXISTS clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telephone VARCHAR(30) NOT NULL,
    password_hash VARCHAR(255) DEFAULT NULL,
    pre_enregistre TINYINT(1) DEFAULT 0,   -- 1 = ajouté par l'hôtel, 0 = inscrit lui-même
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table des avis clients
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    rating TINYINT NOT NULL,                  -- note de 1 à 5
    comment TEXT NOT NULL,
    categories VARCHAR(255) DEFAULT NULL,     -- ex: "Service,Propreté,Personnel"
    sentiment ENUM('positif','neutre','negatif') DEFAULT NULL,
    ai_response TEXT DEFAULT NULL,
    ai_tone ENUM('professionnel','amical','humoristique') DEFAULT 'professionnel',
    status ENUM('en_attente','acceptee','modifiee','rejetee') DEFAULT 'en_attente',
    published_response TEXT DEFAULT NULL,     -- réponse finale validée par l'admin
    notified TINYINT(1) DEFAULT 0,            -- 1 = l'admin a explicitement envoyé la réponse au client
    notified_at DATETIME DEFAULT NULL,
    vu_client TINYINT(1) DEFAULT 0,           -- 1 = le client a déjà consulté cette réponse sur son profil
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    responded_at DATETIME DEFAULT NULL,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE
);

-- ============================================
-- Données de test
-- ============================================

-- Compte admin par défaut
-- ⚠️ Génère ton propre hash avec generate_hash.php avant de te connecter
INSERT INTO admins (username, password_hash, full_name) VALUES
('admin', '$2y$10$k3H5H1ZQeYQe6l0m2N8yTeGz6E4tQwYV1V8i9r7bY8Q0m1N2b3C4e', 'Administrateur JAAL');

-- Clients déjà séjournés à l'hôtel (pré-enregistrés, sans mot de passe)
-- Utilise ces informations pour tester le parcours "j'ai déjà un compte"
INSERT INTO clients (nom, email, telephone, password_hash, pre_enregistre) VALUES
('Yassine El Amrani',      'yassine.elamrani@gmail.com', '+212 612345678', NULL, 1),
('Fatima Zahra Idrissi',   'fz.idrissi@gmail.com',        '+212 661122334', NULL, 1),
('John Smith',             'john.smith@gmail.com',        '+33 612345678', NULL, 1),
('Sophie Martin',          'sophie.martin@gmail.com',     '+212 644556677', NULL, 1),
('Karim Benjelloun',       'karim.benjelloun@gmail.com',  '+212 677889900', NULL, 1);

-- Quelques avis de test (associés aux clients ci-dessus)
INSERT INTO reviews (client_id, rating, comment, categories, sentiment, ai_response, ai_tone, status, created_at) VALUES
(1, 5, 'Séjour exceptionnel, personnel aux petits soins et spa magnifique.', 'Personnel,Cadre & Spa', 'positif',
 'Nous vous remercions sincèrement pour ce retour très positif. C\'est un plaisir de savoir que votre séjour au JAAL a répondu à vos attentes.\n\nL\'équipe JAAL',
 'professionnel', 'en_attente', NOW() - INTERVAL 2 DAY),
(2, 2, 'Chambre pas très propre à notre arrivée, dommage.', 'Propreté', 'negatif',
 'Nous vous prions de bien vouloir accepter nos excuses pour les désagréments rencontrés durant votre séjour. Votre satisfaction est notre priorité.\n\nL\'équipe JAAL',
 'professionnel', 'en_attente', NOW() - INTERVAL 1 DAY),
(3, 4, 'Très bon rapport qualité prix, restaurant excellent.', 'Restauration', 'positif',
 'Merci mille fois pour ce joli message ! On est ravis que vous ayez passé un super moment chez nous.\n\nL\'équipe JAAL',
 'amical', 'acceptee', NOW() - INTERVAL 5 DAY);
