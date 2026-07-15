# JAAL — Plateforme de gestion des avis clients

## Installation (WAMP / XAMPP / MAMP)

1. Copie le dossier `JAAL` dans ton répertoire serveur (`htdocs` pour XAMPP, `www` pour WAMP).
2. Crée la base de données :
   - Ouvre phpMyAdmin
   - Importe le fichier `database.sql` (crée les tables `admins`, `clients`, `reviews`
     + 5 clients de test déjà "séjournés" à l'hôtel + quelques avis d'exemple)
3. Configure `config.php` :
   - Vérifie `DB_USER` / `DB_PASS` (par défaut `root` / vide, standard sous WAMP/XAMPP)
   - Laisse `OPENAI_API_KEY` vide pour tester avec les réponses de démonstration, ou colle ta clé pour utiliser la vraie IA.
4. **Génère un vrai mot de passe admin** :
   - Ouvre `generate_hash.php` dans le navigateur
   - Copie le hash généré dans la table `admins` (colonne `password_hash`) via phpMyAdmin
   - Supprime `generate_hash.php` une fois fait

## Parcours client — identification / inscription

Point d'entrée : `client_login.php`

Le client entre **nom, e-mail, téléphone**. Deux cas :

**A. Il a déjà séjourné à l'hôtel** (présent dans la table `clients`, sans mot de passe)
→ s'il entre exactement les mêmes nom / e-mail / téléphone que ceux enregistrés,
il accède **directement** au formulaire d'avis (`review.php`).

Utilise ces comptes de test (déjà dans `database.sql`) :

| Nom | Email | Téléphone |
|---|---|---|
| Yassine El Amrani | yassine.elamrani@gmail.com | 0612345678 |
| Fatima Zahra Idrissi | fz.idrissi@hotmail.com | 0661122334 |
| John Smith | john.smith@gmail.com | 0033612345678 |
| Sophie Martin | sophie.martin@yahoo.fr | 0644556677 |
| Karim Benjelloun | karim.benjelloun@gmail.com | 0677889900 |

**B. Il n'existe pas encore dans la base**
→ redirection automatique vers `client_register.php` pour créer un compte
(nom / e-mail / téléphone déjà pré-remplis + choix d'un mot de passe),
puis accès direct au formulaire d'avis.

**C. Un compte avec mot de passe existe déjà pour cet e-mail**
→ redirection vers `client_password.php` pour se reconnecter normalement.

## Parcours admin

```
http://localhost/JAAL/admin/login.php
```
Identifiant : `admin` — mot de passe : celui que tu as choisi dans `generate_hash.php`.

Trois onglets dans le tableau de bord admin :
- **Avis** (`dashboard.php`) — filtrer par note / sentiment / statut / date, ouvrir un avis pour
  ✅ Accepter · ✏️ Modifier · ❌ Rejeter & régénérer la réponse IA (ton : professionnel / amical / humoristique)
- **Statistiques** (`statistics.php`) — note moyenne, répartition des notes, répartition par sentiment,
  statut de traitement, activité des 7 derniers jours
- **Clients** (`clients.php`) — liste de tous les clients (pré-enregistrés par l'hôtel ou inscrits eux-mêmes),
  avec leur nombre d'avis laissés — pratique pour retrouver les identifiants de test

## Prochaines étapes possibles
- Notification email à l'admin (`mail()` déjà préparé dans `process_review.php`)
- Export PDF/Excel des avis et des statistiques
- Génération automatique de QR codes pour les clients pré-enregistrés

## Mise à jour d'une base déjà installée (sans tout réimporter)

Si tu as déjà importé une version précédente de `database.sql`, exécute ceci dans phpMyAdmin (onglet SQL) :

```sql
ALTER TABLE clients
  ADD COLUMN password_hash VARCHAR(255) DEFAULT NULL AFTER telephone,
  ADD COLUMN pre_enregistre TINYINT(1) DEFAULT 0 AFTER password_hash;

ALTER TABLE reviews
  ADD COLUMN notified TINYINT(1) DEFAULT 0 AFTER published_response,
  ADD COLUMN notified_at DATETIME DEFAULT NULL AFTER notified,
  ADD COLUMN vu_client TINYINT(1) DEFAULT 0 AFTER notified_at;
```

Si `reviews` utilise encore l'ancien système de `token` plutôt que `client_id`,
le plus simple reste de supprimer les tables `reviews` et `clients` et de réimporter
`database.sql` en entier.

## Nouveautés : notifications & profil client

- **`profile.php`** *(nouveau, protégé par connexion)* — le client y voit ses informations
  (nom, e-mail, téléphone, date d'inscription) et l'historique de tous ses avis, avec la
  réponse de l'hôtel si elle a été envoyée.
- **Logo cliquable** — sur toutes les pages client, cliquer sur le logo JAAL ramène à
  `review.php` (ou `client_login.php` si non connecté).
- **Nav "Mon profil"** — visible une fois connecté, avec un petit badge rouge indiquant
  le nombre de réponses pas encore consultées.
- **Barre du haut** — coordonnées de l'hôtel + liens réseaux sociaux (actuellement des
  liens `#` à remplacer par tes vraies URLs Instagram / Facebook / TripAdvisor).

**Circuit d'envoi de réponse (côté admin)** :
1. Admin ouvre un avis (`admin/review.php`) → ✅ Accepter ou ✏️ Modifier → la réponse est enregistrée mais **pas encore visible côté client**
2. Un bouton **"📤 Envoyer la réponse au client"** apparaît → l'admin clique dessus
3. Le client voit alors un badge de notification sur "Mon profil", et la réponse s'affiche dans son historique d'avis

## Mise a jour : email Gmail obligatoire + indicatif telephone

Le formulaire de connexion/inscription exige maintenant une adresse **@gmail.com**
et un numero de telephone avec indicatif pays (Maroc +212 par defaut).

Si tu as deja des clients de test dans ta base avec d'autres formats, mets-les a jour :

```sql
UPDATE clients SET email = 'yassine.elamrani@gmail.com', telephone = '+212 612345678' WHERE nom LIKE 'Yassine%';
UPDATE clients SET email = 'fz.idrissi@gmail.com', telephone = '+212 661122334' WHERE nom LIKE 'Fatima%';
UPDATE clients SET email = 'john.smith@gmail.com', telephone = '+33 612345678' WHERE nom LIKE 'John%';
UPDATE clients SET email = 'sophie.martin@gmail.com', telephone = '+212 644556677' WHERE nom LIKE 'Sophie%';
UPDATE clients SET email = 'karim.benjelloun@gmail.com', telephone = '+212 677889900' WHERE nom LIKE 'Karim%';
```

Sur `client_login.php`, le champ telephone est maintenant en deux parties
(selecteur de pays + numero local sans le 0 initial). Pour tester un client marocain,
choisis "Maroc (+212)" et entre `612345678` (pas `0612345678`).
