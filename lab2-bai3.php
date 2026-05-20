<?php
session_start();

class SinhVien
{
    private $maSV;
    private $hoTen;
    private $gioiTinh;
    private $ngaySinh;
    private $diemTB;

    public function __construct($maSV = "", $hoTen = "", $gioiTinh = "", $ngaySinh = "", $diemTB = 0)
    {
        $this->maSV = $maSV;
        $this->hoTen = $hoTen;
        $this->gioiTinh = $gioiTinh;
        $this->ngaySinh = $ngaySinh;
        $this->diemTB = $diemTB;
    }

    public function getMaSV()
    {
        return $this->maSV;
    }

    public function setMaSV($v)
    {
        $this->maSV = $v;
    }

    public function getHoTen()
    {
        return $this->hoTen;
    }

    public function setHoTen($v)
    {
        $this->hoTen = $v;
    }

    public function getGioiTinh()
    {
        return $this->gioiTinh;
    }

    public function setGioiTinh($v)
    {
        $this->gioiTinh = $v;
    }

    public function getNgaySinh()
    {
        return $this->ngaySinh;
    }

    public function setNgaySinh($v)
    {
        $this->ngaySinh = $v;
    }

    public function getDiemTB()
    {
        return $this->diemTB;
    }

    public function setDiemTB($v)
    {
        $this->diemTB = $v;
    }

    public function hienThiThongTin()
    {
        echo "Mã SV: " . $this->getMaSV() . "\n";
        echo "Họ tên: " . $this->getHoTen() . "\n";
        echo "Giới tính: " . $this->getGioiTinh() . "\n";
        echo "Ngày sinh: " . $this->getNgaySinh() . "\n";
        echo "Điểm TB: " . $this->getDiemTB() . "\n";
    }
}

if (!isset($_SESSION['mangSinhVien'])) {
    $_SESSION['mangSinhVien'] = [];
}

$errors = [];
$successMsg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['xoa_tat_ca'])) {

        $_SESSION['mangSinhVien'] = [];

    } else {

        $maSV = trim($_POST['maSV'] ?? '');
        $hoTen = trim($_POST['hoTen'] ?? '');
        $gioiTinh = trim($_POST['gioiTinh'] ?? '');
        $ngaySinh = trim($_POST['ngaySinh'] ?? '');
        $diemTB = $_POST['diemTB'] ?? '';

        if ($maSV === '')
            $errors[] = "Mã sinh viên không được để trống.";

        if ($hoTen === '')
            $errors[] = "Họ tên không được để trống.";

        if ($gioiTinh === '')
            $errors[] = "Vui lòng chọn giới tính.";

        if ($ngaySinh === '')
            $errors[] = "Ngày sinh không được để trống.";

        if ($diemTB === '' || (float) $diemTB < 0 || (float) $diemTB > 10)
            $errors[] = "Điểm TB phải từ 0 đến 10.";

        if (empty($errors)) {

            $sinhVien = new SinhVien(
                $maSV,
                $hoTen,
                $gioiTinh,
                $ngaySinh,
                (float) $diemTB
            );

            $_SESSION['mangSinhVien'][] = $sinhVien;

            $successMsg = "Đã lưu sinh viên <strong>" .
                htmlspecialchars($hoTen) .
                "</strong> thành công!";
        }
    }
}

$mangSinhVien = $_SESSION['mangSinhVien'];

function xepLoai($diem)
{
    if ($diem >= 9.0)
        return 'Xuất sắc';

    if ($diem >= 8.0)
        return 'Giỏi';

    if ($diem >= 6.5)
        return 'Khá';

    if ($diem >= 5.0)
        return 'Trung bình';

    return 'Yếu';
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Sinh Viên</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700&display=swap');

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --primary: #1a56db;
            --bg: #eef2ff;
            --card: #ffffff;
            --text: #1e293b;
            --muted: #64748b;
            --border: #e2e8f0;
            --radius: 12px;
        }

        body {
            font-family: 'Be Vietnam Pro', sans-serif;
            background: var(--bg);
            min-height: 100vh;
            padding: 2rem 1rem;
            color: var(--text);
        }

        .page-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .page-header h1 {
            font-size: 2rem;
            font-weight: 700;
        }

        .page-header p {
            color: var(--muted);
            margin-top: 0.4rem;
        }

        .layout {
            display: grid;
            grid-template-columns: 380px 1fr;
            gap: 1.5rem;
            max-width: 1100px;
            margin: auto;
        }

        @media(max-width: 780px) {
            .layout {
                grid-template-columns: 1fr;
            }
        }

        .card {
            background: var(--card);
            border-radius: 16px;
            padding: 1.7rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .card-title {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 1.2rem;
            border-bottom: 2px solid var(--bg);
            padding-bottom: 0.7rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        label {
            display: block;
            margin-bottom: 0.4rem;
            font-size: 0.9rem;
            font-weight: 600;
        }

        input,
        select {
            width: 100%;
            padding: 0.75rem;
            border-radius: var(--radius);
            border: 1px solid var(--border);
            font-family: inherit;
            outline: none;
        }

        input:focus,
        select:focus {
            border-color: var(--primary);
        }

        .btn {
            border: none;
            cursor: pointer;
            border-radius: var(--radius);
            padding: 0.75rem 1rem;
            font-weight: 600;
        }

        .btn-primary {
            width: 100%;
            background: var(--primary);
            color: white;
        }

        .btn-danger {
            background: #fee2e2;
            color: #b91c1c;
        }

        .alert {
            padding: 0.9rem;
            border-radius: var(--radius);
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .alert ul {
            margin-left: 1rem;
            margin-top: 0.5rem;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: var(--primary);
            color: white;
        }

        th,
        td {
            padding: 0.9rem;
            text-align: left;
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
        }

        tbody tr:hover {
            background: #f8faff;
        }

        .tag {
            padding: 0.25rem 0.7rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .tag-nam {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .tag-nu {
            background: #fce7f3;
            color: #be185d;
        }

        .tag-xs {
            background: #fef3c7;
            color: #92400e;
        }

        .tag-gioi {
            background: #d1fae5;
            color: #065f46;
        }

        .tag-kha {
            background: #dbeafe;
            color: #1e40af;
        }

        .tag-tb {
            background: #e0e7ff;
            color: #3730a3;
        }

        .tag-yeu {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty {
            text-align: center;
            padding: 3rem 1rem;
            color: var(--muted);
        }
    </style>
</head>

<body>

    <div class="page-header">
        <h1>🎓 Quản lý Sinh Viên</h1>
        <p>Nhập thông tin sinh viên và hiển thị danh sách</p>
    </div>

    <div class="layout">

        <div class="card">

            <div class="card-title">
                📝 Nhập thông tin sinh viên
            </div>

            <?php if (!empty($successMsg)): ?>
                <div class="alert alert-success">
                    <?= $successMsg ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <strong>Có lỗi:</strong>

                    <ul>
                        <?php foreach ($errors as $e): ?>
                            <li><?= htmlspecialchars($e) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post">

                <div class="form-group">
                    <label>Mã sinh viên</label>

                    <input type="text" name="maSV" placeholder="PC11438"
                        value="<?= htmlspecialchars($_POST['maSV'] ?? 'PC11438') ?>">
                </div>

                <div class="form-group">
                    <label>Họ tên</label>

                    <input type="text" name="hoTen" placeholder="Nguyễn Văn A"
                        value="<?= htmlspecialchars($_POST['hoTen'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Giới tính</label>

                    <select name="gioiTinh">
                        <option value="">-- Chọn giới tính --</option>

                        <option value="Nam" <?= (($_POST['gioiTinh'] ?? '') === 'Nam') ? 'selected' : '' ?>>
                            Nam
                        </option>

                        <option value="Nữ" <?= (($_POST['gioiTinh'] ?? '') === 'Nữ') ? 'selected' : '' ?>>
                            Nữ
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Ngày sinh</label>

                    <input type="date" name="ngaySinh" value="<?= htmlspecialchars($_POST['ngaySinh'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Điểm TB</label>

                    <input type="number" name="diemTB" min="0" max="10" step="0.01" placeholder="0 - 10"
                        value="<?= htmlspecialchars($_POST['diemTB'] ?? '') ?>">
                </div>

                <button type="submit" class="btn btn-primary">
                    💾 Lưu sinh viên
                </button>

            </form>
        </div>

        <div class="card">

            <div class="card-title">
                📋 Danh sách sinh viên
            </div>

            <div class="table-header">

                <div>
                    Tổng số:
                    <strong><?= count($mangSinhVien) ?></strong>
                    sinh viên
                </div>

                <?php if (!empty($mangSinhVien)): ?>

                    <form method="post" onsubmit="return confirm('Bạn có chắc muốn xóa tất cả?')">

                        <button type="submit" name="xoa_tat_ca" value="1" class="btn btn-danger">

                            🗑 Xóa tất cả
                        </button>
                    </form>

                <?php endif; ?>
            </div>

            <?php if (empty($mangSinhVien)): ?>

                <div class="empty">
                    Chưa có sinh viên nào.
                </div>

            <?php else: ?>

                <table>

                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Mã SV</th>
                            <th>Họ tên</th>
                            <th>Giới tính</th>
                            <th>Ngày sinh</th>
                            <th>Điểm TB</th>
                            <th>Xếp loại</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($mangSinhVien as $i => $sv):

                            $diem = $sv->getDiemTB();
                            $xl = xepLoai($diem);

                            $xlClass = match ($xl) {
                                'Xuất sắc' => 'tag-xs',
                                'Giỏi' => 'tag-gioi',
                                'Khá' => 'tag-kha',
                                'Trung bình' => 'tag-tb',
                                default => 'tag-yeu',
                            };

                            $gtClass = ($sv->getGioiTinh() === 'Nam')
                                ? 'tag-nam'
                                : 'tag-nu';

                            $ns = date(
                                'd/m/Y',
                                strtotime($sv->getNgaySinh())
                            );
                            ?>

                            <tr>

                                <td><?= $i + 1 ?></td>

                                <td>
                                    <?= htmlspecialchars($sv->getMaSV()) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($sv->getHoTen()) ?>
                                </td>

                                <td>
                                    <span class="tag <?= $gtClass ?>">
                                        <?= htmlspecialchars($sv->getGioiTinh()) ?>
                                    </span>
                                </td>

                                <td><?= $ns ?></td>

                                <td>
                                    <strong>
                                        <?= number_format($diem, 2) ?>
                                    </strong>
                                </td>

                                <td>
                                    <span class="tag <?= $xlClass ?>">
                                        <?= $xl ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            <?php endif; ?>

        </div>

    </div>

</body>

</html>