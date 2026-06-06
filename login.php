<?php
// Démarrer la session OBLIGATOIREMENT en premier
session_start();

$page_title = "Connexion";
require_once 'fonctions.php';

// Si déjà connecté, rediriger vers l'accueil
if (isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$username = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    
    if (empty($username)) {
        $error = "Veuillez entrer votre nom d'utilisateur.";
    } elseif (strlen($username) < 2) {
        $error = "Le nom d'utilisateur doit contenir au moins 2 caractères.";
    } else {
        // Créer la session
        $_SESSION['username'] = htmlspecialchars($username);
        $_SESSION['login_time'] = date('d/m/Y H:i:s');
        
        // Redirection vers l'accueil
        header('Location: index.php');
        exit;
    }
}

include 'includes/header.php';
?>

<div class="row">
    <div class="col-lg-6 mx-auto">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white text-center">
                <h3 class="mb-0">
                    <i class="fas fa-sign-in-alt"></i> Connexion
                </h3>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="username" class="form-label">
                            <i class="fas fa-user"></i> Votre prénom ou pseudo
                        </label>
                        <input type="text" class="form-control form-control-lg" id="username" name="username" 
                               value="<?php echo htmlspecialchars($username); ?>" 
                               placeholder="Ex: Mohamed, Sara, Karim..."
                               required>
                        <div class="form-text">
                            Entrez simplement votre prénom pour vous connecter.
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="fas fa-sign-in-alt"></i> Se connecter
                    </button>
                </form>
                
                <hr>
                
                <div class="alert alert-info text-center mb-0">
                    <i class="fas fa-info-circle"></i> 
                    <strong>Pas de mot de passe nécessaire !</strong><br>
                    Entrez n'importe quel prénom pour tester.
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>