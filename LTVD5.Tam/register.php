<!DOCTYPE html>
<html lang="en">
  <!-- TODO
  1) Chuyển đổi register.html thành file php và chạy trên webserver để xử lý 
  form đăng ký người dùng gồm các thông tin: 
  Họ tên: Không được để trống. 
  Email: Không được để trống và phải đúng định dạng.
  Mật khẩu: Không được để trống, ít nhất 6 ký tự (strlen()).
  Xác nhận mật khẩu: Phải giống với Mật khẩu.
  gợi ý: 
    + Kiểm tra và lọc dữ liệu đầu vào để chống XSS (htmlspecialchars()).
    + có thể sử dụng filter_var hoặc preg_match để kiểm tra biến
  2) Lỗi phát sinh sẽ được đưa vào mãng $errors = [];
  ví dụ: $errors = ["username" => "Vui lòng nhập họ tên.", "email" => "Vui lòng nhập email."];
  3) Hiển thị lỗi nếu có sai sót và giữ nguyên dữ liệu đã nhập nếu có lỗi.
  Có thể hiển thị lỗi trên đầu form hoặc lỗi ngay dưới phần nhập của lỗi.
  4) Nếu đăng ký thành công, hiển thị thông báo chào mừng. Xóa trống form đăng ký.
  -->

  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="./reset.css" />
    <link rel="stylesheet" href="./style.css" />
    <title>Register Page</title>
  </head>
  <body>
    <?php
    $errors = []; // (2)
    $success_msg = "";
    $username = $_POST['username'] ?? ''; // (3)
    $email = $_POST['email'] ?? '';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // (1: Chống XSS)
    $username = htmlspecialchars(trim($username));
    $email = htmlspecialchars(trim($email));
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['repeat-password'] ?? '';

    //*Kiểm Tra Lỗi

    // Họ tên
    if (empty($username)) {
        $errors['username'] = "Vui lòng nhập họ tên.";
    }

    // Email
    if (empty($email)) {
        $errors['email'] = "Vui lòng nhập email.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Email không đúng định dạng.";
    }

    // matkhau
    if (empty($password)) {
        $errors['password'] = "Vui lòng nhập mật khẩu.";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Mật khẩu phải có ít nhất 6 ký tự.";
    }

    // Xác nhận matkhau
    if ($password !== $repeat_password) {
        $errors['repeat-password'] = "Mật khẩu xác nhận không khớp.";
    } 

    // (4)
    if (empty($errors)) {
        $success_msg = "Chào mừng $username!";
        $username = $email = ""; 
    }
}
    ?>
    
    <div class="wrapper fade-in-down">
      <div id="form-content">
        <!-- Tabs Titles -->
        <a href="/login.html">
          <h2 class="inactive underline-hover">Đăng nhập</h2>
        </a>
        <a href="/register.html">
          <h2 class="active">Đăng ký</h2>
        </a>

        <!-- Icon -->
        <div class="fade-in first">
          <img src="./imgs/avatar.png" id="avatar" alt="User Icon" />
        </div>

        <!-- Login Form -->
        <form>
          <input
            type="text"
            id="username"
            class="fade-in first"
            name="username"
            placeholder="Họ tên"
          />
          <input
            type="email"
            id="Email"
            class="fade-in second"
            name="email"
            placeholder="Email"
          />
          <input
            type="password"
            id="password"
            class="fade-in third"
            name="password"
            placeholder="Mật khẩu"
          />
          <input
            type="password"
            id="repeat-password"
            class="fade-in fourth"
            name="repeat-password"
            placeholder="Xác nhận mật khẩu"
          />
          <input type="submit" class="fade-in five" value="Đăng ký" />
        </form>

        <!-- Remind Passowrd -->
        <div id="form-footer">
          <a class="underline-hover" href="#">Quên mật khẩu?</a>
        </div>
      </div>
    </div>
  </body>
</html>
