<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>تواصل معنا | دليل فعاليات SVU</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="bg-light">

  <header class="main-header shadow-sm">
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
            <li class="nav-item"><a class="nav-link" href="events.php">الفعاليات</a></li>
            <li class="nav-item"><a class="nav-link" href="about.php">من نحن</a></li>
            <li class="nav-item"><a class="nav-link active btn btn-primary text-white px-4" href="contact.php">تواصل معنا</a></li>
          </ul>
        </div>
      </nav>
    </div>
  </header>

  <section class="page-hero py-5 text-center">
    <div class="container">
      <h1 class="fw-bold">يسعدنا سماع صوتك</h1>
      <p class="text-muted">لديك استفسار؟ اقتراح لفعالية جديدة؟ لا تتردد بمراسلتنا</p>
    </div>
  </section>

  <main class="container py-5">
    <div class="row g-5">
      
      <div class="col-lg-5">
        <div class="contact-info-card bg-white p-4 rounded-4 shadow-sm mb-4">
          <div class="d-flex align-items-center mb-4">
            <div class="icon-box bg-primary-subtle p-3 rounded-3 me-3">
              <i class="fas fa-envelope fa-xl text-primary"></i>
            </div>
            <div>
              <h6 class="fw-bold mb-1">البريد الإلكتروني</h6>
              <p class="text-muted mb-0">info@svu-events.com</p>
            </div>
          </div>

          <div class="d-flex align-items-center mb-4">
            <div class="icon-box bg-info-subtle p-3 rounded-3 me-3">
              <i class="fas fa-phone-alt fa-xl text-info"></i>
            </div>
            <div>
              <h6 class="fw-bold mb-1">رقم الهاتف</h6>
              <p class="text-muted mb-0">0997526538</p>
            </div>
          </div>

          <div class="d-flex align-items-center">
            <div class="icon-box bg-primary-subtle p-3 rounded-3 me-3">
              <i class="fas fa-map-marker-alt fa-xl text-primary"></i>
            </div>
            <div>
              <h6 class="fw-bold mb-1">الموقع</h6>
              <p class="text-muted mb-0">الجمهورية العربية السورية، الجامعة الافتراضية</p>
            </div>
          </div>
        </div>

        <div class="bg-primary text-white p-4 rounded-4 shadow-sm text-center">
          <h5 class="fw-bold mb-3">تابعنا على المنصات</h5>
          <div class="d-flex justify-content-center gap-3">
            <a href="#" class="btn btn-light btn-sm rounded-circle"><i class="fab fa-facebook-f text-primary"></i></a>
            <a href="#" class="btn btn-light btn-sm rounded-circle"><i class="fab fa-instagram text-primary"></i></a>
            <a href="#" class="btn btn-light btn-sm rounded-circle"><i class="fab fa-linkedin-in text-primary"></i></a>
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="card border-0 shadow-sm p-4 rounded-4">
          <h4 class="fw-bold mb-4">أرسل لنا رسالة مباشرة</h4>
          
          <div id="formAlert" class="alert d-none mb-4" role="alert"></div>

          <form id="contactForm">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-bold">الاسم الكامل</label>
                <input type="text" id="userName" class="form-control bg-light border-0 py-3" placeholder="أدخل اسمك هنا" required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-bold">البريد الإلكتروني</label>
                <input type="email" id="userEmail" class="form-control bg-light border-0 py-3" placeholder="name@example.com" required>
              </div>
              <div class="col-12">
                <label class="form-label fw-bold">الموضوع</label>
                <select class="form-select bg-light border-0 py-3">
                  <option selected disabled>اختر سبب التواصل</option>
                  <option>استفسار عن فعالية</option>
                  <option>اقتراح شراكة</option>
                  <option>مشكلة تقنية</option>
                  <option>أخرى</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label fw-bold">نص الرسالة</label>
                <textarea id="userMessage" class="form-control bg-light border-0 py-3" rows="5" placeholder="اكتب رسالتك بالتفصيل..." required></textarea>
              </div>
              <div class="col-12 text-end">
                <button type="submit" class="btn btn-primary btn-lg px-5 shadow">إرسال الرسالة الآن</button>
              </div>
            </div>
          </form>
        </div>
      </div>

    </div>
  </main>

  <footer class="footer mt-5">
    <div class="container text-center">
      <p class="mb-0 small">جميع الحقوق محفوظة &copy; 2026 | تطوير فريق طالبات SVU</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // نظام إرسال وهمي لاختبار التجربة
    const form = document.getElementById('contactForm');
    const alertBox = document.getElementById('formAlert');

    form.addEventListener('submit', function(e) {
      e.preventDefault();
      
      // إظهار تنبيه النجاح باللون الأخضر (الفيروزي)
      alertBox.className = 'alert alert-success d-block';
      alertBox.innerHTML = '<i class="fas fa-check-circle me-2"></i> شكراً لك! تم إرسال رسالتك بنجاح وسنقوم بالرد عليك قريباً.';
      
      // مسح المدخلات
      form.reset();
      
      // إخفاء التنبيه بعد 5 ثواني
      setTimeout(() => {
        alertBox.className = 'alert d-none';
      }, 5000);
    });
  </script>
</body>
</html>