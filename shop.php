<?php
    require_once('files/header.php');
    
    // Xử lý sắp xếp
    $sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
    $where_clause = ' 1 ';
    
    switch($sort) {
        case 'price_low':
            $order = ' ORDER BY price ASC ';
            break;
        case 'price_high':
            $order = ' ORDER BY price DESC ';
            break;
        case 'name':
            $order = ' ORDER BY name ASC ';
            break;
        case 'newest':
        default:
            $order = ' ORDER BY id DESC ';
            break;
    }
    
    // Xử lý tìm kiếm
    if(isset($_GET['search']) && !empty($_GET['search'])) {
        global $conn;
        $search = $conn->real_escape_string('%' . $_GET['search'] . '%');
        $where_clause .= ' AND name LIKE "' . $search . '" ';
    }
    
    // Filter by category id or name if provided (from header links)
    $page_title = 'Sản phẩm';
    global $conn;
    if (isset($_GET['category_id']) && !empty($_GET['category_id'])) {
        $cat_id = (int)$_GET['category_id'];
        $where_clause .= " AND category_id = $cat_id ";
        $cat_rows = db_select('categories', "id = $cat_id");
        if (!empty($cat_rows)) {
            $page_title = htmlspecialchars($cat_rows[0]['name']);
        }
    } elseif (isset($_GET['category']) && !empty($_GET['category'])) {
        $cat_raw = $_GET['category'];
        $cat_safe = $conn->real_escape_string($cat_raw);
        $cat_rows = db_select('categories', "name LIKE '%" . $cat_safe . "%'");
        if (!empty($cat_rows)) {
            $cat_id = (int)$cat_rows[0]['id'];
            $where_clause .= " AND category_id = $cat_id ";
            $page_title = htmlspecialchars($cat_rows[0]['name']);
        } else {
            // If no matching category, use raw param as title
            $page_title = htmlspecialchars($cat_raw);
        }
    }

    $products = db_select('products', $where_clause . $order);
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0"><?= htmlspecialchars($page_title) ?></h1>
    </div>
    
    <!-- Filter and Sort Bar -->
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
                        <form method="GET" class="d-flex gap-2">
                                <input type="text" name="search" class="form-control" placeholder="Tìm kiếm sản phẩm..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                                <?php if (isset($_GET['category_id'])): ?>
                                    <input type="hidden" name="category_id" value="<?= intval($_GET['category_id']) ?>">
                                <?php elseif (isset($_GET['category'])): ?>
                                    <input type="hidden" name="category" value="<?= htmlspecialchars($_GET['category']) ?>">
                                <?php endif; ?>
                <button type="submit" class="btn btn-primary">Tìm</button>
                <?php
                    $clear_url = 'shop.php';
                    if (isset($_GET['category_id']) && $_GET['category_id'] !== '') {
                        $clear_url .= '?category_id=' . intval($_GET['category_id']);
                    } elseif (isset($_GET['category']) && $_GET['category'] !== '') {
                        $clear_url .= '?category=' . rawurlencode($_GET['category']);
                    }
                ?>
                <a href="<?= htmlspecialchars($clear_url) ?>" class="btn btn-secondary">Xóa</a>
            </form>
        </div>
        
    </div>
    
    <!-- Products grid-->
    <?php if(count($products) > 0): ?>
    <div class="row">
        <?php
            foreach($products as $key => $pro) { 
                echo product_item_1($pro);
            } 
        ?>
    </div>
    <?php else: ?>
    <div class="alert alert-info" role="alert">
        Không tìm thấy sản phẩm nào.
    </div>
    <?php endif; ?>
</div>





















<?php
    require_once('files/footer.php');
?>


