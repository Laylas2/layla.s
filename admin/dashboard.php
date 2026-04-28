<?php
session_start();
include("../db.php");

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM events ORDER BY event_date ASC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>لوحة التحكم - دليل فعاليات الجامعة الافتراضية</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body class="bg-light">

  <section class="py-5">
    <div class="container">
      <div class="bg-white rounded-4 shadow-sm p-4 p-lg-5">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
          <div>
            <h2 class="fw-bold mb-1">لوحة تحكم المشرف</h2>
            <p class="text-muted mb-0">مرحبًا، <?php echo htmlspecialchars($_SESSION["admin"]); ?></p>
          </div>

          <div class="d-flex gap-2 flex-wrap">
            <a href="add_event.php" class="btn btn-primary">إضافة فعالية</a>
            <a href="logout.php" class="btn btn-outline-danger">تسجيل الخروج</a>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle text-center">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>الصورة</th>
                <th>العنوان</th>
                <th>التصنيف</th>
                <th>المكان</th>
                <th>التاريخ</th>
                <th>الإجراءات</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                  <tr>
                    <td><?php echo $row["id"]; ?></td>
                    <td>
                      <img 
                        src="../assets/img/<?php echo htmlspecialchars($row["image"]); ?>" 
                        alt="<?php echo htmlspecialchars($row["title"]); ?>" 
                        width="80"
                        class="rounded"
                      >
                    </td>
                    <td><?php echo htmlspecialchars($row["title"]); ?></td>
                    <td><?php echo htmlspecialchars($row["category"]); ?></td>
                    <td><?php echo htmlspecialchars($row["location"]); ?></td>
                    <td><?php echo htmlspecialchars($row["event_date"]); ?></td>
                    <td>
                      <a href="edit_event.php?id=<?php echo $row["id"]; ?>" class="btn btn-sm btn-warning">تعديل</a>
                      <a href="delete_event.php?id=<?php echo $row["id"]; ?>" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذه الفعالية؟');">حذف</a>
                    </td>
                  </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr>
                  <td colspan="7">لا توجد فعاليات حاليًا.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </section>

</body>
</html>