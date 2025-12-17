<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>用戶資料表單</title>
    <link rel="stylesheet" href="css/entryStyle.css">
    <link rel="stylesheet" href="css/nav.css" media="all">
    <link rel="stylesheet" href="css/index.css" media="all">
</head>
<body>
    <header id="header" class="clearheader">
        <?php
            include "nav.html";
        ?>
    </header>
    <main id="content">
    <div class="form-container">
        <div class="form-title">最終完成的畫面</div>
        <form action="showData.php" method="post" enctype="multipart/form-data">
            <!-- 基本資料區塊 -->
            <div class="section" id="cat">
                <div class="section-title">基本資料</div>
                <table class="form-table">
                    <tr>
                        <td class="label-cell required">聯絡名</td>
                        <td class="input-cell">
                            <input type="text" name="contact_name" />
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell required">年齡</td>
                        <td class="input-cell">
                            <select name="age" required>
                                <option value="">請選擇</option>
                                <option value="0">未滿1歲</option>
                                <option value="1">1~5歲</option>
                                <option value="2">6~10歲</option>
                                <option value="3">11~15歲</option>
                                <option value="4">16~20歲</option>
                                <option value="5">20歲以上</option>
                                <option value="6">不明</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell required">性別</td>
                        <td class="input-cell">
                            <div class="radio-group">
                                <label><input type="radio" name="gender" value="male" checked /> 男生</label>
                                <label><input type="radio" name="gender" value="female" /> 女生</label>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">最愛的食物</td>
                        <td class="input-cell">
                            <div class="checkbox-group">
                                <label><input type="checkbox" name="food" value="fish" /> 魚</label>
                                <label><input type="checkbox" name="food" value="meat" /> 肉</label>
                                <label><input type="checkbox" name="food" value="vegetables" /> 蔬菜類</label>
                                <label><input type="checkbox" name="food" value="seafood" /> 海鮮類</label>
                                <label><input type="checkbox" name="food" value="meatnee" /> 肉泥</label>
                                <label><input type="checkbox" name="food" value="other" /> 其它</label>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">照片</td>
                        <td class="input-cell">
                            <div class="file-upload">
                                <input type = "file" name = "photo" accept = "image/*">
                            </div>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- 聯主資料區塊 -->
            <div class="section" id="owner">
                <div class="section-title">聯主資料</div>
                <table class="form-table">
                    <tr>
                        <td class="label-cell required">飼主名</td>
                        <td class="input-cell">
                            <input type="text" name="contact_person" placeholder="黑貓小町" />
                            <div class="note">※可用暱稱</div>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell required">E-Mail</td>
                        <td class="input-cell">
                            <input type="email" name="email" placeholder="sample@gmail.com" />
                            <div class="note">※請輸入真實完整電子信箱</div>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">留言</td>
                        <td class="input-cell">
                            <textarea name="message" placeholder="請輸入留言內容..."></textarea>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- 按鈕區塊 -->
            <div class="button-group">
                <button type="reset" class="btn btn-clear">清除重填</button>
                <button type="submit" class="btn btn-submit">送出</button>
            </div>
        </form>
    </div>
    </main>
    <footer id="footer">
    <?php
        include "foot.html";
    ?>
    </footer>
</body>
</html>