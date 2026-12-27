<?php
require __DIR__ . '/includes/bootstrap.php';
if (current_user()) {
    redirect('account.php');
}
$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = (string)($_POST['password'] ?? '');

    if (too_many_attempts('user')) {
        $error = 'محاولات كثيرة. انتظر بضع دقائق ثم حاول مجدداً.';
    } else {
        $st = db()->prepare('SELECT id,password_hash FROM users WHERE email=?');
        $st->execute([$email]);
        $row = $st->fetch();
        if ($row && password_verify($pass, $row['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['uid'] = (int)$row['id'];
            if (password_needs_rehash($row['password_hash'], PASSWORD_DEFAULT)) {
                db()->prepare('UPDATE users SET password_hash=? WHERE id=?')
                    ->execute([password_hash($pass, PASSWORD_DEFAULT), $row['id']]);
            }
            $to = $_SESSION['after_login'] ?? 'account.php';
            unset($_SESSION['after_login']);
            if (!preg_match('/^[a-z_]+\.php(\?[\w=&%-]*)?$/', $to)) {
                $to = 'account.php';
            }
            redirect($to);
        }
        record_attempt('user');
        $error = 'البريد الإلكتروني أو كلمة المرور غير صحيحة.';
    }
}
$pageTitle = 'تسجيل الدخول';
require __DIR__ . '/includes/header.php';
?>
<div class="page-narrow">
  <div class="card">
    <h1>مرحباً بعودتك</h1>
    <p class="sub">سجّل الدخول لمتابعة طلباتك وتقديم طلبات جديدة.</p>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <?= csrf_field() ?>
      <div class="field"><label for="email">البريد الإلكتروني</label><input id="email" type="email" name="email" value="<?= e($email) ?>" required autocomplete="email" dir="ltr" style="text-align:right"></div>
      <div class="field"><label for="password">كلمة المرور</label><input id="password" type="password" name="password" required autocomplete="current-password"></div>
      <div class="form-actions"><button class="btn btn-primary" type="submit">تسجيل الدخول</button></div>
    </form>
    <p class="switch">ليس لديك حساب؟ <a href="register.php">أنشئ واحداً الآن</a></p>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
