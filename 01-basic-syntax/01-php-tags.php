<?php

declare(strict_types=1);

/**
 * Lesson 01: Basic Syntax - PHP Tags & Line Breaks
 * Docs: https://www.php.net/manual/en/language.basic-syntax.phptags.php
 */

// تحديد بيئة التشغيل: هل الكود شغال من الـ Terminal (cli) ولا من المتصفح؟
$isCli = (PHP_SAPI === 'cli');
$nl = $isCli ? PHP_EOL : '<br>' . PHP_EOL; // في CLI: PHP_EOL | في المتصفح: <br> للسطر المرئي + PHP_EOL لترتيب الـ HTML في View Source

// دالة مساعدة لطباعة عنوان كل قسم بشكل منظم في المتصفح والـ Terminal
function printSection(string $title, string $nl, bool $isCli): void
{
    $safeTitle = $isCli ? $title : htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    echo $nl . '==============================' . $nl;
    echo $safeTitle . $nl;
    echo '==============================' . $nl;
}

echo 'Hello from PHP ' . PHP_VERSION . '!' . $nl;

// ============================================================================
// Example #1: PHP Opening and Closing Tags (أنواع التاجات في PHP)
// ============================================================================
printSection('Example #1: PHP Opening and Closing Tags', $nl, $isCli);

// 1. التاج القياسي (Standard PHP tags): <?php ... ? >
// ملحوظة: لازم يكون فيه مسافة أو سطر جديد بعد <?php وإلا هيحصل Syntax Error
$standardTag = '<?php echo "..."; ?>';
echo '1) Standard PHP tags: ' . ($isCli ? $standardTag : htmlspecialchars($standardTag)) . $nl;

// 2. تاج الطباعة المختصر (Short Echo Tag): <?= ... ? > (يعادل <?php echo ... ? >)
?>
2) Short Echo Tag: <?= 'أهلاً' ?> | <?= 'print this string' . $nl ?>
<?php
// 3. التاج القصير (Short Open Tag): <? ... ? >
// يعتمد على إعداد short_open_tag في php.ini (يُفضل تجنبه عشان التوافق على كل السيرفرات)
$shortTagStatus = ini_get('short_open_tag') ? 'Enabled (مفعّل)' : 'Disabled (معطّل)';
$shortTag = '<? ... ?>';
echo '3) Short open tag ' . ($isCli ? $shortTag : htmlspecialchars($shortTag)) . ' status: ' . $shortTagStatus . $nl;

// ============================================================================
// طرق النزول لسطر جديد (المتصفح vs الـ Terminal)
// ============================================================================
printSection('Line Breaks: 1) Using <br> (Browser only)', $nl, $isCli);
echo 'السطر الأول<br>' . PHP_EOL;
echo 'السطر الثاني<br>' . PHP_EOL;

printSection('Line Breaks: 2) Using nl2br()', $nl, $isCli);
$text = 'السطر الأول' . PHP_EOL . 'السطر الثاني' . PHP_EOL;
echo $isCli ? $text : nl2br($text);

printSection('Line Breaks: 3) Using <pre> tag', $nl, $isCli);
if (!$isCli) {
    echo '<pre>';
}
echo 'السطر الأول' . PHP_EOL;
echo 'السطر الثاني' . PHP_EOL;
if (!$isCli) {
    echo '</pre>';
}

printSection('Line Breaks: 4) Smart Newline (CLI + Browser)', $nl, $isCli);
echo 'السطر الأول' . $nl;
echo 'السطر الثاني' . $nl;

// ============================================================================
// Example #2: PHP Code Only File (عدم إغلاق التاج في نهاية الملف)
// ============================================================================
printSection('Example #2: PHP Code Only File', $nl, $isCli);
echo 'Hello world' . $nl;
echo 'Last statement (الملف بينتهي هنا بدون تاج الإغلاق لتجنب أي مسافات زيادة)' . $nl;
// لاحظ: الملف بينتهي هنا بكود PHP فقط بدون كتابة تاج الإغلاق في الآخر
