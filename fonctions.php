<?php
/**
 * Fichier des fonctions utilitaires
 */

// Fonction pour échapper le HTML (sécurité XSS)
function e(string $texte): string {
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

// Récupérer le nom de la page courante
function getCurrentPage(): string {
    return basename($_SERVER['PHP_SELF']);
}

// Vérifier si une page est active
function isActivePage(string $page): bool {
    return getCurrentPage() === $page;
}

// Retourner la classe 'active' si la page est active
function activeClass(string $page): string {
    return isActivePage($page) ? 'active' : '';
}

// Récupérer tous les produits depuis le fichier CSV
function getProduits(): array {
    $produits = [];
    $fichier = __DIR__ . '/data/produits.csv';
    
    if (file_exists($fichier)) {
        if (($handle = fopen($fichier, 'r')) !== false) {
            while (($data = fgetcsv($handle, 1000, ';')) !== false) {
                if (count($data) >= 6) {
                    $produits[] = [
                        'id' => (int)$data[0],
                        'nom' => $data[1],
                        'categorie' => $data[2],
                        'prix' => floatval($data[3]),
                        'description' => $data[4],
                        'stock' => intval($data[5]),
                        'reference' => $data[6] ?? $data[0]
                    ];
                }
            }
            fclose($handle);
        }
    }
    return $produits;
}

// Récupérer toutes les catégories uniques
function getCategories(): array {
    $produits = getProduits();
    $categories = [];
    foreach ($produits as $produit) {
        if (!in_array($produit['categorie'], $categories)) {
            $categories[] = $produit['categorie'];
        }
    }
    sort($categories); // Trier alphabétiquement
    return $categories;
}

// Récupérer le nombre de produits par catégorie
function getProductCountByCategory(string $categorie): int {
    $produits = getProduits();
    $count = 0;
    foreach ($produits as $produit) {
        if ($produit['categorie'] === $categorie) {
            $count++;
        }
    }
    return $count;
}

// Récupérer les produits d'une catégorie spécifique
function getProduitsByCategorie(string $categorie): array {
    $produits = getProduits();
    $result = [];
    foreach ($produits as $produit) {
        if ($produit['categorie'] === $categorie) {
            $result[] = $produit;
        }
    }
    return $result;
}

// Récupérer un produit par son ID
function getProduitById(int $id): ?array {
    $produits = getProduits();
    foreach ($produits as $produit) {
        if ($produit['id'] == $id) {
            return $produit;
        }
    }
    return null;
}

// Formater le prix
function formatPrix(float $prix): string {
    return number_format($prix, 2, ',', ' ') . ' €';
}

// Déterminer la classe CSS du stock
function getStockClass(int $stock): string {
    if ($stock > 10) return 'stock-high';
    if ($stock >= 1) return 'stock-medium';
    return 'stock-none';
}

// Déterminer le texte du stock
function getStockText(int $stock): string {
    if ($stock > 10) return 'En stock (' . $stock . ' disponibles)';
    if ($stock >= 1) return 'Stock limité (' . $stock . ' restants)';
    return 'Rupture de stock';
}

// Valider un email
function validateEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Ajouter un email à la newsletter
function addToNewsletter(string $email): array {
    $fichier = __DIR__ . '/data/newsletter.txt';
    $date = date('d/m/Y H:i:s');
    $ligne = $email . ' - ' . $date . PHP_EOL;
    
    if (!is_dir(__DIR__ . '/data')) {
        mkdir(__DIR__ . '/data', 0777, true);
    }
    
    if (file_exists($fichier)) {
        $contenu = file_get_contents($fichier);
        if (strpos($contenu, $email) !== false) {
            return ['success' => false, 'message' => 'Cet email est déjà inscrit à la newsletter.'];
        }
    }
    
    $result = file_put_contents($fichier, $ligne, FILE_APPEND | LOCK_EX);
    
    if ($result !== false) {
        return ['success' => true, 'message' => 'Inscription réussie à la newsletter !'];
    }
    
    return ['success' => false, 'message' => 'Erreur lors de l\'inscription.'];
}

// Compter les inscrits à la newsletter
function countNewsletterSubscribers(): int {
    $fichier = __DIR__ . '/data/newsletter.txt';
    if (!file_exists($fichier)) {
        return 0;
    }
    $lignes = file($fichier, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    return count($lignes);
}

// Sauvegarder un message de contact
function saveContactMessage(string $nom, string $email, string $sujet, string $message): bool {
    $fichier = __DIR__ . '/data/messages.txt';
    $date = date('d/m/Y H:i:s');
    $ligne = $date . ' | ' . $nom . ' | ' . $email . ' | ' . $sujet . ' | ' . str_replace(PHP_EOL, ' ', $message) . PHP_EOL;
    
    if (!is_dir(__DIR__ . '/data')) {
        mkdir(__DIR__ . '/data', 0777, true);
    }
    
    return file_put_contents($fichier, $ligne, FILE_APPEND | LOCK_EX) !== false;
}

// Récupérer le nombre de tentatives pour le jeu (session)
function getGameAttempts(): int {
    return $_SESSION['game_attempts'] ?? 0;
}

function incrementGameAttempts(): void {
    $_SESSION['game_attempts'] = ($_SESSION['game_attempts'] ?? 0) + 1;
}

function resetGameAttempts(): void {
    $_SESSION['game_attempts'] = 0;
    unset($_SESSION['secret_number']);
    unset($_SESSION['game_completed']);
}

function getCouponCode(int $attempts): string {
    if ($attempts <= 1) return 'BEST30';
    if ($attempts <= 2) return 'CODE25';
    if ($attempts <= 3) return 'MTN20';
    if ($attempts <= 4) return 'TRY15';
    return 'LAST10';
}

function getCouponReduction(int $attempts): int {
    if ($attempts <= 1) return 30;
    if ($attempts <= 2) return 25;
    if ($attempts <= 3) return 20;
    if ($attempts <= 4) return 15;
    return 10;
}

// Récupérer l'image d'un produit
function getProductImage($produit_id, $produit_nom) {
    // Tableau associant les IDs aux noms d'images
    $images_map = [
        1 => 'pc-gamer.jpg',
        2 => 'laptop.jpg',
        3 => 'camera.jpg',
        4 => 'ecran.jpg',
        5 => 'souris.jpg',
        6 => 'clavier.jpg',
        7 => 'webcam.jpg',
        8 => 'casque.jpg'
    ];
    
    // Vérifier si l'image existe pour cet ID
    if (isset($images_map[$produit_id])) {
        $nom_image = $images_map[$produit_id];
        $chemin_image = 'images/produits/' . $nom_image;
        
        // Vérifier si le fichier existe vraiment
        if (file_exists($chemin_image)) {
            return $chemin_image;
        }
    }
    
    // Image par défaut si l'image spécifique n'existe pas
    return 'images/produits/default.jpg';
}
?>