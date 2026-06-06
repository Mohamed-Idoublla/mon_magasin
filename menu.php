<?php
session_start();
require_once 'fonctions.php';

$categorie_active = isset($_GET['categorie']) ? $_GET['categorie'] : '';

if (empty($categorie_active)) {
    header('Location: categories.php');
    exit;
}

$produits = getProduitsByCategorie($categorie_active);
$categories = getCategories();
$page_title = $categorie_active . " - Nos Produits";
include 'includes/header.php';
?>

<!-- Fil d'Ariane -->
<nav class="mb-4" data-aos="fade-up">
    <ol class="breadcrumb bg-transparent p-0">
        <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
        <li class="breadcrumb-item"><a href="categories.php">Catégories</a></li>
        <li class="breadcrumb-item active"><?php echo $categorie_active; ?></li>
    </ol>
</nav>

<!-- Header catégorie -->
<section class="text-center mb-5" data-aos="fade-up">
    <h1 class="display-5 fw-bold">📦 <?php echo $categorie_active; ?></h1>
    <p class="text-muted"><?php echo count($produits); ?> produits disponibles</p>
</section>

<!-- Filtres rapides -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex flex-wrap gap-2 justify-content-center">
            <?php foreach ($categories as $cat): ?>
                <a href="menu.php?categorie=<?php echo urlencode($cat); ?>" 
                   class="btn <?php echo ($cat === $categorie_active) ? 'btn-primary' : 'btn-outline-secondary'; ?> rounded-pill">
                    <?php echo $cat; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Liste des produits -->
<div class="row g-4">
    <?php if (empty($produits)): ?>
        <div class="col-12 text-center py-5">
            <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
            <h4>Aucun produit dans cette catégorie</h4>
            <a href="categories.php" class="btn btn-primary mt-3">Voir autres catégories</a>
        </div>
    <?php else: ?>
        <?php foreach ($produits as $produit): 
            $stockClass = getStockClass($produit['stock']);
            $stockText = getStockText($produit['stock']);
            $image_path = getProductImage($produit['id'], $produit['nom']);
        ?>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="product-card">
                    <!-- Conteneur image avec taille FIXE -->
                    <div class="product-image-container">
                        <img src="<?php echo $image_path; ?>" 
                             class="product-image" 
                             alt="<?php echo $produit['nom']; ?>"
                             onerror="this.src='images/produits/default.jpg'">
                        <div class="product-badge <?php echo $stockClass === 'stock-high' ? 'bg-success' : ($stockClass === 'stock-medium' ? 'bg-warning' : 'bg-danger'); ?>">
                            <?php echo $produit['stock'] > 0 ? 'En stock' : 'Rupture'; ?>
                        </div>
                    </div>
                    <div class="p-3">
                        <div class="product-category"><?php echo $produit['categorie']; ?></div>
                        <h5 class="product-title"><?php echo $produit['nom']; ?></h5>
                        <p class="text-muted small"><?php echo substr($produit['description'], 0, 70); ?>...</p>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <div class="product-price"><?php echo formatPrix($produit['prix']); ?></div>
                            <span class="product-stock <?php echo $stockClass; ?>"><?php echo $stockText; ?></span>
                        </div>
                        <a href="produit.php?id=<?php echo $produit['id']; ?>" class="btn btn-primary w-100 mt-3 rounded-pill">
                            <i class="fas fa-eye me-2"></i>Voir détails
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({ duration: 800, once: true });</script>

<?php include 'includes/footer.php'; ?>