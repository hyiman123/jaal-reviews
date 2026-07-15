<?php
// ============================================
// Génération de réponses IA aux avis clients
// ============================================

/**
 * Génère une réponse automatique à un avis client.
 * Utilise l'API OpenAI si une clé est configurée,
 * sinon retourne une réponse de démonstration basée sur des modèles.
 */
function generate_ai_response($comment, $rating, $sentiment, $tone = 'professionnel') {
    if (!empty(OPENAI_API_KEY)) {
        $response = call_openai($comment, $rating, $sentiment, $tone);
        if ($response !== null) {
            return $response;
        }
    }
    // Fallback : réponse de démonstration si pas de clé API ou erreur
    return fallback_response($sentiment, $tone);
}

/** Appel réel à l'API OpenAI */
function call_openai($comment, $rating, $sentiment, $tone) {
    $tone_instructions = [
        'professionnel' => "Adopte un ton professionnel, courtois et posé.",
        'amical'        => "Adopte un ton chaleureux, amical et proche du client.",
        'humoristique'  => "Adopte un ton léger et une pointe d'humour, tout en restant respectueux.",
    ];

    $sentiment_instructions = [
        'positif' => "Le client est satisfait : remercie-le chaleureusement et invite-le à revenir.",
        'neutre'  => "Le client est mitigé : sois informatif, poli, et montre que ses remarques sont prises en compte.",
        'negatif' => "Le client est mécontent : présente des excuses sincères, reste professionnel, et propose une solution concrète (contact direct avec la direction, geste commercial, etc.).",
    ];

    $system_prompt = "Tu es le community manager de l'hôtel JAAL Riad Resort à Marrakech, un établissement 5 étoiles réservé aux adultes. "
        . "Tu réponds aux avis clients laissés après leur séjour. "
        . ($tone_instructions[$tone] ?? $tone_instructions['professionnel']) . " "
        . ($sentiment_instructions[$sentiment] ?? '') . " "
        . "Réponds en français, en 3 à 5 phrases maximum, sans emoji excessif, en signant 'L'équipe JAAL'.";

    $payload = [
        'model' => OPENAI_MODEL,
        'messages' => [
            ['role' => 'system', 'content' => $system_prompt],
            ['role' => 'user', 'content' => "Note laissée : {$rating}/5\nAvis du client : \"{$comment}\""],
        ],
        'temperature' => 0.7,
        'max_tokens' => 250,
    ];

    $ch = curl_init('https://api.openai.com/v1/chat/completions');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . OPENAI_API_KEY,
        ],
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_TIMEOUT => 20,
    ]);

    $result = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code !== 200 || $result === false) {
        return null; // déclenche le fallback
    }

    $data = json_decode($result, true);
    return $data['choices'][0]['message']['content'] ?? null;
}

/** Réponses de démonstration (utilisées sans clé API) */
function fallback_response($sentiment, $tone) {
    $templates = [
        'positif' => [
            'professionnel' => "Nous vous remercions sincèrement pour ce retour très positif. C'est un plaisir de savoir que votre séjour au JAAL a répondu à vos attentes. Toute l'équipe espère vous accueillir à nouveau très prochainement.\n\nL'équipe JAAL",
            'amical'        => "Merci mille fois pour ce joli message, ça nous touche énormément ! On est ravis que vous ayez passé un super moment chez nous. À très bientôt pour un nouveau séjour au JAAL !\n\nL'équipe JAAL",
            'humoristique'  => "Alerte : client conquis ! Merci pour ce retour qui nous fait chaud au cœur (presque autant que notre piscine chauffée). On garde une place au soleil pour votre prochaine visite.\n\nL'équipe JAAL",
        ],
        'neutre' => [
            'professionnel' => "Nous vous remercions d'avoir pris le temps de partager votre expérience. Vos remarques ont été transmises aux équipes concernées afin d'améliorer continuellement la qualité de notre service.\n\nL'équipe JAAL",
            'amical'        => "Merci pour votre retour ! On prend bonne note de vos remarques, elles nous aident à faire encore mieux la prochaine fois. On espère vous revoir bientôt.\n\nL'équipe JAAL",
            'humoristique'  => "Merci pour votre honnêteté, on adore les avis qui ne tournent pas autour du pot ! On travaille déjà sur les points à améliorer.\n\nL'équipe JAAL",
        ],
        'negatif' => [
            'professionnel' => "Nous vous prions de bien vouloir accepter nos excuses pour les désagréments rencontrés durant votre séjour. Votre satisfaction est notre priorité et nous souhaiterions échanger directement avec vous afin d'y remédier. N'hésitez pas à contacter notre direction.\n\nL'équipe JAAL",
            'amical'        => "On est vraiment désolés que votre séjour n'ait pas été à la hauteur. Ce n'est clairement pas le niveau qu'on veut offrir. Contactez-nous directement, on veut arranger ça avec vous.\n\nL'équipe JAAL",
            'humoristique'  => "Ce n'était pas notre meilleur jour, et on en est sincèrement désolés — l'humour ne suffira pas à réparer ça. Écrivez-nous directement, on tient à corriger le tir.\n\nL'équipe JAAL",
        ],
    ];

    return $templates[$sentiment][$tone] ?? $templates['neutre']['professionnel'];
}
