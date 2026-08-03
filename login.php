<?php
session_start();
include 'connection.php';

$login_error = '';
$register_errors = [];
$register_success = '';
$redirect_register = false;

// --- LOGIN ---
if (isset($_POST['btnSub'])) {
    $uname = trim($_POST['uname']);
    $pass = $_POST['pass'];

    if ($uname === '' || $pass === '') {
        $login_error = "Please enter username and password.";
    } else {
        if ($uname === "admin" && $pass === "admin") {
            $_SESSION['user_name'] = $uname;
            header("Location: home1.php");
            exit;
        }
        $query = "SELECT * FROM tbl_user WHERE user_name = ? AND password = ? LIMIT 1";
        if ($stmt = $con->prepare($query)) {
            $stmt->bind_param("ss", $uname, $pass);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result && $result->num_rows > 0) {
                $user = $result->fetch_assoc();
                $_SESSION['user_name'] = $user['user_name']; // store only username
                header("Location: U_HOME.php");
                exit;
            } else {
                $login_error = "User not found.";
                $redirect_register = true;
            }
            $stmt->close();
        }
    }
}

// --- REGISTER ---
if (isset($_POST['btnsubmit'])) {
    $uname = trim($_POST['txtuname']);
    $email = trim($_POST['txtemail']);
    $mob = trim($_POST['txtmob']);
    $pass = $_POST['txtpass'];
    $cpass = $_POST['txtcpass'];


    if ($uname === '')
        $register_errors[] = 'Username is required';
    if ($email === '')
        $register_errors[] = 'Email is required';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $register_errors[] = 'Invalid email';
    if ($mob === '')
        $register_errors[] = 'Mobile is required';
    elseif (!preg_match('/^\d{10}$/', $mob))
        $register_errors[] = 'Mobile must be 10 digits';
    if ($pass === '')
        $register_errors[] = 'Password is required';
    if ($cpass === '')
        $register_errors[] = 'Confirm password required';
    if ($pass !== $cpass)
        $register_errors[] = 'Passwords do not match';

    $img = '';
if (isset($_FILES['profile']['name']) && $_FILES['profile']['name'] != '') {
    // Original image name (exactly as uploaded)
    $imgName = basename($_FILES['profile']['name']);

    // Folder relative to project
    $folder = "images/";

    // Ensure folder exists
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    // Upload to server
    if (move_uploaded_file($_FILES['profile']['tmp_name'], $folder . $imgName)) {
        // Save relative path in DB
        $img = $folder . $imgName;
    } else {
        $register_errors[] = "Failed to upload image.";
    }
}



    if (empty($register_errors)) {
        $check = $con->prepare("SELECT user_id FROM tbl_user WHERE user_name=? OR email=? LIMIT 1");
        $check->bind_param("ss", $uname, $email);
        $check->execute();
        $r = $check->get_result();
        if ($r->num_rows > 0) {
            $register_errors[] = 'Username or email already exists';
        } else {
            $ins = $con->prepare("INSERT INTO tbl_user (user_name,email,password,mobileno,pic) VALUES (?,?,?,?,?)");
            $ins->bind_param("sssss", $uname, $email, $pass, $mob, $img);
            if ($ins->execute()) {
                $_SESSION['user_name'] = $uname; // store username session after registration
                header("Location: U_HOME.php");
                exit; // redirect immediately
            } else
                $register_errors[] = 'Database error';
        }
        $check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GearUp Garage - Auth</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(rgba(0, 0, 0, .7), rgba(0, 0, 0, .7)), url('https://images.unsplash.com/photo-1493238792000-8113da705763?auto=format&fit=crop&w=1400&q=80') no-repeat center/cover;
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .card {
            width: 100%;
            max-width: 520px;
            background: rgba(18, 24, 38, .9);
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .5);
            border: 1px solid rgba(255, 255, 255, .08);
            animation: fadeIn .45s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px)
            }

            to {
                opacity: 1;
                transform: none
            }
        }

        .logo {
            text-align: center;
            margin-bottom: 18px
        }

        .logo h1 {
            font-size: 2.2rem;
            color: #ff6b00;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 0 2px 10px rgba(255, 107, 0, .35)
        }

        .logo p {
            color: #aaa;
            margin-top: 4px
        }

        .tabs {
            display: flex;
            gap: 8px;
            justify-content: center;
            margin-bottom: 14px
        }

        .tab {
            padding: 8px 18px;
            border-radius: 999px;
            background: transparent;
            border: 1px solid rgba(255, 255, 255, .04);
            color: #ddd;
            cursor: pointer;
            transition: .2s
        }

        .tab.active {
            background: rgba(255, 107, 0, .12);
            color: #ffcfb8;
            border-color: rgba(255, 107, 0, .25)
        }

        form {
            margin-top: 6px
        }

        .form-row {
            margin-bottom: 16px;
            position: relative
        }

        label {
            display: block;
            margin-bottom: 6px;
            color: #cbd5e1;
            font-size: .92rem
        }

        input[type=text],
        input[type=email],
        input[type=password],
        input[type=tel],
        select {
            width: 100%;
            padding: 12px 14px;
            border-radius: 8px;
            border: 2px solid #334155;
            background: #1e293b;
            color: #fff;
            font-size: 1rem;
            transition: all .2s
        }

        input:focus {
            border-color: #ff6b00;
            box-shadow: 0 0 0 4px rgba(255, 107, 0, .11);
            outline: none
        }

        .form-row i {
            position: absolute;
            right: 14px;
            top: 44px;
            color: #64748b
        }

        .btn {
            width: 100%;
            padding: 14px;
            background: #ff6b00;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: .3s;
            text-transform: uppercase;
            letter-spacing: 1px
        }

        .btn:hover {
            background: #ff8533;
            box-shadow: 0 5px 15px rgba(255, 107, 0, .4)
        }

        .image-upload {
            margin-top: 12px
        }

        .image-upload input[type=file] {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 2px solid #334155;
            background: #1e293b;
            color: #fff
        }

        .toggle-eye {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #aaa
        }
    </style>
</head>

<body>
    <div class="card">
        <div class="logo">
            <h1>GearUp Garage</h1>
            <p>Premium Car Accessories</p>
        </div>

        <div class="tabs">
            <div class="tab active" id="loginTab">Login</div>
            <div class="tab" id="registerTab">Register</div>
        </div>

        <!-- LOGIN FORM -->
        <form id="loginForm" method="post" style="display:block;">
            <div class="form-row">
                <label>Username</label>
                <input type="text" name="uname" placeholder="Enter username">
                <i class="fa-solid fa-user"></i>
            </div>
            <div class="form-row password-box">
                <label>Password</label>
                <input type="password" name="pass" placeholder="Enter password" id="loginPass">
                <i class="fas fa-eye toggle-eye" onclick="togglePassword('loginPass')"></i>
            </div>
            <button type="submit" class="btn" name="btnSub">Login</button>
        </form>

        <!-- REGISTER FORM -->
        <form id="registerForm" method="post" enctype="multipart/form-data" style="display:none;margin-top:12px;">
            <div class="form-row">
                <label>Username</label>
                <input type="text" name="txtuname" placeholder="Enter username" >
                <i class="fa-solid fa-user"></i>
            </div>
            <div class="form-row">
                <label>Email</label>
                <input type="email" name="txtemail" placeholder="Enter email">
                <i class="fa-solid fa-envelope"></i>
            </div>
            <div class="form-row">
                <label>Mobile</label>
                <input type="tel" name="txtmob" placeholder="Enter mobile number">
                <i class="fa-solid fa-phone"></i>
            </div>
            <div class="form-row password-box">
                <label>Password</label>
                <input type="password" name="txtpass" placeholder="Enter password" id="regPass">
                <i class="fas fa-eye toggle-eye" onclick="togglePassword('regPass')"></i>
            </div>
            <div class="form-row password-box">
                <label>Confirm Password</label>
                <input type="password" name="txtcpass" placeholder="Confirm password" id="regCpass">
                <i class="fas fa-eye toggle-eye" onclick="togglePassword('regCpass')"></i>
            </div>
            <div class="form-row image-upload">
                <label>Profile Image</label>
                <input type="file" name="profile">
                <i class="fa-solid fa-file"></i>
            </div>
            <button type="submit" class="btn" name="btnsubmit">Register</button>
        </form>
    </div>

    <script>
        function togglePassword(id) {
            var input = document.getElementById(id);
            input.type = input.type === "password" ? "text" : "password";
        }

        // Tab switching
        const loginTab = document.getElementById('loginTab');
        const registerTab = document.getElementById('registerTab');
        const loginForm = document.getElementById('loginForm');
        const registerForm = document.getElementById('registerForm');

        loginTab.addEventListener('click', () => {
            loginTab.classList.add('active'); registerTab.classList.remove('active');
            loginForm.style.display = 'block'; registerForm.style.display = 'none';
        });
        registerTab.addEventListener('click', () => {
            registerTab.classList.add('active'); loginTab.classList.remove('active');
            registerForm.style.display = 'block'; loginForm.style.display = 'none';
        });

        // SweetAlert for login errors
        <?php if ($login_error != '') { ?>
            Swal.fire({ icon: 'error', title: 'Oops!', text: '<?php echo $login_error; ?>' }).then(() => {
            <?php if ($redirect_register) { ?> registerTab.click(); <?php } ?>
            });
        <?php } ?>

        // SweetAlert for register errors
        <?php if (!empty($register_errors)) { ?>
            Swal.fire({ icon: 'error', title: 'Error!', html: '<?php echo implode("<br>", $register_errors); ?>' });
        <?php } ?>
    </script>
</body>

</html>