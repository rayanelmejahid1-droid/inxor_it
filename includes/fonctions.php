<?php
// La fonction e() : elle sécurise un texte avant de l'afficher dans une page.
// XSS : une attaque qui injecte du code JavaScript dans une page.
// La fonction htmlspecialchars() : elle rend inoffensifs les caractères comme < et >.
function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}