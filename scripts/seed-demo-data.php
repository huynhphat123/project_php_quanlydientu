<?php
// Seed demo data: 5 categories + sample products
// Open in browser: http://localhost/manager_clothes/scripts/seed-demo-data.php

require_once __DIR__ . '/../files/functions.php';
require_admin();

if (php_sapi_name() !== 'cli') {
    echo "<pre>";
}

echo "Creating demo categories and products...\n\n";

$categories = [
    ['name' => 'Laptop', 'description' => 'Máy tính xách tay cao cấp'],
    ['name' => 'Điện Thoại', 'description' => 'Điện thoại di động và smartphone'],
    ['name' => 'Phụ Kiện', 'description' => 'Phụ kiện điện tử'],
    ['name' => 'Đồng Hồ', 'description' => 'Đồng hồ thông minh và cơ học'],
    ['name' => 'Quần Áo', 'description' => 'Thời trang và quần áo'],
];

$cat_ids = [];

// Create categories
foreach ($categories as $cat) {
    $cat['photo'] = ''; // empty for now
    if (db_insert('categories', $cat)) {
        global $conn;
        $cat_ids[] = $conn->insert_id;
        echo "✓ Created category: " . $cat['name'] . "\n";
    } else {
        echo "✗ Failed to create category: " . $cat['name'] . "\n";
    }
}

echo "\n";

// Sample products per category
$products = [
    // Laptops
    [
        'name' => 'MacBook Pro 16" M2',
        'description' => 'Laptop cao cấp với chip M2, 16GB RAM, 512GB SSD',
        'buying_price' => 25000000,
        'price' => 35000000,
        'photos' => json_encode([
            ['src' => 'img/products/laptop1.jpg', 'thumb' => 'img/products/laptop1.jpg']
        ]),
        'category_id' => $cat_ids[0] ?? 1,
        'user_id' => $_SESSION['user']['id'] ?? 1,
    ],
    [
        'name' => 'Dell XPS 15',
        'description' => 'Laptop gaming mạnh mẽ với RTX 3070, i9-12900H',
        'buying_price' => 20000000,
        'price' => 28000000,
        'photos' => json_encode([
            ['src' => 'img/products/laptop2.jpg', 'thumb' => 'img/products/laptop2.jpg']
        ]),
        'category_id' => $cat_ids[0] ?? 1,
        'user_id' => $_SESSION['user']['id'] ?? 1,
    ],
    [
        'name' => 'ASUS VivoBook 14',
        'description' => 'Laptop nhẹ, mỏng, pin trâu, giá rẻ',
        'buying_price' => 8000000,
        'price' => 12000000,
        'photos' => json_encode([
            ['src' => 'img/products/laptop3.jpg', 'thumb' => 'img/products/laptop3.jpg']
        ]),
        'category_id' => $cat_ids[0] ?? 1,
        'user_id' => $_SESSION['user']['id'] ?? 1,
    ],
    // Phones
    [
        'name' => 'iPhone 14 Pro Max',
        'description' => 'Điện thoại flagship Apple, 256GB, màu đen',
        'buying_price' => 18000000,
        'price' => 26000000,
        'photos' => json_encode([
            ['src' => 'img/products/phone1.jpg', 'thumb' => 'img/products/phone1.jpg']
        ]),
        'category_id' => $cat_ids[1] ?? 2,
        'user_id' => $_SESSION['user']['id'] ?? 1,
    ],
    [
        'name' => 'Samsung Galaxy S23 Ultra',
        'description' => 'Điện thoại Android cao cấp, 256GB, 12GB RAM',
        'buying_price' => 16000000,
        'price' => 23000000,
        'photos' => json_encode([
            ['src' => 'img/products/phone2.jpg', 'thumb' => 'img/products/phone2.jpg']
        ]),
        'category_id' => $cat_ids[1] ?? 2,
        'user_id' => $_SESSION['user']['id'] ?? 1,
    ],
    [
        'name' => 'Xiaomi 13 Pro',
        'description' => 'Điện thoại cao cấp giá hợp lý, camera Leica',
        'buying_price' => 10000000,
        'price' => 15000000,
        'photos' => json_encode([
            ['src' => 'img/products/phone3.jpg', 'thumb' => 'img/products/phone3.jpg']
        ]),
        'category_id' => $cat_ids[1] ?? 2,
        'user_id' => $_SESSION['user']['id'] ?? 1,
    ],
    // Accessories
    [
        'name' => 'AirPods Pro 2',
        'description' => 'Tai nghe không dây chống ồn chủ động',
        'buying_price' => 3500000,
        'price' => 5500000,
        'photos' => json_encode([
            ['src' => 'img/products/acc1.jpg', 'thumb' => 'img/products/acc1.jpg']
        ]),
        'category_id' => $cat_ids[2] ?? 3,
        'user_id' => $_SESSION['user']['id'] ?? 1,
    ],
    [
        'name' => 'Samsung 27" 4K Monitor',
        'description' => 'Màn hình 4K 27 inch, 60Hz, HDR',
        'buying_price' => 4000000,
        'price' => 6500000,
        'photos' => json_encode([
            ['src' => 'img/products/acc2.jpg', 'thumb' => 'img/products/acc2.jpg']
        ]),
        'category_id' => $cat_ids[2] ?? 3,
        'user_id' => $_SESSION['user']['id'] ?? 1,
    ],
    [
        'name' => 'Logitech MX Master 3S',
        'description' => 'Chuột không dây chuyên nghiệp',
        'buying_price' => 1500000,
        'price' => 2200000,
        'photos' => json_encode([
            ['src' => 'img/products/acc3.jpg', 'thumb' => 'img/products/acc3.jpg']
        ]),
        'category_id' => $cat_ids[2] ?? 3,
        'user_id' => $_SESSION['user']['id'] ?? 1,
    ],
    // Watches
    [
        'name' => 'Apple Watch Series 8',
        'description' => 'Đồng hồ thông minh, theo dõi sức khỏe',
        'buying_price' => 5000000,
        'price' => 8000000,
        'photos' => json_encode([
            ['src' => 'img/products/watch1.jpg', 'thumb' => 'img/products/watch1.jpg']
        ]),
        'category_id' => $cat_ids[3] ?? 4,
        'user_id' => $_SESSION['user']['id'] ?? 1,
    ],
    [
        'name' => 'Samsung Galaxy Watch 5',
        'description' => 'Đồng hồ thông minh Android, pin 40 giờ',
        'buying_price' => 3000000,
        'price' => 5000000,
        'photos' => json_encode([
            ['src' => 'img/products/watch2.jpg', 'thumb' => 'img/products/watch2.jpg']
        ]),
        'category_id' => $cat_ids[3] ?? 4,
        'user_id' => $_SESSION['user']['id'] ?? 1,
    ],
    [
        'name' => 'Garmin Fenix 7',
        'description' => 'Đồng hồ thể thao chuyên nghiệp',
        'buying_price' => 4500000,
        'price' => 7000000,
        'photos' => json_encode([
            ['src' => 'img/products/watch3.jpg', 'thumb' => 'img/products/watch3.jpg']
        ]),
        'category_id' => $cat_ids[3] ?? 4,
        'user_id' => $_SESSION['user']['id'] ?? 1,
    ],
    // Clothes
    [
        'name' => 'Áo Thun Cotton Premium',
        'description' => 'Áo thun nam 100% cotton thoáng mát',
        'buying_price' => 150000,
        'price' => 299000,
        'photos' => json_encode([
            ['src' => 'img/products/cloth1.jpg', 'thumb' => 'img/products/cloth1.jpg']
        ]),
        'category_id' => $cat_ids[4] ?? 5,
        'user_id' => $_SESSION['user']['id'] ?? 1,
    ],
    [
        'name' => 'Quần Jean Slim Fit',
        'description' => 'Quần jean nam co giãn, phong cách hiện đại',
        'buying_price' => 250000,
        'price' => 499000,
        'photos' => json_encode([
            ['src' => 'img/products/cloth2.jpg', 'thumb' => 'img/products/cloth2.jpg']
        ]),
        'category_id' => $cat_ids[4] ?? 5,
        'user_id' => $_SESSION['user']['id'] ?? 1,
    ],
    [
        'name' => 'Áo Khoác Bomber',
        'description' => 'Áo khoác unisex thời trang, chất lượng cao',
        'buying_price' => 400000,
        'price' => 799000,
        'photos' => json_encode([
            ['src' => 'img/products/cloth3.jpg', 'thumb' => 'img/products/cloth3.jpg']
        ]),
        'category_id' => $cat_ids[4] ?? 5,
        'user_id' => $_SESSION['user']['id'] ?? 1,
    ],
];

// Insert products
$count = 0;
foreach ($products as $pro) {
    if (db_insert('products', $pro)) {
        echo "✓ Created product: " . $pro['name'] . "\n";
        $count++;
    } else {
        echo "✗ Failed to create product: " . $pro['name'] . "\n";
    }
}

echo "\n✓ Demo data created successfully!\n";
echo "Total: " . count($cat_ids) . " categories, " . $count . " products\n";
echo "\nNext step: Go to Admin > Products to see the new products.\n";
echo "Note: Images are placeholders. Upload real images via admin panel.\n";

if (php_sapi_name() !== 'cli') {
    echo "</pre>";
}

?>
