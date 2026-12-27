<?php
require __DIR__ . '/includes/bootstrap.php';
if (current_user()) {
    redirect('account.php');
}
$errors = [];
$old = ['name' => '', 'phone' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $old['name'] = trim($_POST['name'] ?? '');
    $old['phone'] = trim($_POST['phone'] ?? '');
    $old['email'] = strtolower(trim($_POST['email'] ?? ''));
    $pass = (string)($_POST['password'] ?? '');
    $pass2 = (string)($_POST['password2'] ?? '');

    if (mb_strlen($old['name']) < 3 || mb_strlen($old['name']) > 80) {
        $errors[] = 'أدخل اسمك الكامل (3 أحرف على الأقل).';
    }
    if (!preg_match('/^[0-9+\s]{8,16}$/', $old['phone'])) {
        $errors[] = 'رقم الهاتف غير صالح.';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'البريد الإلكتروني غير صالح.';
    }
    if (strlen($pass) < 8) {
        $errors[] = 'كلمة المرور يجب ألا تقل عن 8 أحرف.';
    }
    if ($pass !== $pass2) {
        $errors[] = 'تأكيد كلمة المرور غير مطابق.';
    }
    if (!$errors) {
        $st = db()->prepare('SELECT 1 FROM users WHERE email=?');
        $st->execute([$old['email']]);
        if ($st->fetch()) {
            $errors[] = 'هذا البريد الإلكتروني مسجَّل بالفعل. جرّب تسجيل الدخول.';
        }
    }
    if (!$errors) {
        db()->prepare('INSERT INTO users(name,phone,email,password_hash) VALUES(?,?,?,?)')
            ->execute([$old['name'], $old['phone'], $old['email'], password_hash($pass, PASSWORD_DEFAULT)]);
        session_regenerate_id(true);
        $_SESSION['uid'] = (int)db()->lastInsertId();
        flash('success', 'تم إنشاء حسابك بنجاح. مرحباً بك!');
        redirect('account.php');
    }
}
$pageTitle = 'إنشاء حساب';
require __DIR__ . '/includes/header.php';
?>
<div class="page-narrow">
  <div class="card">
    <h1>إنشاء حساب مواطن</h1>
    <p class="sub">بيانات بسيطة لتتمكن من تقديم طلباتك ومتابعتها.</p>
    <?php foreach ($errors as $er): ?><div class="alert error"><?= e($er) ?></div><?php endforeach; ?>
    <form method="post" autocomplete="on" novalidate>
      <?= csrf_field() ?>
      <div class="field"><label for="name">الاسم الكامل</label><input id="name" name="name" value="<?= e($old['name']) ?>" required autocomplete="name"></div>
      <div class="field"><label for="phone">رقم الهاتف</label><input id="phone" name="phone" value="<?= e($old['phone']) ?>" required inputmode="tel" autocomplete="tel" placeholder="05XXXXXXXX / 06XXXXXXXX / 07XXXXXXXX"></div>
      <div class="field"><label for="email">البريد الإلكتروني</label><input id="email" type="email" name="email" value="<?= e($old['email']) ?>" required autocomplete="email" dir="ltr" style="text-align:right"></div>
      <div class="field"><label for="password">كلمة المرور</label><input id="password" type="password" name="password" required autocomplete="new-password"><div class="hint">8 أحرف على الأقل.</div></div>
      <div class="field"><label for="password2">تأكيد كلمة المرور</label><input id="password2" type="password" name="password2" required autocomplete="new-password"></div>
      <div class="form-actions"><button class="btn btn-primary" type="submit">إنشاء الحساب</button></div>
    </form>
    <p class="switch">لديك حساب بالفعل؟ <a href="login.php">سجّل الدخول</a></p>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
