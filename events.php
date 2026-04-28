<?php
include("db.php");
/* جلب جميع الفعاليات بترتيب التاريخ */
$sql = "SELECT * FROM events ORDER BY event_date ASC";
$result = mysqli_query($conn, $sql);

/* دالة الألوان لتتوافق مع CSS */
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
  <title>استكشف الفعاليات | دليل فعاليات SVU</title>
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
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
          <ul class="navbar-nav gap-2">
            <li class="nav-item"><a class="nav-link" href="index.php">الرئيسية</a></li>
            <li class="nav-item"><a class="nav-link active" href="events.php">استكشف الفعاليات</a></li>
            <li class="nav-item"><a class="nav-link" href="about.php">من نحن</a></li>
            <li class="nav-item"><a class="nav-link btn btn-outline-primary px-4" href="contact.php">تواصل معنا</a></li>
          </ul>
        </div>
      </nav>
    </div>
  </header>

  <section class="page-hero py-5 text-center">
    <div class="container">
      <h1 class="fw-bold">جميع الفعاليات الجامعية</h1>
      <p class="text-muted">استخدم الفلاتر أدناه للعثور على ما يناسب اهتماماتك</p>
    </div>
  </section>

  <div class="container py-5">
    <div class="row g-4">
      <div class="col-lg-3">
        <div class="card filters-card p-4 shadow-sm border-0 sticky-top" style="top: 100px;">
          <h5 class="fw-bold mb-4"><i class="fas fa-filter text-primary me-2"></i> تصفية النتائج</h5>
          
          <div class="mb-4">
            <label class="form-label small fw-bold">البحث بالاسم</label>
            <input type="text" id="searchInput" class="form-control" placeholder="ابحث عن فعالية...">
          </div>

          <div class="mb-4">
            <label class="form-label small fw-bold">التصنيف</label>
            <select id="categoryFilter" class="form-select">
              <option value="">كل التصنيفات</option>
              <option value="تعليم">تعليم</option>
              <option value="تقنية">تقنية</option>
              <option value="ثقافة">ثقافة</option>
              <option value="رياضة">رياضة</option>
            </select>
          </div>

          <button id="resetFilters" class="btn btn-outline-secondary w-100">إعادة تعيين</button>
        </div>
      </div>

      <div class="col-lg-9">
        <div class="row g-4" id="eventsGrid">
          <?php while($row = mysqli_fetch_assoc($result)): ?>
          <div class="col-md-6 col-xl-4 event-item-container" 
               data-title="<?php echo $row['title']; ?>" 
               data-category="<?php echo $row['category']; ?>">
            <div class="card h-100 event-card">
              <img src="assets/img/<?php echo $row['image']; ?>" class="card-img-top" alt="...">
              <div class="card-body">
                <span class="badge <?php echo getBadgeClass($row['category']); ?> mb-2">
                   <?php echo $row['category']; ?>
                </span>
                <h5 class="card-title fw-bold mb-3"><?php echo $row['title']; ?></h5>
                <p class="small text-muted mb-2"><i class="fas fa-calendar-alt me-1"></i> <?php echo $row['event_date']; ?></p>
                <p class="small text-muted mb-3"><i class="fas fa-map-marker-alt me-1"></i> <?php echo $row['location']; ?></p>
                <a href="event.php?id=<?php echo $row['id']; ?>" class="btn btn-primary w-100">عرض التفاصيل</a>
              </div>
            </div>
          </div>
          <?php endwhile; ?>
        </div>

        <div id="noResults" class="text-center py-5" style="display: none;">
          <i class="fas fa-search fa-3x text-muted mb-3"></i>
          <h4>لم يتم العثور على فعاليات</h4>
          <p>جرّب تغيير كلمات البحث أو الفلاتر</p>
        </div>
      </div>
    </div>
  </div>

  <footer class="footer mt-5">
    </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    /* نظام الفلترة السريع */
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    const items = document.querySelectorAll('.event-item-container');
    const noResults = document.getElementById('noResults');

    function filterEvents() {
      let hasVisible = false;
      const searchVal = searchInput.value.toLowerCase();
      const catVal = categoryFilter.value;

      items.forEach(item => {
        const title = item.getAttribute('data-title').toLowerCase();
        const cat = item.getAttribute('data-category');
        
        const matchSearch = title.includes(searchVal);
        const matchCat = catVal === "" || cat === catVal;

        if (matchSearch && matchCat) {
          item.style.display = "block";
          hasVisible = true;
        } else {
          item.style.display = "none";
        }
      });

      noResults.style.display = hasVisible ? "none" : "block";
    }

    searchInput.addEventListener('input', filterEvents);
    categoryFilter.addEventListener('change', filterEvents);
    document.getElementById('resetFilters').addEventListener('click', () => {
      searchInput.value = "";
      categoryFilter.value = "";
      filterEvents();
    });
  </script>
</body>
</html>