<?php
$pageTitle = 'قائمة التسجيلات';
require '../header.php';
require '../config/db.php';

// قراءة كل التسجيلات مع اسم الورشة (JOIN)
try {
    $stmt = $pdo->query(
        "SELECT r.id, r.name, r.email, r.created_at,
                w.id AS workshop_id, w.title AS workshop_title
         FROM registrations r
         INNER JOIN workshops w ON w.id = r.workshop_id
         ORDER BY r.id DESC"
    );
    $registrations = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('List failed: ' . $e->getMessage());
    $registrations = [];
    $errorMessage = 'تعذر جلب التسجيلات.';
}

// رسائل من صفحات أخرى (نجاح/خطأ)
$flash = $_GET['msg'] ?? '';
$flashMap = [
    'created' => ['نوع' => 'success', 'نص' => 'تمت إضافة التسجيل بنجاح.'],
    'updated' => ['نوع' => 'success', 'نص' => 'تم تحديث التسجيل بنجاح.'],
    'deleted' => ['نوع' => 'success', 'نص' => 'تم حذف التسجيل.'],
    'notfound' => ['نوع' => 'error',  'نص' => 'السجل غير موجود.'],
    'duplicate' => ['نوع' => 'error', 'نص' => 'هذا البريد مسجل مسبقاً بنفس الورشة.'],
];
?>

<main>
    <h1>قائمة التسجيلات</h1>

    <?php if (isset($errorMessage)): ?>
        <p class="msg error"><?php echo htmlspecialchars($errorMessage); ?></p>
    <?php endif; ?>

    <?php if (isset($flashMap[$flash])): ?>
        <p class="msg <?php echo htmlspecialchars($flashMap[$flash]['نوع']); ?>">
            <?php echo htmlspecialchars($flashMap[$flash]['نص']); ?>
        </p>
    <?php endif; ?>

    <p style="text-align:center; margin-bottom:1rem;">
        <a href="create.php" class="btn-primary">+ إضافة تسجيل جديد</a>
    </p>

    <?php if (empty($registrations)): ?>
        <p class="msg error" style="background:#f1f5f9; color:#475569;">
            لا توجد تسجيلات بعد.
        </p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الاسم</th>
                        <th>البريد</th>
                        <th>الورشة</th>
                        <th>تاريخ التسجيل</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registrations as $r): ?>
                        <tr>
                            <td><?php echo (int)$r['id']; ?></td>
                            <td><?php echo htmlspecialchars($r['name']); ?></td>
                            <td><?php echo htmlspecialchars($r['email']); ?></td>
                            <td><?php echo htmlspecialchars($r['workshop_title']); ?></td>
                            <td><?php echo htmlspecialchars($r['created_at']); ?></td>
                            <td class="actions">
                                <a href="edit.php?id=<?php echo (int)$r['id']; ?>">تعديل</a>

                                <!-- حذف عبر POST بعد تأكيد JS -->
                                <form action="delete.php" method="post" class="inline-form"
                                      onsubmit="return confirm('هل أنت متأكد من حذف هذا التسجيل؟');">
                                    <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
                                    <button type="submit" class="btn-danger">حذف</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>

<?php require '../footer.php'; ?>