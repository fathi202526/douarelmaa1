<?php
require __DIR__ . '/includes/bootstrap.php';
require_user();
$u = current_user();
$services = db()->query('SELECT id,name FROM services WHERE active=1 ORDER BY sort,id')->fetchAll();
$selected = (int)($_GET['service'] ?? $_POST['service_id'] ?? 0);
$errors = [];
$subject = '';
$details = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $subject = trim($_POST['subject'] ?? '');
    $details = trim($_POST['details'] ?? '');
    $svc = null;
    foreach ($services as $s) {
        if ((int)$s['id'] === $selected) {
            $svc = $s;
        }
    }
    if (!$svc) {
        $errors[] = 'اختر المصلحة المعنية.';
    }
    if (mb_strlen($subject) < 4 || mb_strlen($subject) > 150) {
        $errors[] = 'موضوع الطلب مطلوب (4 أحرف على الأقل).';
    }
    if (mb_strlen($details) > 3000) {
        $errors[] = 'التفاصيل طويلة جداً (3000 حرف كحد أقصى).';
    }
    if (!$errors) {
        db()->prepare('INSERT INTO requests(user_id,service_id,service_name,subject,details) VALUES(?,?,?,?,?)')
            ->execute([$u['id'], $svc['id'], $svc['name'], $subject, $details]);
        flash('success', 'تم إرسال طلبك بنجاح. يمكنك متابعة حالته من هنا.');
        redirect('account.php');
    }
}
$pageTitle = 'تقديم طلب';
require __DIR__ . '/includes/header.php';
?>
<div class="page-narrow" style="max-width:620px">
  <div class="card">
    <h1>تقديم طلب جديد</h1>
    <p class="sub">سيصل طلبك مباشرة إلى المصلحة المعنية، وتتابع حالته من حسابك.</p>
    <?php foreach ($errors as $er): ?><div class="alert error"><?= e($er) ?></div><?php endforeach; ?>
    <form method="post">
      <?= csrf_field() ?>
      <div class="field">
        <label for="service_id">المصلحة</label>
        <select id="service_id" name="service_id" required>
          <option value="">— اختر —</option>
          <?php foreach ($services as $s): ?>
            <option value="<?= (int)$s['id'] ?>" <?= $selected === (int)$s['id'] ? 'selected' : '' ?>><?= e($s['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field"><label for="subject">موضوع الطلب</label><input id="subject" name="subject" value="<?= e($subject) ?>" required maxlength="150" placeholder="مثال: طلب نسخة من عقد الميلاد"></div>
      <div class="field"><label for="details">تفاصيل إضافية</label><textarea id="details" name="details" maxlength="3000" placeholder="اشرح طلبك بمزيد من التفصيل..."><?= e($details) ?></textarea></div>
      <div class="form-actions">
        <button class="btn btn-primary" type="submit">إرسال الطلب</button>
        <a class="btn btn-light" href="index.php#services">إلغاء</a>
      </div>
    </form>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
