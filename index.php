<?php
// قيمت دوره‌ها به تومان
$courses = array(
    "javascript" => array("name" => "JavaScript", "price" => 3000000),
    "php_basic" => array("name" => "PHP مقدماتی", "price" => 2500000),
    "php_advanced" => array("name" => "PHP پیشرفته", "price" => 4000000),
    "wordpress" => array("name" => "WordPress", "price" => 2800000),
    "python" => array("name" => "پایتون", "price" => 3500000),
    "html_css" => array("name" => "HTML / CSS", "price" => 2000000)
);

$name = "";
$student_number = "";
$level = "";
$course = "";
$payment = "";
$message = "";
$show_result = false;

if (isset($_POST["submit"])) {
    $name = trim($_POST["name"]);
    $student_number = trim($_POST["student_number"]);
    $level = isset($_POST["level"]) ? $_POST["level"] : "";
    $course = isset($_POST["course"]) ? $_POST["course"] : "";
    $payment = isset($_POST["payment"]) ? $_POST["payment"] : "";

    if ($name == "" || $student_number == "" || $level == "" || $course == "" || $payment == "") {
        $message = "لطفاً تمام قسمت‌ها را تکمیل کنید.";
    } elseif (!isset($courses[$course])) {
        $message = "دوره انتخاب‌شده معتبر نیست.";
    } elseif (!is_numeric($payment) || $payment < 0) {
        $message = "مبلغ پرداختی باید یک عدد معتبر باشد.";
    } else {
        $price = $courses[$course]["price"];
        $payment = (int)$payment;
        $minimum_payment = $price * 0.5;

        if ($payment < $minimum_payment) {
            $message = "مبلغ پیش‌پرداخت نباید کمتر از ۵۰ درصد قیمت دوره باشد.";
        } elseif ($payment > $price) {
            $message = "مبلغ پرداختی نمی‌تواند بیشتر از قیمت اصلی دوره باشد.";
        } else {
            $discount = 0;

            if ($payment == $price) {
                $discount = $price * 0.15;
            }

            $final_price = $price - $discount;
            $remaining = $final_price - $payment;

            if ($remaining < 0) {
                $remaining = 0;
            }

            $show_result = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ثبت نام دوره آموزشی</title>
</head>
<body>

<h2>فرم ثبت نام دوره آموزشی</h2>

<form method="post" action="">
    <p>
        نام و نام خانوادگی:
        <input type="text" name="name"
               value="<?php echo htmlspecialchars($name); ?>">
    </p>

    <p>
        شماره دانشجویی:
        <input type="text" name="student_number"
               value="<?php echo htmlspecialchars($student_number); ?>">
    </p>

    <p>مقطع تحصیلی:</p>
    <p>
        <input type="radio" name="level" value="کاردانی"
            <?php if ($level == "کاردانی") echo "checked"; ?>>
        کاردانی

        <input type="radio" name="level" value="کارشناسی"
            <?php if ($level == "کارشناسی") echo "checked"; ?>>
        کارشناسی
    </p>

    <p>
        انتخاب دوره آموزشی:
        <select name="course">
            <option value="">یک دوره انتخاب کنید</option>
            <?php
            foreach ($courses as $key => $item) {
                echo "<option value='" . $key . "'";
                if ($course == $key) {
                    echo " selected";
                }
                echo ">" . $item["name"] . "</option>";
            }
            ?>
        </select>
    </p>

    <p>
        مبلغ پیش‌پرداخت (تومان):
        <input type="number" name="payment" min="0"
               value="<?php echo htmlspecialchars((string)$payment); ?>">
    </p>

    <input type="submit" name="submit" value="محاسبه و ثبت نام">
</form>

<?php
if ($message != "") {
    echo "<p>" . $message . "</p>";
}

if ($show_result == true) {
    echo "<hr>";
    echo "<h3>نتیجه ثبت نام</h3>";
    echo "نام و نام خانوادگی: " . htmlspecialchars($name) . "<br>";
    echo "شماره دانشجویی: " . htmlspecialchars($student_number) . "<br>";
    echo "مقطع تحصیلی: " . htmlspecialchars($level) . "<br>";
    echo "دوره انتخابی: " . $courses[$course]["name"] . "<br>";
    echo "قیمت اصلی دوره: " . number_format($price) . " تومان<br>";
    echo "مبلغ پرداختی: " . number_format($payment) . " تومان<br>";

    if ($discount > 0) {
        echo "تخفیف ۱۵ درصدی: " . number_format($discount) . " تومان<br>";
        echo "قیمت دوره پس از تخفیف: " . number_format($final_price) . " تومان<br>";
        echo "پرداخت کامل انجام شد و تخفیف برای شما محاسبه شد.";
    } else {
        echo "میزان تخفیف: ۰ تومان<br>";
        echo "مبلغ باقی‌مانده تا تسویه: " . number_format($remaining) . " تومان<br>";
        echo "برای پرداخت ناقص، تخفیفی در نظر گرفته نمی‌شود.";
    }
}
?>

</body>
</html>
