<?php
require_once 'includes/header.php';

if (!class_exists('Student')) {
    class Student
    {
        public string $id;
        public string $fullname;
        public string $gender;
        public int $birthYear;
        public string $mclass;
        public float $html;
        public float $css;
        public float $php;

        public function __construct(
            string $id,
            string $fullname,
            string $gender,
            int $birthYear,
            string $mclass,
            float $html,
            float $css,
            float $php
        ) {
            $this->id = $id;
            $this->fullname = $fullname;
            $this->gender = $gender;
            $this->birthYear = $birthYear;
            $this->mclass = $mclass;
            $this->html = $html;
            $this->css = $css;
            $this->php = $php;
        }

        public function getTotal(): float
        {
            return $this->html + $this->css + $this->php;
        }
    }
}

$students = [
    new Student('SV001', 'Lê Quang Linh', 'Nam', 2005, 'CCQ2511A', 8.5, 9.0, 7.5),
    new Student('SV002', 'Nguyễn Thị Minh Anh', 'Nữ', 2004, 'CCQ2511A', 9.0, 8.0, 9.5),
    new Student('SV003', 'Trần Hoàng Nam', 'Nam', 2005, 'CCQ2511B', 7.5, 8.0, 8.5),
    new Student('SV004', 'Phạm Thu Thảo', 'Nữ', 2006, 'CCQ2511B', 6.5, 7.5, 8.0),
    new Student('SV005', 'Đặng Quốc Bảo', 'Nam', 2005, 'CCQ2511C', 8.0, 8.5, 9.0),
    new Student('SV006', 'Võ Ngọc Lan', 'Nữ', 2005, 'CCQ2511A', 8.0, 8.5, 8.0),
    new Student('SV007', 'Huỳnh Tấn Phát', 'Nam', 2004, 'CCQ2511C', 7.0, 7.5, 8.5),
    new Student('SV008', 'Bùi Khánh Ly', 'Nữ', 2006, 'CCQ2511B', 9.0, 9.0, 8.5),
    new Student('SV009', 'Ngô Gia Huy', 'Nam', 2005, 'CCQ2511A', 7.5, 7.0, 8.0),
    new Student('SV010', 'Đỗ Phương Linh', 'Nữ', 2005, 'CCQ2511C', 8.5, 8.5, 9.0),
    new Student('SV011', 'Phan Đức Anh', 'Nam', 2004, 'CCQ2511B', 8.0, 7.5, 8.5),
];

$allowedGenders = ['Nam', 'Nữ'];
$allowedClasses = ['CCQ2511A', 'CCQ2511B', 'CCQ2511C'];

$methodUsed = $_SERVER['REQUEST_METHOD'] === 'POST' ? 'POST' : 'GET';
$inputSource = $methodUsed === 'POST' ? $_POST : $_GET;

$nameQuery = trim($inputSource['fullname'] ?? ($inputSource['keyword'] ?? ''));
$genderQuery = trim($inputSource['gender'] ?? '');
$classQuery = trim($inputSource['mclass'] ?? '');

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
            $matchName = mb_stripos($student->fullname, $nameQuery, 0, 'UTF-8') !== false
                || mb_stripos($student->id, $nameQuery, 0, 'UTF-8') !== false;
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
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Danh sách sinh viên</h2>
        <span class="badge bg-secondary">Phương thức: <?= $methodUsed ?></span>
    </div>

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

    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <span>Tìm kiếm sinh viên (Hỗ trợ GET & POST)</span>
        </div>
        <div class="card-body">
            <form id="searchForm" action="student-seach.php" method="<?= strtolower($methodUsed) ?>" class="row g-3">
                <div class="col-md-4">
                    <label for="fullname" class="form-label">Họ tên hoặc Mã SV</label>
                    <input
                        type="text"
                        class="form-control <?= isset($errors['fullname']) ? 'is-invalid' : '' ?>"
                        id="fullname"
                        name="fullname"
                        placeholder="Nhập ..."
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

                <div class="col-12 d-flex flex-wrap gap-2">
                    <button type="submit" formmethod="get" class="btn btn-outline-success">Tìm bằng GET</button>
                    <button type="submit" formmethod="post" class="btn btn-dark">Tìm bằng POST</button>
                    <a href="student-seach.php" class="btn btn-secondary">Xóa lọc</a>
                </div>
            </form>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="fw-semibold">Kết quả hiển thị</span>
        <span class="badge bg-dark">Số lượng: <?= $totalFound ?> sinh viên</span>
    </div>

    <?php if ($totalFound === 0): ?>
        <div class="alert alert-warning" role="alert">
            Không tìm thấy sinh viên phù hợp với điều kiện đã chọn.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Mã SV</th>
                        <th>Họ tên</th>
                        <th>Giới tính</th>
                        <th>Năm sinh</th>
                        <th>Lớp</th>
                        <th>HTML</th>
                        <th>CSS</th>
                        <th>PHP</th>
                        <th>Tổng điểm</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $student): ?>
                        <tr>
                            <td><?= htmlspecialchars($student->id) ?></td>
                            <td><?= htmlspecialchars($student->fullname) ?></td>
                            <td><?= htmlspecialchars($student->gender) ?></td>
                            <td><?= $student->birthYear ?></td>
                            <td><?= htmlspecialchars($student->mclass) ?></td>
                            <td><?= $student->html ?></td>
                            <td><?= $student->css ?></td>
                            <td><?= $student->php ?></td>
                            <td class="fw-bold"><?= $student->getTotal() ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php
require_once 'includes/footer.php';
?>