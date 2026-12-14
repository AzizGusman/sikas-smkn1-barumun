<?php
$errors = $errors ?? new \Illuminate\Support\ViewErrorBag;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SIKAS SMK NEGERI 1 BARUMUN</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center;
            font-family: system-ui, -apple-system, sans-serif; color: #f8fafc;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); padding: 20px;
        }
        .card {
            width: 100%; max-width: 440px; background: rgba(15, 23, 42, 0.84);
            border: 1px solid rgba(148, 163, 184, 0.25); backdrop-filter: blur(12px);
            border-radius: 18px; padding: 28px 24px;
        }
        h1 { margin: 0; font-size: 22px; text-align: center; }
        .sub { margin: 6px 0 22px; font-size: 13px; color: #38bdf8; text-align: center; }
        .group { margin-bottom: 14px; }
        label { display: block; font-size: 13px; color: #cbd5e1; margin-bottom: 6px; }
        input {
            width: 100%; padding: 10px 13px; border-radius: 10px;
            border: 1px solid rgba(148, 163, 184, 0.35); background: #0f172a; color: #f8fafc; font-size: 14px;
        }
        .btn {
            width: 100%; padding: 11px; border: none; border-radius: 10px;
            background: #2563eb; color: #fff; font-size: 14px; font-weight: 600; cursor: pointer;
        }
        .err {
            background: rgba(220, 38, 38, 0.22); border: 1px solid #f87171; color: #fecaca;
            padding: 10px 12px; border-radius: 10px; font-size: 13px; margin-bottom: 14px;
        }
        .links { margin-top: 16px; text-align: center; font-size: 13px; }
        .links a { color: #7dd3fc; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <h1>SIKAS • Registrasi Akun</h1>
        <div class="sub">SMK NEGERI 1 BARUMUN</div>

        <?php if ($errors->any()) { ?>
            <div class="err">
                <?php foreach ($errors->all() as $err) { ?>
                    <div><?php echo e($err); ?></div>
                <?php } ?>
            </div>
        <?php } ?>

        <form method="POST" action="<?php echo e(route('register')); ?>">
            <?php echo csrf_field(); ?>
            <div class="group">
                <label for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="<?php echo e(old('name')); ?>" required autofocus>
            </div>
            <div class="group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php echo e(old('username')); ?>" required>
            </div>
            <div class="group">
                <label for="no_hp">No. HP</label>
                <input type="text" id="no_hp" name="no_hp" value="<?php echo e(old('no_hp')); ?>">
            </div>
            <div class="group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>
            <button type="submit" class="btn">Daftar</button>
        </form>

        <div class="links">
            <a href="<?php echo e(route('login')); ?>">Sudah punya akun? Login</a>
        </div>
    </div>
</body>
</html>