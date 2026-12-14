<?php
require_once __DIR__ . '/connect.php';

$sql = 'SELECT id, title, author, price FROM books ORDER BY id ASC';
$result = $conn->query($sql);
$queryError = null;
$books = [];

if ($result === false) {
    $queryError = $conn->error;
} else {
    while ($row = $result->fetch_assoc()) {
        $books[] = $row;
    }
    $result->free();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookstore - Danh sách sách</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background-color: #f4f6f9;
            color: #1f2937;
            margin: 0;
            padding: 32px 16px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
            padding: 28px 32px;
        }
        h1 {
            margin: 0 0 16px;
            font-size: 26px;
            color: #111827;
        }
        .status {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-size: 14px;
        }
        .status-success {
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }
        .status-error {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px 14px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        th {
            background-color: #f9fafb;
            font-weight: 600;
            color: #374151;
        }
        tr:hover td {
            background-color: #f9fafb;
        }
        .price {
            font-weight: 600;
            color: #0f766e;
            white-space: nowrap;
        }
        .empty {
            text-align: center;
            color: #6b7280;
            padding: 24px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📚 Bookstore - Danh sách sách</h1>

        <div class="status status-success">
            <strong>Kết nối cơ sở dữ liệu thành công!</strong>
            (Database: <code><?php echo htmlspecialchars($db_name, ENT_QUOTES, 'UTF-8'); ?></code>
            tại <code><?php echo htmlspecialchars($db_host, ENT_QUOTES, 'UTF-8'); ?></code>)
        </div>

        <?php if ($queryError !== null): ?>
            <div class="status status-error">
                <strong>Lỗi truy vấn bảng <code>books</code>:</strong>
                <?php echo htmlspecialchars($queryError, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php elseif (count($books) === 0): ?>
            <p class="empty">Hiện chưa có dữ liệu sách trong bảng <code>books</code>.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên sách (Title)</th>
                        <th>Tác giả (Author)</th>
                        <th>Giá (Price)</th>
                        <td>ca4<td>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($books as $book): ?>
                        <tr>
                            <td><?php echo htmlspecialchars((string)$book['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars((string)$book['title'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars((string)$book['author'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="price">
                                <?php echo number_format((float)$book['price'], 0, ',', '.'); ?> đ
                                
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
<?php
$conn->close();
