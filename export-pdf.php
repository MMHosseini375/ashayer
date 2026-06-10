<?php
session_start();

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: index.php');
    exit();
}

$projectsFile = __DIR__ . '/data/projects.json';
$allProjects = [];

if (file_exists($projectsFile)) {
    $allProjects = json_decode(file_get_contents($projectsFile), true) ?: [];
}

// اگر شناسه تکی ارسال شده باشد
$singleId = $_GET['single_id'] ?? '';

if (!empty($singleId)) {
    // فقط یک پروژه خاص
    $projects = array_filter($allProjects, function($p) use ($singleId) {
        return ($p['id'] ?? '') === $singleId;
    });
    $projects = array_values($projects);
    $reportTitle = 'گزارش تک پروژه';
} else {
    // همه پروژه‌ها (با جستجو)
    $search = $_GET['search'] ?? '';
    $projects = $allProjects;

    if ($search) {
        $projects = array_filter($projects, function($p) use ($search) {
            return stripos($p['project_name'] ?? '', $search) !== false ||
                   stripos($p['full_name'] ?? '', $search) !== false ||
                   stripos($p['id'] ?? '', $search) !== false;
        });
        $projects = array_values($projects);
    }

    $reportTitle = 'گزارش کلی پروژه‌ها';
}

// اگر فقط یک پروژه است، نمایش جزئیات کامل
$singleProject = (count($projects) === 1) ? $projects[0] : null;
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>گزارش پروژه - نسخه چاپ</title>
    <link rel="stylesheet" href="assets/css/export-pdf.css">
</head>
<body>
    <div class="header">
        <h1>اداره کل امور عشایر استان چهارمحال و بختیاری</h1>
        <h2><?php echo $reportTitle; ?></h2>
    </div>

    <div class="info">
        <span>تاریخ گزارش: <?php echo date('Y/m/d'); ?></span>
        <span>تعداد پروژه‌ها: <?php echo count($projects); ?></span>
    </div>

    <?php if (empty($projects)): ?>
        <p style="text-align: center; color: #999;">هیچ پروژه‌ای برای نمایش وجود ندارد.</p>
    <?php elseif ($singleProject): ?>
        <!-- نمایش جزئیات کامل یک پروژه -->
        <div class="project-title">
            🏗️ پروژه: <?php echo htmlspecialchars($singleProject['project_name'] ?? 'بدون نام'); ?>
        </div>

        <div class="detail-section">
            <h4>📋 اطلاعات اولیه</h4>
            <div class="detail-row">
                <div class="detail-item"><label>کد پروژه</label><span><?php echo htmlspecialchars($singleProject['id'] ?? '-'); ?></span></div>
                <div class="detail-item"><label>نام کاربر</label><span><?php echo htmlspecialchars($singleProject['full_name'] ?? '-'); ?></span></div>
                <div class="detail-item"><label>استان</label><span><?php echo htmlspecialchars($singleProject['province'] ?? 'چهارمحال و بختیاری'); ?></span></div>
                <div class="detail-item"><label>شهرستان</label><span><?php echo htmlspecialchars($singleProject['city'] ?? '-'); ?></span></div>
                <div class="detail-item"><label>بخش</label><span><?php echo htmlspecialchars($singleProject['district'] ?? '-'); ?></span></div>
                <div class="detail-item"><label>منطقه عشایری</label><span><?php echo htmlspecialchars($singleProject['region'] ?? '-'); ?></span></div>
                <div class="detail-item"><label>نوع پروژه</label><span><?php echo ($singleProject['project_type'] ?? '') === 'water' ? 'تأمین آب' : 'تأمین راه'; ?></span></div>
                <div class="detail-item"><label>تاریخ ثبت</label><span><?php echo htmlspecialchars($singleProject['date'] ?? '-'); ?></span></div>
            </div>
        </div>

        <?php if (($singleProject['project_type'] ?? '') === 'water'): ?>
            <!-- جزئیات پروژه آب -->
            <div class="detail-section">
                <h4>💧 مشخصات پروژه آب</h4>
                <div class="detail-row">
                    <div class="detail-item"><label>نوع پروژه</label><span><?php echo ($singleProject['water_type'] ?? '') === 'linear' ? 'خطی' : 'نقطه‌ای'; ?></span></div>
                    <div class="detail-item"><label>طول مسیر</label><span><?php echo htmlspecialchars($singleProject['route_length'] ?? '-'); ?> متر</span></div>
                    <div class="detail-item"><label>طول رایتاپه</label><span><?php echo htmlspecialchars($singleProject['rightape_length'] ?? '-'); ?> متر</span></div>
                </div>
            </div>

            <div class="detail-section">
                <h4>👥 بهره‌برداران</h4>
                <div class="detail-row">
                    <div class="detail-item"><label>ایل</label><span><?php echo htmlspecialchars($singleProject['tribe'] ?? '-'); ?></span></div>
                    <div class="detail-item"><label>طایفه</label><span><?php echo htmlspecialchars($singleProject['clan'] ?? '-'); ?></span></div>
                    <div class="detail-item"><label>تیره</label><span><?php echo htmlspecialchars($singleProject['sub_clan'] ?? '-'); ?></span></div>
                    <div class="detail-item"><label>تعداد خانوار</label><span><?php echo htmlspecialchars($singleProject['households'] ?? '-'); ?></span></div>
                    <div class="detail-item"><label>تعداد دام</label><span><?php echo htmlspecialchars($singleProject['livestock'] ?? '-'); ?></span></div>
                </div>
            </div>

            <div class="detail-section">
                <h4>💰 اطلاعات مالی</h4>
                <div class="detail-row">
                    <div class="detail-item"><label>پیمانکار</label><span><?php echo htmlspecialchars($singleProject['contractor_name'] ?? '-'); ?></span></div>
                    <div class="detail-item"><label>مبلغ قرارداد</label><span><?php echo htmlspecialchars($singleProject['contract_amount'] ?? '-'); ?> ریال</span></div>
                </div>
            </div>
        <?php else: ?>
            <!-- جزئیات پروژه راه -->
            <div class="detail-section">
                <h4>🛣️ مشخصات پروژه راه</h4>
                <div class="detail-row">
                    <div class="detail-item"><label>نوع پروژه</label><span><?php echo ($singleProject['road_type'] ?? '') === 'construction' ? 'احداثی' : 'مرمت و بازگشایی'; ?></span></div>
                    <div class="detail-item"><label>طول مسیر</label><span><?php echo htmlspecialchars($singleProject['route_length'] ?? '-'); ?> متر</span></div>
                    <div class="detail-item"><label>طول رایتاپه</label><span><?php echo htmlspecialchars($singleProject['rightape_length'] ?? '-'); ?> متر</span></div>
                </div>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <!-- نمایش جدول چند پروژه -->
        <table>
            <thead>
                <tr>
                    <th>ردیف</th>
                    <th>کد پروژه</th>
                    <th>نام پروژه</th>
                    <th>کاربر</th>
                    <th>نوع پروژه</th>
                    <th>تاریخ ثبت</th>
                    <th>شهرستان</th>
                    <th>بخش</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($projects as $i => $project): ?>
                <tr>
                    <td><?php echo $i + 1; ?></td>
                    <td><?php echo htmlspecialchars($project['id'] ?? ''); ?></td>
                    <td><strong><?php echo htmlspecialchars($project['project_name'] ?? ''); ?></strong></td>
                    <td><?php echo htmlspecialchars($project['user'] ?? ''); ?></td>
                    <td><?php echo ($project['project_type'] ?? '') === 'water' ? 'تأمین آب' : 'تأمین راه'; ?></td>
                    <td><?php echo htmlspecialchars($project['date'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($project['city'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($project['district'] ?? ''); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <button class="print-btn no-print" onclick="window.print()">🖨️ چاپ گزارش</button>
</body>
</html>
