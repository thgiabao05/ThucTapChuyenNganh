<?php
// trangchu.php - DIRECT FIX
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// Xử lý đăng xuất
if (isset($_GET['logout'])) {
  session_destroy();
  header("Location: dangnhap.php");
  exit();
}
// Lấy thông tin user từ session
$user = $_SESSION['user'] ?? null;
$login_time = $_SESSION['login_time'] ?? null;

// Xử lý tìm kiếm
$search_query = $_GET['search'] ?? '';
$search_results = [];

if (!empty($search_query)) {
    // Giả lập kết quả tìm kiếm (thực tế sẽ query database)
    $all_products = [
        ['name' => 'Áo thun nam cổ tròn tay ngắn', 'price' => '129.000₫', 'category' => 'Đồ Nam'],
        ['name' => 'Áo len nam cổ tròn tay dài', 'price' => '249.000₫', 'category' => 'Đồ Nam'],
        ['name' => 'Áo polo nam tay ngắn', 'price' => '199.000₫', 'category' => 'Đồ Nam'],
        ['name' => 'Áo thun nữ cổ tròn tay ngắn', 'price' => '129.000₫', 'category' => 'Đồ Nữ'],
        ['name' => 'Áo len nữ tay dài', 'price' => '249.000₫', 'category' => 'Đồ Nữ'],
        ['name' => 'Chân váy nữ chữ A', 'price' => '199.000₫', 'category' => 'Đồ Nữ'],
        ['name' => 'Đầm bé gái tay ngắn', 'price' => '199.000₫', 'category' => 'Đồ Trẻ Em'],
        ['name' => 'Áo thun bé trai tay ngắn', 'price' => '99.000₫', 'category' => 'Đồ Trẻ Em'],
        ['name' => 'Áo thun bé gái tay dài', 'price' => '129.000₫', 'category' => 'Đồ Trẻ Em'],
    ];
    
    foreach ($all_products as $product) {
        if (stripos($product['name'], $search_query) !== false) {
            $search_results[] = $product;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>3 chàng lính ngự lâm - Trang Chủ</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <header>
      <div class="header-container">
        <div class="nav-links">
          <a href="trangchu.php" class="nav-link">Home</a>
          <span class="separator">|</span>
          <a href="#" class="nav-link">Đồ Nam</a>
          <span class="separator">|</span>
          <a href="#" class="nav-link">Đồ Nữ</a>
          <span class="separator">|</span>
          <a href="#" class="nav-link">Đồ Bé Trai</a>
          <span class="separator">|</span>
          <a href="#" class="nav-link">Đồ Bé Gái</a>
        </div>
        
        <div class="search-container">
          <form method="GET" action="">
            <div class="search-box">
              <span class="search-icon">🔍</span>
              <input type="text" name="search" placeholder="Tìm kiếm sản phẩm..." class="search-input" value="<?php echo htmlspecialchars($search_query); ?>">
              <button type="submit" class="search-btn">Tìm kiếm</button>
            </div>
          </form>
        </div>
        
        <div class="header-icons">
          <?php if ($user): ?>
            <span class="user-info">Xin chào, <?php echo htmlspecialchars($user); ?></span>
            <a href="?logout=1" class="icon-link" title="Đăng xuất">🚪</a>
          <?php else: ?>
            <a href="dangnhap.php" class="icon-link" title="Đăng nhập">👤</a>
          <?php endif; ?>
          <a href="#" class="icon-link" title="Yêu thích">❤️</a>
          <a href="#" class="icon-link" title="Giỏ hàng">🛒</a>
        </div>
      </div>
    </header>

    <?php if ($user): ?>
      <div class="welcome-message">
        <p>Chào mừng <strong><?php echo htmlspecialchars($user); ?></strong>! 
        <?php if ($login_time): ?>
          Bạn đã đăng nhập lúc <?php echo date('H:i:s d/m/Y', $login_time); ?>
        <?php endif; ?>
        </p>
      </div>
    <?php endif; ?>

    <?php if (!empty($search_results)): ?>
      <div class="container">
        <h2>Kết quả tìm kiếm cho "<?php echo htmlspecialchars($search_query); ?>" (<?php echo count($search_results); ?> sản phẩm)</h2>
        <div class="products">
          <?php foreach ($search_results as $product): ?>
            <div class="product-card">
              <img src="https://source.unsplash.com/300x400/?<?php echo urlencode($product['name']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
              <h3><?php echo htmlspecialchars($product['name']); ?></h3>
              <div class="price"><?php echo htmlspecialchars($product['price']); ?></div>
              <small><?php echo htmlspecialchars($product['category']); ?></small>
              <div class="mt-20">
                <button class="btn btn-primary" onclick="addToCart(<?php echo rand(1,100); ?>, '<?php echo htmlspecialchars($product['name']); ?>')">Thêm vào giỏ</button>
                <button class="btn btn-secondary" onclick="addToWishlist(<?php echo rand(1,100); ?>, '<?php echo htmlspecialchars($product['name']); ?>')">Yêu thích</button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="text-center mt-20">
          <a href="trangchu.php" class="btn btn-warning">← Quay lại trang chủ</a>
        </div>
      </div>
    <?php else: ?>

    <!-- Banner Section -->
    <section class="banner">
      <div class="banner-text">
        <h2>Xuân mới - Khoảnh khắc mới - Màu mới</h2>
        <a href="#" class="btn btn-primary">Xem ngay</a>
      </div>
      <img
        src="https://images.unsplash.com/photo-1520975910017-7f61b1d0e3f1?auto=format&fit=crop&w=1600&q=80"
        alt="Banner thời trang"
      />
    </section>

    <!-- Main Content -->
    <main class="container">
      <!-- Đồ Nam -->
      <section class="category">
        <h2>Đồ Nam</h2>
        <div class="products">
          <div class="product-card">
            <img src="https://source.unsplash.com/300x400/?men,tshirt" alt="Áo thun nam" />
            <h3>Áo thun nam cổ tròn tay ngắn</h3>
            <div class="price">129.000₫</div>
            <div class="mt-20">
              <button class="btn btn-primary" onclick="addToCart(1, 'Áo thun nam cổ tròn tay ngắn')">Thêm vào giỏ</button>
              <button class="btn btn-secondary" onclick="addToWishlist(1, 'Áo thun nam cổ tròn tay ngắn')">Yêu thích</button>
            </div>
          </div>
          <div class="product-card">
            <img src="https://source.unsplash.com/300x400/?men,sweater" alt="Áo len nam" />
            <h3>Áo len nam cổ tròn tay dài</h3>
            <div class="price">249.000₫</div>
            <div class="mt-20">
              <button class="btn btn-primary" onclick="addToCart(2, 'Áo len nam cổ tròn tay dài')">Thêm vào giỏ</button>
              <button class="btn btn-secondary" onclick="addToWishlist(2, 'Áo len nam cổ tròn tay dài')">Yêu thích</button>
            </div>
          </div>
          <div class="product-card">
            <img src="https://source.unsplash.com/300x400/?men,polo" alt="Áo polo nam" />
            <h3>Áo polo nam tay ngắn</h3>
            <div class="price">199.000₫</div>
            <div class="mt-20">
              <button class="btn btn-primary" onclick="addToCart(3, 'Áo polo nam tay ngắn')">Thêm vào giỏ</button>
              <button class="btn btn-secondary" onclick="addToWishlist(3, 'Áo polo nam tay ngắn')">Yêu thích</button>
            </div>
          </div>
        </div>
      </section>

      <!-- Đồ Nữ -->
      <section class="category">
        <h2>Đồ Nữ</h2>
        <div class="products">
          <div class="product-card">
            <img src="https://source.unsplash.com/300x400/?women,tshirt" alt="Áo thun nữ" />
            <h3>Áo thun nữ cổ tròn tay ngắn</h3>
            <div class="price">129.000₫</div>
            <div class="mt-20">
              <button class="btn btn-primary" onclick="addToCart(4, 'Áo thun nữ cổ tròn tay ngắn')">Thêm vào giỏ</button>
              <button class="btn btn-secondary" onclick="addToWishlist(4, 'Áo thun nữ cổ tròn tay ngắn')">Yêu thích</button>
            </div>
          </div>
          <div class="product-card">
            <img src="https://source.unsplash.com/300x400/?women,sweater" alt="Áo len nữ" />
            <h3>Áo len nữ tay dài</h3>
            <div class="price">249.000₫</div>
            <div class="mt-20">
              <button class="btn btn-primary" onclick="addToCart(5, 'Áo len nữ tay dài')">Thêm vào giỏ</button>
              <button class="btn btn-secondary" onclick="addToWishlist(5, 'Áo len nữ tay dài')">Yêu thích</button>
            </div>
          </div>
          <div class="product-card">
            <img src="https://source.unsplash.com/300x400/?women,skirt" alt="Chân váy nữ" />
            <h3>Chân váy nữ chữ A</h3>
            <div class="price">199.000₫</div>
            <div class="mt-20">
              <button class="btn btn-primary" onclick="addToCart(6, 'Chân váy nữ chữ A')">Thêm vào giỏ</button>
              <button class="btn btn-secondary" onclick="addToWishlist(6, 'Chân váy nữ chữ A')">Yêu thích</button>
            </div>
          </div>
        </div>
      </section>

      <!-- Đồ Trẻ Em -->
      <section class="category">
        <h2>Đồ Trẻ Em</h2>
        <div class="products">
          <div class="product-card">
            <img src="https://source.unsplash.com/300x400/?kids,dress" alt="Đầm bé gái" />
            <h3>Đầm bé gái tay ngắn</h3>
            <div class="price">199.000₫</div>
            <div class="mt-20">
              <button class="btn btn-primary" onclick="addToCart(7, 'Đầm bé gái tay ngắn')">Thêm vào giỏ</button>
              <button class="btn btn-secondary" onclick="addToWishlist(7, 'Đầm bé gái tay ngắn')">Yêu thích</button>
            </div>
          </div>
          <div class="product-card">
            <img src="https://source.unsplash.com/300x400/?kids,tshirt" alt="Áo thun bé trai" />
            <h3>Áo thun bé trai tay ngắn</h3>
            <div class="price">99.000₫</div>
            <div class="mt-20">
              <button class="btn btn-primary" onclick="addToCart(8, 'Áo thun bé trai tay ngắn')">Thêm vào giỏ</button>
              <button class="btn btn-secondary" onclick="addToWishlist(8, 'Áo thun bé trai tay ngắn')">Yêu thích</button>
            </div>
          </div>
          <div class="product-card">
            <img src="https://source.unsplash.com/300x400/?kids,longsleeve" alt="Áo thun bé gái tay dài" />
            <h3>Áo thun bé gái tay dài</h3>
            <div class="price">129.000₫</div>
            <div class="mt-20">
              <button class="btn btn-primary" onclick="addToCart(9, 'Áo thun bé gái tay dài')">Thêm vào giỏ</button>
              <button class="btn btn-secondary" onclick="addToWishlist(9, 'Áo thun bé gái tay dài')">Yêu thích</button>
            </div>
          </div>
        </div>
      </section>

      <!-- Xem thêm -->
      <div class="text-center mt-20">
        <button class="btn btn-primary" onclick="loadMore()">Xem Thêm Sản Phẩm</button>
      </div>
    </main>

    <?php endif; ?>

    <!-- Footer -->
    <footer>
      <div>
        <h3>VỀ CHÚNG TÔI</h3>
        <p>
          3 chàng lính ngự lâm là thương hiệu thời trang dành cho mọi lứa tuổi,
          mang đến phong cách hiện đại và năng động.
        </p>
      </div>
      <div>
        <h3>DANH MỤC</h3>
        <p>Đồ Nam, Đồ Nữ, Đồ Trẻ Em, Khuyến Mãi</p>
      </div>
      <div>
        <h3>THÔNG TIN LIÊN HỆ</h3>
        <p>
          Email: support@vettins.vn<br />Hotline: 1900 1234<br />Địa chỉ: TP. Hồ
          Chí Minh
        </p>
      </div>
    </footer>

    <!-- JavaScript Configuration -->
    <?php include 'config-js.php'; ?>
    <script src="scripts.js"></script>
  </body>
</html>