<?php
        require_once ('files/header.php');

      ?>
      <div class="container py-4 py-lg-5 my-4">
        <div class="row">
          <div class="col-md-8 mx-auto">
            <div class="card border-0 shadow">
                <div class="card-body">
            <h2 class="h4 mb-3">Đăng ký tài khoản</h2>
            <p class="fs-sm text-muted mb-4">Đăng ký mất chưa đầy một phút nhưng cung cấp cho bạn toàn quyền kiểm soát đơn hàng của mình.</p>
            <form method="post" action="register-logic.php" class="needs-validation" novalidate>
              <div class="row gx-4 gy-3">
                <div class="col-sm-6">
                  <label class="form-label" for="reg-fn">Tên</label>
                    <input class="form-control" name="first_name" type="text" required id="reg-fn">
                  <div class="invalid-feedback">Vui lòng nhập tên của bạn!</div>
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="reg-ln">Họ</label>
                  <input class="form-control" name="last_name" type="text" required id="reg-ln">
                  <div class="invalid-feedback">Vui lòng nhập họ của bạn!</div>
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="reg-email">Email</label>
                  <input class="form-control" name="email" type="email" required id="reg-email">
                  <div class="invalid-feedback">Vui lòng nhập địa chỉ email hợp lệ!</div>
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="reg-phone">Số điện thoại</label>
                  <input class="form-control" name="phone_number" type="text" required id="reg-phone">
                  <div class="invalid-feedback">Vui lòng nhập số điện thoại của bạn!</div>
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="reg-password">Mật khẩu</label>
                  <input class="form-control" name="password" type="password" required id="reg-password">
                  <div class="invalid-feedback">Vui lòng nhập mật khẩu!</div>
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="reg-password-confirm">Xác nhận mật khẩu</label>
                  <input class="form-control" name="confirm_password" type="password" required id="reg-password-confirm">
                  <div class="invalid-feedback">Mật khẩu không khớp!</div>
                </div>
                  <div class="col-12 text-end">
                  <button class="btn btn-primary" type="submit"><i class="ci-user me-2 ms-n1"></i>Đăng ký</button>
                </div>
              </div>
            </form>
                <hr class="mt-4">
                <p class="text-center mb-0">Đã có tài khoản? <a href="login.php" class="fw-bold">Đăng nhập tại đây</a></p>
            </div>
              </div>
          </div>
        </div>
      </div>



<?php
        require_once ('files/footer.php');

?>
