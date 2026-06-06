<?php
session_start();
$page_title = "Catégories";
require_once 'fonctions.php';
include 'includes/header.php';

$categories = getCategories();

// Icônes pour chaque catégorie
$icons = [
    'Ordinateurs' => 'fa-laptop',
    'Photographie' => 'fa-camera',
    'Moniteurs' => 'fa-tv',
    'Périphériques' => 'fa-keyboard',
    'Audio' => 'fa-headphones'
];
?>

<section class="text-center mb-5" data-aos="fade-up">
    <h1 class="display-5 fw-bold">Nos catégories</h1>
    <p class="text-muted">Choisissez une catégorie pour découvrir nos produits</p>
</section>

<div class="row g-4">
    <?php foreach ($categories as $categorie): ?>
        <?php 
        $productCount = getProductCountByCategory($categorie);
        $icon = $icons[$categorie] ?? 'fa-box';
        ?>
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <a href="menu.php?categorie=<?php echo urlencode($categorie); ?>" class="category-card">
                <div class="category-icon">
                    <i class="fas <?php echo $icon; ?>"></i>
                </div>
                <h4 class="category-title"><?php echo $categorie; ?></h4>
                <p class="category-count"><?php echo $productCount; ?> produit(s)</p>
                <span class="btn btn-outline-primary rounded-pill mt-2">
                    Explorer <i class="fas fa-arrow-right ms-2"></i>
                </span>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({ duration: 800, once: true });</script>

<?php include 'includes/footer.php'; ?>