<?php include 'includes/header.php'; ?>

<section class="hero-banner">
    <h1>Crafted Roasting, Pure Comfort.</h1>
    <p>From single-origin velvety espressos to 18-hour Kyoto cold brews—freshly brewed and delivered to your doorstep.</p>
    <div class="search-box">
        <input type="text" id="coffeeSearch" placeholder="Search espresso, iced latte, cold brew, beans...">
    </div>
</section>

<!-- Sticky Category Navigation -->
<div class="category-bar">
    <?php
    $cat_query = mysqli_query($conn, "SELECT * FROM categories");
    $categories = [];
    while ($cat = mysqli_fetch_assoc($cat_query)) {
        $categories[] = $cat;
        echo '<a href="#' . htmlspecialchars($cat['slug']) . '" class="cat-pill">' . htmlspecialchars($cat['name']) . '</a>';
    }
    ?>
</div>

<div class="container">
    <?php foreach ($categories as $cat): ?>
        <section class="category-section" id="<?= htmlspecialchars($cat['slug']) ?>">
            <h2 class="category-title"><?= htmlspecialchars($cat['name']) ?></h2>
            <div class="product-grid">
                <?php
                $cid = (int)$cat['id'];
                $prod_query = mysqli_query($conn, "SELECT * FROM products WHERE category_id = $cid");
                while ($prod = mysqli_fetch_assoc($prod_query)):
                ?>
                    <div class="product-card" data-id="<?= (int)$prod['id'] ?>">
                        <button type="button" class="product-preview" aria-label="View details for <?= htmlspecialchars($prod['name'], ENT_QUOTES, 'UTF-8') ?>">
                            <img src="<?= htmlspecialchars($prod['image_url'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($prod['name'], ENT_QUOTES, 'UTF-8') ?>" class="product-img">
                            <span class="product-view-hint">View details</span>
                        </button>
                        <div class="product-body">
                            <div>
                                <button type="button" class="product-title product-title-trigger"><?= htmlspecialchars($prod['name']) ?></button>
                                <p class="product-desc"><?= htmlspecialchars($prod['description']) ?></p>
                            </div>
                            <div class="product-footer">
                                <span class="product-price">Rs. <?= number_format($prod['price']) ?></span>
                                <button class="btn-add-cart" data-id="<?= $prod['id'] ?>">+ Add</button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </section>
    <?php endforeach; ?>
</div>

<dialog class="product-modal" id="productModal" aria-labelledby="productModalTitle">
    <div class="product-modal-content">
        <button type="button" class="product-modal-close" aria-label="Close product details">&times;</button>
        <img class="product-modal-image" id="productModalImage" src="" alt="">
        <div class="product-modal-info">
            <p class="product-modal-eyebrow">VINTERA COFFEE</p>
            <h2 id="productModalTitle"></h2>
            <p class="product-modal-description" id="productModalDescription"></p>
            <strong class="product-modal-price" id="productModalPrice"></strong>
            <button type="button" class="btn-primary btn-add-cart" id="productModalAdd">Add to bag</button>
        </div>
    </div>
</dialog>

<?php include 'includes/footer.php'; ?>