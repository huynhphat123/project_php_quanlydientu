<?php
        require_once ('files/header.php');

      ?>
      <div class="container py-4 py-lg-5 my-4">
        <div class="row">
          <div class="col-md-8 mx-auto">
            <div class="card border-0 shadow">
                <div class="card-body">
              <form action="login-logic.php" method="post" class="needs-validation" novalidate>
                <h2 class="h4 mb-1">Đăng nhập</h2>
                <div class="py-3">
                  <h3 class="d-inline-block align-middle fs-base fw-medium mb-2 me-2">With social account:</h3>
                  <div class="d-inline-block align-middle"><a class="btn-social bs-google me-2 mb-2" href="#" data-bs-toggle="tooltip" title="Đăng nhập với Google"><i class="ci-google"></i></a><a class="btn-social bs-facebook me-2 mb-2" href="#" data-bs-toggle="tooltip" title="Đăng nhập với Facebook"><i class="ci-facebook"></i></a><a class="btn-social bs-twitter me-2 mb-2" href="#" data-bs-toggle="tooltip" title="Đăng nhập với Twitter"><i class="ci-twitter"></i></a></div>
                </div>
                <hr>
                <h3 class="fs-base pt-4 pb-2">Hoặc sử dụng form dưới đây</h3>
                  <div class="input-group mb-3"><i class="ci-mail position-absolute top-50 translate-middle-y text-muted fs-base ms-3"></i>
                    <input class="form-control rounded-start" name="email" type="email" placeholder="Email" required>
                  </div>
                  <div class="input-group mb-3"><i class="ci-locked position-absolute top-50 translate-middle-y text-muted fs-base ms-3"></i>
                    <div class="password-toggle w-100">
                      <input class="form-control" name="password" type="password" placeholder="Mật khẩu" required>
                      <label class="password-toggle-btn" aria-label="Show/hide password">
                        <input class="password-toggle-check" type="checkbox"><span class="password-toggle-indicator"></span>
                      </label>
                    </div>
                  </div>
                  <div class="d-flex flex-wrap justify-content-between">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" checked id="remember_me">
                      <label class="form-check-label" for="remember_me">Ghi nhớ đăng nhập</label>
                    </div><a class="nav-link-inline fs-sm" href="account-password-recovery.html">Quên mật khẩu?</a>
                  </div>
                  <hr class="mt-4">
                  <div class="text-end pt-4">
                    <button class="btn btn-primary" type="submit"><i class="ci-sign-in me-2 ms-n21"></i>Đăng nhập</button>
                  </div>
                </form>
                <hr class="mt-4">
                <p class="text-center mb-0">Chưa có tài khoản? <a href="register.php" class="fw-bold">Đăng ký tại đây</a></p>
            </div>
              </div>
          </div>
        </div>
      </div>



<?php
        require_once ('files/footer.php');

?>

