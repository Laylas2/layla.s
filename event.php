<?php
include("db.php");

/* التأكد من وجود ID الفعالية */
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("لم يتم تحديد الفعالية بشكل صحيح.");
}

$id = (int) $_GET['id'];

/* جلب بيانات الفعالية */
$sql = "SELECT * FROM events WHERE id = $id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    die("عذراً، هذه الفعالية غير موجودة حالياً.");
}

$event = mysqli_fetch_assoc($result);

/* جلب فعاليات ذات صلة من نفس التصنيف */
$category = mysqli_real_escape_string($conn, $event['category']);
$related_sql = "SELECT * FROM events 
                WHERE category = '$category' AND id != $id 
                ORDER BY event_date ASC 
                LIMIT 2";
$related_result = mysqli_query($conn, $related_sql);

/* دالة ألوان التصنيفات المتوافقة مع CSS الجديد */
function getBadgeClass($category) {
    switch ($category) {
        case 'تعليم': return 'bg-info text-white'; /* فيروزي */
        case 'تقنية': return 'bg-primary';        /* أرجواني */
        case 'ثقافة': return 'bg-warning text-dark';
        case 'رياضة': return 'bg-danger';
        case 'ورشات': return 'bg-success';
        default: return 'bg-primary';
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $event['title']; ?> | دليل فعاليات SVU</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="bg-light">

  <header class="main-header">
    <div class="container">
      <nav class="navbar navbar-expand-lg py-3">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
          <h5 class="mb-0 fw-bold">دليل فعاليات SVU</h5>
        </a>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
          <ul class="navbar-nav gap-2">
            <li class="nav-item"><a class="nav-link" href="index.php">الرئيسية</a></li>
            <li class="nav-item"><a class="nav-link" href="events.php">الفعاليات</a></li>
            <li class="nav-item"><a class="nav-link" href="about.php">من نحن</a></li>
            <li class="nav-item"><a class="nav-link btn btn-outline-primary px-4" href="contact.php">تواصل معنا</a></li>
          </ul>
        </div>
      </nav>
    </div>
  </header>

  <main class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">الرئيسية</a></li>
        <li class="breadcrumb-item"><a href="events.php">الفعاليات</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?php echo $event['title']; ?></li>
      </ol>
    </nav>

    <div class="row g-4">
      <div class="col-lg-8">
        <div class="card event-details-card shadow-sm border-0">
          <img src="assets/img/events/<?php echo $event['image']; ?>" class="card-img-top p-2 rounded-4" alt="<?php echo $event['title']; ?>">
          <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <span class="badge <?php echo getBadgeClass($event['category']); ?> fs-6 px-3 py-2">
                <?php echo $event['category']; ?>
              </span>
            </div>
            <h2 class="fw-bold mb-4"><?php echo $event['title']; ?></h2>
            <div class="event-description">
              <h5 class="fw-bold mb-3 border-bottom pb-2">وصف الفعالية</h5>
              <p class="text-muted" style="white-space: pre-line;">
                <?php echo $event['description']; ?>
              </p>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card shadow-sm border-0 p-4 mb-4">
          <h5 class="fw-bold mb-4 border-bottom pb-2">معلومات الحضور</h5>
          <div class="event-meta-list">
            <div class="d-flex align-items-center mb-3">
              <i class="fas fa-calendar-check text-primary fa-lg me-3"></i>
              <div>
                <small class="text-muted d-block">تاريخ الفعالية</small>
                <strong><?php echo $event['event_date']; ?></strong>
              </div>
            </div>
            <div class="d-flex align-items-center mb-3">
              <i class="fas fa-map-marker-alt text-primary fa-lg me-3"></i>
              <div>
                <small class="text-muted d-block">الموقع / المنصة</small>
                <strong><?php echo $event['location']; ?></strong>
              </div>
            </div>
            <div class="d-flex align-items-center">
              <i class="fas fa-clock text-primary fa-lg me-3"></i>
              <div>
                <small class="text-muted d-block">وقت البدء</small>
                <strong><?php echo isset($event['event_time']) ? $event['event_time'] : 'يحدد لاحقاً'; ?></strong>
              </div>
            </div>
          </div>
          <hr>
          <button class="btn btn-primary btn-lg w-100 mt-2 shadow-sm">سجل اهتمامك الآن</button>
        </div>

        <?php if(mysqli_num_rows($related_result) > 0): ?>
        <div class="related-section">
          <h5 class="fw-bold mb-3">فعاليات مشابهة</h5>
          <?php while($rel = mysqli_fetch_assoc($related_result)): ?>
          <div class="card related-card mb-3 border-0 shadow-sm p-2" onclick="location.href='event.php?id=<?php echo $rel['id']; ?>'" style="cursor: pointer;">
            <div class="row g-0 align-items-center">
              <div class="col-4">
                <img src="assets/img/events/<?php echo $rel['image']; ?>" class="img-fluid rounded" alt="...">
              </div>
              <div class="col-8 px-3">
                <h6 class="fw-bold mb-1" style="font-size: 0.9rem;"><?php echo $rel['title']; ?></h6>
                <small class="text-muted d-block mb-1" style="font-size: 0.8rem;">
                  <i class="far fa-calendar-alt"></i> <?php echo $rel['event_date']; ?>
                </small>
                <span class="badge <?php echo getBadgeClass($rel['category']); ?>" style="font-size: 0.7rem;">
                  <?php echo $rel['category']; ?>
                </span>
              </div>
            </div>
          </div>
          <?php endwhile; ?>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </main>

  <footer class="footer mt-5">
    <div class="container text-center">
       <p>جميع الحقوق محفوظة &copy; 2026 | دليل فعاليات SVU</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>