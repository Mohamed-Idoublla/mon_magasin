<?php
$page_title = "Mes Préférences";
require_once 'fonctions.php';
include 'includes/header.php';

$message = '';
$message_type = '';

// Durées des cookies (en secondes)
$DUREE_1_AN = 365 * 24 * 3600;
$DUREE_30_JOURS = 30 * 24 * 3600;

// Récupérer les valeurs actuelles des cookies
$prenom = isset($_COOKIE['prenom']) ? $_COOKIE['prenom'] : '';
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'clair';
$langue = isset($_COOKIE['langue']) ? $_COOKIE['langue'] : 'fr';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_preferences'])) {
        $nouveau_prenom = trim($_POST['prenom'] ?? '');
        $nouveau_theme = $_POST['theme'] ?? 'clair';
        $nouvelle_langue = $_POST['langue'] ?? 'fr';
        
        // Sauvegarder les cookies
        if (!empty($nouveau_prenom)) {
            setcookie('prenom', $nouveau_prenom, time() + $DUREE_1_AN, '/');
            $prenom = $nouveau_prenom;
        } elseif (isset($_COOKIE['prenom'])) {
            // Si le champ est vide mais qu'un cookie existe, on le garde
            $nouveau_prenom = $prenom;
        }
        
        setcookie('theme', $nouveau_theme, time() + $DUREE_1_AN, '/');
        setcookie('langue', $nouvelle_langue, time() + $DUREE_30_JOURS, '/');
        
        $theme = $nouveau_theme;
        $langue = $nouvelle_langue;
        
        // Appliquer le thème immédiatement via une classe CSS
        $message = "Vos préférences ont été sauvegardées !";
        $message_type = "success";
        
    } elseif (isset($_POST['clear_all'])) {
        // Supprimer tous les cookies
        setcookie('prenom', '', time() - 3600, '/');
        setcookie('theme', '', time() - 3600, '/');
        setcookie('langue', '', time() - 3600, '/');
        
        $prenom = '';
        $theme = 'clair';
        $langue = 'fr';
        
        $message = "Tous les cookies ont été supprimés.";
        $message_type = "info";
    }
}

// Liste des cookies à afficher
$cookies_info = [
    'prenom' => ['label' => 'Prénom visiteur', 'valeur' => $prenom ?: 'Non défini', 'duree' => '1 an'],
    'theme' => ['label' => 'Thème', 'valeur' => $theme === 'sombre' ? 'Sombre' : 'Clair', 'duree' => '1 an'],
    'langue' => ['label' => 'Langue', 'valeur' => $langue === 'fr' ? 'Français' : 'Anglais', 'duree' => '30 jours']
];

// Appliquer le thème via une classe CSS sur le body
$body_class = $theme === 'sombre' ? 'dark-theme' : '';
?>

<!-- Style pour le thème sombre -->
<style>
    <?php if ($theme === 'sombre'): ?>
    body.dark-theme {
        background-color: #1a1a2e;
        color: #eee;
    }
    body.dark-theme .card,
    body.dark-theme .card-header,
    body.dark-theme .modal-content {
        background-color: #16213e;
        color: #eee;
        border-color: #0f3460;
    }
    body.dark-theme .text-muted {
        color: #aaa !important;
    }
    body.dark-theme .table {
        color: #eee;
    }
    body.dark-theme .bg-light {
        background-color: #0f3460 !important;
    }
    <?php endif; ?>
</style>

<body class="<?php echo $body_class; ?>">

<div class="row">
    <div class="col-lg-6 mx-auto">
        <!-- Message -->
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                <i class="fas <?php echo $message_type === 'success' ? 'fa-check-circle' : 'fa-info-circle'; ?>"></i>
                <?php echo e($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Formulaire des préférences -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="fas fa-user-cog"></i> Renseigner mes préférences
                </h4>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    <i class="fas fa-info-circle"></i> 
                    Vos préférences sont sauvegardées dans des cookies sur votre navigateur.
                </p>
                
                <form method="POST" action="">
                    <!-- Prénom -->
                    <div class="mb-4">
                        <label for="prenom" class="form-label fw-bold">
                            <i class="fas fa-user"></i> Votre prénom
                        </label>
                        <input type="text" class="form-control" id="prenom" name="prenom" 
                               value="<?php echo e($prenom); ?>"
                               placeholder="Ex: Mohamed">
                        <div class="form-text">
                            Affiché dans la bannière sur toutes les pages. Cookie d'une durée de 1 an.
                        </div>
                    </div>
                    
                    <!-- Thème -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="fas fa-palette"></i> Thème d'affichage
                        </label>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="theme" 
                                           value="clair" id="theme_clair"
                                           <?php echo $theme === 'clair' ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="theme_clair">
                                        <i class="fas fa-sun"></i> Thème clair
                                    </label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="theme" 
                                           value="sombre" id="theme_sombre"
                                           <?php echo $theme === 'sombre' ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="theme_sombre">
                                        <i class="fas fa-moon"></i> Thème sombre
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="form-text">Cookie d'une durée de 1 an.</div>
                    </div>
                    
                    <!-- Langue -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="fas fa-language"></i> Langue préférée
                        </label>
                        <select class="form-select" name="langue">
                            <option value="fr" <?php echo $langue === 'fr' ? 'selected' : ''; ?>>Français</option>
                            <option value="en" <?php echo $langue === 'en' ? 'selected' : ''; ?>>English</option>
                        </select>
                        <div class="form-text">Cookie d'une durée de 30 jours.</div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" name="save_preferences" class="btn btn-primary">
                            <i class="fas fa-save"></i> Sauvegarder mes préférences
                        </button>
                        <button type="submit" name="clear_all" class="btn btn-danger" 
                                onclick="return confirm('Supprimer tous les cookies ?')">
                            <i class="fas fa-trash-alt"></i> Tout effacer
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Tableau des cookies -->
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">
                    <i class="fas fa-cookie-bite"></i> Cookies actuellement stockés
                </h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Cookie</th>
                                <th>Valeur</th>
                                <th>Durée</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cookies_info as $key => $info): ?>
                            <tr>
                                <td><code><?php echo $key; ?></code></td>
                                <td><?php echo e($info['valeur']); ?></td>
                                <td><?php echo $info['duree']; ?></td>
                                <td>
                                    <?php if (isset($_COOKIE[$key]) && !empty($_COOKIE[$key])): ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check"></i> Actif
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-clock"></i> Non défini
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="alert alert-secondary mt-3">
                    <i class="fas fa-info-circle"></i>
                    <strong>Tous les cookies reçus (<?php echo count($_COOKIE); ?> cookies)</strong>
                    <hr>
                    <?php foreach ($_COOKIE as $key => $value): ?>
                        <code><?php echo $key; ?></code> = <?php echo e($value); ?><br>
                    <?php endforeach; ?>
                </div>
                
                <div class="alert alert-light">
                    <strong><i class="fas fa-key"></i> Clé de session :</strong><br>
                    <code><?php echo session_id(); ?></code>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>