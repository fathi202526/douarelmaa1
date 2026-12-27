<?php
require __DIR__ . '/includes/bootstrap.php';
require_user();
$u = current_user();
$st = db()->prepare('SELECT * FROM requests WHERE user_id=? ORDER BY created_at DESC, id DESC');
$st->execute([$u['id']]);
$requests = $st->fetchAll();
$pageTitle = 'حسابي';
require __DIR__ . '/includes/header.php';
?>
<div class="page-mid">
  <div class="card" style="margin-bottom:22px">
    <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;justify-content:space-between">
      <div style="display:flex;align-items:center;gap:14px">
        <span class="avatar" style="width:54px;height:54px;font-size:1.4rem"><?= e(first_char($u['name'])) ?></span>
        <div>
          <h1 style="font-size:1.5rem;margin:0"><?= e($u['name']) ?></h1>
          <div style="font-size:.85rem;color:var(--muted)"><?= e($u['email']) ?> · <?= e($u['phone']) ?></div>
        </div>
      </div>
      <a class="btn btn-primary" href="request.php">+ طلب جديد</a>
    </div>
  </div>

  <div class="card">
    <h2 style="margin:0 0 4px;font-size:1.3rem">طلباتي</h2>
    <p class="sub" style="margin-bottom:16px">كل الطلبات التي قدمتها وحالتها الحالية.</p>
    <div class="table-wrap">
      <table>
        <thead><tr><th>#</th><th>المصلحة</th><th>الموضوع</th><th>التاريخ</th><th>الحالة</th></tr></thead>
        <tbody>
        <?php foreach ($requests as $r): ?>
          <tr>
            <td><?= (int)$r['id'] ?></td>
            <td><?= e($r['service_name']) ?></td>
            <td>
              <?= e($r['subject']) ?>
              <?php if ($r['admin_note'] !== ''): ?><div class="note-box">ملاحظة الإدارة: <?= e($r['admin_note']) ?></div><?php endif; ?>
            </td>
            <td><?= e(fmt_date($r['created_at'])) ?></td>
            <td><span class="pill <?= e($r['status']) ?>"><?= e(status_label($r['status'])) ?></span></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$requests): ?>
          <tr><td colspan="5" class="empty">لم تقدّم أي طلب بعد. <a href="index.php#services" style="color:var(--water-dark);font-weight:700">تصفّح المصالح</a> وابدأ طلبك الأول.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
