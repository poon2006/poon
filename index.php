<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>图片向右调整</title>
    <style>
        .image-1 {
            width: 100%;
            text-align: right;
        }

        .image-1 img {
            width: 70px; /* 设置图片宽度为 300 像素 */
            height: auto; /* 保持图片纵横比 */
            margin-right: 20px;
        }
    </style>
</head>
<body>
    <div class="image-1">
        <a href="login.php">
        <img src="logo.png" alt="示例图片">
    </a>
    </div>

    <footer>
        <p>© 2023 纯CSS图片位置调整示例</p>
    </footer>
</body>

</html>
