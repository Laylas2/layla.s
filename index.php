<?php
include("db.php");

/* جلب الفعاليات القادمة (الأقرب تاريخاً) */
$featured_sql = "SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 4";
$featured_result = mysqli_query($conn, $featured_sql);

/* جلب أحدث الفعاليات المضافة */
$latest_sql = "SELECT * FROM events ORDER BY id DESC LIMIT 4";
$latest_result = mysqli_query($conn, $latest_sql);

function getBadgeClass($category) {
    switch ($category) {
        case 'تعليم':
            return 'bg-info text-white'; 
        case 'تقنية':
            return 'bg-primary';     
        case 'ثقافة':
            return 'bg-warning text-dark';
        case 'رياضة':
            return 'bg-danger';
        case 'ورشات':
            return 'bg-success';
        default:
            return 'bg-primary';
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>المستقبل الجامعي | دليل فعاليات الجامعة الافتراضية</title>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

  <header class="main-header">
    <div class="container">
      <nav class="navbar navbar-expand-lg py-3">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
          <div class="logo-box">
             <h5 class="mb-0">دليل فعاليات SVU</h5>
             <small class="text-muted">بوصلتك لكل نشاط جامعي</small>
          </div>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
          <ul class="navbar-nav gap-2">
            <li class="nav-item"><a class="nav-link active" href="index.php">الرئيسية</a></li>
            <li class="nav-item"><a class="nav-link" href="events.php">استكشف الفعاليات</a></li>
            <li class="nav-item"><a class="nav-link" href="about.php">من نحن</a></li>
            <li class="nav-item"><a class="nav-link btn btn-outline-primary px-4 ms-lg-3" href="contact.php">تواصل معنا</a></li>
          </ul>
        </div>
      </nav>
    </div>
  </header>

  <section class="hero-section">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill mb-3">دليلك الأكاديمي والترفيهي</span>
          <h1 class="display-5 fw-bold mb-4">لا تفوّت أي لحظة من <span class="text-primary">حياتك الجامعية</span></h1>
          <p class="lead mb-5 text-muted">المنصة الشاملة لطلاب الجامعة الافتراضية السورية، حيث تجد كافة الورشات، الندوات، والأنشطة الرياضية والثقافية في مكان واحد.</p>
          <div class="d-flex gap-3">
            <a href="events.php" class="btn btn-primary btn-lg shadow">تصفح الفعاليات</a>
            <a href="about.php" class="btn btn-outline-primary btn-lg">تعرف علينا</a>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="hero-image-card">
            <img src="assets/img/event-1.jpg" class="img-fluid rounded-4 shadow-lg" alt="جامعة">
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="fw-bold">استكشف حسب الاهتمام</h2>
        <p class="text-muted">اختر التصنيف الذي يثير اهتمامك وابدأ رحلة التعلم والترفيه</p>
      </div>
      <div class="row g-4">
        <div class="col-6 col-md-3">
          <div class="category-box" onclick="location.href='events.php?category=تعليم'">
            <i class="fas fa-graduation-cap"></i>
            <h5 class="mt-3">تعليم</h5>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="category-box" onclick="location.href='events.php?category=تقنية'">
            <i class="fas fa-laptop-code"></i>
            <h5 class="mt-3">تقنية</h5>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="category-box" onclick="location.href='events.php?category=ثقافة'">
            <i class="fas fa-theater-masks"></i>
            <h5 class="mt-3">ثقافة</h5>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="category-box" onclick="location.href='events.php?category=رياضة'">
            <i class="fas fa-running"></i>
            <h5 class="mt-3">رياضة</h5>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5 bg-white">
    <div class="container">
      <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
          <h2 class="fw-bold">فعاليات مرتقبة</h2>
          <p class="text-muted mb-0">كن أول المسجلين في الأنشطة القادمة</p>
        </div>
        <a href="events.php" class="text-primary fw-bold text-decoration-none">عرض الكل <i class="fas fa-arrow-left ms-1"></i></a>
      </div>
      <div class="row g-4">
        <?php while($row = mysqli_fetch_assoc($featured_result)): ?>
        <div class="col-md-6 col-lg-3">
          <div class="card h-100">
            <img src="assets/img/<?php echo $row['image']; ?>" class="card-img-top object-fit-cover" height="180" alt="<?php echo $row['title']; ?>">
            <div class="card-body">
              <span class="badge <?php echo getBadgeClass($row['category']); ?> mb-2"><?php echo $row['category']; ?></span>
              <h5 class="card-title fw-bold mb-3"><?php echo $row['title']; ?></h5>
              <div class="small text-muted mb-3">
                <p class="mb-1"><i class="fas fa-calendar-alt me-1"></i> <?php echo $row['event_date']; ?></p>
                <p class="mb-0"><i class="fas fa-map-marker-alt me-1"></i> <?php echo $row['location']; ?></p>
              </div>
              <a href="event.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-primary w-100">تفاصيل الفعالية</a>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
      </div>
    </div>
  </section>

  <footer class="footer">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-4">
          <h5 class="fw-bold mb-4">دليل فعاليات SVU</h5>
          <p>مشروع طلابي يهدف لتنظيم وعرض كافة الأنشطة الطلابية والجامعية لتسهيل وصول الطلاب إليها وبناء مجتمع جامعي متفاعل.</p>
        </div>
        <div class="col-md-4 px-lg-5">
          <h5 class="fw-bold mb-4">تواصل سريع</h5>
          <p class="mb-2"><i class="fas fa-envelope text-primary me-2"></i> info@svu-events.com</p>
          <p><i class="fas fa-phone text-primary me-2"></i> 0997526538</p>
        </div>
        <div class="col-md-4">
          <h5 class="fw-bold mb-4">روابط تهمك</h5>
          <div class="row">
            <div class="col-6">
              <ul class="list-unstyled">
                <li><a href="index.php" class="mb-2 d-block">الرئيسية</a></li>
                <li><a href="events.php">الفعاليات</a></li>
              </ul>
            </div>
            <div class="col-6">
              <ul class="list-unstyled">
                <li><a href="about.php" class="mb-2 d-block">من نحن</a></li>
                <li><a href="contact.php">اتصل بنا</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <hr class="my-5">
      <div class="text-center pb-3">
        <p class="mb-0">جميع الحقوق محفوظة &copy; 2026 | تطوير فريق عمل طلاب SVU</p>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>