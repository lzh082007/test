<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>貸款試算</title>
    <link rel="stylesheet" href="css/nav.css" media="all">
    <link rel="stylesheet" href="css/index.css" media="all">
</head>
<body>
    <!-- 功能列表 -->
    <header id="header" class="clearheader">
        <?php
            include "nav.html";
        ?>
    </header>
    <div id="load">
        <?php
        if(! $_POST['uname']|| ! $_POST['loan']|| ! $_POST['rate']|| ! $_POST['year']|| ! $_POST['Ldate']){
            echo "<div class ='error'>輸入資料不完整</div>";
        }else{
            $username = $_POST["uname"];
            $loanDate = date('Y-m-d' ,strtotime($_POST["Ldate"]));
            $loanAmount = $_POST["loan"]*10000;
            $loanRate = $_POST["rate"];
            $loanYear = $_POST["year"];
            $str = $loanDate."+".$loanYear."year";
            $endDate = date('Y-m-d' ,strtotime($str));

            $multiRate = pow((1+$loanRate/100),$loanYear);
            $payment = $loanAmount * $multiRate;

            echo "<p>$username 會員你好，你的貸款試算結果如下</p>";

            echo "<ul>";
            echo "<li>貸款期間:$loanDate~$endDate</li>";
            echo "<li>貸款金額:$loanAmount 元</li>";
            echo "<li>年利率:$loanRate %</li>";
            echo "<li>$loanYear 年後應還款 $payment 元</li>";
            echo "</ul>";
        }
        ?> 
    </div>
</body>
</html>