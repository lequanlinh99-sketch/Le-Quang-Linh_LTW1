<?php
require_once 'includes/header.php';

if (!class_exists('Student')) {
    class Student
    {
        public string $id;
        public string $fullname;
        public string $gender;
        public string $mclass;
        public string $email;

        public function __construct(
            string $id,
            string $fullname,
            string $gender,
            string $mclass,
            string $email
        ) {
            $this->id = $id;
            $this->fullname = $fullname;
            $this->gender = $gender;
            $this->mclass = $mclass;
            $this->email = $email;
        }
    }
}

$students = [
    new Student('SV001', 'Lê Quang Linh', 'Nam', 'CCQ2511A', 'linh.lq@example.com'),
    new Student('SV002', 'Nguyễn Thị Minh Anh', 'Nữ', 'CCQ2511A', 'anh.ntm@example.com'),
    new Student('SV003', 'Trần Hoàng Nam', 'Nam', 'CCQ2511B', 'nam.th@example.com'),
    new Student('SV004', 'Phạm Thu Thảo', 'Nữ', 'CCQ2511B', 'thao.pt@example.com'),
    new Student('SV005', 'Đặng Quốc Bảo', 'Nam', 'CCQ2511C', 'bao.dq@example.com'),
    new Student('SV006', 'Võ Ngọc Lan', 'Nữ', 'CCQ2511A', 'lan.vn@example.com'),
    new Student('SV007', 'Huỳnh Tấn Phát', 'Nam', 'CCQ2511C', 'phat.ht@example.com'),
    new Student('SV008', 'Bùi Khánh Ly', 'Nữ', 'CCQ2511B', 'ly.bk@example.com'),
    new Student('SV009', 'Ngô Gia Huy', 'Nam', 'CCQ2511A', 'huy.ng@example.com'),
    new Student('SV010', 'Đỗ Phương Linh', 'Nữ', 'CCQ2511C', 'linh.dp@example.com'),
    new Student('SV011', 'Phan Đức Anh', 'Nam', 'CCQ2511B', 'anh.pd@example.com'),
];

$allowedGenders = ['Nam', 'Nữ'];
$allowedClasses = ['CCQ2511A', 'CCQ2511B', 'CCQ2511C'];

$nameQuery = trim($_GET['fullname'] ?? '');
$genderQuery = trim($_GET['gender'] ?? '');
$classQuery = trim($_GET['mclass'] ?? '');

$errors = [];

if (mb_strlen($nameQuery, 'UTF-8') > 100) {
    $errors['fullname'] = 'Từ khóa họ tên không được vượt quá 100 ký tự.';
}

if ($genderQuery !== '' && !in_array($genderQuery, $allowedGenders, true)) {
    $errors['gender'] = 'Giới tính được chọn không hợp lệ.';
    $genderQuery = '';
}

if ($classQuery !== '' && !in_array($classQuery, $allowedClasses, true)) {
    $errors['mclass'] = 'Lớp được chọn không hợp lệ.';
    $classQuery = '';
}

$results = [];
if (empty($errors)) {
    foreach ($students as $student) {
        $matchName = true;
        if ($nameQuery !== '') {
            $matchName = mb_stripos($student->fullname, $nameQuery, 0, 'UTF-8') !== false;
        }

        $matchGender = true;
        if ($genderQuery !== '') {
            $matchGender = ($student->gender === $genderQuery);
        }

        $matchClass = true;
        if ($classQuery !== '') {
            $matchClass = ($student->mclass === $classQuery);
        }

        if ($matchName && $matchGender && $matchClass) {
            $results[] = $student;
        }
    }
}

$totalFound = count($results);
?>

<div class="container my-4">
    <h2 class="mb-3">Tìm kiếm sinh viên</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger" role="alert">
            <strong>Dữ liệu tìm kiếm chưa hợp lệ:</strong>
            <ul class="mb-0 mt-1">
                <?php foreach ($errors as $msg): ?>
                    <li><?= htmlspecialchars($msg) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header">Điều kiện tìm kiếm</div>
        <div class="card-body">
            <form action="student-seach.php" method="get" class="row g-3">
                <div class="col-md-4">
                    <label for="fullname" class="form-label">Họ và tên</label>
                    <input
                        type="text"
                        class="form-control <?= isset($errors['fullname']) ? 'is-invalid' : '' ?>"
                        id="fullname"
                        name="fullname"
                        placeholder="Nhập họ tên..."
                        value="<?= htmlspecialchars($nameQuery) ?>"
                    >
                    <?php if (isset($errors['fullname'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['fullname']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-md-4">
                    <label for="gender" class="form-label">Giới tính</label>
                    <select class="form-select <?= isset($errors['gender']) ? 'is-invalid' : '' ?>" id="gender" name="gender">
                        <option value="">-- Tất cả giới tính --</option>
                        <option value="Nam" <?= $genderQuery === 'Nam' ? 'selected' : '' ?>>Nam</option>
                        <option value="Nữ" <?= $genderQuery === 'Nữ' ? 'selected' : '' ?>>Nữ</option>
                    </select>
                    <?php if (isset($errors['gender'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['gender']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-md-4">
                    <label for="mclass" class="form-label">Lớp</label>
                    <select class="form-select <?= isset($errors['mclass']) ? 'is-invalid' : '' ?>" id="mclass" name="mclass">
                        <option value="">-- Tất cả lớp --</option>
                        <option value="CCQ2511A" <?= $classQuery === 'CCQ2511A' ? 'selected' : '' ?>>CCQ2511A</option>
                        <option value="CCQ2511B" <?= $classQuery === 'CCQ2511B' ? 'selected' : '' ?>>CCQ2511B</option>
                        <option value="CCQ2511C" <?= $classQuery === 'CCQ2511C' ? 'selected' : '' ?>>CCQ2511C</option>
                    </select>
                    <?php if (isset($errors['mclass'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['mclass']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                    <a href="student-seach.php" class="btn btn-secondary">Xóa lọc</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Kết quả tìm kiếm</span>
            <span class="badge bg-primary">Số lượng: <?= $totalFound ?> sinh viên</span>
        </div>
        <div class="card-body">
            <?php if ($totalFound === 0): ?>
                <div class="alert alert-warning mb-0" role="alert">
                    Không tìm thấy sinh viên phù hợp với điều kiện đã chọn.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Mã SV</th>
                                <th>Họ và tên</th>
                                <th>Giới tính</th>
                                <th>Lớp</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results as $index => $student): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= htmlspecialchars($student->id) ?></td>
                                    <td><?= htmlspecialchars($student->fullname) ?></td>
                                    <td><?= htmlspecialchars($student->gender) ?></td>
                                    <td><?= htmlspecialchars($student->mclass) ?></td>
                                    <td><?= htmlspecialchars($student->email) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>