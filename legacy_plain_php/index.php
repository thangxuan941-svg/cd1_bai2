<?php

declare(strict_types=1);

session_start();
require __DIR__ . '/config.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function redirectToHome(string $keyword = ''): never
{
    $url = 'index.php';

    if ($keyword !== '') {
        $url .= '?keyword=' . urlencode($keyword);
    }

    header('Location: ' . $url);
    exit;
}

function getStockStatus(int $quantity): array
{
    if ($quantity <= 0) {
        return ['label' => 'Hết hàng', 'class' => 'danger'];
    }

    if ($quantity < 5) {
        return ['label' => 'Sắp hết hàng', 'class' => 'warning'];
    }

    return ['label' => 'Còn hàng', 'class' => 'success'];
}

$databaseError = null;
$pdo = null;

try {
    $pdo = getPDO();
} catch (Throwable $exception) {
    $databaseError = $exception->getMessage();
}

$keyword = trim((string) ($_GET['keyword'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo instanceof PDO) {
    $action = (string) ($_POST['action'] ?? '');
    $returnKeyword = trim((string) ($_POST['keyword'] ?? ''));

    try {
        if ($action === 'add') {
            $name = trim((string) ($_POST['name'] ?? ''));
            $category = trim((string) ($_POST['category'] ?? ''));
            $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_FLOAT);
            $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);

            if ($name === '' || $category === '') {
                throw new InvalidArgumentException('Tên sản phẩm và danh mục không được để trống.');
            }

            if ($price === false || $price < 0) {
                throw new InvalidArgumentException('Giá sản phẩm không hợp lệ.');
            }

            if ($quantity === false || $quantity < 0) {
                throw new InvalidArgumentException('Số lượng không hợp lệ.');
            }

            $stmt = $pdo->prepare(
                'INSERT INTO products (name, price, quantity, category) VALUES (:name, :price, :quantity, :category)'
            );
            $stmt->execute([
                'name' => $name,
                'price' => $price,
                'quantity' => $quantity,
                'category' => $category,
            ]);

            setFlash('success', 'Thêm sản phẩm thành công.');
        } elseif ($action === 'update_stock') {
            $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
            $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);

            if ($id === false || $id <= 0 || $quantity === false || $quantity < 0) {
                throw new InvalidArgumentException('Thông tin cập nhật tồn kho không hợp lệ.');
            }

            $stmt = $pdo->prepare('UPDATE products SET quantity = :quantity WHERE id = :id');
            $stmt->execute([
                'id' => $id,
                'quantity' => $quantity,
            ]);

            setFlash('success', 'Cập nhật tồn kho thành công.');
        } elseif ($action === 'delete') {
            $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

            if ($id === false || $id <= 0) {
                throw new InvalidArgumentException('Mã sản phẩm không hợp lệ.');
            }

            $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
            $stmt->execute(['id' => $id]);

            setFlash('success', 'Xóa sản phẩm thành công.');
        } else {
            throw new InvalidArgumentException('Hành động không hợp lệ.');
        }
    } catch (Throwable $exception) {
        setFlash('error', $exception->getMessage());
    }

    redirectToHome($returnKeyword);
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$summary = [
    'product_count' => 0,
    'total_quantity' => 0,
    'low_stock' => 0,
    'out_of_stock' => 0,
];
$products = [];

if ($pdo instanceof PDO) {
    $summaryStmt = $pdo->query(
        'SELECT
            COUNT(*) AS product_count,
            COALESCE(SUM(quantity), 0) AS total_quantity,
            SUM(CASE WHEN quantity > 0 AND quantity < 5 THEN 1 ELSE 0 END) AS low_stock,
            SUM(CASE WHEN quantity = 0 THEN 1 ELSE 0 END) AS out_of_stock
        FROM products'
    );

    $summaryResult = $summaryStmt->fetch();

    if (is_array($summaryResult)) {
        $summary = $summaryResult;
    }

    if ($keyword !== '') {
        $stmt = $pdo->prepare('SELECT * FROM products WHERE name LIKE :keyword ORDER BY created_at DESC, id DESC');
        $stmt->execute(['keyword' => '%' . $keyword . '%']);
        $products = $stmt->fetchAll();
    } else {
        $products = $pdo->query('SELECT * FROM products ORDER BY created_at DESC, id DESC')->fetchAll();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <header class="hero">
            <div>
                <p class="eyebrow">Bài 2 • Quản lý kho</p>
                <h1>Hệ thống quản lý sản phẩm</h1>
                <p class="subtitle">Thêm, tìm kiếm, cập nhật tồn kho và xóa sản phẩm ngay trên một màn hình.</p>
            </div>
        </header>

        <?php if ($flash): ?>
            <div class="alert <?= e((string) $flash['type']) ?>"><?= e((string) $flash['message']) ?></div>
        <?php endif; ?>

        <?php if ($databaseError !== null): ?>
            <div class="alert error">
                Không thể kết nối MySQL. Hãy bật <strong>Apache</strong> và <strong>MySQL</strong> trong XAMPP rồi tải lại trang.<br>
                <small><?= e($databaseError) ?></small>
            </div>
        <?php endif; ?>

        <section class="stats">
            <article class="card stat-card">
                <span>Tổng sản phẩm</span>
                <strong><?= e((string) $summary['product_count']) ?></strong>
            </article>
            <article class="card stat-card">
                <span>Tổng tồn kho</span>
                <strong><?= e((string) $summary['total_quantity']) ?></strong>
            </article>
            <article class="card stat-card warning">
                <span>Sắp hết hàng</span>
                <strong><?= e((string) $summary['low_stock']) ?></strong>
            </article>
            <article class="card stat-card danger">
                <span>Hết hàng</span>
                <strong><?= e((string) $summary['out_of_stock']) ?></strong>
            </article>
        </section>

        <div class="layout">
            <section class="card">
                <h2>Thêm sản phẩm</h2>
                <form method="post" class="product-form">
                    <input type="hidden" name="action" value="add">

                    <label>
                        Tên sản phẩm
                        <input type="text" name="name" placeholder="Ví dụ: Bàn phím cơ" required>
                    </label>

                    <label>
                        Giá
                        <input type="number" name="price" min="0" step="0.01" placeholder="1000000" required>
                    </label>

                    <label>
                        Số lượng
                        <input type="number" name="quantity" min="0" step="1" placeholder="10" required>
                    </label>

                    <label>
                        Danh mục
                        <input list="category-list" name="category" placeholder="Điện tử" required>
                        <datalist id="category-list">
                            <option value="Điện tử">
                            <option value="Gia dụng">
                            <option value="Văn phòng phẩm">
                            <option value="Thời trang">
                            <option value="Thực phẩm">
                        </datalist>
                    </label>

                    <button type="submit">+ Thêm sản phẩm</button>
                </form>
            </section>

            <section class="card wide">
                <div class="toolbar">
                    <div>
                        <h2>Danh sách sản phẩm</h2>
                        <p>Theo dõi nhanh trạng thái kho và tìm kiếm theo tên.</p>
                    </div>

                    <form method="get" class="search-form">
                        <input type="text" name="keyword" value="<?= e($keyword) ?>" placeholder="Nhập tên sản phẩm...">
                        <button type="submit">Tìm kiếm</button>
                        <?php if ($keyword !== ''): ?>
                            <a class="ghost-button" href="index.php">Xóa lọc</a>
                        <?php endif; ?>
                    </form>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tên</th>
                                <th>Danh mục</th>
                                <th>Giá</th>
                                <th>Số lượng</th>
                                <th>Trạng thái</th>
                                <th>Cập nhật tồn kho</th>
                                <th>Xóa</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($products === []): ?>
                                <tr>
                                    <td colspan="8" class="empty-state">Chưa có sản phẩm nào phù hợp.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($products as $product): ?>
                                    <?php $status = getStockStatus((int) $product['quantity']); ?>
                                    <tr>
                                        <td>#<?= e((string) $product['id']) ?></td>
                                        <td>
                                            <strong><?= e((string) $product['name']) ?></strong>
                                        </td>
                                        <td><?= e((string) $product['category']) ?></td>
                                        <td><?= number_format((float) $product['price'], 0, ',', '.') ?> đ</td>
                                        <td><?= e((string) $product['quantity']) ?></td>
                                        <td>
                                            <span class="badge <?= e($status['class']) ?>"><?= e($status['label']) ?></span>
                                        </td>
                                        <td>
                                            <form method="post" class="inline-form">
                                                <input type="hidden" name="action" value="update_stock">
                                                <input type="hidden" name="id" value="<?= e((string) $product['id']) ?>">
                                                <input type="hidden" name="keyword" value="<?= e($keyword) ?>">
                                                <input type="number" name="quantity" min="0" value="<?= e((string) $product['quantity']) ?>" required>
                                                <button type="submit">Lưu</button>
                                            </form>
                                        </td>
                                        <td>
                                            <form method="post" onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?= e((string) $product['id']) ?>">
                                                <input type="hidden" name="keyword" value="<?= e($keyword) ?>">
                                                <button type="submit" class="danger-button">Xóa</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</body>
</html>
