<?php include('../includes/header.php'); ?>

<main class="shop-page">

    <section class="category-section">
        <h2>Shop by Category</h2>

        <div class="category-list">
            <div class="category-card">Food</div>
            <div class="category-card">Toys</div>
            <div class="category-card">Accessories</div>
            <div class="category-card">Health Care</div>
        </div>
    </section>

    <section class="shop-container">
            <aside class="filter-sidebar">
                <h3>Product Type</h3>
                <h4>Food</h4>
                <h4>Accessories</h4>
            </aside>

        <section class="product-list">
            <?php for ($i = 1; $i <= 12; $i++): ?>
                <div class="product-card">                
                        <div class="product-image">Product Image</div>
                        <h4>Product Name</h4>
                        <p>RM 0.00</p>
                        <p>★★★★☆ (10)</p>
                        <a href="product-details.php" class="view-btn">View Product</a>
                    </div>
            <?php endfor; ?>
        </section>
    </section>
</main>

<?php include('../includes/footer.php'); ?>