<?php
    if (isset($_POST['gray'])&& isset($_POST['sepia'])){
        $photoFile = $_FILES["photo"]["name"];
        $photoBright = $_POST['bright']."%";
        $photoContrast = $_POST['contrast']."%";
        $photoGray = $_POST['gray']."%";
        $photoSepia = $_POST['sepia']."%";
        $photoInvert = $_POST['invert']."%";
    }else{
        $photoFile = "photo1.jpg";
        $photoBright = "100%";
        $photoContrast = "100%";
        $photoGray = "0%";
        $photoSepia = "0%";
        $photoInvert = "0%";
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>影像處理</title>
    <link href="css/photo.css" rel="stylesheet" type="text/css" >
    <link rel="stylesheet" href="css/nav.css" media="all">
    <link rel="stylesheet" href="css/index.css" media="all">
    <style>
        img{
        filter: brightness(<?php echo $photoBright; ?>)
                contrast(<?php echo $photoContrast; ?>)
                grayscale(<?php echo $photoGray; ?>)
                sepia(<?php echo $photoSepia; ?>)
                invert(<?php echo $photoInvert; ?>);

            /* ↓↓ 加上這幾行 ↓↓ */
            width: 500px;     /* 您可以改成任何您想要的寬度 */
            height: auto;     /* 讓高度自動等比例縮放，圖片才不會變形 */
            display: block;   /* 順便把它設成區塊，方便置中 */
            margin: 0 auto;   /* 讓圖片在白色區塊內水平置中 */
        }
    </style>
</head>
<body>
    <header id="header" class="clearheader">
        <?php
            include "nav.html";
        ?>
    </header>
    <main id="content">
    <div class="card">
        <div class="car-header">
            <?php
                echo "*photoFile:".$photoFile."<br>";
                echo "*photoBright:".$photoBright."<br>";
                echo "*photoContrast:".$photoContrast."<br>";
                echo "*photoGray:".$photoGray."<br>";
                echo "*photoSepia:".$photoSepia."<br>";
                echo "*photoInvert:".$photoInvert."<br>";
            ?>
            <img src="img/<?php echo $photoFile ?>" wight="100%">
        </div>
        <div class="card-body">
            <form method="post" action="<?php $_SERVER["PHP_SELF"] ?>" enctype="multipart/form-data">
                <table>
                    <tr>
                        <th>
                            圖片
                        </th>
                        <td>
                            <input type="file" name="photo" required>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            亮度(~100~)
                        </th>
                        <td>
                            <input class="text" type="number" name="bright" value="100">%
                        </td>
                    </tr>
                    <tr>
                        <th>
                            對比(~100~)
                        </th>
                        <td>
                            <input class="text" type="number" name="contrast" value="100">%
                        </td>
                    </tr>
                    <tr>
                        <th>
                            灰階(0~100)
                        </th>
                        <td>
                            <input class="text" type="number" name="gray" value="0">%
                        </td>
                    </tr>
                    <tr>
                        <th>
                            懷舊(0~100)
                        </th>
                        <td>
                            <input class="text" type="number" name="sepia" value="0">%
                        </td>
                    </tr>
                    <tr>
                        <th>
                            負片(0~100)
                        </th>
                        <td>
                            <input class="text" type="number" name="invert" value="0">%
                        </td>
                    </tr>
                    <tr>
                        <th>
                        </th>
                        <td>
                            <input type="submit" value="送出">
                        </td>
                    </tr>
                </table>
            </form>
        </div>
    </div>
    </main>
    <footer id="footer">
    <?php
        include "foot.html";
    ?>
    </footer>
</body>
</html>