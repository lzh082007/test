<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SDGs</title>
    <link rel="stylesheet" href="css/itemListCSS.css" media="all">
    <link rel="stylesheet" href="css/nav.css" media="all">   
    <link rel="stylesheet" href="css/index.css" media="all">
    
    <?php
    function printItem($image, $title, $detail) {
        echo "<div class='item'>";
        echo "<img src='img/".$image."' alt=''>";
        echo "<h4>".$title."</h4>";
        echo "<p>".$detail."</p>";
        echo "</div>";
    }
    ?>
</head>
<body>
    <div id="wrap">
        <header id="header" class="clearheader">
        <?php
            include "nav.html";
        ?>
        </header>
        <main>
            <h2>永續發展目標 SDGs</h2>
            <?php
                $imgs = array("sdg1.png", "sdg2.png", "sdg3.png", "sdg4.png", "sdg5.png", "sdg6.png", "sdg7.png", "sdg8.png", "sdg9.png");
                // 圖片標題 (已修正符號並完成)
                $titles = array("SDG 1 終結貧窮", "SDG 2 消除飢餓", "SDG 3 良好健康與福祉","SDG 4 優質教育","SDG 5 性別平等","SDG 6 乾淨水與衛生","SDG 7 可負擔的潔淨能源","SDG 8 尊嚴就業與經濟成長","SDG 9 工業、創新與基礎設施");
                // 圖片說明 (已修正符號並完成)
                $details = array("消除各地一切形式的貧窮", "消除飢餓，達成糧食安全，改善營養及促進永續農業", "確保健康及促進各年齡層的福祉","確保有教無類、公平以及高品質的教育，及提倡終身學習","實現性別平等，並賦予婦女權力","確保所有人都能享有水及衛生及其永續管理","確保所有的人都可取得負擔得起、可靠的、永續的，及現代的能源","促進包容且永續的經濟成長，達到全面且有生產力的就業，讓每個人都有一份好工作","建立具有韌性的基礎建設，促進包容且永續的工業，並加速創新");
                for ( $i = 0; $i < count($titles); $i++ ){
                    $m = $imgs[$i];
                    $t = $titles[$i];
                    $d = $details[$i];
                    printItem($m, $t, $d); //呼叫函數
                }
            ?>
        </main>
        <footer id="footer">
        <?php
            include "foot.html";
        ?>
        </footer>
    </div>
</body>
</html>