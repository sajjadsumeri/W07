<?php
$pageTitle = 'الورش - مهرجان ميسان التقني';
require 'header.php';
require 'config/db.php';

$search = '';
$workshops = [];
$errorMessage = null;
$successMessage = null;

if (isset($_GET['success']) && $_GET['success'] === '1') {
    $successMessage = 'تم التسجيل بنجاح! العداد محدّث.';
}

try {
    if (isset($_GET['q']) && is_string($_GET['q'])) {
        $search = trim($_GET['q']);
    }

    $sql = "SELECT w.id,
                   w.title,
                   w.description,
                   w.capacity,
                   COUNT(r.id) AS registered_count
            FROM workshops w
            LEFT JOIN registrations r ON r.workshop_id = w.id
            %s
            GROUP BY w.id, w.title, w.description, w.capacity
            ORDER BY w.id";

    if ($search !== '') {
        $stmt = $pdo->prepare(sprintf($sql, "WHERE w.title LIKE :q OR w.description LIKE :q"));
        $stmt->execute([':q' => '%' . $search . '%']);
    } else {
        $stmt = $pdo->query(sprintf($sql, ""));
    }

    $workshops = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Workshops query failed: ' . $e->getMessage());
    $errorMessage = 'تعذر جلب الورش حالياً.';
}
?>

<main>
    <h1>الورش المتاحة</h1>

    <?php if ($successMessage): ?>
        <p class="msg success"><?php echo htmlspecialchars($successMessage); ?></p>
    <?php endif; ?>

    <form method="get" action="workshops.php" class="search-form">
        <input type="text" name="q" placeholder="ابحث عن ورشة..."
               value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">بحث</button>
    </form>

    <?php if ($errorMessage): ?>
        <p class="msg error"><?php echo htmlspecialchars($errorMessage); ?></p>
    <?php endif; ?>

    <?php if (empty($workshops)): ?>
        <p>لا توجد ورش لعرضها.</p>
    <?php else: ?>
        <div class="cards">
            <?php foreach ($workshops as $w): ?>
                <?php
                    $registered = (int)$w['registered_count'];
                    $capacity   = (int)$w['capacity'];
                    $isFull     = $registered >= $capacity;
                ?>
                <div class="card">
                    <h2><?php echo htmlspecialchars($w['title']); ?></h2>
                    <p><?php echo htmlspecialchars($w['description']); ?></p>

                    <div class="counter">
                        <span class="counter-label">المشاركون:</span>
                        <span class="counter-value <?php echo $isFull ? 'full' : ''; ?>">
                            <?php echo $registered; ?> / <?php echo $capacity; ?>
                        </span>
                    </div>

                    <?php if ($isFull): ?>
                        <p class="full-note">الورشة مكتملة العدد.</p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php require 'footer.php'; ?>