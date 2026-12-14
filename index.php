<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bookstore</title>

    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            text-align: center;
        }

        h1 {
            background: #333;
            color: white;
            padding: 20px;
        }

        .book {
            background: white;
            padding: 15px;
            margin: 15px auto;
            width: 300px;
            border-radius: 10px;
        }
    </style>
</head>

<body>

    <h1>BOOKSTORE</h1>

    <h2>Danh sách sách</h2>

    <?php
    $books = [
        "Lap trinh PHP",
        "Lap trinh Python",
        "Lap trinh Java",
        "Co so du lieu"
    ];

    foreach ($books as $book) {
        echo "<div class='book'>";
        echo "<h3>$book</h3>";
        echo "</div>";
    }
    ?>

</body>
</html>
