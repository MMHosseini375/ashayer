<?php
session_start();

// بررسی دسترسی کاربر عادی
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'user') {
    header('Location: index.php');
    exit();
}

$success = false;
$error = '';

// نمایش خطاهای PHP برای دیباگ (در محیط توسعه)
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // نمایش تمام داده‌های POST برای دیباگ
    // echo '<pre>'; print_r($_POST); echo '</pre>'; exit();

    $project = [];

    // بخش A: اطلاعات اولیه
    $project['full_name'] = trim($_POST['full_name'] ?? '');
    $project['province'] = 'چهارمحال و بختیاری';
    $project['city'] = trim($_POST['city'] ?? '');
    $project['district'] = trim($_POST['district'] ?? '');
    $project['region'] = trim($_POST['region'] ?? '');

    // بخش B: نوع پروژه
    $project['project_type'] = $_POST['project_type'] ?? '';

    if ($project['project_type'] === 'water') {
        // ============ اطلاعات پروژه آب ============

        // نام پروژه
        $project['project_name'] = trim($_POST['project_name_water'] ?? $_POST['project_name'] ?? '');

        // نوع پروژه آب
        $project['water_type'] = $_POST['water_type'] ?? '';

        // طول مسیر و رایتاپه
        $project['route_length'] = trim($_POST['route_length_water'] ?? $_POST['route_length'] ?? '');
        $project['rightape_length'] = trim($_POST['rightape_length_water'] ?? $_POST['rightape_length'] ?? '');

        // مختصات - کلید اصلی: از فیلدهای مخفی JSON استفاده می‌کنیم
        if (!empty($_POST['coordinates_water_json'])) {
            $project['coordinates'] = json_decode($_POST['coordinates_water_json'], true) ?: [];
        } else {
            // روش قدیمی برای پشتیبانی
            $project['coordinates'] = [];
            $coordX = $_POST['coord_x_water'] ?? $_POST['coord_x'] ?? [];
            $coordY = $_POST['coord_y_water'] ?? $_POST['coord_y'] ?? [];

            if (is_array($coordX) && is_array($coordY)) {
                foreach ($coordX as $i => $x) {
                    if (!empty($x) || !empty($coordY[$i] ?? '')) {
                        $project['coordinates'][] = [
                            'x' => trim($x),
                            'y' => trim($coordY[$i] ?? '')
                        ];
                    }
                }
            }
        }

        // اگر خطی است
        if ($project['water_type'] === 'linear') {
            $project['linear_type'] = $_POST['linear_type'] ?? '';

            // اگر پمپاژ است
            if ($project['linear_type'] === 'pumping') {
                $project['power_distance'] = trim($_POST['power_distance'] ?? '');
                $project['pump_type'] = trim($_POST['pump_type'] ?? '');
                $project['power_needed'] = trim($_POST['power_needed'] ?? '');
                $project['pipe_type'] = trim($_POST['pipe_type'] ?? '');
                $project['pipe_size'] = trim($_POST['pipe_size'] ?? '');
            }
        }

        // دبی آب
        $project['water_flow'] = trim($_POST['water_flow'] ?? '');

        // منبع تأمین آب
        $project['water_source_type'] = $_POST['water_source_type'] ?? '';
        $project['water_source_name'] = trim($_POST['water_source_name'] ?? '');
        $project['license_number'] = trim($_POST['license_number_water'] ?? $_POST['license_number'] ?? '');
        $project['license_date'] = trim($_POST['license_date_water'] ?? $_POST['license_date'] ?? '');

        // اطلاعات تکمیلی (بهره‌برداران)
        $project['tribe'] = trim($_POST['tribe_water'] ?? $_POST['tribe'] ?? '');
        $project['clan'] = trim($_POST['clan_water'] ?? $_POST['clan'] ?? '');
        $project['sub_clan'] = trim($_POST['sub_clan_water'] ?? $_POST['sub_clan'] ?? '');
        $project['households'] = trim($_POST['households_water'] ?? $_POST['households'] ?? '');
        $project['population'] = trim($_POST['population_water'] ?? $_POST['population'] ?? '');
        $project['livestock'] = trim($_POST['livestock_water'] ?? $_POST['livestock'] ?? '');
        $project['water_need'] = trim($_POST['water_need'] ?? '');

        // اطلاعات مالی و قرارداد
        $project['credit_amount'] = trim($_POST['credit_amount'] ?? '');
        $project['credit_source'] = trim($_POST['credit_source'] ?? '');
        $project['contract_number'] = trim($_POST['contract_number'] ?? '');
        $project['contract_date'] = trim($_POST['contract_date'] ?? '');
        $project['contract_amount'] = trim($_POST['contract_amount'] ?? '');
        $project['contractor_name'] = trim($_POST['contractor_name'] ?? '');

        // صورت‌جلسه ابلاغ ۲۵٪
        $project['notification_number'] = trim($_POST['notification_number'] ?? '');
        $project['notification_date'] = trim($_POST['notification_date'] ?? '');

        // صورت وضعیت موقت
        if (!empty($_POST['temp_status_json'])) {
            $project['temp_status'] = json_decode($_POST['temp_status_json'], true) ?: [];
        } else {
            $project['temp_status'] = [];
            $tempAmount = $_POST['temp_amount'] ?? [];
            $tempDate = $_POST['temp_date'] ?? [];

            if (is_array($tempAmount) && is_array($tempDate)) {
                foreach ($tempAmount as $i => $amount) {
                    if (!empty($amount) || !empty($tempDate[$i] ?? '')) {
                        $project['temp_status'][] = [
                            'amount' => trim($amount),
                            'date' => trim($tempDate[$i] ?? '')
                        ];
                    }
                }
            }
        }

        // صورت وضعیت قطعی
        $project['final_amount'] = trim($_POST['final_amount'] ?? '');
        $project['final_date'] = trim($_POST['final_date'] ?? '');

        // اخطارهای پیمانکار (سه ردیف ثابت)
        $project['warnings'] = [];
        for ($i = 1; $i <= 3; $i++) {
            $warnNum = trim($_POST["warning_number_$i"] ?? '');
            $warnDate = trim($_POST["warning_date_$i"] ?? '');
            if (!empty($warnNum) || !empty($warnDate)) {
                $project['warnings'][] = [
                    'number' => $warnNum,
                    'date' => $warnDate
                ];
            }
        }

        // برآورد حجم
        $project['soil_volume'] = trim($_POST['soil_volume_water'] ?? $_POST['soil_volume'] ?? '');
        $project['rock_volume'] = trim($_POST['rock_volume_water'] ?? $_POST['rock_volume'] ?? '');

        // شرح پروژه
        $project['description'] = trim($_POST['description'] ?? '');

    } elseif ($project['project_type'] === 'road') {
        // ============ اطلاعات پروژه راه ============

        // نام پروژه
        $project['project_name'] = trim($_POST['project_name_road'] ?? $_POST['project_name'] ?? '');

        // نوع پروژه راه
        $project['road_type'] = $_POST['road_type'] ?? '';

        // طول مسیر و رایتاپه
        $project['route_length'] = trim($_POST['route_length_road'] ?? $_POST['route_length'] ?? '');
        $project['rightape_length'] = trim($_POST['rightape_length_road'] ?? $_POST['rightape_length'] ?? '');

        // مختصات
        if (!empty($_POST['coordinates_road_json'])) {
            $project['coordinates'] = json_decode($_POST['coordinates_road_json'], true) ?: [];
        } else {
            $project['coordinates'] = [];
            $coordX = $_POST['coord_x_road'] ?? $_POST['coord_x'] ?? [];
            $coordY = $_POST['coord_y_road'] ?? $_POST['coord_y'] ?? [];

            if (is_array($coordX) && is_array($coordY)) {
                foreach ($coordX as $i => $x) {
                    if (!empty($x) || !empty($coordY[$i] ?? '')) {
                        $project['coordinates'][] = [
                            'x' => trim($x),
                            'y' => trim($coordY[$i] ?? '')
                        ];
                    }
                }
            }
        }

        // اگر احداثی است
        if ($project['road_type'] === 'construction') {
            $project['has_license'] = $_POST['has_license'] ?? '';
            $project['license_number'] = trim($_POST['license_number_road'] ?? $_POST['license_number'] ?? '');
            $project['license_date'] = trim($_POST['license_date_road'] ?? $_POST['license_date'] ?? '');

            // بهره‌برداران
            $project['beneficiary_x'] = trim($_POST['beneficiary_x'] ?? '');
            $project['beneficiary_y'] = trim($_POST['beneficiary_y'] ?? '');
            $project['tribe'] = trim($_POST['tribe_road'] ?? $_POST['tribe'] ?? '');
            $project['clan'] = trim($_POST['clan_road'] ?? $_POST['clan'] ?? '');
            $project['sub_clan'] = trim($_POST['sub_clan_road'] ?? $_POST['sub_clan'] ?? '');
            $project['households'] = trim($_POST['households_road'] ?? $_POST['households'] ?? '');
            $project['livestock'] = trim($_POST['livestock_road'] ?? $_POST['livestock'] ?? '');
        }

        // آبروها
        if (!empty($_POST['culverts_json'])) {
            $project['culverts'] = json_decode($_POST['culverts_json'], true) ?: [];
        } else {
            $project['culverts'] = [];
            $culvertType = $_POST['culvert_type'] ?? [];
            $culvertLength = $_POST['culvert_length'] ?? [];
            $culvertX = $_POST['culvert_x'] ?? [];
            $culvertY = $_POST['culvert_y'] ?? [];

            if (is_array($culvertType)) {
                foreach ($culvertType as $i => $type) {
                    if (!empty($type)) {
                        $project['culverts'][] = [
                            'type' => trim($type),
                            'length' => trim($culvertLength[$i] ?? ''),
                            'x' => trim($culvertX[$i] ?? ''),
                            'y' => trim($culvertY[$i] ?? '')
                        ];
                    }
                }
            }
        }

        // برآورد حجم
        $project['soil_volume'] = trim($_POST['soil_volume_road'] ?? $_POST['soil_volume'] ?? '');
        $project['rock_volume'] = trim($_POST['rock_volume_road'] ?? $_POST['rock_volume'] ?? '');
    }

    // ذخیره پروژه
    $project['id'] = uniqid('PRJ-');
    $project['date'] = date('Y-m-d H:i:s');
    $project['user'] = $_SESSION['username'];

    // ایجاد پوشه data اگر وجود ندارد
    $dataDir = __DIR__ . '/data';
    if (!is_dir($dataDir)) {
        mkdir($dataDir, 0777, true);
    }

    $projectsFile = $dataDir . '/projects.json';
    $projects = [];

    if (file_exists($projectsFile)) {
        $projects = json_decode(file_get_contents($projectsFile), true) ?: [];
    }

    $projects[] = $project;

    $jsonData = json_encode($projects, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

    if (file_put_contents($projectsFile, $jsonData)) {
        $success = true;
        // پاک کردن داده‌های فرم بعد از ثبت موفق
        $_POST = [];
    } else {
        $error = 'خطا در ذخیره‌سازی پروژه. لطفاً مجدداً تلاش کنید.';
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ثبت پروژه - اداره کل امور عشایر چهارمحال و بختیاری</title>
    <link rel="stylesheet" href="assets/css/register-project.css">
</head>
<body>
    <div class="header">
        <h1>
            <span>🏛️</span>
            اداره کل امور عشایر استان چهارمحال و بختیاری
        </h1>
        <div class="header-actions">
            <span class="user-info">👤 <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="logout.php" class="btn btn-red">خروج</a>
        </div>
    </div>

    <div class="container">
        <?php if ($success): ?>
            <div class="success-message">
                ✅ پروژه با موفقیت ثبت شد!
                <br><br>
                <a href="register-project.php" class="btn btn-gold" style="margin-top: 10px;">📝 ثبت پروژه جدید</a>
                <a href="index.php" class="btn btn-red" style="margin-top: 10px;">🏠 بازگشت به صفحه اصلی</a>
            </div>
        <?php elseif ($error): ?>
            <div class="error-message">
                ❌ <?php echo htmlspecialchars($error); ?>
                <br><br>
                <a href="register-project.php" class="btn btn-gold" style="margin-top: 10px;">🔄 تلاش مجدد</a>
            </div>
        <?php else: ?>
            <form method="POST" action="" id="project-form" onsubmit="return prepareFormData()">
                <!-- ============ بخش A: اطلاعات اولیه ============ -->
                <div class="card">
                    <div class="card-header">📋 بخش A: اطلاعات اولیه</div>

                    <div class="row">
                        <div class="form-group">
                            <label>نام و نام خانوادگی کاربر *</label>
                            <input type="text" name="full_name" class="form-control" required
                                   placeholder="نام و نام خانوادگی خود را وارد کنید">
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group">
                            <label>استان</label>
                            <input type="text" class="form-control" value="چهارمحال و بختیاری" readonly
                                   style="background: #f0f0f0; font-weight: bold;">
                        </div>

                        <div class="form-group">
                            <label>شهرستان *</label>
                            <select name="city" id="city" class="form-control" required>
                                <option value="">انتخاب کنید</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>بخش *</label>
                            <select name="district" id="district" class="form-control" required disabled>
                                <option value="">ابتدا شهرستان را انتخاب کنید</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>منطقه عشایری *</label>
                            <select name="region" id="region" class="form-control" required disabled>
                                <option value="">ابتدا بخش را انتخاب کنید</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- ============ بخش B: نوع پروژه ============ -->
                <div class="card">
                    <div class="card-header">⚙️ بخش B: نوع پروژه</div>

                    <div class="form-group">
                        <label>نوع پروژه *</label>
                        <select name="project_type" id="project_type" class="form-control" required>
                            <option value="">انتخاب کنید</option>
                            <option value="water">💧 تأمین آب</option>
                            <option value="road">🛣️ تأمین راه</option>
                        </select>
                    </div>

                    <!-- ============ بخش تأمین آب ============ -->
                    <div id="water-section" class="hidden">

                        <h4>💧 مشخصات پروژه تأمین آب</h4>

                        <div class="form-group">
                            <label>نام پروژه *</label>
                            <input type="text" name="project_name_water" id="project_name_water"
                                   class="form-control water-required"
                                   placeholder="نام پروژه تأمین آب را وارد کنید">
                        </div>

                        <div class="form-group">
                            <label>نوع پروژه آب *</label>
                            <select name="water_type" id="water_type" class="form-control water-required">
                                <option value="">انتخاب کنید</option>
                                <option value="point">نقطه‌ای</option>
                                <option value="linear">خطی</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="form-group">
                                <label>طول مسیر خط انتقال آب (متر)</label>
                                <input type="text" name="route_length_water" class="form-control"
                                       placeholder="مثال: 1500">
                            </div>
                            <div class="form-group">
                                <label>طول رایتاپه (متر)</label>
                                <input type="text" name="rightape_length_water" class="form-control"
                                       placeholder="مثال: 800">
                            </div>
                        </div>

                        <!-- مختصات پویا برای آب -->
                        <div class="form-group">
                            <label>📍 مختصات</label>
                            <div id="water-coordinates-container">
                                <!-- مختصات پویا اینجا اضافه می‌شوند -->
                            </div>
                            <button type="button" class="btn-add" onclick="addWaterCoordinate()">
                                + افزودن مختصات
                            </button>
                            <!-- فیلد مخفی برای ذخیره مختصات به صورت JSON -->
                            <input type="hidden" name="coordinates_water_json" id="coordinates_water_json">
                        </div>

                        <div id="linear-section" class="hidden">
                            <div class="form-group">
                                <label>نوع خطی *</label>
                                <select name="linear_type" id="linear_type" class="form-control water-required">
                                    <option value="">انتخاب کنید</option>
                                    <option value="gravity">ثقلی</option>
                                    <option value="pumping">پمپاژ</option>
                                </select>
                            </div>

                            <div id="pumping-section" class="hidden">
                                <h4>🔌 اطلاعات پمپاژ</h4>
                                <div class="row">
                                    <div class="form-group">
                                        <label>فاصله تا منبع برق (متر)</label>
                                        <input type="text" name="power_distance" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label>نوع پمپ</label>
                                        <input type="text" name="pump_type" class="form-control"
                                               placeholder="مثال: شناور">
                                    </div>
                                    <div class="form-group">
                                        <label>میزان برق مورد نیاز (KW)</label>
                                        <input type="text" name="power_needed" class="form-control"
                                               placeholder="مثال: 15">
                                    </div>
                                    <div class="form-group">
                                        <label>نوع لوله</label>
                                        <input type="text" name="pipe_type" class="form-control"
                                               placeholder="مثال: پلی اتیلن">
                                    </div>
                                    <div class="form-group">
                                        <label>سایز لوله (اینچ)</label>
                                        <input type="text" name="pipe_size" class="form-control"
                                               placeholder="مثال: 4">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h4>💦 منبع تأمین آب</h4>

                        <div class="form-group">
                            <label>دبی آب</label>
                            <input type="text" name="water_flow" class="form-control"
                                   placeholder="مثال: 10 لیتر بر ثانیه">
                        </div>

                        <div class="row">
                            <div class="form-group">
                                <label>نوع منبع تأمین آب</label>
                                <select name="water_source_type" class="form-control">
                                    <option value="">انتخاب کنید</option>
                                    <option value="spring">چشمه</option>
                                    <option value="well">چاه</option>
                                    <option value="other">سایر</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>نام منبع</label>
                                <input type="text" name="water_source_name" class="form-control"
                                       placeholder="نام چشمه یا چاه">
                            </div>
                            <div class="form-group">
                                <label>شماره مجوز</label>
                                <input type="text" name="license_number_water" class="form-control"
                                       placeholder="شماره مجوز بهره‌برداری">
                            </div>
                            <div class="form-group">
                                <label>تاریخ مجوز</label>
                                <input type="date" name="license_date_water" class="form-control">
                            </div>
                        </div>

                        <h4>👥 اطلاعات تکمیلی (بهره‌برداران)</h4>

                        <div class="row">
                            <div class="form-group">
                                <label>ایل</label>
                                <input type="text" name="tribe_water" class="form-control" placeholder="نام ایل">
                            </div>
                            <div class="form-group">
                                <label>طایفه</label>
                                <input type="text" name="clan_water" class="form-control" placeholder="نام طایفه">
                            </div>
                            <div class="form-group">
                                <label>تیره</label>
                                <input type="text" name="sub_clan_water" class="form-control" placeholder="نام تیره">
                            </div>
                            <div class="form-group">
                                <label>تعداد خانوار</label>
                                <input type="number" name="households_water" class="form-control" placeholder="مثال: 50">
                            </div>
                            <div class="form-group">
                                <label>جمعیت</label>
                                <input type="number" name="population_water" class="form-control" placeholder="مثال: 250">
                            </div>
                            <div class="form-group">
                                <label>تعداد دام</label>
                                <input type="number" name="livestock_water" class="form-control" placeholder="مثال: 1000">
                            </div>
                            <div class="form-group">
                                <label>نیاز آبی</label>
                                <input type="text" name="water_need" class="form-control" placeholder="مثال: 5000 متر مکعب">
                            </div>
                        </div>

                        <h4>💰 اطلاعات مالی و قرارداد</h4>

                        <div class="row">
                            <div class="form-group">
                                <label>مبلغ تأمین اعتبار (ریال)</label>
                                <input type="text" name="credit_amount" class="form-control" placeholder="مبلغ به ریال">
                            </div>
                            <div class="form-group">
                                <label>محل تأمین اعتبار</label>
                                <input type="text" name="credit_source" class="form-control" placeholder="منبع اعتبار">
                            </div>
                            <div class="form-group">
                                <label>شماره قرارداد</label>
                                <input type="text" name="contract_number" class="form-control" placeholder="شماره قرارداد">
                            </div>
                            <div class="form-group">
                                <label>تاریخ قرارداد</label>
                                <input type="date" name="contract_date" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>مبلغ قرارداد (ریال)</label>
                                <input type="text" name="contract_amount" class="form-control" placeholder="مبلغ قرارداد">
                            </div>
                            <div class="form-group">
                                <label>نام پیمانکار</label>
                                <input type="text" name="contractor_name" class="form-control" placeholder="نام کامل پیمانکار">
                            </div>
                        </div>

                        <h4>📄 صورت‌جلسه ابلاغ ۲۵٪</h4>

                        <div class="row">
                            <div class="form-group">
                                <label>شماره صورت‌جلسه</label>
                                <input type="text" name="notification_number" class="form-control" placeholder="شماره">
                            </div>
                            <div class="form-group">
                                <label>تاریخ صورت‌جلسه</label>
                                <input type="date" name="notification_date" class="form-control">
                            </div>
                        </div>

                        <h4>📝 صورت وضعیت موقت</h4>
                        <div id="temp-status-container">
                            <!-- صورت وضعیت‌های موقت اینجا اضافه می‌شوند -->
                        </div>
                        <button type="button" class="btn-add" onclick="addTempStatus()">
                            + افزودن صورت وضعیت
                        </button>
                        <input type="hidden" name="temp_status_json" id="temp_status_json">

                        <h4>✅ صورت وضعیت قطعی</h4>
                        <div class="row">
                            <div class="form-group">
                                <label>مبلغ (ریال)</label>
                                <input type="text" name="final_amount" class="form-control" placeholder="مبلغ نهایی">
                            </div>
                            <div class="form-group">
                                <label>تاریخ</label>
                                <input type="date" name="final_date" class="form-control">
                            </div>
                        </div>

                        <h4>⚠️ اخطارهای پیمانکار</h4>
                        <?php for ($i = 1; $i <= 3; $i++): ?>
                        <div class="row" style="margin-bottom: 10px;">
                            <div class="form-group">
                                <label>شماره اخطار <?php echo $i; ?></label>
                                <input type="text" name="warning_number_<?php echo $i; ?>" class="form-control"
                                       placeholder="شماره اخطار">
                            </div>
                            <div class="form-group">
                                <label>تاریخ اخطار <?php echo $i; ?></label>
                                <input type="date" name="warning_date_<?php echo $i; ?>" class="form-control">
                            </div>
                        </div>
                        <?php endfor; ?>

                        <h4>📐 برآورد حجم</h4>
                        <div class="row">
                            <div class="form-group">
                                <label>حجم خاکی (متر مکعب)</label>
                                <input type="text" name="soil_volume_water" class="form-control" placeholder="حجم خاکی">
                            </div>
                            <div class="form-group">
                                <label>حجم سنگی (متر مکعب)</label>
                                <input type="text" name="rock_volume_water" class="form-control" placeholder="حجم سنگی">
                            </div>
                        </div>

                        <h4>📝 شرح پروژه</h4>
                        <div class="form-group">
                            <textarea name="description" class="form-control" rows="5"
                                      placeholder="توضیحات کامل پروژه را وارد کنید..."></textarea>
                        </div>
                    </div>

                    <!-- ============ بخش تأمین راه ============ -->
                    <div id="road-section" class="hidden">

                        <h4>🛣️ مشخصات پروژه تأمین راه</h4>

                        <div class="form-group">
                            <label>نام پروژه *</label>
                            <input type="text" name="project_name_road" id="project_name_road"
                                   class="form-control road-required"
                                   placeholder="نام پروژه تأمین راه را وارد کنید">
                        </div>

                        <div class="form-group">
                            <label>نوع پروژه راه *</label>
                            <select name="road_type" id="road_type" class="form-control road-required">
                                <option value="">انتخاب کنید</option>
                                <option value="maintenance">مرمت و بازگشایی</option>
                                <option value="construction">احداثی</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="form-group">
                                <label>طول مسیر (متر)</label>
                                <input type="text" name="route_length_road" class="form-control" placeholder="مثال: 3000">
                            </div>
                            <div class="form-group">
                                <label>طول رایتاپه (متر)</label>
                                <input type="text" name="rightape_length_road" class="form-control" placeholder="مثال: 1500">
                            </div>
                        </div>

                        <!-- مختصات پویا برای راه -->
                        <div class="form-group">
                            <label>📍 مختصات</label>
                            <div id="road-coordinates-container">
                                <!-- مختصات پویا اینجا اضافه می‌شوند -->
                            </div>
                            <button type="button" class="btn-add" onclick="addRoadCoordinate()">
                                + افزودن مختصات
                            </button>
                            <input type="hidden" name="coordinates_road_json" id="coordinates_road_json">
                        </div>

                        <div id="construction-section" class="hidden">
                            <h4>📋 اطلاعات احداثی</h4>

                            <div class="row">
                                <div class="form-group">
                                    <label>وضعیت مجوز</label>
                                    <select name="has_license" class="form-control">
                                        <option value="">انتخاب کنید</option>
                                        <option value="yes">دارد</option>
                                        <option value="no">ندارد</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>شماره مجوز</label>
                                    <input type="text" name="license_number_road" class="form-control" placeholder="شماره مجوز">
                                </div>
                                <div class="form-group">
                                    <label>تاریخ مجوز</label>
                                    <input type="date" name="license_date_road" class="form-control">
                                </div>
                            </div>

                            <h4>👥 مشخصات بهره‌برداران</h4>
                            <div class="row">
                                <div class="form-group">
                                    <label>مختصات X</label>
                                    <input type="text" name="beneficiary_x" class="form-control" placeholder="مختصات X">
                                </div>
                                <div class="form-group">
                                    <label>مختصات Y</label>
                                    <input type="text" name="beneficiary_y" class="form-control" placeholder="مختصات Y">
                                </div>
                                <div class="form-group">
                                    <label>ایل</label>
                                    <input type="text" name="tribe_road" class="form-control" placeholder="نام ایل">
                                </div>
                                <div class="form-group">
                                    <label>طایفه</label>
                                    <input type="text" name="clan_road" class="form-control" placeholder="نام طایفه">
                                </div>
                                <div class="form-group">
                                    <label>تیره</label>
                                    <input type="text" name="sub_clan_road" class="form-control" placeholder="نام تیره">
                                </div>
                                <div class="form-group">
                                    <label>تعداد خانوار</label>
                                    <input type="number" name="households_road" class="form-control" placeholder="مثال: 30">
                                </div>
                                <div class="form-group">
                                    <label>تعداد دام</label>
                                    <input type="number" name="livestock_road" class="form-control" placeholder="مثال: 500">
                                </div>
                            </div>
                        </div>

                        <h4>🌊 بخش ابنیه فنی (آبروها)</h4>
                        <table id="culverts-table">
                            <thead>
                                <tr>
                                    <th>نوع آبرو</th>
                                    <th>طول دهانه</th>
                                    <th>مختصات X</th>
                                    <th>مختصات Y</th>
                                    <th>عملیات</th>
                                </tr>
                            </thead>
                            <tbody id="culverts-tbody">
                                <!-- آبروها اینجا اضافه می‌شوند -->
                            </tbody>
                        </table>
                        <button type="button" class="btn-add" onclick="addCulvert()">
                            + افزودن آبرو
                        </button>
                        <input type="hidden" name="culverts_json" id="culverts_json">

                        <h4>📐 برآورد حجم</h4>
                        <div class="row">
                            <div class="form-group">
                                <label>حجم خاکی (متر مکعب)</label>
                                <input type="text" name="soil_volume_road" class="form-control" placeholder="حجم خاکی">
                            </div>
                            <div class="form-group">
                                <label>حجم سنگی (متر مکعب)</label>
                                <input type="text" name="rock_volume_road" class="form-control" placeholder="حجم سنگی">
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-submit">📝 ثبت پروژه</button>
            </form>
        <?php endif; ?>
    </div>

    <script src="assets/js/register-project.js"></script>
</body>
</html>
