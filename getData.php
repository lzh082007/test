<?php
// 接收表單資料
// 為了避免 Notice 警告，使用 isset 或空字串預設值
$name = isset($_GET["Name"]) ? $_GET["Name"] : "";
$username = isset($_GET["UserName"]) ? $_GET["UserName"] : "";
$pass1 = isset($_GET["Pass1"]) ? $_GET["Pass1"] : "";
$pass2 = isset($_GET["Pass2"]) ? $_GET["Pass2"] : "";

$errorMsg = "";

// --- 驗證邏輯區 ---

// 1. 檢查帳號
if (empty($username)) {
    $errorMsg = "帳號欄位空白";
} 
// 2. 檢查密碼
else if (empty($pass1)) {
    $errorMsg = "密碼欄位空白";
} 
// 3. 檢查密碼是否一致
else if ($pass1 != $pass2) {
    $errorMsg = "密碼輸入不相同";
}

// --- 判斷結果區 ---

if ($errorMsg != "") {
    // === 發生錯誤 (進階分數要求) ===
    
    // 1. 設定 Cookie，將使用者輸入的 Name 和 UserName 存起來
    // 設定 1 小時後過期 (time()+3600)
    setcookie("Name", $name, time()+3600);
    setcookie("UserName", $username, time()+3600);
    
    // 2. 導回表單頁面，並將錯誤訊息透過 URL 傳遞
    // 使用 urlencode 處理中文字元
    header("Location: getForm.php?error=" . urlencode($errorMsg));
    exit(); // 記得 exit 確保程式停止執行
} else {
    // === 驗證成功 ===
    
    // (選用) 成功後可以清除 Cookie，避免下次打開表單還有舊資料
    setcookie("Name", "", time()-3600);
    setcookie("UserName", "", time()-3600);

    // 顯示結果
    echo "<h3>註冊成功</h3>";
    echo "姓名: " . $name . "<br/>";
    echo "帳號: " . $username . "<br/>";
    echo "密碼: " . $pass1 . "<br/>";
}
?>