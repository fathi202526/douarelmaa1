<?php
require __DIR__ . '/includes/bootstrap.php';
$pdo = db();
$services = $pdo->query('SELECT * FROM services WHERE active=1 ORDER BY sort, id')->fetchAll();
$news = $pdo->query('SELECT * FROM announcements WHERE published=1 ORDER BY created_at DESC, id DESC LIMIT 3')->fetchAll();
$nCitizens = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$nRequests = (int)$pdo->query('SELECT COUNT(*) FROM requests')->fetchColumn();
$nDone = (int)$pdo->query("SELECT COUNT(*) FROM requests WHERE status='done'")->fetchColumn();
$pageTitle = '';
require __DIR__ . '/includes/header.php';
?>
<section class="hero" id="hero">
  <div class="ripples" aria-hidden="true"><div class="ripple"></div><div class="ripple"></div><div class="ripple"></div><div class="ripple"></div></div>
  <div class="hero-inner">
    <svg class="well-icon" viewBox="0 0 64 64" fill="none" aria-hidden="true">
      <circle cx="32" cy="32" r="30" stroke="#C69A3D" stroke-width="1.5"/>
      <circle cx="32" cy="32" r="20" stroke="#C69A3D" stroke-width="1.5" opacity=".6"/>
      <circle cx="32" cy="32" r="6" fill="#2E8B8B"/>
    </svg>
    <span class="hero-eyebrow">فضاء المواطن الرقمي</span>
    <h1>كل مصالح بلديتكم، في دائرة واحدة</h1>
    <p class="lead"><?= e(setting('site_name')) ?> تضع بين أيديكم منصة إلكترونية لتقديم الطلبات ومتابعة المعاملات والتواصل مع مختلف المصالح البلدية دون الحاجة للتنقل.</p>
    <div class="hero-actions">
      <a href="#services" class="btn btn-primary">تصفّح المصالح</a>
      <?php if (current_user()): ?>
        <a href="account.php" class="btn btn-ghost">متابعة طلباتي</a>
      <?php else: ?>
        <a href="login.php" class="btn btn-ghost">تسجيل الدخول / إنشاء حساب</a>
      <?php endif; ?>
    </div>
  </div>
</section>

<div class="stats-strip">
  <div class="stat"><b><?= count($services) ?></b><span>مصلحة بلدية متاحة</span></div>
  <div class="stat"><b><?= $nCitizens ?></b><span>مواطن مسجَّل</span></div>
  <div class="stat"><b><?= $nRequests ?></b><span>طلب مُقدَّم</span></div>
  <div class="stat"><b><?= $nDone ?></b><span>طلب تمت معالجته</span></div>
</div>

<section class="block" id="services">
  <div class="section-head">
    <span class="eyebrow">المصالح البلدية</span>
    <h2>اختر المصلحة التي تحتاجها</h2>
    <p>قدّم طلبك مباشرة عبر الإنترنت وتابع حالته من حسابك الشخصي.</p>
  </div>
  <div class="services-grid">
    <?php foreach ($services as $s): ?>
      <article class="service-card">
        <div class="service-icon"><?= e($s['emoji']) ?></div>
        <h3><?= e($s['name']) ?></h3>
        <p><?= e($s['description']) ?></p>
        <div class="service-actions">
          <span class="badge">إلكتروني</span>
          <a class="btn btn-dark btn-sm" href="request.php?service=<?= (int)$s['id'] ?>">تقديم طلب</a>
        </div>
      </article>
    <?php endforeach; ?>
    <?php if (!$services): ?><p class="empty">لا توجد مصالح متاحة حالياً.</p><?php endif; ?>
  </div>
</section>

<?php if ($news): ?>
<section class="block" id="news" style="background:var(--sand-3)">
  <div class="section-head">
    <span class="eyebrow">إعلانات البلدية</span>
    <h2>آخر المستجدات</h2>
  </div>
  <div class="news-grid">
    <?php foreach ($news as $n): ?>
      <article class="news-card">
        <time><?= e(fmt_date($n['created_at'])) ?></time>
        <h3><?= e($n['title']) ?></h3>
        <p><?= e($n['body']) ?></p>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<section class="block" id="about" style="background:var(--sand)">
  <div class="about-wrap">
    <div class="about-card">
      <h3>عن البلدية</h3>
      <p><?= e(setting('about_text')) ?></p>
      <ul class="info-list">
        <li><b>العنوان</b><span><?= e(setting('address')) ?></span></li>
        <li><b>الهاتف</b><span><?= e(setting('phone')) ?></span></li>
        <li><b>البريد</b><span><?= e(setting('email')) ?></span></li>
        <li><b>أوقات العمل</b><span><?= e(setting('hours')) ?></span></li>
      </ul>
    </div>
    <div>
      <span class="eyebrow">كيف تقدّم طلبك</span>
      <h2 style="margin:0 0 18px">ثلاث خطوات بسيطة</h2>
      <ol class="steps">
        <li><span class="step-num">١</span><div><b>أنشئ حسابك</b><span>سجّل بياناتك الأساسية في فضاء المواطن.</span></div></li>
        <li><span class="step-num">٢</span><div><b>اختر المصلحة</b><span>حدد نوع الخدمة واملأ تفاصيل طلبك.</span></div></li>
        <li><span class="step-num">٣</span><div><b>تابع الحالة</b><span>تتغير حالة طلبك فور معالجته من طرف المصلحة المعنية.</span></div></li>
      </ol>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
