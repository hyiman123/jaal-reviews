<?php
// ============================================
// Configuration générale — JAAL Reviews
// ============================================

// --- Base de données ---
define('DB_HOST', 'localhost');
define('DB_NAME', 'jaal_reviews');
define('DB_USER', 'root');
define('DB_PASS', '');

// --- OpenAI API (laisse vide pour utiliser les réponses de démonstration) ---
define('OPENAI_API_KEY', ''); // ex: 'sk-xxxxxxxxxxxxxxxxxxxx'
define('OPENAI_MODEL', 'gpt-4o-mini');

// --- Sécurité ---
define('APP_URL', 'http://localhost/JAAL'); // adapte à ton environnement local
session_start();
