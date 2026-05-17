<?php
require_once('class/client.class.php');
$client = new clientData();
$clientCategories = $client->getCategories();
$contactInfo = $client->getLatestContact();
$pageTitle = 'About Us - Digital Hub';
?>
<?php include('common/head.php'); ?>
<body>
<?php include('common/navbar.php'); ?>
<main class="container py-4">
    <h2 class="section-title">About Us</h2>
    <div class="about-box">
        <div class="row g-4 align-items-center">
            <div class="col-md-5">
                <img class="w-100 rounded-3" style="height:280px;object-fit:cover;" src="<?php echo !empty($contactInfo['AboutImage']) ? '../Admin/assets/img/' . htmlspecialchars($contactInfo['AboutImage']) : 'https://via.placeholder.com/500x320/eaf5ff/2e4f73?text=About+Us'; ?>" alt="About us">
            </div>
            <div class="col-md-7">
                <p><?php echo !empty($contactInfo['About']) ? nl2br(htmlspecialchars($contactInfo['About'])) : 'Welcome to our ecommerce store.'; ?></p>
                <hr>
                <p class="mb-1"><strong>Phone:</strong> <?php echo isset($contactInfo['CallUs']) ? htmlspecialchars($contactInfo['CallUs']) : 'N/A'; ?></p>
                <p class="mb-1"><strong>Email:</strong> <?php echo isset($contactInfo['Email']) ? htmlspecialchars($contactInfo['Email']) : 'N/A'; ?></p>
                <p class="mb-1"><strong>Address:</strong> <?php echo isset($contactInfo['Address']) ? htmlspecialchars($contactInfo['Address']) : 'N/A'; ?></p>
                <p class="mb-0"><strong>Shipping:</strong> $<?php echo isset($contactInfo['Shipping']) ? number_format((float)$contactInfo['Shipping'], 2) : '0.00'; ?></p>
            </div>
        </div>
    </div>
</main>
<?php include('common/footer.php'); ?>
<?php include('common/script.php'); ?>
</body>
</html>
