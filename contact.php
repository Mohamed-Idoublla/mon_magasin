<?php
$page_title = "Contact";
require_once 'fonctions.php';
include 'includes/header.php';

$message = '';
$message_type = '';
$success = false;

// Valeurs du formulaire (pour persistance)
$nom = '';
$email = '';
$sujet = '';
$message_contact = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $sujet = trim($_POST['sujet'] ?? '');
    $message_contact = trim($_POST['message'] ?? '');
    
    $errors = [];
    
    // Validation
    if (empty($nom)) {
        $errors['nom'] = "Le nom est obligatoire.";
    } elseif (strlen($nom) < 2) {
        $errors['nom'] = "Le nom doit contenir au moins 2 caractères.";
    }
    
    if (empty($email)) {
        $errors['email'] = "L'email est obligatoire.";
    } elseif (!validateEmail($email)) {
        $errors['email'] = "Le format de l'email est invalide.";
    }
    
    if (empty($sujet)) {
        $errors['sujet'] = "Le sujet est obligatoire.";
    }
    
    if (empty($message_contact)) {
        $errors['message'] = "Le message est obligatoire.";
    } elseif (strlen($message_contact) < 10) {
        $errors['message'] = "Le message doit contenir au moins 10 caractères.";
    }
    
    // Si pas d'erreurs, sauvegarde
    if (empty($errors)) {
        if (saveContactMessage($nom, $email, $sujet, $message_contact)) {
            $success = true;
            $message = "Votre message a bien été envoyé. Merci !";
            $message_type = "success";
            // Vider les champs
            $nom = $email = $sujet = $message_contact = '';
        } else {
            $message = "Une erreur est survenue. Veuillez réessayer.";
            $message_type = "danger";
        }
    } else {
        $message = "Veuillez corriger les erreurs ci-dessous.";
        $message_type = "danger";
    }
}

// Horaires d'ouverture
$jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
$horaires = [
    'Lundi' => ['09:00', '18:00'],
    'Mardi' => ['09:00', '18:00'],
    'Mercredi' => ['09:00', '18:00'],
    'Jeudi' => ['09:00', '18:00'],
    'Vendredi' => ['09:00', '17:00'],
    'Samedi' => ['10:00', '14:00'],
    'Dimanche' => ['Fermé', 'Fermé']
];

$aujourd_hui = $jours[date('N') - 1];
$est_ouvert = ($horaires[$aujourd_hui][0] !== 'Fermé');
$heure_actuelle = date('H:i');
?>

<div class="row">
    <!-- Colonne gauche : Formulaire -->
    <div class="col-lg-7 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0">
                    <i class="fas fa-paper-plane"></i> Contactez-nous
                </h3>
            </div>
            <div class="card-body">
                <p class="text-muted mb-4">
                    Nous vous répondrons dans les plus brefs délais.
                </p>

                <?php if (!empty($message)): ?>
                    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                        <i class="fas <?php echo $message_type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?>"></i>
                        <?php echo e($message); ?>
                        <?php if($success): ?>
                            <br><a href="index.php" class="alert-link">Retour à l'accueil</a>
                        <?php endif; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if(!$success): ?>
                <form method="POST" action="">
                    <!-- Nom -->
                    <div class="mb-3">
                        <label for="nom" class="form-label">
                            <i class="fas fa-user"></i> Nom complet <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control <?php echo isset($errors['nom']) ? 'is-invalid' : ''; ?>" 
                               id="nom" 
                               name="nom" 
                               value="<?php echo e($nom); ?>">
                        <?php if(isset($errors['nom'])): ?>
                            <div class="invalid-feedback"><?php echo e($errors['nom']); ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i> Email <span class="text-danger">*</span>
                        </label>
                        <input type="email" 
                               class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" 
                               id="email" 
                               name="email" 
                               value="<?php echo e($email); ?>">
                        <?php if(isset($errors['email'])): ?>
                            <div class="invalid-feedback"><?php echo e($errors['email']); ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Sujet -->
                    <div class="mb-3">
                        <label for="sujet" class="form-label">
                            <i class="fas fa-tag"></i> Sujet <span class="text-danger">*</span>
                        </label>
                        <select class="form-select <?php echo isset($errors['sujet']) ? 'is-invalid' : ''; ?>" id="sujet" name="sujet">
                            <option value="">-- Choisissez un sujet --</option>
                            <option value="Information" <?php echo $sujet == 'Information' ? 'selected' : ''; ?>>Information</option>
                            <option value="Réclamation" <?php echo $sujet == 'Réclamation' ? 'selected' : ''; ?>>Réclamation</option>
                            <option value="Service client" <?php echo $sujet == 'Service client' ? 'selected' : ''; ?>>Service client</option>
                            <option value="Partenariat" <?php echo $sujet == 'Partenariat' ? 'selected' : ''; ?>>Partenariat</option>
                            <option value="Autre" <?php echo $sujet == 'Autre' ? 'selected' : ''; ?>>Autre</option>
                        </select>
                        <?php if(isset($errors['sujet'])): ?>
                            <div class="invalid-feedback"><?php echo e($errors['sujet']); ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Message -->
                    <div class="mb-3">
                        <label for="message" class="form-label">
                            <i class="fas fa-comment"></i> Message <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control <?php echo isset($errors['message']) ? 'is-invalid' : ''; ?>" 
                                  id="message" 
                                  name="message" 
                                  rows="5" 
                                  placeholder="Votre message..."><?php echo e($message_contact); ?></textarea>
                        <?php if(isset($errors['message'])): ?>
                            <div class="invalid-feedback"><?php echo e($errors['message']); ?></div>
                        <?php endif; ?>
                        <div class="form-text">
                            Minimum 10 caractères.
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-paper-plane"></i> Envoyer le message
                        </button>
                    </div>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Colonne droite : Infos + Horaires -->
    <div class="col-lg-5">
        <!-- Coordonnées -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">
                    <i class="fas fa-map-marker-alt"></i> Nos coordonnées
                </h4>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <i class="fas fa-map-pin text-primary me-2"></i>
                    <strong>Adresse :</strong><br>
                    123 Rue de la Paix,<br>
                    Agadir, Maroc
                </div>
                <div class="mb-3">
                    <i class="fas fa-phone text-primary me-2"></i>
                    <strong>Téléphone :</strong><br>
                    <a href="tel:+212528123456" class="text-decoration-none">05 28 12 34 56</a>
                </div>
                <div class="mb-3">
                    <i class="fas fa-envelope text-primary me-2"></i>
                    <strong>Email :</strong><br>
                    <a href="mailto:contact@monmagasin.ma" class="text-decoration-none">contact@monmagasin.ma</a>
                </div>
            </div>
        </div>

        <!-- Horaires d'ouverture -->
        <div class="card shadow-sm">
            <div class="card-header <?php echo $est_ouvert ? 'bg-success' : 'bg-danger'; ?> text-white">
                <h4 class="mb-0">
                    <i class="fas fa-clock"></i> Horaires d'ouverture
                </h4>
            </div>
            <div class="card-body">
                <div class="alert <?php echo $est_ouvert ? 'alert-success' : 'alert-secondary'; ?> text-center mb-3">
                    <i class="fas <?php echo $est_ouvert ? 'fa-check-circle' : 'fa-times-circle'; ?>"></i>
                    <?php if($est_ouvert): ?>
                        Aujourd'hui <strong><?php echo $aujourd_hui; ?></strong> - Ouvert
                        <br>
                        <small><?php echo $horaires[$aujourd_hui][0]; ?> - <?php echo $horaires[$aujourd_hui][1]; ?></small>
                    <?php else: ?>
                        Aujourd'hui <strong><?php echo $aujourd_hui; ?></strong> - Fermé
                    <?php endif; ?>
                </div>

                <table class="table table-sm">
                    <thead>
                        <tr><th>Jour</th><th>Matin</th><th>Après-midi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($jours as $jour): ?>
                            <?php 
                            $ouvert = $horaires[$jour][0] !== 'Fermé';
                            $matin = $ouvert ? $horaires[$jour][0] : 'Fermé';
                            $aprem = $ouvert ? $horaires[$jour][1] : '';
                            ?>
                            <tr class="<?php echo $jour === $aujourd_hui ? 'table-primary' : ''; ?>">
                                <td><strong><?php echo $jour; ?></strong></td>
                                <td><?php echo $matin; ?></td>
                                <td><?php echo $aprem; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="text-center mt-2">
                    <small class="text-muted">
                        <i class="fas fa-server"></i> Heure serveur : <?php echo date('H:i:s'); ?>
                    </small>
                </div>
            </div>
        </div>

        <!-- Carte Google Maps (simulée) -->
        <div class="card shadow-sm mt-4">
            <div class="card-body text-center">
                <i class="fas fa-map fa-3x text-primary mb-2"></i>
                <p class="mb-0">
                    <a href="https://maps.google.com/?q=Agadir" target="_blank" class="text-decoration-none">
                        Voir sur Google Maps <i class="fas fa-external-link-alt"></i>
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>