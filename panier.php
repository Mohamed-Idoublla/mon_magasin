<?php
$page_title = "Mon Panier";
require_once 'fonctions.php';
include 'includes/header.php';

// Initialisation du panier en session
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Configuration des options
$processeurs = [
    'intel_i5' => ['nom' => 'Intel Core i5-13400', 'prix' => 250],
    'intel_i7' => ['nom' => 'Intel Core i7-13700K', 'prix' => 450],
    'amd_ryzen5' => ['nom' => 'AMD Ryzen 5 7600X', 'prix' => 230],
    'amd_ryzen7' => ['nom' => 'AMD Ryzen 7 7800X3D', 'prix' => 480]
];

$ram_options = [
    'ram_8' => ['nom' => '8 Go DDR5', 'prix' => 50],
    'ram_16' => ['nom' => '16 Go DDR5', 'prix' => 90],
    'ram_32' => ['nom' => '32 Go DDR5', 'prix' => 160]
];

$stockage_options = [
    'ssd_256' => ['nom' => 'SSD 256 Go NVMe', 'prix' => 40],
    'ssd_512' => ['nom' => 'SSD 512 Go NVMe', 'prix' => 70],
    'ssd_1to' => ['nom' => 'SSD 1 To NVMe', 'prix' => 120],
    'hdd_1to' => ['nom' => 'HDD 1 To', 'prix' => 50]
];

$peripheriques = [
    'souris' => ['nom' => 'Souris Gaming', 'prix' => 30],
    'clavier' => ['nom' => 'Clavier Mécanique', 'prix' => 80],
    'ecran' => ['nom' => 'Écran 24" Full HD', 'prix' => 150],
    'casque' => ['nom' => 'Casque Gaming', 'prix' => 60]
];

$garanties = [
    'aucune' => ['nom' => 'Sans garantie', 'prix' => 0],
    '1_an' => ['nom' => 'Garantie 1 an', 'prix' => 50],
    '2_ans' => ['nom' => 'Garantie 2 ans', 'prix' => 90],
    '3_ans' => ['nom' => 'Garantie 3 ans Premium', 'prix' => 150]
];

// Récupérer le coupon gagné de la session
$coupon_code = '';
$coupon_reduction = 0;
if (isset($_SESSION['winning_coupon']) && isset($_SESSION['winning_reduction'])) {
    $coupon_code = $_SESSION['winning_coupon'];
    $coupon_reduction = $_SESSION['winning_reduction'];
}

// Variables du panier
$selected_processor = '';
$selected_ram = [];
$selected_storage = [];
$selected_peripherals = [];
$selected_garantie = '';
$applied_coupon = '';
$applied_reduction = 0;

// Récupération des données POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_to_cart':
                $selected_processor = $_POST['processor'] ?? '';
                $selected_ram = $_POST['ram'] ?? [];
                $selected_storage = $_POST['storage'] ?? [];
                $selected_peripherals = $_POST['peripherals'] ?? [];
                $selected_garantie = $_POST['garantie'] ?? '';
                
                $_SESSION['cart']['processor'] = $selected_processor;
                $_SESSION['cart']['ram'] = $selected_ram;
                $_SESSION['cart']['storage'] = $selected_storage;
                $_SESSION['cart']['peripherals'] = $selected_peripherals;
                $_SESSION['cart']['garantie'] = $selected_garantie;
                
                $message_success = "Votre configuration a été ajoutée au panier !";
                break;
                
            case 'apply_coupon':
                $entered_coupon = strtoupper(trim($_POST['coupon_code'] ?? ''));
                if ($entered_coupon === $coupon_code && $coupon_reduction > 0) {
                    $applied_coupon = $coupon_code;
                    $applied_reduction = $coupon_reduction;
                    $_SESSION['applied_coupon'] = $applied_coupon;
                    $_SESSION['applied_reduction'] = $applied_reduction;
                    $message_success = "Coupon $coupon_code appliqué ! Réduction de $coupon_reduction%";
                } else {
                    $message_error = "Code coupon invalide ou expiré.";
                }
                break;
                
            case 'clear_cart':
                $_SESSION['cart'] = [];
                unset($_SESSION['applied_coupon']);
                unset($_SESSION['applied_reduction']);
                $message_success = "Panier vidé avec succès.";
                break;
        }
    }
}

// Charger les données du panier depuis la session
if (!empty($_SESSION['cart'])) {
    $selected_processor = $_SESSION['cart']['processor'] ?? '';
    $selected_ram = $_SESSION['cart']['ram'] ?? [];
    $selected_storage = $_SESSION['cart']['storage'] ?? [];
    $selected_peripherals = $_SESSION['cart']['peripherals'] ?? [];
    $selected_garantie = $_SESSION['cart']['garantie'] ?? '';
}

if (isset($_SESSION['applied_coupon'])) {
    $applied_coupon = $_SESSION['applied_coupon'];
    $applied_reduction = $_SESSION['applied_reduction'];
}

// Calcul du prix total
$total = 0;
$details = [];

if (!empty($selected_processor) && isset($processeurs[$selected_processor])) {
    $prix = $processeurs[$selected_processor]['prix'];
    $total += $prix;
    $details[] = ['item' => 'Processeur: ' . $processeurs[$selected_processor]['nom'], 'prix' => $prix];
}

foreach ($selected_ram as $ram) {
    if (isset($ram_options[$ram])) {
        $prix = $ram_options[$ram]['prix'];
        $total += $prix;
        $details[] = ['item' => 'RAM: ' . $ram_options[$ram]['nom'], 'prix' => $prix];
    }
}

foreach ($selected_storage as $storage) {
    if (isset($stockage_options[$storage])) {
        $prix = $stockage_options[$storage]['prix'];
        $total += $prix;
        $details[] = ['item' => 'Stockage: ' . $stockage_options[$storage]['nom'], 'prix' => $prix];
    }
}

foreach ($selected_peripherals as $peri) {
    if (isset($peripheriques[$peri])) {
        $prix = $peripheriques[$peri]['prix'];
        $total += $prix;
        $details[] = ['item' => 'Périphérique: ' . $peripheriques[$peri]['nom'], 'prix' => $prix];
    }
}

if (!empty($selected_garantie) && isset($garanties[$selected_garantie])) {
    $prix = $garanties[$selected_garantie]['prix'];
    $total += $prix;
    $details[] = ['item' => 'Garantie: ' . $garanties[$selected_garantie]['nom'], 'prix' => $prix];
}

$sous_total = $total;
if ($applied_reduction > 0) {
    $reduction_montant = $total * ($applied_reduction / 100);
    $total = $total - $reduction_montant;
}
?>

<div class="row">
    <div class="col-lg-7">
        <!-- Formulaire de configuration -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-sliders-h"></i> Configurez votre panier</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <input type="hidden" name="action" value="add_to_cart">
                    
                    <!-- 1. Processeur (radio) -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="fas fa-microchip"></i> 1. Processeur
                        </label>
                        <?php foreach ($processeurs as $key => $proc): ?>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="processor" 
                                       value="<?php echo $key; ?>" id="proc_<?php echo $key; ?>"
                                       <?php echo $selected_processor === $key ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="proc_<?php echo $key; ?>">
                                    <?php echo $proc['nom']; ?> - <?php echo formatPrix($proc['prix']); ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- 2. RAM (checkbox) -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="fas fa-memory"></i> 2. RAM (plusieurs choix possibles)
                        </label>
                        <?php foreach ($ram_options as $key => $ram): ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="ram[]" 
                                       value="<?php echo $key; ?>" id="ram_<?php echo $key; ?>"
                                       <?php echo in_array($key, $selected_ram) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="ram_<?php echo $key; ?>">
                                    <?php echo $ram['nom']; ?> - <?php echo formatPrix($ram['prix']); ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- 3. Stockage (checkbox) -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="fas fa-hdd"></i> 3. Stockage (plusieurs choix possibles)
                        </label>
                        <?php foreach ($stockage_options as $key => $stock): ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="storage[]" 
                                       value="<?php echo $key; ?>" id="stock_<?php echo $key; ?>"
                                       <?php echo in_array($key, $selected_storage) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="stock_<?php echo $key; ?>">
                                    <?php echo $stock['nom']; ?> - <?php echo formatPrix($stock['prix']); ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- 4. Périphériques (checkbox) -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="fas fa-keyboard"></i> 4. Périphériques (plusieurs choix possibles)
                        </label>
                        <?php foreach ($peripheriques as $key => $peri): ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="peripherals[]" 
                                       value="<?php echo $key; ?>" id="peri_<?php echo $key; ?>"
                                       <?php echo in_array($key, $selected_peripherals) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="peri_<?php echo $key; ?>">
                                    <?php echo $peri['nom']; ?> - <?php echo formatPrix($peri['prix']); ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- 5. Garantie (select) -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="fas fa-shield-alt"></i> 5. Garantie
                        </label>
                        <select class="form-select" name="garantie">
                            <?php foreach ($garanties as $key => $gar): ?>
                                <option value="<?php echo $key; ?>" <?php echo $selected_garantie === $key ? 'selected' : ''; ?>>
                                    <?php echo $gar['nom']; ?> - <?php echo formatPrix($gar['prix']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-cart-plus"></i> Mettre à jour le panier
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-5">
        <!-- Récapitulatif du panier -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="fas fa-shopping-cart"></i> Mon Panier</h4>
            </div>
            <div class="card-body">
                <?php if (empty($details)): ?>
                    <p class="text-muted text-center">Votre panier est vide.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr><th>Article</th><th class="text-end">Prix</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($details as $item): ?>
                                    <tr>
                                        <td><?php echo e($item['item']); ?></td>
                                        <td class="text-end"><?php echo formatPrix($item['prix']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr class="table-secondary">
                                    <td><strong>Sous-total</strong></td>
                                    <td class="text-end"><strong><?php echo formatPrix($sous_total); ?></strong></td>
                                </tr>
                                <?php if ($applied_reduction > 0): ?>
                                    <tr class="table-warning">
                                        <td>Réduction (<?php echo $applied_reduction; ?>%)</td>
                                        <td class="text-end text-danger">-<?php echo formatPrix($reduction_montant); ?></td>
                                    </tr>
                                    <tr class="table-success">
                                        <td><strong>Total TTC</strong></td>
                                        <td class="text-end"><strong><?php echo formatPrix($total); ?></strong></td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Coupon -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0"><i class="fas fa-ticket-alt"></i> Code promo</h4>
            </div>
            <div class="card-body">
                <?php if ($coupon_code && $coupon_reduction > 0): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-gift"></i> Vous avez un coupon ! Code: <strong><?php echo $coupon_code; ?></strong> (-<?php echo $coupon_reduction; ?>%)
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <input type="hidden" name="action" value="apply_coupon">
                    <div class="input-group">
                        <input type="text" class="form-control" name="coupon_code" placeholder="Entrez votre code">
                        <button class="btn btn-outline-primary" type="submit">Appliquer</button>
                    </div>
                </form>
                
                <?php if (!empty($message_error)): ?>
                    <div class="alert alert-danger mt-2"><?php echo $message_error; ?></div>
                <?php endif; ?>
                <?php if (!empty($message_success)): ?>
                    <div class="alert alert-success mt-2"><?php echo $message_success; ?></div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="card shadow-sm">
            <div class="card-body">
                <form method="POST" action="" onsubmit="return confirm('Vider le panier ?');">
                    <input type="hidden" name="action" value="clear_cart">
                    <button type="submit" class="btn btn-danger w-100 mb-2">
                        <i class="fas fa-trash-alt"></i> Vider le panier
                    </button>
                </form>
                <a href="menu.php" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-arrow-left"></i> Continuer mes achats
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>