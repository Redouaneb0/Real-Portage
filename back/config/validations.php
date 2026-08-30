<?php
// back/config/validations.php
// Fonctions de validation par expressions régulières, centralisées pour être
// utilisées de façon identique partout dans l'application.

/**
 * Vérifie qu'un nom ou prénom est valide :
 *   - uniquement des lettres (accents français inclus : é, è, ê, ç, à, ô...)
 *   - espaces, apostrophes et tirets autorisés (noms composés : "Jean-Pierre", "O'Brien")
 *   - 2 caractères minimum
 * Rejette les chiffres, virgules, et tout autre caractère spécial.
 */
function nomValide(string $valeur): bool
{
  return (bool) preg_match("/^[a-zA-ZÀ-ÖØ-öø-ÿ' -]{2,}$/u", trim($valeur));
}

/**
 * Message d'erreur explicite pour nomValide().
 */
function messageNomValide(string $champ = 'Ce champ'): string
{
  return "{$champ} ne doit contenir que des lettres (2 caractères minimum ; accents, espaces et tirets autorisés).";
}

/**
 * Vérifie qu'un numéro de téléphone français est valide.
 * Accepte les formats courants :
 *   0612345678 / 06 12 34 56 78 / 06.12.34.56.78 / 06-12-34-56-78
 *   +33612345678 / +33 6 12 34 56 78
 */
function telephoneValide(string $telephone): bool
{
  $telephone = trim($telephone);
  return (bool) preg_match(
    '/^(?:(?:\+33|0)\s?[1-9](?:[\s.-]?\d{2}){4})$/',
    $telephone
  );
}

/**
 * Normalise un numéro de téléphone valide en format compact.
 * À appeler APRÈS telephoneValide().
 */
function normaliserTelephone(string $telephone): string
{
  $telephone = trim($telephone);
  if (str_starts_with($telephone, '+33')) {
    return '+33' . preg_replace('/[\s.-]/', '', substr($telephone, 3));
  }
  return preg_replace('/[\s.-]/', '', $telephone);
}

/**
 * Vérifie qu'un mot de passe respecte un niveau minimal de robustesse :
 *   - au moins 8 caractères
 *   - au moins une minuscule
 *   - au moins une majuscule
 *   - au moins un chiffre
 */
function motDePasseRobuste(string $motDePasse): bool
{
  return (bool) preg_match(
    '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/',
    $motDePasse
  );
}

/**
 * Message d'erreur explicite pour motDePasseRobuste().
 */
function messageMotDePasseRobuste(): string
{
  return "Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule et un chiffre.";
}
