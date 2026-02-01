<!-- Sidebar-->
          <aside class="col-lg-4 pt-4 pt-lg-0 pe-xl-5">
            <div class="bg-white rounded-3 shadow-lg pt-1 mb-5 mb-lg-0">
              <div class="d-md-flex justify-content-between align-items-center text-center text-md-start p-4">
                  <div class="d-md-flex align-items-center">
                  <?php $avatar = htmlspecialchars($_SESSION['user']['avatar'] ?? 'img/shop/account/avatar.jpg'); ?>
                  <div class="img-thumbnail rounded-circle position-relative flex-shrink-0 mx-auto mb-2 mx-md-0 mb-md-0" style="width: 6.375rem;">
                    <img class="rounded-circle" src="<?= $avatar ?>" alt="User" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                  </div>
                  <div class="ps-md-3">
                    <?php $display_name = trim(($_SESSION['user']['first_name'] ?? '') . ' ' . ($_SESSION['user']['last_name'] ?? '')); ?>
                    <h3 class="fs-base mb-0"><?= htmlspecialchars($display_name !== '' ? $display_name : ($_SESSION['user']['email'] ?? 'Người dùng')) ?></h3>
                    <span class="text-accent fs-sm"><?php echo htmlspecialchars($_SESSION['user']['email'] ?? ''); ?></span>
                  </div>
                </div><a class="btn btn-primary d-lg-none mb-2 mt-3 mt-md-0" href="#account-menu" data-bs-toggle="collapse" aria-expanded="false"><i class="ci-menu me-2"></i>Menu tài khoản</a>
              </div>
              <div class="d-lg-block collapse" id="account-menu">
                <?php if (is_admin()): ?>
                <div class="bg-secondary px-4 py-3">
                  <h3 class="fs-sm mb-0 text-muted">Quản trị viên</h3>
                </div>
                
                <ul class="list-unstyled mb-0">
                  <li class="border-bottom mb-0"><a class="nav-link-style d-flex align-items-center px-4 py-3" href="admin-products-add.php"><i class="ci-add-circle opacity-60 me-2"></i>Thêm Sản phẩm</a></li>
                  <li class="border-bottom mb-0"><a class="nav-link-style d-flex align-items-center px-4 py-3" href="admin-products.php"><i class="ci-package opacity-60 me-2"></i>Các sản phẩm</a></li>
                  <li class="border-bottom mb-0"><a class="nav-link-style d-flex align-items-center px-4 py-3" href="admin-categories.php"><i class="ci-list opacity-60 me-2"></i>Danh mục sản phẩm</a></li>
                  <li class="border-bottom mb-0"><a class="nav-link-style d-flex align-items-center px-4 py-3" href="admin-categories-add.php"><i class="ci-add opacity-60 me-2"></i>Tạo danh mục sản phẩm</a></li>
                
                </ul>
                <?php endif; ?>

                 <div class="bg-secondary px-4 py-3">
                  <h3 class="fs-sm mb-0 text-muted">Tài khoản của tôi</h3>
                </div>
                
                <ul class="list-unstyled mb-0">
                  <li class="border-bottom mb-0"><a class="nav-link-style d-flex align-items-center px-4 py-3" href="account-orders.php"><i class="ci-user opacity-60 me-2"></i>Đơn đặt hàng của tôi</a></li>
                  <li class="border-bottom mb-0"><a class="nav-link-style d-flex align-items-center px-4 py-3" href="account-profile.php"><i class="ci-edit opacity-60 me-2"></i>Hồ sơ</a></li>
                  <li class=" border-top mb-0"><a class="nav-link-style d-flex align-items-center px-4 py-3" href="logout.php"><i class="ci-sign-out opacity-60 me-2"></i>Đăng xuất</a></li>
                </ul>
              </div>
            </div>
          </aside>

