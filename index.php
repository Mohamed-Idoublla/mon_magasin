<?php
session_start();
$page_title = "Accueil";
require_once 'fonctions.php';
include 'includes/header.php';

setcookie('last_visit', date('d/m/Y H:i:s'), time() + 365 * 24 * 3600, '/');
$username = isset($_SESSION['username']) ? $_SESSION['username'] : '';
$cookie_prenom = isset($_COOKIE['prenom']) ? $_COOKIE['prenom'] : '';

$produits = getProduits();
$produits_populaires = array_slice($produits, 0, 4);
?>

<!-- Hero Section -->
<section class="hero mb-5" data-aos="fade-up">
    <div class="hero-content text-center text-white">
        <h1 class="display-3 fw-bold mb-3">Bienvenue dans <span style="color: #fbbf24;">DEV store</span></h1>
        <p class="lead mb-4">Découvrez notre sélection de produits high-tech aux meilleurs prix</p>
        <a href="categories.php" class="btn btn-light btn-lg rounded-pill px-5">
            <i class="fas fa-arrow-right me-2"></i>Découvrir
        </a>
    </div>
</section>

<!-- Message personnalisé -->
<?php if (!empty($username)): ?>
    <div class="alert alert-success text-center rounded-4 mb-4" data-aos="fade-up">
        <i class="fas fa-smile-wink fa-2x mb-2 d-block"></i>
        <h4>Bonjour, <strong><?php echo htmlspecialchars($username); ?></strong> !</h4>
        <p class="mb-0">Heureux de vous revoir chez DEV store. <i class="fas fa-heart text-danger"></i></p>
    </div>
<?php endif; ?>

<!-- Produits populaires -->
<section class="mb-5">
    <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="display-5 fw-bold"> Produits populaires</h2>
        <p class="text-muted">Les produits les plus aimés par nos clients</p>
    </div>
    
    <div class="row g-4">
        <?php foreach ($produits_populaires as $produit): 
            $image_path = getProductImage($produit['id'], $produit['nom']);
        ?>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <div class="product-card">
                    <div style="position: relative;">
                        <img src="<?php echo $image_path; ?>" 
                             class="product-image" 
                             alt="<?php echo $produit['nom']; ?>"
                             onerror="this.src='images/produits/default.jpg'">
                        <div class="product-badge">⭐ Populaire</div>
                    </div>
                    <div class="p-3">
                        <div class="product-category"><?php echo $produit['categorie']; ?></div>
                        <h5 class="product-title"><?php echo $produit['nom']; ?></h5>
                        <div class="product-price"><?php echo formatPrix($produit['prix']); ?></div>
                        <a href="produit.php?id=<?php echo $produit['id']; ?>" class="btn btn-primary w-100 mt-3 rounded-pill">
                            <i class="fas fa-eye me-2"></i>Voir détails
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>



<!-- Newsletter CTA -->
<section class="bg-primary text-white rounded-4 p-5 text-center" data-aos="fade-up">
    <h3 class="mb-3">Ne ratez aucune offre !</h3>
    <p class="mb-4">Inscrivez-vous à notre newsletter et recevez -10% sur votre première commande</p>
    <a href="newsletter.php" class="btn btn-light btn-lg rounded-pill px-5">
        <i class="fas fa-envelope me-2"></i>S'inscrire
    </a>
</section>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, once: true });
    
    window.addEventListener('scroll', function() {
        var navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
</script>

<?php include 'includes/footer.php'; ?>