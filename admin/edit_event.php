<?php
session_start();
include("../db.php");

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET["id"])) {
    header("Location: dashboard.php");
    exit();
}

$id = (int) $_GET["id"];
$message = "";

/* جلب بيانات الفعالية */
$sql = "SELECT * FROM events WHERE id = $id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    header("Location: dashboard.php");
    exit();
}

$row = mysqli_fetch_assoc($result);

/* عند الحفظ */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = mysqli_real_escape_string($conn, $_POST["title"]);
    $description = mysqli_real_escape_string($conn, $_POST["description"]);
    $category = mysqli_real_escape_string($conn, $_POST["category"]);
    $location = mysqli_real_escape_string($conn, $_POST["location"]);
    $event_date = mysqli_real_escape_string($conn, $_POST["event_date"]);
    $image = mysqli_real_escape_string($conn, $_POST["image"]);

    $update = "UPDATE events SET
        title='$title',
        description='$description',
        category='$category',
        location='$location',
        event_date='$event_date',
        image='$image'
        WHERE id=$id";

    if (mysqli_query($conn, $update)) {
        header("Location: dashboard.php");
        exit();
    } else {
        $message = "حدث خطأ أثناء التعديل.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>تعديل فعالية</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="../assets/css/styles.css">
</head>

<body class="bg-light">

<section class="py-5">
<div class="container">

<div class="bg-white rounded-4 shadow-sm p-4 p-lg-5">

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
<div>
<h2 class="fw-bold mb-1">تعديل فعالية</h2>
<p class="text-muted mb-0">عدّل البيانات ثم اضغط حفظ</p>
</div>

<a href="dashboard.php" class="btn btn-outline-secondary">العودة</a>
</div>

<?php if (!empty($message)): ?>
<div class="alert alert-danger">
<?php echo $message; ?>
</div>
<?php endif; ?>

<form method="POST">

<div class="row g-3">

<div class="col-md-6">
<label class="form-label fw-semibold">عنوان الفعالية</label>
<input type="text" name="title" class="form-control"
value="<?php echo htmlspecialchars($row["title"]); ?>" required>
</div>

<div class="col-md-6">
<label class="form-label fw-semibold">التصنيف</label>
<select name="category" class="form-select" required>

<?php
$cats = ["ثقافة","رياضة","موسيقى","ورشات","تقنية","تعليم"];

foreach($cats as $cat){
    $selected = ($row["category"] == $cat) ? "selected" : "";
    echo "<option value='$cat' $selected>$cat</option>";
}
?>

</select>
</div>

<div class="col-md-6">
<label class="form-label fw-semibold">المكان</label>
<input type="text" name="location" class="form-control"
value="<?php echo htmlspecialchars($row["location"]); ?>" required>
</div>

<div class="col-md-6">
<label class="form-label fw-semibold">التاريخ</label>
<input type="date" name="event_date" class="form-control"
value="<?php echo $row["event_date"]; ?>" required>
</div>

<div class="col-md-12">
<label class="form-label fw-semibold">اسم الصورة</label>
<input type="text" name="image" class="form-control"
value="<?php echo htmlspecialchars($row["image"]); ?>" required>
</div>

<div class="col-12">
<label class="form-label fw-semibold">الوصف</label>
<textarea name="description" rows="5" class="form-control" required><?php echo htmlspecialchars($row["description"]); ?></textarea>
</div>

<div class="col-12 d-flex gap-2 flex-wrap">
<button type="submit" class="btn btn-primary">حفظ التعديل</button>
<a href="dashboard.php" class="btn btn-outline-danger">إلغاء</a>
</div>

</div>

</form>

</div>
</div>
</section>

</body>
</html>