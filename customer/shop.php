<?php 
include('../includes/header.php'); 

$current_category = isset($_GET['category']) ? $_GET['category'] : '';
?>

<main class="shop-page">

    <?php if ($current_category == ''): ?>
        <section class="category-section">
            <h2>Shop by Category</h2>
            <div class="category-list">
                <a href="shop.php?category=Food" class="category-card">Food</a>
                <a href="shop.php?category=Toys" class="category-card">Toys</a>
                <a href="shop.php?category=Accessories" class="category-card">Accessories</a>
                <a href="shop.php?category=Litter" class="category-card">Litter</a>
                <a href="shop.php?category=Supplements" class="category-card">Supplements</a>
            </div>
        </section>

        <section class="product-list-full">
            <?php for ($i = 1; $i <= 12; $i++): ?>
                <div class="product-card">
                    <div class="product-image">Product Image</div>
                    <h4>Product Name</h4>
                    <p class="product-price">RM 0.00</p>
                    <div class="product-rating">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star"></i>
                        <span class="review-count">(10)</span>
                    </div>
                    <a href="product-details.php?id=<?php echo $i; ?>" class="view-btn">View Product</a>
                </div>
            <?php endfor; ?>
        </section>

        <?php else: ?>
            <div class="category-header-banner">
                <h1><?php echo strtoupper(htmlspecialchars($current_category)); ?></h1>
            </div>
            <section class="shop-container">
                <aside class="filter-sidebar">
                    <div class="filter-group">
                        <h3>Product Type</h3>
                        <p class="sidebar-subcategory-title"><?php echo htmlspecialchars($current_category); ?></p>
                        <label><input type="checkbox"> Dry Food <?php echo htmlspecialchars($current_category); ?></label>
                        <label><input type="checkbox"> Wet Food <?php echo htmlspecialchars($current_category); ?></label>
                        <label><input type="checkbox"> Treats </label>
                    </div>
                    <div class="filter-group">
                        <h3>Other Categories</h3>
                        <div class="sidebar-category-buttons">
                            <?php 
                            $categories = ['Food', 'Toys', 'Accessories', 'Litter', 'Supplements'];
                            foreach ($categories as $cat) {
                                if ($cat !== $current_category) {
                                    echo "<a href='shop.php?category=$cat' class='sidebar-cat-btn'>$cat</a>";
                                }
                            }
                            ?>
                        </div>
                    </div>
                </aside>
                
                <section class="product-list">
                    <?php for ($i = 1; $i <=9; $i++): ?>
                        <div class="product-card">
                            <div class="product-image">Product Image</div>
                            <h4><?php echo htmlspecialchars($current_category); ?> Item <?php echo $i; ?></h4>
                            <p class="product-price">RM 0.00</p>
                            <div class="product-rating">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star"></i>
                                <span class="review-count">(10)</span>
                            </div>
                            <a href="product-details.php?id=<?php echo $i; ?>" class="view-btn">View Product</a>
                        </div>
                    <?php endfor; ?>
                </section>
            </section>
        <?php endif; ?>
    </main>
<?php
include('../includes/footer.php');
?>