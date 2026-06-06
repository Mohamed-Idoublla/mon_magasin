<?php
$page_title = "Newsletter";
require_once 'fonctions.php';
include 'includes/header.php';

$message = '';
$message_type = '';
$email = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    
    // Validation de l'email
    if (empty($email)) {
        $message = "Veuillez saisir votre adresse email.";
        $message_type = "danger";
    } elseif (!validateEmail($email)) {
        $message = "Le format de l'email est invalide.";
        $message_type = "danger";
    } else {
        // Ajout à la newsletter
        $result = addToNewsletter($email);
        $message = $result['message'];
        $message_type = $result['success'] ? "success" : "danger";
        
        if ($result['success']) {
            $email = ''; // Vider le champ
        }
    }
}

$subscriber_count = countNewsletterSubscribers();
?>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white text-center">
                <h2 class="mb-0">
                    <i class="fas fa-envelope-open-text"></i> S'inscrire à la newsletter
                </h2>
            </div>
            <div class="card-body p-4">
                <p class="text-muted text-center mb-4">
                    <i class="fas fa-quote-left"></i> 
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Adipisci, optio delectus quaerat porro minus beatae modi iusto natus nihil voluptas repudiandae fuga totam ratione ut facilis, odio ab exercitationem sed.
                    <i class="fas fa-quote-right"></i>
                </p>

                <?php if (!empty($message)): ?>
                    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                        <i class="fas <?php echo $message_type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?>"></i>
                        <?php echo e($message); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Compteur d'inscrits -->
                <div class="text-center mb-4">
                    <div class="display-4 fw-bold text-primary">
                        <?php echo $subscriber_count; ?>
                    </div>
                    <p class="text-muted">
                        <i class="fas fa-users"></i> personne(s) déjà inscrite(s)
                    </p>
                </div>

                <!-- Formulaire d'inscription -->
                <form method="POST" action="" class="needs-validation">
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="fas fa-at"></i> Adresse email
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <input type="email" 
                                   class="form-control form-control-lg" 
                                   id="email" 
                                   name="email" 
                                   placeholder="exemple@email.com"
                                   value="<?php echo e($email); ?>"
                                   required>
                        </div>
                        <div class="form-text">
                            Nous ne partagerons jamais votre email.
                        </div>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-paper-plane"></i> S'inscrire
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>