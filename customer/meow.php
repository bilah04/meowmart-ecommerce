<?php include('../includes/header.php'); ?>

<main class="meow-page">
    <section class="meow-gallery-section">
        <h1 class="meow-title">Meow Gallery</h1>
        <div class="meow-grid">
            <?php for ($i = 1; $i <= 9; $i++):?>
                <div class="meow-card">
                    <div class="meow-image">
                        <i class="bi bi-image"></i>
                    </div>
                    <div class="meow-info">
                            <h4>Cat Name</h4>
                            <p>Age: 2 Years</p>
                            <p>Breed: British Shorthair</p>
                        <div class="meow-gender <?php echo ($i % 2 ==0) ? 'female' : 'male'; ?>">
                            <i class="bi <?php echo ($i % 2 ==0) ? 'bi-gender-female' : 'bi-gender-male'; ?>"></i>
                        </div>
                    </div>
                    <a href="meow-details.php?id=<?php echo $i; ?>" class="view-btn">View Details</a>
                </div>
            <?php endfor; ?>
        </div>
            
    </section>
</main>

<?php include('../includes/footer.php'); ?>