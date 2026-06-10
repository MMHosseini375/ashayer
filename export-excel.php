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
    $filename = 'project_' . $singleId . '_' . date('Y-m-d_His') . '.csv';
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

    $filename = 'all_projects_' . date('Y-m-d_His') . '.csv';
}

// تنظیم هدر برای CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');

// نوشتن BOM برای UTF-8
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// هدرهای CSV
fputcsv($output, [
    'کد پروژه',
    'نام پروژه',
    'کاربر',
    'نوع پروژه',
    'تاریخ ثبت',
    'استان',
    'شهرستان',
    'بخش',
    'منطقه عشایری',
    'نوع فرعی',
    'طول مسیر',
    'طول رایتاپه',
    'ایل',
    'طایفه',
    'تیره',
    'تعداد خانوار',
    'جمعیت',
    'تعداد دام',
    'نیاز آبی',
    'پیمانکار',
    'مبلغ قرارداد'
]);

foreach ($projects as $project) {
    fputcsv($output, [
        $project['id'] ?? '',
        $project['project_name'] ?? '',
        $project['full_name'] ?? $project['user'] ?? '',
        ($project['project_type'] ?? '') === 'water' ? 'تأمین آب' : 'تأمین راه',
        $project['date'] ?? '',
        $project['province'] ?? 'چهارمحال و بختیاری',
        $project['city'] ?? '',
        $project['district'] ?? '',
        $project['region'] ?? '',
        ($project['project_type'] ?? '') === 'water' ?
            (($project['water_type'] ?? '') === 'linear' ? 'خطی' : 'نقطه‌ای') :
            (($project['road_type'] ?? '') === 'construction' ? 'احداثی' : 'مرمت و بازگشایی'),
        $project['route_length'] ?? '',
        $project['rightape_length'] ?? '',
        $project['tribe'] ?? '',
        $project['clan'] ?? '',
        $project['sub_clan'] ?? '',
        $project['households'] ?? '',
        $project['population'] ?? '',
        $project['livestock'] ?? '',
        $project['water_need'] ?? '',
        $project['contractor_name'] ?? '',
        $project['contract_amount'] ?? ''
    ]);
}

fclose($output);
exit();
?>
