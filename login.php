<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = mysqli_real_escape_string($koneksi, $_POST['user']);
    $password = $_POST['pass']; 
    $query = "SELECT * FROM user WHERE username = '$username'";
    $result = mysqli_query($koneksi, $query);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];  

        header("Location: dashboard.php");
        exit();
        
    } else {
  
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body {
            background: linear-gradient(135deg, #ffa4c8, #ff6fa8);
            height: 100vh;
        }

        .form-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .password-wrapper {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            cursor: pointer;
        }
    </style>
</head>

<body>

    <div class="container d-flex justify-content-center align-items-center" style="height:100vh;">
        <div class="col-md-4 form-box">

            <h2 class="text-center mb-4">Login</h2>

            <?php if (isset($error)) : ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" autocomplete="off">

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="user" class="form-control" required autocomplete="off">
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>

                    <div class="password-wrapper">
                        <input type="password" name="pass" class="form-control" id="loginPass" required autocomplete="new-password">
                        <i class="bi bi-eye-fill toggle-password" id="togglePassLogin"></i>
                    </div>
                </div>


                <button type="submit" class="btn btn-light w-100" style="background:#ff8eb8; color:white;">
                    Login
                </button>

                <p class="mt-3 text-center">
                    Belum punya akun? 
                    <a href="#" data-bs-toggle="modal" data-bs-target="#registerModal">Registrasi</a>
                </p>

            </form>
        </div>
    </div>
    
    <!-- Tambahkan Modal Registrasi -->
    <div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="register.php">
                    <div class="modal-header" style="background-color: #ee8bb6ff; color: white;">
                        <h5 class="modal-title" id="registerModalLabel">Registrasi Akun</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="id_user" class="form-label">ID User</label>
                            <input type="text" class="form-control" id="id_user" name="id_user" required autocomplete="off">
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required autocomplete="off">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required autocomplete="new-password">
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="admin">Admin</option>
                                <option value="mahasiswa">Mahasiswa</option>
                                <option value="dosen">Dosen</option>
                                <option value="pegawai">Pegawai</option>
                                <option value="calon_mahasiswa">Calon Mahasiswa</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" style="background-color:#ee8bb6ff; border-color:#ee8bb6ff;">Registrasi</button>
                        </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const togglePassLogin = document.getElementById("togglePassLogin");
        const loginPass = document.getElementById("loginPass");

        togglePassLogin.addEventListener("click", () => {
            const type = loginPass.type === "password" ? "text" : "password";
            loginPass.type = type;

            togglePassLogin.classList.toggle("bi-eye-fill");
            togglePassLogin.classList.toggle("bi-eye-slash-fill");
        });
    </script>

</body>

</html>