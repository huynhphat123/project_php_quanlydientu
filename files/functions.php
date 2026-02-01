<?php
    date_default_timezone_set('Asia/Ho_Chi_Minh');
    require_once 'Zebra_Image.php';
    

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

define('BASE_URL', 'http://localhost/manager_clothes/');
$conn = new mysqli('localhost', 'root', '', 'manager_clothes');
if ($conn->connect_error) {
    die('Lỗi kết nối DB: ' . $conn->connect_error);
}

function fake_product_generator() {
   
    
    $names = [
     "Áo thun nam",
     "Quần jean nữ",
     "Đầm dạ hội", 
     "Áo sơ mi công sở", 
     "Váy ngắn trẻ trung"
     ];

     $desc = 'For 40 years, Gildan has been a trusted leader in the apparel industry, delivering high-quality and durability in every garment.';
    
     $photos = [];
    for($i = 1; $i < 20 ; $i++) {
        $pic['thumb'] = 'uploads/'. $i. ".jpg";
        $pic['src'] = 'uploads/'. $i. ".jpg";
        $photos[] = $pic;

    }

    $categories = [3,4];
    
    
    
     for($i = 0; $i < 20 ; $i++) {
        shuffle($names);
        shuffle($photos);
        shuffle($categories);
        $pro['name'] = $names[1];
        $pro['buying_price'] = rand(1000,50000);
        $pro['price'] = rand(1000,50000);
        $pro['description'] = $desc;
        $pro['photos'] = json_encode($photos);
        $pro['category_id'] = $categories[0];
        $pro['user_id'] = 1;
        db_insert('products',$pro);
        
        }
        
}
function get_product($id) {
    
    $sql = "SELECT * FROM products WHERE products.id = $id";
    global $conn;
    $data['pro'] = $conn->query($sql)->fetch_assoc();
    $data['cat'] = null;
    if($data['pro'] !=null) {
        $cat_id = $data['pro']['category_id'];
        $sql = "SELECT * FROM categories WHERE id = $cat_id";
        $data['cat'] = $conn->query($sql)->fetch_assoc();
    }    

    return $data;
    
}


function get_product_thumb($json) {
    $img = "assets/no_image.jpg";
    if($json == null) {
        return $img;
    }
    if(strlen($img) < 4) {
        return $img;
    }
    $objects = json_decode($json);
    if(empty($objects)) {
        return $img;
    }
    if(!isset($objects[0]->thumb)) {
        return $img;
    }
    return $objects[0]->thumb; 
}   

function get_product_photos($json) {

    $img['src'] = "assets/no_image.jpg";
    $img['thumb'] = "assets/no_image.jpg";
    $photos[] = $img;

    if($json == null) {
        return $photos;
    }
    if(strlen($json) < 4) {
        return $photos;
    }
    $_objects = json_decode($json);

    $objects = [];
     $i = 0;
    foreach($_objects as $key => $value) {
        if($i > 4) {
            break;
        }
        $i++;
        $objects[] = $value;
    }


    if(empty($objects)) {
        return $photos;
    }
     
    return $objects; 
    
}   


function db_select($table,$condition = null) {
    $sql = "SELECT * FROM $table";
    if($condition != null) {
        $sql .= " WHERE $condition ";
    }
    global $conn;
    $res =  $conn->query($sql);
    $rows = [];
    while($row = $res->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
    
}


function db_insert($table_name, $data)
{
    $sql = "INSERT INTO $table_name";

    $columns_names = "(";
    $columns_values = "(";

    $is_first = true;
    
    global $conn;

    foreach ($data as $key => $value) {

        if($is_first) {
            $is_first = false;
           
        } else {
            $columns_names .= ", ";
            $columns_values .= ", ";
        }
        $columns_names .= $key;
        $getType = gettype($value);
        if($getType == 'string') {
            $value = $conn->real_escape_string($value);
            $columns_values .= "'$value'";
        } else {
            $columns_values .= $value;
        }
        
    }
    $columns_names .= ")";
    $columns_values .= ")";
    $sql .= " " . $columns_names . " VALUES " . $columns_values;

    if($conn->query($sql) === TRUE) {
        return $conn->insert_id;
    } else {
        // Log chi tiết lỗi
        error_log("DB INSERT ERROR: " . $conn->error);
        error_log("SQL QUERY: " . $sql);
        return false;
    }
    
}

function db_update($table_name, $data, $condition)
{
    $sql = "UPDATE $table_name SET ";
    
    $is_first = true;
    global $conn;
    
    foreach ($data as $key => $value) {
        if (!$is_first) {
            $sql .= ", ";
        }
        $is_first = false;
        
        $getType = gettype($value);
        if ($getType == 'string') {
            $value = $conn->real_escape_string($value);
            $sql .= "$key = '$value'";
        } else {
            $sql .= "$key = $value";
        }
    }
    
    if ($condition) {
        $sql .= " WHERE $condition";
    }
    
    if ($conn->query($sql) === TRUE) {
        return true;
    } else {
        error_log("DB UPDATE ERROR: " . $conn->error);
        error_log("SQL QUERY: " . $sql);
        return false;
    }
}

function db_delete($table_name, $condition)
{
    $sql = "DELETE FROM $table_name";
    
    if ($condition) {
        $sql .= " WHERE $condition";
    }
    
    global $conn;
    
    if ($conn->query($sql) === TRUE) {
        return true;
    } else {
        error_log("DB DELETE ERROR: " . $conn->error);
        error_log("SQL QUERY: " . $sql);
        return false;
    }
}

function create_thumb($source, $target) {

    $image = new \stefangabos\Zebra_Image\Zebra_Image();
    $image-> auto_handle_exif_orientation = true;
    $image-> source_path = $source;
    $image-> target_path = $target;
    $image->preserve_aspect_ratio = true;
    $image->enlarge_smaller_images = true;
    $image->preserve_time = true;

    $image->jpeg_quality = get_jpeg_quanlity(filesize($image->source_path));

    $width = 1000;
    $height = 1000;
    if(!$image->resize($width, $height, ZEBRA_IMAGE_CROP_CENTER)) {
       echo "Lỗi tạo thumb: " . $image->error;
       return false;
    } else {
        return $image->target_path;
    }

}

function get_jpeg_quanlity($_size) {
    $size = ($_size / 1000000); // convert to MB

    $qt = 50;
    if($size > 5) {
        $qt = 10;
    } else if($size > 4) {
        $qt = 13;
    } else if($size > 2) {
        $qt = 15;
    } else if($size > 1) {
        $qt = 17;
    } else if($size > 0.8) {
        $qt = 50;
    } else if($size > 0.5) {
        $qt = 80;
    } else {
        $qt = 90;
    }
    return $qt;
}

function upload_images($files) {

    ini_set('memory_limit', '512M'); // tăng giới hạn bộ nhớ nếu cần thiết
    if($files == null || empty($files)) {
        return [];
    }
    
    $uploaded_images = array();

    
    foreach ($files as $file) {
       

        if( 
            isset($file['name']) &&
            isset($file['type']) &&
            isset($file['tmp_name']) &&
            isset($file['error']) &&
            isset($file['size'])
        ) {
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $file_name = time() . "-" . rand(100000,1000000) . "." . $ext;
                $destination = "uploads/" . $file_name;
                $thumb_destination = "uploads/thumb_" . $file_name;


                $res = move_uploaded_file($file['tmp_name'], $destination);
                if(!$res) {
                    continue;
                }

                $thumb_destination = create_thumb($destination, $thumb_destination);
                if($thumb_destination) {
                    $img['src'] = $destination;
                    $img['thumb'] = $thumb_destination;
                } else {
                    $img['src'] = $destination;
                    $img['thumb'] = '';
                    echo "Cảnh báo: Không tạo được thumb cho file " . $file_name;
                }
                $uploaded_images[] = $img;

         }

        }
        return $uploaded_images;
}

function url($path = "/")
{
    return BASE_URL . ltrim($path, '/');
}

function protected_area()
{
    if (!isset($_SESSION['user'])) {
        alert('warning', 'Truy cập trái phép, vui lòng đăng nhập trước khi tiếp tục.');
        header('Location: login.php');
        die();
    }
}

function is_admin()
{
    if (!isset($_SESSION['user'])) {
        return false;
    }
    // support either numeric or string role field
    if (isset($_SESSION['user']['role'])) {
        $role = $_SESSION['user']['role'];
        if ($role === 'admin' || $role === '1' || $role === 1) {
            return true;
        }
    }
    // legacy: no longer check user_type; prefer `role` column
    if (isset($_SESSION['user']['is_admin'])) {
        if ($_SESSION['user']['is_admin'] == 1) {
            return true;
        }
    }
    return false;
}

function require_admin()
{
    protected_area();
    if (!is_admin()) {
        alert('warning', 'Bạn không có quyền truy cập trang quản trị.');
        header('Location: account-orders.php');
        die();
    }
}

function logout()
{
    if (isset($_SESSION['user'])) {
        unset($_SESSION['user']);
    }
    alert('success', 'Đăng xuất thành công.');
    header('Location: login.php');
    die();
}

function is_logged_in()
{
    if (isset($_SESSION['user'])) {
        return true;
    } else {
        return false;
    }
}

function alert($type, $message)
{
    $_SESSION['alert']['type'] = $type;
    $_SESSION['alert']['message'] = $message;
}

function login_user($email, $password)
{

    global $conn;
    $sql = "SELECT * FROM users WHERE email='$email'";
    $res = $conn->query($sql);

    if ($res->num_rows < 1) {
        return false;
    }

    $row = $res->fetch_assoc();

    if (!password_verify($password, $row['password'])) {
        return false;
    }

    $_SESSION['user'] = $row;
    return true;
}
function text_input($data)
{

    $name = (isset($data['name'])) ? $data['name'] : '';
    $attributes = (isset($data['attributes'])) ? $data['attributes'] : '';

    $value = "";
    $error = "";
    $error_text = "";


    if (isset($_SESSION['form'])) {
        if (isset($_SESSION['form']['$value'])) {
            if (isset($_SESSION['form']['$value'][$name])) {
                $value = $_SESSION['form']['$value'][$name];
            }
        }
    }

    if (isset($_SESSION['form'])) {
        if (isset($_SESSION['form']['error'])) {
            if (isset($_SESSION['form']['error'][$name])) {
                $error = $_SESSION['form']['error'][$name];
                $error_text = '<div class="form-text text-danger">' . $error . '</div>';
            }
        }
    }
    $label = (isset($data['label'])) ? $data['label'] : $name;
    $value = (isset($data['value'])) ? $data['value'] : $value;
    $error = (isset($data['error'])) ? $data['error'] : $error;

    return
        '<label class="form-label" text-capitalize for="' . $name . '">' . $label . '</label>' .
        '<input name="' . $name . '" 
    value="' . $value . '" 
    class="form-control" 
    type="text" 
    id="' . $name . '" 
    placeholder="' . $label . '" ' . $attributes . '>'
        . $error_text;
}

function select_input($data, $options)
{

    $name = (isset($data['name'])) ? $data['name'] : '';
    $attributes = (isset($data['attributes'])) ? $data['attributes'] : '';

    $value = "";
    $error = "";
    $error_text = "";


    if (isset($_SESSION['form'])) {
        if (isset($_SESSION['form']['$value'])) {
            if (isset($_SESSION['form']['$value'][$name])) {
                $value = $_SESSION['form']['$value'][$name];
            }
        }
    }

    if (isset($_SESSION['form'])) {
        if (isset($_SESSION['form']['error'])) {
            if (isset($_SESSION['form']['error'][$name])) {
                $error = $_SESSION['form']['error'][$name];
                $error_text = '<div class="form-text text-danger">' . $error . '</div>';
            }
        }
    }
    $label = (isset($data['label'])) ? $data['label'] : $name;
    $value = (isset($data['value'])) ? $data['value'] : $value;
    $error = (isset($data['error'])) ? $data['error'] : $error;

    $select_option = "";
    foreach($options as $key => $opt_value) {
            $selected = "";
            if($key == $value) {
                $selected = "selected";
            }
            $select_option .= '<option value="' . $key . '" ' . $selected . '>' . $opt_value . '</option>';

    }

    $select_tag ='<select name="' . $name . '" class="form-select" id="' . $name . '" ' . $attributes . '>
    <option value=""></option>
    ' . $select_option . '
    </select>';  
    
    return
    '<label class="form-label" text-capitalize for="' . $name . '">' . $label . '</label>'
    .$select_tag
    . $error_text;
}

function product_item_1($pro) {
    
   $thumb = get_product_thumb($pro['photos']);
   
   // Format giá tiền
   $original_price = intval($pro['original_price'] ?? 0);
   $discount_percent = intval($pro['discount_percent'] ?? 0);
   $current_price = intval($pro['price']);
   
   // Hiển thị giá cũ nếu có
   $price_html = '<span class="text-accent">' . number_format($current_price) . ' Đồng</span>';
   if ($original_price > 0 && $discount_percent > 0) {
       $price_html = '<span class="text-muted"><del>' . number_format($original_price) . ' Đồng</del></span> <span class="text-accent">' . number_format($current_price) . ' Đồng</span> <span class="badge bg-danger">' . $discount_percent . '%</span>';
   } elseif ($original_price > 0) {
       $price_html = '<span class="text-muted"><del>' . number_format($original_price) . ' Đồng</del></span> <span class="text-accent">' . number_format($current_price) . ' Đồng</span>';
   }
   
   $str = <<<EOF
   
    <div class="col-lg-3 col-md-4 col-sm-6 px-2 mb-4">
                          <div class="card product-card">
                             <a href="wishlist-add.php?id={$pro['id']}" class="btn-wishlist btn-sm" type="button" data-bs-toggle="tooltip" data-bs-placement="left" title="Add to wishlist"><i class="ci-heart"></i></a><a class="card-img-top d-block overflow-hidden" href="product.php?id={$pro['id']};">
                                <img src="{$thumb}" alt="Product"></a>
                            <div class="card-body py-2"><a class="product-meta d-block fs-xs pb-1" href="#">Sneakers &amp; Keds</a>
                              <h3 class="product-title fs-sm"><a href="product.php?id={$pro['id']}">{$pro['name']}</a></h3>
                              <div class="d-flex justify-content-between">
                                <div class="product-price">{$price_html}</div>
                              </div>
                            </div>
                            <div class="card-body card-body-hidden">
                              <div class="text-center pb-2">
                               
                              </div>
                              <button class="btn btn-primary btn-sm d-block w-100 mb-2" type="button"><i class="ci-cart fs-sm me-1"></i>Add to Cart</button>
                              <div class="text-center"><a class="nav-link-style fs-ms" href="#quick-view" data-bs-toggle="modal"><i class="ci-eye align-middle me-1"></i>Quick view</a></div>
                            </div>
                          </div>
                          <hr class="d-sm-none">
                        </div>
    EOF;
    return $str;

}