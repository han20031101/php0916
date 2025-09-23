<?php
 include('header.php');
?>

<?php
// 設定老師的資料
$teacher = [
    "name" => "吳濟聰",
    "education" => "碩士學位，資訊工程專業",
    "experience" => "有超過10年的教學與研究經驗，曾任職於多所大學，並多次參與國際學術交流。",
    "expertise" => "專注於軟體開發、人工智慧與數據分析領域。",
    "achievements" => "曾出版多篇學術論文，並擔任多個國際會議的評審委員。",
    "contact" => "email@example.com"
];

// 顯示簡介
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>吳濟聰老師的個人簡介</title>
    
</head>
<body>

    <div class="container">
        <h1>吳濟聰老師的個人簡介</h1>
        
        <div class="profile-info">
            <h3>基本資料</h3>
            <p><strong>姓名:</strong> <?php echo $teacher["name"]; ?></p>
            <p><strong>學歷:</strong> <?php echo $teacher["education"]; ?></p>
            <p><strong>專業領域:</strong> <?php echo $teacher["expertise"]; ?></p>
            <p><strong>經歷:</strong> <?php echo $teacher["experience"]; ?></p>
            <p><strong>成就:</strong> <?php echo $teacher["achievements"]; ?></p>
        </div>

        <div class="contact-info">
            <h3>聯繫方式</h3>
            <p><strong>電子郵件:</strong> <?php echo $teacher["contact"]; ?></p>
        </div>
    </div>

</body>
</html>
