<?php
session_start();
include("../db.php");

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = mysqli_real_escape_string($conn, $_POST["title"]);
    $description = mysqli_real_escape_string($conn, $_POST["description"]);
    $category = mysqli_real_escape_string($conn, $_POST["category"]);
    $location = mysqli_real_escape_string($conn, $_POST["location"]);
    $event_date = mysqli_real_escape_string($conn, $_POST["event_date"]);
    $image = mysqli_real_escape_string($conn, $_POST["image"]);

    $sql = "INSERT INTO events (title, description, category, location, event_date, image)
            VALUES ('$title', '$description', '$category', '$location', '$event_date', '$image')";

    if (mysqli_query($conn, $sql)) {
        header("Location: dashboard.php");
        exit();
    } else {
        $message = "حدث خطأ أثناء إضافة الفعالية.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>إضافة فعالية جديدة</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body class="bg-light">

  <section class="py-5">
    <div class="container">
      <div class="bg-white rounded-4 shadow-sm p-4 p-lg-5">
        
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
          <div>
            <h2 class="fw-bold mb-1">إضافة فعالية جديدة</h2>
            <p class="text-muted mb-0">أدخل بيانات الفعالية ثم احفظها في قاعدة البيانات</p>
          </div>

          <a href="dashboard.php" class="btn btn-outline-secondary">العودة إلى لوحة التحكم</a>
        </div>

        <?php if (!empty($message)): ?>
          <div class="alert alert-danger">
            <?php echo $message; ?>
          </div>
        <?php endif; ?>

        <form method="POST" action="">
          <div class="row g-3">

            <div class="col-md-6">
              <label class="form-label fw-semibold">عنوان الفعالية</label>
              <input type="text" name="title" class="form-control" required>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">التصنيف</label>
              <select name="category" class="form-select" required>
                <option value="">اختر التصنيف</option>
                <option value="ثقافة">ثقافة</option>
                <option value="رياضة">رياضة</option>
                <option value="موسيقى">موسيقى</option>
                <option value="ورشات">ورشات</option>
                <option value="تقنية">تقنية</option>
                <option value="تعليم">تعليم</option>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">المكان</label>
              <input type="text" name="location" class="form-control" required>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">التاريخ</label>
              <input type="date" name="event_date" class="form-control" required>
            </div>

            <div class="col-md-12">
              <label class="form-label fw-semibold">اسم الصورة</label>
              <input type="text" name="image" class="form-control" placeholder="مثال: event7.jpg" required>
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold">وصف الفعالية</label>
              <textarea name="description" class="form-control" rows="5" required></textarea>
            </div>

            <div class="col-12 d-flex gap-2 flex-wrap">
              <button type="submit" class="btn btn-primary">حفظ الفعالية</button>
              <a href="dashboard.php" class="btn btn-outline-danger">إلغاء</a>
            </div>

          </div>
        </form>

      </div>
    </div>
  </section>

</body>
</html>