<?php 
// 1. Only include the header ONCE
include("header.php"); 

// 2. Fetch products for the grid
$products = $conn->query("SELECT * FROM products LIMIT 6");
?>

<div class="hero-container">
    <div class="slider" id="main-slider">
        <div class="slide active" id="slide-1" style="background: #1a2a4a;">
            <div class="slide-content">
                <h1>Elite Gaming Desktops</h1>
                <p>Power your play with the SIGH Omega Series.</p>
                <a href="pages/categories.php" class="btn">Shop Desktops</a>
            </div>
        </div>
        <div class="slide" id="slide-2" style="background: #2c3e50;">
            <div class="slide-content">
                <h1>Pro-Stream Laptops</h1>
                <p>Work and play from anywhere with zero compromise.</p>
                <a href="pages/categories.php" class="btn">View Laptops</a>
            </div>
        </div>
        <div class="slide" id="slide-3" style="background: #1e3a8a;">
            <div class="slide-content">
                <h1>Next-Gen Accessories</h1>
                <p>Precision control for professional and gaming use.</p>
                <a href="pages/categories.php" class="btn">Browse Gear</a>
            </div>
        </div>
    </div>
    
    <button class="slider-arrow prev" onclick="moveSlide(-1)">&#10094;</button>
    <button class="slider-arrow next" onclick="moveSlide(1)">&#10095;</button>
</div>

<h2 style="margin-top: 40px; text-align: center;">Browse by Category</h2>
<div class="category-nav-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px; margin-top: 20px;">
    
    <a href="pages/category_view.php?id=1" class="category-btn">
        <i class="fas fa-desktop"></i>
        <span>Desktop PCs</span>
    </a>

    <a href="pages/category_view.php?id=2" class="category-btn">
        <i class="fas fa-laptop"></i>
        <span>Laptops</span>
    </a>

    <a href="pages/category_view.php?id=3" class="category-btn">
        <i class="fas fa-tools"></i>
        <span>Components</span>
    </a>

    <a href="pages/category_view.php?id=4" class="category-btn">
        <i class="fas fa-keyboard"></i>
        <span>Peripherals</span>
    </a>

    <a href="pages/category_view.php?id=5" class="category-btn">
        <i class="fas fa-gamepad"></i>
        <span>Gaming Gear</span>
    </a>

</div>

<script>
let currentSlide = 0;
const slides = document.querySelectorAll('.slide');

function showSlide(index) {
    // Loop back to start or end
    if (index >= slides.length) currentSlide = 0;
    else if (index < 0) currentSlide = slides.length - 1;
    else currentSlide = index;

    // Remove active class from all and add to current
    slides.forEach(slide => slide.classList.remove('active'));
    slides[currentSlide].classList.add('active');
}

function moveSlide(step) {
    showSlide(currentSlide + step);
}

// Optional: Auto-rotate every 7 seconds, but stops if user clicks
let autoScroll = setInterval(() => moveSlide(1), 7000);

document.querySelector('.hero-container').addEventListener('mouseenter', () => clearInterval(autoScroll));
</script>

<?php include("footer.php"); ?>