<?php
$page_title = "Gagner un coupon";
require_once 'fonctions.php';
include 'includes/header.php';

// Initialiser ou récupérer la session du jeu
if (!isset($_SESSION['secret_number'])) {
    $_SESSION['secret_number'] = rand(1, 10);
    $_SESSION['game_attempts'] = 0;
    $_SESSION['game_completed'] = false;
}

$message = '';
$message_type = '';
$coupon_code = '';
$coupon_reduction = 0;
$game_completed = $_SESSION['game_completed'];

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$game_completed) {
    $proposition = isset($_POST['proposition']) ? (int)$_POST['proposition'] : 0;
    
    if ($proposition < 1 || $proposition > 10) {
        $message = "Veuillez entrer un nombre entre 1 et 10.";
        $message_type = "danger";
    } else {
        $_SESSION['game_attempts']++;
        $attempts = $_SESSION['game_attempts'];
        
        if ($proposition == $_SESSION['secret_number']) {
            // Gagné !
            $coupon_reduction = getCouponReduction($attempts);
            $coupon_code = getCouponCode($attempts);
            $_SESSION['game_completed'] = true;
            $_SESSION['winning_coupon'] = $coupon_code;
            $_SESSION['winning_reduction'] = $coupon_reduction;
            $game_completed = true;
            
            $message = "Félicitations ! Vous avez trouvé le nombre secret ($_SESSION[secret_number]) en $attempts tentative(s) !";
            $message_type = "success";
        } else {
            // Perdu, on continue
            $indice = $proposition < $_SESSION['secret_number'] ? "plus grand" : "plus petit";
            $remaining = 10 - $attempts;
            $message = "Ce n'est pas le bon nombre. Essayez un nombre $indice. (Tentative $attempts/10)";
            $message_type = "warning";
            
            if ($attempts >= 10) {
                // Échec après 10 tentatives
                $_SESSION['game_completed'] = true;
                $game_completed = true;
                $message = "Dommage ! Vous avez utilisé toutes vos tentatives. Le nombre secret était " . $_SESSION['secret_number'] . ".";
                $message_type = "danger";
            }
        }
    }
}

// Réinitialisation du jeu
if (isset($_GET['reset'])) {
    resetGameAttempts();
    $_SESSION['secret_number'] = rand(1, 10);
    $_SESSION['game_attempts'] = 0;
    $_SESSION['game_completed'] = false;
    $game_completed = false;
    $message = "Nouvelle partie ! Devinez le nombre secret entre 1 et 10.";
    $message_type = "info";
}

$attempts = $_SESSION['game_attempts'];
$reduction_table = [
    1 => ['reduction' => 30, 'code' => 'BEST30'],
    2 => ['reduction' => 25, 'code' => 'CODE25'],
    3 => ['reduction' => 20, 'code' => 'MTN20'],
    4 => ['reduction' => 15, 'code' => 'TRY15'],
    5 => ['reduction' => 10, 'code' => 'LAST10']
];
?>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <!-- En-tête -->
        <div class="card bg-warning text-dark mb-4">
            <div class="card-body text-center">
                <h1 class="display-5">
                    <i class="fas fa-gift"></i> Gagnez un coupon de réduction !
                </h1>
                <p class="lead mb-0">
                    Devinez le nombre secret entre 1 et 10. Moins vous avez de tentatives, plus la réduction est grande !
                </p>
            </div>
        </div>

        <!-- Message -->
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                <i class="fas <?php 
                    echo $message_type === 'success' ? 'fa-trophy' : 
                        ($message_type === 'danger' ? 'fa-skull' : 
                        ($message_type === 'warning' ? 'fa-lightbulb' : 'fa-info-circle')); 
                ?>"></i>
                <?php echo e($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Tableau des récompenses -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">
                <h4 class="mb-0"><i class="fas fa-chart-line"></i> Tableau des récompenses</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered text-center">
                        <thead class="table-light">
                            <tr>
                                <th>Tentatives</th>
                                <th>Réduction</th>
                                <th>Code coupon</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="table-success"><td>1 tentative</td><td>-30%</td><td><code>BEST30</code></td></tr>
                            <tr class="table-info"><td>2 tentatives</td><td>-25%</td><td><code>CODE25</code></td></tr>
                            <tr><td>3 tentatives</td><td>-20%</td><td><code>MTN20</code></td></tr>
                            <tr class="table-warning"><td>4 tentatives</td><td>-15%</td><td><code>TRY15</code></td></tr>
                            <tr class="table-secondary"><td>5+ tentatives</td><td>-10%</td><td><code>LAST10</code></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Zone de jeu -->
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="fas fa-gamepad"></i> 
                    <?php echo $game_completed ? 'Résultat' : 'Tentez votre chance !'; ?>
                </h4>
            </div>
            <div class="card-body text-center">
                <?php if (!$game_completed): ?>
                    <!-- Formulaire de jeu -->
                    <div class="mb-4">
                        <div class="display-1 mb-3">
                            <i class="fas fa-question-circle text-primary"></i>
                        </div>
                        <p class="lead">
                            Tentatives : <span class="badge bg-primary fs-5"><?php echo $attempts; ?></span> / 10
                        </p>
                        <form method="POST" action="" class="d-flex justify-content-center gap-3">
                            <div class="col-4">
                                <input type="number" 
                                       class="form-control form-control-lg text-center" 
                                       name="proposition" 
                                       placeholder="1 à 10"
                                       min="1" 
                                       max="10"
                                       required
                                       autofocus>
                            </div>
                            <div>
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-check"></i> Valider
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Barre de progression -->
                    <div class="progress mb-3" style="height: 10px;">
                        <div class="progress-bar bg-primary" style="width: <?php echo ($attempts / 10) * 100; ?>%"></div>
                    </div>
                    <p class="text-muted small">
                        <i class="fas fa-info-circle"></i> Vous avez droit à 10 tentatives maximum.
                    </p>
                    
                <?php else: ?>
                    <!-- Résultat -->
                    <div class="mb-4">
                        <?php if (isset($_SESSION['winning_coupon'])): ?>
                            <div class="alert alert-success">
                                <i class="fas fa-trophy fa-3x mb-2"></i>
                                <h3>Vous avez gagné !</h3>
                                <p class="lead">Votre coupon de réduction :</p>
                                <div class="display-4 fw-bold text-success">
                                    <?php echo $_SESSION['winning_coupon']; ?>
                                </div>
                                <p class="mt-2">
                                    Réduction de <strong><?php echo $_SESSION['winning_reduction']; ?>%</strong>
                                </p>
                                <p class="text-muted small">
                                    Ce coupon est valable pour votre prochain achat dans notre magasin.
                                </p>
                                <hr>
                                <p>N'oubliez pas d'utiliser votre code dans le <a href="panier.php">panier</a> !</p>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-sad-tear fa-3x mb-2"></i>
                                <h4>Dommage !</h4>
                                <p>Le nombre secret était : <strong><?php echo $_SESSION['secret_number']; ?></strong></p>
                                <p>Retentez votre chance !</p>
                            </div>
                        <?php endif; ?>
                        
                        <a href="gagner.php?reset=1" class="btn btn-primary">
                            <i class="fas fa-redo-alt"></i> Nouvelle partie
                        </a>
                        <a href="menu.php" class="btn btn-outline-secondary ms-2">
                            <i class="fas fa-shopping-bag"></i> Voir les produits
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>