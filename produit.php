<?php
session_start();
$page_title = "Détail produit";
require_once 'fonctions.php';
include 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$produit = getProduitById($id);

if (!$produit) {
    echo '<div class="alert alert-danger text-center py-5">';
    echo '<i class="fas fa-exclamation-triangle fa-3x mb-3"></i>';
    echo '<h4>Produit non trouvé</h4>';
    echo '<a href="menu.php" class="btn btn-primary mt-3">Retour au catalogue</a>';
    echo '</div>';
    include 'includes/footer.php';
    exit;
}

$stockClass = getStockClass($produit['stock']);
$stockText = getStockText($produit['stock']);
$image_path = getProductImage($produit['id'], $produit['nom']);
?>

<!-- Fil d'Ariane -->
<nav class="mb-4">
    <ol class="breadcrumb bg-transparent p-0">
        <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
        <li class="breadcrumb-item"><a href="categories.php">Catégories</a></li>
        <li class="breadcrumb-item"><a href="menu.php?categorie=<?php echo urlencode($produit['categorie']); ?>"><?php echo $produit['categorie']; ?></a></li>
        <li class="breadcrumb-item active"><?php echo $produit['nom']; ?></li>
    </ol>
</nav>

<div class="row g-5">
    <!-- Colonne image - TAILLE FIXE -->
<div class="col-md-6" data-aos="fade-right">
    <div class="product-detail-image">
        <img src="<?php echo $image_path; ?>" 
             alt="<?php echo $produit['nom']; ?>"
             onerror="this.src='images/produits/default.jpg'">
    </div>
</div>
    
    <!-- Colonne infos -->
    <div class="col-md-6" data-aos="fade-left">
        <div class="mb-3">
            <span class="badge bg-secondary px-3 py-2"><?php echo $produit['categorie']; ?></span>
            <span class="badge <?php echo $stockClass === 'stock-high' ? 'bg-success' : ($stockClass === 'stock-medium' ? 'bg-warning' : 'bg-danger'); ?> px-3 py-2 ms-2">
                <?php echo $stockText; ?>
            </span>
        </div>
        
        <h1 class="display-5 fw-bold mb-3"><?php echo $produit['nom']; ?></h1>
        <p class="text-muted"><i class="fas fa-barcode me-2"></i>Référence : <?php echo $produit['reference']; ?></p>
        
        <div class="border-top border-bottom py-4 my-4">
            <div class="product-price display-4"><?php echo formatPrix($produit['prix']); ?></div>
            <p class="text-muted mt-2">TTC - Livraison gratuite</p>
        </div>
        
        <div class="mb-4">
            <h5><i class="fas fa-align-left me-2"></i>Description</h5>
            <p class="text-muted"><?php echo nl2br($produit['description']); ?></p>
        </div>
        
        <div class="row g-3">
            <div class="col-4">
                <label class="form-label fw-semibold">Quantité</label>
                <input type="number" class="form-control rounded-pill" id="qty" value="1" min="1" max="<?php echo $produit['stock']; ?>" <?php echo $produit['stock'] <= 0 ? 'disabled' : ''; ?>>
            </div>
            <div class="col-4">
                <label class="form-label fw-semibold">Total estimé</label>
                <div class="fs-3 fw-bold text-primary" id="total-estime">
                    <?php echo formatPrix($produit['prix']); ?>
                </div>
            </div>
            <div class="col-4">
                <label class="form-label fw-semibold">&nbsp;</label>
                <button class="btn btn-primary w-100 rounded-pill py-2" onclick="addToCart()" <?php echo $produit['stock'] <= 0 ? 'disabled' : ''; ?>>
                    <i class="fas fa-cart-plus me-2"></i>Ajouter
                </button>
            </div>
        </div>
        
        <div class="mt-4 d-flex gap-2">
            <a href="menu.php?categorie=<?php echo urlencode($produit['categorie']); ?>" class="btn btn-outline-secondary rounded-pill">
                <i class="fas fa-arrow-left me-2"></i>Retour
            </a>
            <a href="gagner.php" class="btn btn-outline-warning rounded-pill">
                <i class="fas fa-gift me-2"></i>Gagner un coupon
            </a>
        </div>
    </div>
</div>

<script>
    const prixUnitaire = <?php echo $produit['prix']; ?>;
    const inputQty = document.getElementById('qty');
    const totalEstime = document.getElementById('total-estime');
    
    function updateTotal() {
        let qty = parseInt(inputQty.value) || 0;
        let total = prixUnitaire * qty;
        totalEstime.innerHTML = new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR' }).format(total);
    }
    
    function addToCart() {
        let qty = parseInt(inputQty.value) || 0;
        if(qty > 0 && qty <= <?php echo $produit['stock']; ?>) {
            alert('✓ Ajouté au panier : <?php echo addslashes($produit['nom']); ?> x ' + qty);
        } else {
            alert('❌ Quantité non disponible');
        }
    }
    
    inputQty.addEventListener('input', updateTotal);
</script>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({ duration: 800 });</script>

<?php include 'includes/footer.php'; ?>