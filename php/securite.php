<?php
/**
 * Fonctions de sécurité partagées par les pages.
 */

/** Échappe une valeur avant de l'afficher dans du HTML (protection XSS). */
function e($valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
