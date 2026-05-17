<footer class="footer-modern py-4 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3">
                <h6>Menu</h6>
                <ul class="list-unstyled mb-0">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="shop.php">Shop</a></li>
                    <li><a href="offers.php">Offers</a></li>
                    <li><a href="bundles.php">Bundles</a></li>
                    <li><a href="about.php">About Us</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6>All Collection</h6>
                <ul class="list-unstyled mb-0">
                    <?php if (!empty($clientCategories)) { ?>
                        <?php foreach ($clientCategories as $cat) { ?>
                            <li><a href="shop.php?category_id=<?php echo (int)$cat['CategoryID']; ?>"><?php echo htmlspecialchars($cat['Name']); ?></a></li>
                        <?php } ?>
                    <?php } else { ?>
                        <li>No categories yet</li>
                    <?php } ?>
                </ul>
            </div>
            <div class="col-md-3">
                <h6>Get In Touch</h6>
                <p class="mb-1"><i class="bi bi-envelope me-2"></i><?php echo isset($contactInfo['Email']) ? htmlspecialchars($contactInfo['Email']) : 'N/A'; ?></p>
                <p class="mb-0"><i class="bi bi-geo-alt me-2"></i><?php echo isset($contactInfo['Address']) ? htmlspecialchars($contactInfo['Address']) : 'N/A'; ?></p>
            </div>
            <div class="col-md-3">
                <h6>Social Media</h6>
                <p class="mb-2"><a href="<?php echo isset($contactInfo['Instagram']) ? htmlspecialchars($contactInfo['Instagram']) : '#'; ?>" target="_blank"><i class="bi bi-instagram me-2"></i>Instagram</a></p>
                <p class="mb-0"><a href="<?php echo isset($contactInfo['Facebook']) ? htmlspecialchars($contactInfo['Facebook']) : '#'; ?>" target="_blank"><i class="bi bi-facebook me-2"></i>Facebook</a></p>
            </div>
        </div>
    </div>
</footer>
