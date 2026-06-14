<?php include('../includes/header.php');?>

<main class="meow-details-page">
    <section class="meow-details-section">
        <div class="meow-main-image">
            <i class="bi bi-image"></i>
        </div>

        <div class="meow-details-info">
            <div class="meow-title-row">
                <h1>Jojo</h1>
                <span class="meow-detail-gender male">
                    <i class="bi bi-gender-male"></i>
                </span>
            </div>

            <div class="meow-info-list">
                <p><strong>Age:</strong>13 Years (Senior)</p>
                <p><strong>Breed:</strong>Kucing Kampung</p>
                <p><strong>Color:</strong>Orange</p>
            </div>

            <p class="meow-description">
                Jojo is a friendly and playful senior cat that enjoys spending time with people. He loves treats, toys, and relaxing near windows.
            </p>
        </div>
    </section>

    <section class="meow-gallery-preview">
        <h2>More Photos</h2>

        <div class="meow-photo-grid">
            <?php for ($i = 1; $i <= 3; $i++): ?>
                <div class="photo-card">
                    <i class="bi bi-image"></i>
                </div>
            <?php endfor; ?>
        </div>
    </section>

    <section class="more-meow-section">
        <h2>More Meow</h2>

        <div class="meow-grid">
            <?php for ($i = 1; $i <= 3; $i++): ?>
                <div class="meow-card">
                    <div class="meow-image">
                        <i class="bi bi-image"></i>
                    </div>

                    <div class="meow-info">
                            <h4>Cat Name</h4>
                            <p>Age: 2 Years</p>
                            <p>Breed: British Shorthair</p>
                        <div class="meow-gender <?php echo ($i % 2 == 0) ? 'female' : 'male'; ?>">
                            <i class="bi <?php echo ($i % 2 == 0) ? 'bi-gender-female' : 'bi-gender-male'; ?>"></i>
                        </div>
                    </div>

                    <a href="meow-details.php?id=<?php echo $i; ?>" class="view-btn">
                        View Details
                    </a>
                </div>
            <?php endfor; ?>
        </div>
    </section>
</main>

<?php include('../includes/footer.php');?>