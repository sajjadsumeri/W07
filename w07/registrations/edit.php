<?php
$pageTitle = 'تعديل تسجيل';
require '../header.php';
require '../config/db.php';

// جلب الورش
$workshops = [];
try {
    $stmt = $pdo->query("SELECT id, title FROM workshops ORDER BY id");
    $workshops = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Workshops load failed: ' . $e->getMessage());
}

// التحقق من id
$id = isset($_GET["id"]) && is_string($_GET["id"]) ? trim($_GET["id"]) : "";
if ($id === "" || !ctype_digit($id)) {
    header("Location: list.php?msg=notfound");
    exit;
}
$id = (int)$id;

// جلب السجل
try {
    $stmt = $pdo->prepare(
        "SELECT id, name, email, workshop_id FROM registrations WHERE id = :id"
    );
    $stmt->execute([":id" => $id]);
    $reg = $stmt->fetch();
    if (!$reg) {
        header("Location: list.php?msg=notfound");
        exit;
    }
} catch (PDOException $e) {
    error_log('Fetch failed: ' . $e->getMessage());
    header("Location: list.php?msg=notfound");
    exit;
}

$name = $reg["name"];
$email = $reg["email"];
$workshopId = (string)$reg["workshop_id"];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = isset($_POST["name"]) && is_string($_POST["name"]) ? trim($_POST["name"]) : "";
    $email = isset($_POST["email"]) && is_string($_POST["email"]) ? trim($_POST["email"]) : "";
    $workshopId = isset($_POST["workshop_id"]) && is_string($_POST["workshop_id"]) ? trim($_POST["workshop_id"]) : "";

    if ($name === "") $errors["name"] = "الاسم مطلوب.";
    if ($email === "") {
        $errors["email"] = "البريد مطلوب.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "البريد غير صالح.";
    }

    $allowedIds = array_map(fn($w) => (int)$w["id"], $workshops);
    if ($workshopId === "") {
        $errors["workshop_id"] = "اختر ورشة.";
    } elseif (!ctype_digit($workshopId) || !in_array((int)$workshopId, $allowedIds, true)) {
        $errors["workshop_id"] = "الورشة غير مسموحة.";
    }

    if (empty($errors)) {
        try {
            // === استعلام UPDATE واحد — شرحه في التوثيق ===
            $stmt = $pdo->prepare(
                "UPDATE registrations
                 SET name = :name, email = :email, workshop_id = :wid
                 WHERE id = :id"
            );
            $stmt->execute([
                ":name" => $name,
                ":email" => $email,
                ":wid" => (int)$workshopId,
                ":id" => $id,
            ]);
            header("Location: list.php?msg=updated");
            exit;
        } catch (PDOException $e) {
            error_log('Update failed: ' . $e->getMessage());
            if ($e->getCode() === "23000") {
                $errors["general"] = "هذا البريد مسجل مسبقاً بنفس الورشة.";
            } else {
                $errors["general"] = "تعذر تحديث التسجيل.";
            }
        }
    }
}
?>

<main>
    <h1>تعديل تسجيل #<?php echo (int)$id; ?></h1>

    <?php if (isset($errors["general"])): ?>
        <p class="msg error"><?php echo htmlspecialchars($errors["general"]); ?></p>
    <?php endif; ?>

    <form action="edit.php?id=<?php echo (int)$id; ?>" method="post" class="register-form" novalidate>
        <div class="form-group">
            <label for="name">الاسم</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>">
            <?php if (isset($errors["name"])): ?>
                <span class="error"><?php echo htmlspecialchars($errors["name"]); ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="email">البريد الإلكتروني</label>
            <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
            <?php if (isset($errors["email"])): ?>
                <span class="error"><?php echo htmlspecialchars($errors["email"]); ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="workshop_id">الورشة</label>
            <select id="workshop_id" name="workshop_id">
                <option value="">— اختر —</option>
                <?php foreach ($workshops as $w): ?>
                    <option value="<?php echo (int)$w["id"]; ?>"
                        <?php echo ((string)$w["id"] === $workshopId) ? "selected" : ""; ?>>
                        <?php echo htmlspecialchars($w["title"]); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors["workshop_id"])): ?>
                <span class="error"><?php echo htmlspecialchars($errors["workshop_id"]); ?></span>
            <?php endif; ?>
        </div>

        <button type="submit">تحديث</button>
        <a href="list.php" class="btn-link">رجوع</a>
    </form>
</main>

<?php require '../footer.php'; ?>