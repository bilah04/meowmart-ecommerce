<?php include('../includes/header.php'); ?>

<main class="product-details-page">
    <section class="product-details-section">
        <div class="product-details-image">
            <i class="bi bi-image"></i>
        </div>
        <div class="product-detail-info">
            <h1>Product Title</h1>

            <div class="product-detail-rating">
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star"></i>
                <span class="review-summary-text">(1 Review)</span>
            </div>
            <h2 class="detail-price">RM 0.00</h2>
            <p class="detail-description">
                This product is suitable for cats and helps support daily care, comfort, and happiness. More product description will be displayed here.
            </p>

            <div class="product-detail-actions">
                <a href="cart.php" class="add-cart-btn">Add To Cart</a>
                <a href="checkout.php" class="buy-now-btn">Buy Now</a>
            </div>
        </div>
    </section>

    <section class="similar-product-section">
        <h2>Similar Products</h2>

        <div class="similar-products-grid">
            <?php for ($i = 1; $i <=3; $i++): ?>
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
    </section>

    <section class="review-section">
        <h2>1 Review</h2>

        <div class="review-card">
            <div class="review-user">
                <i class="bi bi-person-circle review-avatar"></i>
                <div class="user-meta">
                    <h4>Ahmad</h4>
                    <p class="review-date">May 8, 2026</p>
                    <div class="user-given-stars">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star"></i>
                    </div>
                </div>
            </div>

            <p class="review-text">
                Good product and easy to order through the website. I would consider buying again from MeowMart.
            </p>
        </div>
    </section>
</main>

<?php include('../includes/footer.php'); ?>