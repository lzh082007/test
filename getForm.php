<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>getForm.php - 表單輸入</title>
<link rel="stylesheet" href="css/nav.css" media="all">
<link rel="stylesheet" href="css/index.css" media="all">
</head>
<body>
<div id="wrap"> 
    <!-- 功能列表 -->
    <header id="header" class="clearheader">
        <?php
            include "nav.html";
        ?>
    </header>
    <!-- 內容區域 -->
    <main id="content">
        <?php
    // 1. 處理錯誤訊息：如果 URL 有帶 error 參數，就顯示出來
    $error = "";
    if (isset($_GET["error"])) {
        $error = $_GET["error"];
    }

    // 2. 處理資料回填：檢查 Cookie 是否有存 "Name" 和 "UserName"
    // 如果有，就讀出來放在變數裡，等等塞進 value 屬性
    $name = "";
    $username = "";
    
    if (isset($_COOKIE["Name"])) {
        $name = $_COOKIE["Name"];
    }
    
    if (isset($_COOKIE["UserName"])) {
        $username = $_COOKIE["UserName"];
    }
?>

<div style="color:red"><?php echo $error ?></div>

<form action="getData.php" method="get">
    姓名: <input type="text" name="Name" size ="10" 
                 value="<?php echo $name ?>"/><br/>
                 
    帳號: <input type="text" name="UserName" size="10"
                 value="<?php echo $username ?>"/><br/>
                 
    請輸入密碼: <input type="password" name="Pass1" size="10"/><br/>
    再輸一次密碼: <input type="password" name="Pass2" size="10"/><br/><br/>
    
    <input type="submit" name="Reg" value="註冊使用者"/>
</form>

    </main>
    <!-- 頁尾資訊 -->
    <footer id="footer">
    <?php
        include "foot.html";
    ?>
    </footer>
</div>
</body>
</html>