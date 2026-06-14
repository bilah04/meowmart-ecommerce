<?php include('../includes/header.php'); ?>

<main class="home-page">
    <section class="hero-section">
        <div class="hero-content">
            <p class="hero-tagline">Your Cat, Our Passion</p>
            <h1>MeowMart</h1>
            <p class="hero-description">Everything your furry companion needs to thrive, curated with love and delivered right to your doorstep.</p>
            <a href="shop.php" class="shop-now-btn">Shop Now</a>
        </div>
        
        <div class="hero-image">
            <div class="hero-img-placeholder">
                <i class="bi bi-images" style="font-size: 32px; color: #e76f51;"></i>
            </div>
        </div>
    </section>

    <section class="promo-section">
        <div class="promo-images">
            <div class="promo-img-placeholder">
                <i class="bi bi-images" style="font-size: 32px; color: #aaaaaa;"></i>
                <span>Promo Asset 1</span>
            </div>
            <div class="promo-img-placeholder">
                <i class="bi bi-images" style="font-size: 32px; color: #aaaaaa;"></i>
                <span>Promo Asset 2</span>
            </div>
        </div>
        <div class="promo-content">
            <h2>Everything for Your Cat</h2>
            <p>
            MeowMart provides a variety of cat products including food, toys,
            accessories, and health care items. Our goal is to make cat shopping
            easier, faster, and more convenient for cat owners.
            </p>
        </div>
    </section>

    <section class="home-category-section">
        <h2>Shop by Category</h2>
        <div class="home-category-list">
            <a href="shop.php?category=Food" class="home-category-card">Food</a>
            <a href="shop.php?category=Toys" class="home-category-card">Toys</a>
            <a href="shop.php?category=Accessories" class="home-category-card">Accessories</a>
            <a href="shop.php?category=Supplements" class="home-category-card">Supplements</a>
        </div>
    </section>

    <section class="featured-product-section">
            <h2>Meow Products</h2>
            <div class="home-product-grid">
                <?php for ($i = 1; $i <= 6; $i++): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <i class="bi bi-image"></i>
                        </div>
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
            </div>
            <div class="see-more">
                <a href="shop.php" class="see-more-btn">See More</a>
            </div>
    </section>

    <section class="home-meow-section">
        <h2>Meow Gallery</h2>

        <div class="meow-grid">
            <?php for ($i = 1; $i <= 3; $i++): ?>
                <div class="meow-card">
                    <div class="meow-image">
                        <i class="bi bi-image"></i>
                    </div>
                    <div class="meow-info">
                        <h4>Cat Name</h4>
                        <p>Age: 1 Year</p>
                        <p>Breed: British Shorthair</p>
                        <div class="meow-gender
                            <?php echo ($i % 2 == 0) ? 'female' : 'male'; ?>">
                            <i class="bi <?php echo ($i % 2 ==0) ? 'bi-gender-female' : 'bi-gender-male'; ?>"></i>
                        </div>
                    </div>
                    <a href="meow-details.php?id=<?php echo $i; ?>" class="view-btn">View Details</a>
                </div>
            <?php endfor; ?>
        </div>
        <div class="see-more">
            <a href="meow.php" class="see-more-btn">See More</a>
        </div>
    </section>

</main>

<?php include('../includes/footer.php'); ?>