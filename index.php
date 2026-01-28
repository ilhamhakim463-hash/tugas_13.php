<?php
/**
 * UNADMIN ENTERPRISE DASHBOARD - FINAL EDITION 2026
 * Features: JSON Storage, PDF Export, Excel Export, Extended Forms, Footer
 */

$storageFile = 'mahasiswa_db.json';

if (!file_exists($storageFile)) {
    file_put_contents($storageFile, json_encode([]));
}

$mahasiswaData = json_decode(file_get_contents($storageFile), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'register') {
            $isEdit = !empty($_POST['edit_id']);
            
            $entry = [
                'id' => $isEdit ? $_POST['edit_id'] : 'STU-' . date('Y') . '-' . rand(1000, 9999),
                'nama' => htmlspecialchars($_POST['nama']),
                'nim' => htmlspecialchars($_POST['nim']),
                'angkatan' => htmlspecialchars($_POST['angkatan']),
                'email' => htmlspecialchars($_POST['email']),
                'telp' => htmlspecialchars($_POST['telp']),
                'tmpt_lahir' => htmlspecialchars($_POST['tmpt_lahir']),
                'tgl_lahir' => $_POST['tgl_lahir'],
                'tgl_masuk' => $_POST['tgl_masuk'],
                'matkul' => htmlspecialchars($_POST['matkul']),
                'gender' => $_POST['gender'] ?? 'Laki-laki',
                'status' => $_POST['status'] ?? 'Aktif'
            ];

            if ($isEdit) {
                foreach ($mahasiswaData as &$m) {
                    if ($m['id'] === $_POST['edit_id']) $m = $entry;
                }
            } else {
                $mahasiswaData[] = $entry;
            }
            
            file_put_contents($storageFile, json_encode($mahasiswaData, JSON_PRETTY_PRINT));
            header("Location: " . $_SERVER['PHP_SELF'] . "?msg=success");
            exit;
        }
        
        if ($_POST['action'] === 'delete') {
            $idToDelete = $_POST['id'];
            $mahasiswaData = array_values(array_filter($mahasiswaData, fn($m) => $m['id'] !== $idToDelete));
            file_put_contents($storageFile, json_encode($mahasiswaData, JSON_PRETTY_PRINT));
            header("Location: " . $_SERVER['PHP_SELF'] . "?msg=deleted");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniAdmin Pro - 2026 Edition</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <style>
        :root { --primary-red: #e61919; --bg-light: #f8f6f6; --dark-footer: #1a1a1a; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-light); color: #181111; min-height: 100vh; display: flex; flex-direction: column; }
        .navbar-custom { background: white; border-bottom: 2px solid var(--primary-red); }
        .news-marquee { background: #fff1f1; padding: 10px 0; border-radius: 50px; border: 1px solid #ffcccc; overflow: hidden; }
        .news-marquee p { display: inline-block; white-space: nowrap; padding-left: 100%; animation: marquee 25s linear infinite; margin-bottom: 0; font-weight: 600; color: var(--primary-red); }
        @keyframes marquee { 0% { transform: translate(0, 0); } 100% { transform: translate(-100%, 0); } }
        .btn-primary-custom { background-color: var(--primary-red); border: none; font-weight: 700; color: white; transition: 0.3s; }
        .btn-primary-custom:hover { background-color: #c41515; color: white; }
        .form-section, .table-section { background: white; border-radius: 12px; border: 1px solid #e5dcdc; }
        footer { background: var(--dark-footer); color: white; padding: 40px 0 20px 0; margin-top: auto; }
        .footer-logo { font-weight: 900; letter-spacing: -1px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom sticky-top py-3">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2 me-4" href="#">
            <span class="material-symbols-outlined p-2 bg-danger text-white rounded">school</span> UniAdmin
        </a>
        <div class="news-marquee flex-grow-1 mx-4 d-none d-lg-block">
            <p>Berita Terkini: Seorang MahaSantri asal PeTIK Jombang Berhasil Menjadi Seorang Master Programer Dengan Menyelesaikan Konflik Dunia. MahaSantri ini juga berhasil meraih keuntungan sebesar 23 triliun Dari Produk Ciptaannya!</p>
        </div>
    </div>
</nav>

<main class="container py-5">
    <div class="row align-items-end mb-4">
        <div class="col-md-7">
            <h1 class="display-6 mb-0" style="font-weight: 900;">Dashboard Registrasi</h1>
            <p class="text-secondary">Sistem Administrasi Terpusat PeTIK Jombang</p>
        </div>
        <div class="col-md-5 text-md-end">
            <div class="btn-group shadow-sm">
                <button onclick="generatePDF()" class="btn btn-danger btn-sm fw-bold px-3">
                    <span class="material-symbols-outlined fs-6 align-middle">picture_as_pdf</span> PDF
                </button>
                <button onclick="exportToExcel('mhsTable')" class="btn btn-success btn-sm fw-bold px-3">
                    <span class="material-symbols-outlined fs-6 align-middle">description</span> Excel
                </button>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4" id="registerSection">
            <div class="form-section p-4 shadow-sm">
                <h5 class="fw-bold mb-4 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-danger">person_add</span> 
                    <span id="formTitle">Form Registrasi</span>
                </h5>
                <form id="mhsForm" action="" method="POST" class="row g-3">
                    <input type="hidden" name="action" value="register">
                    <input type="hidden" name="edit_id" id="edit_id">
                    
                    <div class="col-12">
                        <label class="form-label small fw-bold">Nama Lengkap</label>
                        <input type="text" name="nama" id="form_nama" class="form-control form-control-sm bg-light border-0" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">NIM</label>
                        <input type="text" name="nim" id="form_nim" class="form-control form-control-sm bg-light border-0" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Angkatan</label>
                        <select name="angkatan" id="form_angkatan" class="form-select form-select-sm bg-light border-0">
                            <?php for($y=2026; $y>=2000; $y--) echo "<option>$y</option>"; ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold">Mata Kuliah Utama</label>
                        <input type="text" name="matkul" id="form_matkul" class="form-control form-control-sm bg-light border-0" placeholder="Web / Mobile / Network" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold">No. Telepon (WhatsApp)</label>
                        <input type="tel" name="telp" id="form_telp" class="form-control form-control-sm bg-light border-0" placeholder="08..." required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Tempat Lahir</label>
                        <input type="text" name="tmpt_lahir" id="form_tmpt" class="form-control form-control-sm bg-light border-0" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Tanggal Lahir</label>
                        <input type="date" name="tgl_lahir" id="form_tgl_lahir" class="form-control form-control-sm bg-light border-0" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Tanggal Masuk</label>
                        <input type="date" name="tgl_masuk" id="form_tgl_masuk" class="form-control form-control-sm bg-light border-0" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Status Kuliah</label>
                        <select name="status" id="form_status" class="form-select form-select-sm bg-light border-0">
                            <option value="Aktif">Aktif</option>
                            <option value="Offline">Offline</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold">Alamat Email</label>
                        <input type="email" name="email" id="form_email" class="form-control form-control-sm bg-light border-0" required>
                    </div>
                    <div class="col-12">
                        <div class="d-flex gap-3">
                            <div class="form-check small"><input class="form-check-input" type="radio" name="gender" id="gender_l" value="Laki-laki" checked> Laki-laki</div>
                            <div class="form-check small"><input class="form-check-input" type="radio" name="gender" id="gender_p" value="Perempuan"> Perempuan</div>
                        </div>
                    </div>
                    <div class="col-12 pt-2">
                        <button type="submit" id="submitBtn" class="btn btn-primary-custom w-100 py-2 shadow">Simpan Database</button>
                        <button type="button" onclick="resetForm()" id="cancelBtn" class="btn btn-light w-100 mt-2 d-none">Batal</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div id="pdfArea" class="table-section shadow-sm">
                <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Data Mahasiswa</h5>
                    <span class="badge bg-danger rounded-pill"><?= count($mahasiswaData) ?> Entri</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="mhsTable">
                        <thead class="bg-light small fw-bold">
                            <tr>
                                <th class="px-4 py-3">NAMA / NIM</th>
                                <th class="py-3">MATA KULIAH</th>
                                <th class="py-3">STATUS</th>
                                <th class="px-4 py-3 text-end action-col">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach(array_reverse($mahasiswaData) as $m): ?>
                            <tr>
                                <td class="px-4">
                                    <div class="fw-bold small"><?= $m['nama'] ?></div>
                                    <div class="text-muted" style="font-size: 10px;"><?= $m['nim'] ?> | Angkatan <?= $m['angkatan'] ?></div>
                                </td>
                                <td class="small"><?= $m['matkul'] ?></td>
                                <td>
                                    <span class="badge rounded-pill <?= $m['status'] == 'Aktif' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?>" style="font-size: 9px;">
                                        <?= strtoupper($m['status']) ?>
                                    </span>
                                </td>
                                <td class="px-4 text-end action-col">
                                    <button onclick="previewData(<?= htmlspecialchars(json_encode($m)) ?>)" class="btn btn-sm p-1 text-primary"><span class="material-symbols-outlined fs-5">visibility</span></button>
                                    <button onclick="editData(<?= htmlspecialchars(json_encode($m)) ?>)" class="btn btn-sm p-1 text-warning"><span class="material-symbols-outlined fs-5">edit</span></button>
                                    <form action="" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                        <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $m['id'] ?>">
                                        <button type="submit" class="btn btn-sm p-1 text-danger"><span class="material-symbols-outlined fs-5">delete</span></button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<footer>
    <div class="container text-center">
        <h4 class="footer-logo mb-1 text-danger">UNIADMIN</h4>
        <p class="small text-secondary mb-4">Enterprise Student Management System &copy; 2026 PeTIK Jombang</p>
        <hr class="border-secondary opacity-25">
        <div class="d-flex justify-content-center gap-4 small text-secondary mt-4">
            <span>Kebijakan Privasi</span>
            <span>Bantuan</span>
            <span>Kontak Kami</span>
        </div>
    </div>
</footer>

<div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div id="modalBody" class="modal-body p-4"></div>
        </div>
    </div>
</div>

<script>
    // FUNGSI EDIT
    function editData(data) {
        document.getElementById('formTitle').innerText = "Update Mahasiswa";
        document.getElementById('edit_id').value = data.id;
        document.getElementById('form_nama').value = data.nama;
        document.getElementById('form_nim').value = data.nim;
        document.getElementById('form_angkatan').value = data.angkatan;
        document.getElementById('form_email').value = data.email;
        document.getElementById('form_telp').value = data.telp;
        document.getElementById('form_matkul').value = data.matkul;
        document.getElementById('form_tmpt').value = data.tmpt_lahir;
        document.getElementById('form_tgl_lahir').value = data.tgl_lahir;
        document.getElementById('form_tgl_masuk').value = data.tgl_masuk;
        document.getElementById('form_status').value = data.status;
        
        document.getElementById('submitBtn').innerText = "Update Perubahan";
        document.getElementById('cancelBtn').classList.remove('d-none');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function resetForm() {
        document.getElementById('mhsForm').reset();
        document.getElementById('edit_id').value = "";
        document.getElementById('formTitle').innerText = "Form Registrasi";
        document.getElementById('submitBtn').innerText = "Simpan Database";
        document.getElementById('cancelBtn').classList.add('d-none');
    }

    // FUNGSI PREVIEW
    function previewData(data) {
        document.getElementById('modalBody').innerHTML = `
            <div class="text-center mb-3">
                <span class="material-symbols-outlined fs-1 text-danger">account_circle</span>
                <h5 class="fw-bold mt-2">${data.nama.toUpperCase()}</h5>
                <p class="text-muted small">${data.id}</p>
                <hr>
            </div>
            <div class="row g-2 small">
                <div class="col-6 text-muted">NIM:</div><div class="col-6 fw-bold">${data.nim}</div>
                <div class="col-6 text-muted">Lahir:</div><div class="col-6 fw-bold">${data.tmpt_lahir}, ${data.tgl_lahir}</div>
                <div class="col-6 text-muted">Mata Kuliah:</div><div class="col-6 fw-bold">${data.matkul}</div>
                <div class="col-6 text-muted">Telepon:</div><div class="col-6 fw-bold">${data.telp}</div>
                <div class="col-6 text-muted">Status:</div><div class="col-6 fw-bold text-success">${data.status}</div>
            </div>
            <button class="btn btn-outline-danger w-100 btn-sm mt-4 rounded-pill" data-bs-dismiss="modal">Tutup Detail</button>
        `;
        new bootstrap.Modal(document.getElementById('previewModal')).show();
    }

    // FUNGSI EKSPOR PDF
    function generatePDF() {
        const element = document.getElementById('pdfArea');
        const opt = {
            margin: 10,
            filename: 'Laporan_Mahasiswa_2026.pdf',
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { scale: 2, ignoreElements: (el) => el.classList.contains('action-col') },
            jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
        };
        html2pdf().set(opt).from(element).save();
    }

    // FUNGSI EKSPOR EXCEL
    function exportToExcel(tableID) {
        let tableSelect = document.getElementById(tableID);
        // Hapus kolom aksi sementara dari clone tabel agar tidak ikut ter-ekspor
        let tableClone = tableSelect.cloneNode(true);
        tableClone.querySelectorAll('.action-col').forEach(el => el.remove());
        
        let tableHTML = tableClone.outerHTML.replace(/ /g, '%20');
        let dataType = 'application/vnd.ms-excel';
        let filename = 'Data_Mahasiswa_UniAdmin.xls';
        
        let downloadLink = document.createElement("a");
        document.body.appendChild(downloadLink);
        
        if(navigator.msSaveOrOpenBlob){
            let blob = new Blob(['\ufeff', tableHTML], { type: dataType });
            navigator.msSaveOrOpenBlob(blob, filename);
        } else {
            downloadLink.href = 'data:' + dataType + ', ' + tableHTML;
            downloadLink.download = filename;
            downloadLink.click();
        }
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>