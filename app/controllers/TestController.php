<?php

class TestController extends Controller
{
    public function layout($vaiTro = '')
    {
        $taiKhoan = [
            'sinh_vien' => 'sinhvien@example.com',
            'admin' => 'admin@example.com',
            'system_admin' => 'sysadmin@example.com',
        ];
        $dangThu = isset($taiKhoan[$vaiTro]);

        if ($dangThu) {
            $stmt = $this->db->prepare("SELECT maND, email, hoTen, tenHienThi, vaiTro, trangThai, daThietLapHoSo FROM NguoiDung WHERE email = ?");
            $stmt->execute([$taiKhoan[$vaiTro]]);
            $_SESSION['user'] = $stmt->fetch();
        }

        $_SESSION['flash_success'] = 'Đây là thông báo thành công thử nghiệm';
        $_SESSION['flash_error'] = 'Đây là thông báo lỗi thử nghiệm';

        $this->view('layouts/header', ['tieuDe' => 'Thử giao diện']);
        echo '<h2>Nội dung trang thử</h2><p>Vai trò đang thử: ' . e($vaiTro ?: 'khách') . '</p>';
        $this->view('layouts/footer');

        if ($dangThu) {
            unset($_SESSION['user']);
        }
    }

    public function home()
    {
        $moc = fn(string $khoang): string => date('Y-m-d H:i:s', strtotime($khoang));

        $posts = [
            ['maTin' => 1, 'tieuDe' => 'Giáo trình Giải tích 1', 'moTa' => 'Giáo trình còn mới 90%, có ghi chú bút chì.', 'tinhTrang' => 'Còn 90%', 'hinhThuc' => 'ban', 'gia' => 50000, 'tenDanhMuc' => 'Giáo trình', 'maDanhMuc' => 1, 'duongDan' => '', 'ngayDang' => $moc('-2 days'), 'hoTen' => 'Lê Minh Anh', 'diaDiemGiaoDich' => 'Thư viện trường'],
            ['maTin' => 2, 'tieuDe' => 'Bộ dụng cụ vẽ kỹ thuật', 'moTa' => 'Thước, compa, êke dùng một học kỳ.', 'tinhTrang' => 'Mới 95%', 'hinhThuc' => 'ban', 'gia' => 120000, 'tenDanhMuc' => 'Dụng cụ học tập', 'maDanhMuc' => 2, 'duongDan' => '', 'ngayDang' => $moc('-3 days'), 'hoTen' => 'Phạm Quốc Bảo', 'diaDiemGiaoDich' => 'Cổng ký túc xá'],
            ['maTin' => 3, 'tieuDe' => 'Giáo trình Lập trình web', 'moTa' => 'Tặng bạn nào cần học môn Lập trình web.', 'tinhTrang' => 'Còn mới', 'hinhThuc' => 'tang', 'gia' => 0, 'tenDanhMuc' => 'Giáo trình', 'maDanhMuc' => 1, 'duongDan' => '', 'ngayDang' => $moc('-4 days'), 'hoTen' => 'Nguyễn Văn A', 'diaDiemGiaoDich' => 'Khoa Toán - Tin'],
            ['maTin' => 4, 'tieuDe' => 'Máy tính Casio fx-580', 'moTa' => 'Dùng một năm, còn tốt.', 'tinhTrang' => 'Tốt', 'hinhThuc' => 'trao_doi', 'gia' => 0, 'tenDanhMuc' => 'Dụng cụ học tập', 'maDanhMuc' => 2, 'duongDan' => '', 'ngayDang' => $moc('-5 days'), 'hoTen' => 'Lê Minh Anh', 'diaDiemGiaoDich' => 'Căn tin'],
        ];
        $categories = [
            ['maDanhMuc' => 1, 'tenDanhMuc' => 'Giáo trình'],
            ['maDanhMuc' => 2, 'tenDanhMuc' => 'Dụng cụ học tập'],
            ['maDanhMuc' => 3, 'tenDanhMuc' => 'Tài liệu'],
        ];
        $thongKe = ['tongTin' => count($posts), 'tongNguoiDung' => 8, 'tongGiaoDich' => 1];

        $this->view('home/index', compact('posts', 'categories', 'thongKe'));
    }

        public function user()
    {
        header('Content-Type: text/plain; charset=utf-8');
        $model = new UserModel();

        $admin = $model->findByEmail('admin@example.com');
        echo "1. findByEmail(admin): " . ($admin['vaiTro'] ?? 'không thấy') . "\n";
        echo "2. email không tồn tại: " . ($model->findByEmail('khong-co@example.com') === null ? 'null (đúng)' : 'SAI') . "\n";
        echo "3. admin / admin123: " . (password_verify('admin123', $admin['matKhau']) ? 'khớp (đúng)' : 'SAI') . "\n";
        echo "4. mật khẩu sai: " . (!password_verify('sai-mat-khau', $admin['matKhau']) ? 'bị từ chối (đúng)' : 'SAI') . "\n";

        $sv = $model->findByEmail('sinhvien@example.com');
        echo "5. sinhvien / sv123456: " . (password_verify('sv123456', $sv['matKhau']) ? 'khớp (đúng)' : 'SAI') . "\n";

        $sa = $model->findByEmail('sysadmin@example.com');
        echo "6. sysadmin / SysAdmin@2026: " . (password_verify('SysAdmin@2026', $sa['matKhau']) ? 'khớp (đúng)' : 'SAI') . "\n";

        $model->capNhatLanDangNhapCuoi((int)$admin['maND']);
        echo "7. lanDangNhapCuoi của admin: " . ($model->find((int)$admin['maND'])['lanDangNhapCuoi'] ?? 'trống') . "\n";
    }

        public function nhatky()
    {
        header('Content-Type: text/plain; charset=utf-8');
        $nhatKy = new NhatKyDangNhapModel();
        $email = 'test-nhatky@example.com';

        $truoc = $nhatKy->demThatBaiGanDay($email);

        $nhatKy->ghi(null, $email, 'dang_nhap', 'mat_khau', 'that_bai', 'Sai mật khẩu');
        $id1 = $nhatKy->lastInsertId();
        $nhatKy->ghi(null, $email, 'dang_nhap', 'mat_khau', 'that_bai', 'Sai mật khẩu');
        $id2 = $nhatKy->lastInsertId();

        $sau = $nhatKy->demThatBaiGanDay($email);
        echo "1. số lần thất bại tăng thêm 2: " . ($sau - $truoc === 2 ? 'đúng' : 'SAI') . " ($truoc -> $sau)\n";

        $dong = $nhatKy->find($id1);
        echo "2. dòng nhật ký: {$dong['tenTaiKhoan']} | {$dong['hanhDong']} | {$dong['ketQua']} | IP: {$dong['diaChiIP']} | trình duyệt: " . ($dong['userAgent'] !== '' ? 'có' : 'trống') . "\n";

        $nhatKy->ghi(null, str_repeat('a', 300), 'dang_nhap', 'mat_khau', 'that_bai', str_repeat('b', 300));
        $id3 = $nhatKy->lastInsertId();
        $dai = $nhatKy->find($id3);
        echo "3. tên và lý do quá dài được cắt: " . (mb_strlen($dai['tenTaiKhoan']) === 100 && mb_strlen($dai['lyDo']) === 150 ? 'đúng' : 'SAI') . "\n";

        $nhatKy->delete($id1);
        $nhatKy->delete($id2);
        $nhatKy->delete($id3);
        echo "4. dọn dữ liệu thử: " . ($nhatKy->find($id1) === null && $nhatKy->find($id2) === null && $nhatKy->find($id3) === null ? 'đã xóa (đúng)' : 'SAI') . "\n";
    }
        public function category()
    {
        header('Content-Type: text/plain; charset=utf-8');
        $model = new CategoryModel();

        $danhMuc = $model->danhSachDanhMuc();
        echo "1. danh mục: " . count($danhMuc) . " (" . implode(', ', array_column($danhMuc, 'tenDanhMuc')) . ")\n";

        $nganh = $model->danhSachNganh();
        echo "2. ngành: " . count($nganh) . ", ngành cuối: " . end($nganh)['tenNganh'] . "\n";

        $tin = array_values(array_filter($nganh, fn($n) => $n['tenNganh'] === 'Sư phạm Tin học'))[0];
        $monTin = $model->danhSachMonHoc((int)$tin['maNganh']);
        echo "3. môn của Sư phạm Tin học: " . implode(', ', array_column($monTin, 'tenMon')) . "\n";

        echo "4. tổng số môn: " . count($model->danhSachMonHoc()) . "\n";

        $mon = $monTin[0];
        echo "5. môn '{$mon['tenMon']}' thuộc đúng ngành: " . ($model->monHocThuocNganh((int)$mon['maMon'], (int)$tin['maNganh']) ? 'đúng' : 'SAI') . "\n";
        echo "6. môn đó không thuộc ngành khác: " . (!$model->monHocThuocNganh((int)$mon['maMon'], (int)$tin['maNganh'] + 1) ? 'đúng' : 'SAI') . "\n";
        echo "7. danh mục không tồn tại: " . (!$model->danhMucTonTai(9999) ? 'đúng' : 'SAI') . "\n";
    }
        public function post()
    {
        header('Content-Type: text/plain; charset=utf-8');
        $users = new UserModel();
        $post = new PostModel();
        $cat = new CategoryModel();
        $db = Database::getConnection();

        $chu = (int)$users->findByEmail('sinhvien@example.com')['maND'];
        $khac = (int)$users->findByEmail('admin@example.com')['maND'];
        $mon = $cat->danhSachMonHoc()[0];
        $danhMuc = $cat->danhSachDanhMuc()[0];

        $form = [
            'tieuDe' => 'Tin thử PostModel',
            'moTa' => 'Mô tả thử',
            'tinhTrang' => 'Còn mới',
            'hinhThuc' => 'ban',
            'gia' => 45000,
            'namPhienBan' => '2024',
            'diaDiemGiaoDich' => 'Thư viện trường',
            'maMon' => (int)$mon['maMon'],
            'maDanhMuc' => (int)$danhMuc['maDanhMuc'],
        ];

        $id = $post->tao($chu, $form);
        $tin = $post->find($id);
        echo "1. tạo tin: id $id, trạng thái = {$tin['trangThai']}, giá = " . (int)$tin['gia'] . "\n";

        $form['hinhThuc'] = 'trao_doi';
        $id2 = $post->tao($chu, $form);
        echo "2. hình thức trao đổi thì giá về 0: " . ((int)$post->find($id2)['gia'] === 0 ? 'đúng' : 'SAI') . "\n";

        $post->themAnh($id, 'uploads/thu_a.jpg', true, 0);
        $post->themAnh($id, 'uploads/thu_b.jpg', false, 1);
        $anh = $post->anhCuaTin($id);
        echo "3. ảnh: " . count($anh) . " ảnh, ảnh đầu là {$anh[0]['duongDan']} (bìa = {$anh[0]['laAnhBia']})\n";

        $ds = $post->danhSachCuaToi($chu);
        $dong = array_values(array_filter($ds, fn($t) => (int)$t['maTin'] === $id))[0];
        echo "4. danh sách của tôi: anhBia = {$dong['anhBia']}, yêu cầu chờ = {$dong['soYeuCauCho']}, môn = {$dong['tenMon']}\n";

        $db->prepare("INSERT INTO YeuCauTraoDoi (maTin, maNguoiGui, noiDung) VALUES (?, ?, 'Yêu cầu thử')")->execute([$id, $khac]);
        $ds = $post->danhSachCuaToi($chu);
        $dong = array_values(array_filter($ds, fn($t) => (int)$t['maTin'] === $id))[0];
        echo "5. thêm 1 yêu cầu chờ: soYeuCauCho = {$dong['soYeuCauCho']}\n";

        echo "6. đúng chủ tìm thấy: " . ($post->timCuaToi($id, $chu) !== null ? 'đúng' : 'SAI') . ", người khác không thấy: " . ($post->timCuaToi($id, $khac) === null ? 'đúng' : 'SAI') . "\n";

        $post->update($id2, ['trangThai' => 'da_xoa']);
        $coTrongDs = array_filter($post->danhSachCuaToi($chu), fn($t) => (int)$t['maTin'] === $id2);
        echo "7. tin đã xóa mềm không còn trong danh sách: " . (!$coTrongDs && $post->timCuaToi($id2, $chu) === null ? 'đúng' : 'SAI') . "\n";

        $db->prepare("DELETE FROM YeuCauTraoDoi WHERE maTin = ?")->execute([$id]);
        $post->delete($id);
        $post->delete($id2);
        echo "8. dọn dữ liệu thử: " . ($post->find($id) === null && $post->find($id2) === null ? 'đã xóa (đúng)' : 'SAI') . "\n";
    }
        public function upload()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Content-Type: text/html; charset=utf-8');
            echo '<form method="post" enctype="multipart/form-data">';
            echo '<p><input type="file" name="anh[]" multiple></p>';
            echo '<p><button type="submit">Tải lên thử</button></p>';
            echo '</form>';
            return;
        }

        header('Content-Type: text/plain; charset=utf-8');
        $ketQua = Upload::kiemTra('anh');
        echo "Số ảnh hợp lệ: " . count($ketQua['hopLe']) . "\n";
        foreach ($ketQua['loi'] as $loi) {
            echo "Lỗi: $loi\n";
        }

        foreach (Upload::luu($ketQua['hopLe']) as $duongDan) {
            $dayDu = UPLOAD_DIR . basename($duongDan);
            echo "Đã lưu: $duongDan (tồn tại: " . (is_file($dayDu) ? 'có' : 'không') . ")\n";
            Upload::xoa($duongDan);
            echo "Đã xóa thử: " . (!is_file($dayDu) ? 'đúng' : 'SAI') . "\n";
        }
    }
}