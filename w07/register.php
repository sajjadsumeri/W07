<?php
$pageTitle = 'تسجيل - مهرجان ميسان التقني';
require 'header.php';
require 'config/db.php';

// 1) جلب الورش من القاعدة (بمعاملات محضرة)
//    [id => title] — للاستخدام بالقائمة المنسدلة
$allowedWorkshops = [];

try {
    $stmt = $pdo->query("SELECT id, title FROM workshops ORDER BY id");
    while ($row = $stmt->fetch()) {
        $allowedWorkshops[(int)$row['id']] = $row['title'];
    }
} catch (PDOException $e) {
    error_log('Workshops load failed: ' . $e->getMessage());
    $allowedWorkshops = [];
}

// 2) قيم افتراضية (نحتفظ بمدخلات المستخدم عند الخطأ)
$name     = "";
$email    = "";
$workshop = "";
$errors   = [];


// 3) معالجة الطلب — POST فقط

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 3.1 استخراج القيم بأمان (تأكد إنها نصوص)
    $name     = isset($_POST["name"])     && is_string($_POST["name"])     ? trim($_POST["name"])     : "";
    $email    = isset($_POST["email"])    && is_string($_POST["email"])    ? trim($_POST["email"])    : "";
    $workshop = isset($_POST["workshop"]) && is_string($_POST["workshop"]) ? trim($_POST["workshop"]) : "";

    // 3.2 التحقق من الاسم
    if ($name === "") {
        $errors["name"] = "الاسم مطلوب ولا يمكن أن يكون مسافات فقط.";
    }

    // 3.3 التحقق من البريد
    if ($email === "") {
        $errors["email"] = "البريد الإلكتروني مطلوب.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "البريد الإلكتروني غير صالح.";
    }

    // 3.4 التحقق من الورشة (رقم صحيح + موجود ضمن المسموح)
    if ($workshop === "") {
        $errors["workshop"] = "اختر ورشة.";
    } elseif (!ctype_digit($workshop) || !array_key_exists((int)$workshop, $allowedWorkshops)) {
        $errors["workshop"] = "الورشة المختارة غير مسموحة.";
    }

    // 3.5 التحقق من السعة + الإدراج
    if (empty($errors)) {
        try {
            // (أ) جلب السعة والعدد الحالي للورشة المختارة
            $stmt = $pdo->prepare(
                "SELECT w.capacity,
                        (SELECT COUNT(*) FROM registrations r WHERE r.workshop_id = w.id) AS registered
                 FROM workshops w
                 WHERE w.id = :wid"
            );
            $stmt->execute([':wid' => (int)$workshop]);
            $row = $stmt->fetch();

            if (!$row) {
                // الورشة اختفت بين الجلب والإرسال (حالة نادرة)
                $errors["workshop"] = "الورشة غير موجودة.";
            } elseif ((int)$row['registered'] >= (int)$row['capacity']) {
                // الورشة مكتملة
                $errors["workshop"] = "الورشة مكتملة العدد.";
            } else {
                // (ب) إدراج التسجيل بمعاملات محضرة
                $stmt = $pdo->prepare(
                    "INSERT INTO registrations (workshop_id, name, email)
                     VALUES (:wid, :name, :email)"
                );
                $stmt->execute([
                    ':wid'   => (int)$workshop,
                    ':name'  => $name,
                    ':email' => $email,
                ]);

                // (ج) نجاح — إعادة توجيه لصفحة الورش مع رسالة نجاح
                header('Location: workshops.php?success=1');
                exit;
            }

        } catch (PDOException $e) {
            error_log('Registration insert failed: ' . $e->getMessage());

            // 23000 = خطأ قيد UNIQUE (بريد مكرر بنفس الورشة)
            if ($e->getCode() === '23000') {
                $errors["general"] = "هذا البريد مسجل مسبقاً بنفس الورشة.";
            } else {
                $errors["general"] = "تعذر حفظ التسجيل. حاول لاحقاً.";
            }
        }
    }
}
?>

<main>
    <h1>استمارة التسجيل</h1>

    <?php if (isset($errors["general"])): ?>
        <p class="msg error"><?php echo htmlspecialchars($errors["general"]); ?></p>
    <?php endif; ?>

    <?php if (empty($allowedWorkshops)): ?>
        <p class="msg error">لا توجد ورش متاحة حالياً. حاول لاحقاً.</p>
    <?php endif; ?>

    <form action="register.php" method="post" class="register-form" novalidate>

        <!-- الاسم -->
        <div class="form-group">
            <label for="name">اسم الشخص</label>
            <input type="text" id="name" name="name"
                   value="<?php echo htmlspecialchars($name); ?>">
            <?php if (isset($errors["name"])): ?>
                <span class="error"><?php echo htmlspecialchars($errors["name"]); ?></span>
            <?php endif; ?>
        </div>

        <!-- البريد -->
        <div class="form-group">
            <label for="email">البريد الإلكتروني</label>
            <input type="text" id="email" name="email"
                   value="<?php echo htmlspecialchars($email); ?>">
            <?php if (isset($errors["email"])): ?>
                <span class="error"><?php echo htmlspecialchars($errors["email"]); ?></span>
            <?php endif; ?>
        </div>

        <!-- الورشة -->
        <div class="form-group">
            <label for="workshop">اختيار الورشة</label>
            <select id="workshop" name="workshop">
                <option value="">— اختر —</option>
                <?php foreach ($allowedWorkshops as $id => $title): ?>
                    <option value="<?php echo (int)$id; ?>"
                        <?php echo ((string)$id === $workshop) ? "selected" : ""; ?>>
                        <?php echo htmlspecialchars($title); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors["workshop"])): ?>
                <span class="error"><?php echo htmlspecialchars($errors["workshop"]); ?></span>
            <?php endif; ?>
        </div>

        <button type="submit" <?php echo empty($allowedWorkshops) ? 'disabled' : ''; ?>>
            إرسال
        </button>
    </form>
</main>

<?php require 'footer.php'; ?>