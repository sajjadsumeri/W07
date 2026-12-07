<?php
$pageTitle = 'مهرجان ميسان التقني';
require 'header.php';

// بيانات الفعالية
$event = [
    "title" => "DevFest Maysan 2026",
    "time"  => "5:00 PM",
    "date"  => "2026-10-23",
    "place" => "Maysan"
];
?>

<main>
    <h1>مهرجان ميسان التقني</h1>

    <img src="images/event.png" alt="صورة الحدث" class="event-img">

    <p>
        مهرجان ميسان التقني هو حدث سنوي يجمع المبرمجين
        والمصممين ورواد الأعمال في مكان واحد. يهدف إلى
        تبادل الخبرات وعرض أحدث المشاريع التقنية. يشمل
        المهرجان ورش عمل ومحاضرات ومسابقات برمجية.
        يُقام في مدينة العمارة ويستمر لثلاثة أيام.
    </p>

    <h2><?php echo htmlspecialchars($event["title"]); ?></h2>
    <ul>
        <li>الوقت: <?php echo htmlspecialchars($event["time"]); ?></li>
        <li>التاريخ: <?php echo htmlspecialchars($event["date"]); ?></li>
        <li>المكان: <?php echo htmlspecialchars($event["place"]); ?></li>
    </ul>
</main>

<?php require 'footer.php'; ?>