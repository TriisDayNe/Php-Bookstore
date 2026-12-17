<?php
$books = [
    ['Lập trình PHP & MySQL', 'Nguyễn Văn A', 120000],
    ['Docker Thực Chiến', 'Trần Minh B', 185000],
    ['Git & GitHub Cơ Bản', 'Lê Hoàng C', 95000],
    ['Phát Triển Phần Mềm Nguồn Mở', 'Phạm Quốc D', 110000],
    ['Python Flask Cho Người Mới', 'Võ Thanh E', 145000],
];
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Php-Bookstore</title>
    <style>
        body { margin: 8vh auto; max-width: 840px; padding: 0 4%; background: #f7f5ef; color: #153f38; font: 16px/1.5 Arial, sans-serif; }
        header { display: flex; align-items: center; justify-content: space-between; }
        h1 { font: bold clamp(26px, 5vw, 42px) Georgia, serif; }
        small { color: #805024; }
        section { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { text-align: left; padding: 16px; border-bottom: 1px solid #deded7; }
        th { background: #153f38; color: white; }
        td:first-child { font-weight: bold; }
        tr > :last-child { text-align: right; white-space: nowrap; }
    </style>
</head>
<body>
    <header><h1>Php-Bookstore</h1><small>Version 1.0</small></header>
    <section>
        <table>
            <thead><tr><th>Tên sách</th><th>Tác giả</th><th>Giá bán</th></tr></thead>
            <tbody>
            <?php foreach ($books as [$title, $author, $price]): ?>
                <tr>
                    <td><?= htmlspecialchars($title) ?></td>
                    <td><?= htmlspecialchars($author) ?></td>
                    <td><?= number_format($price, 0, ',', '.') ?> đ</td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</body>
</html>