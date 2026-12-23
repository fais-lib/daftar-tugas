<?php
include 'koneksi.php';
date_default_timezone_set('Asia/Jakarta');
// Variabel default untuk mode edit
$edit_id = null;
$edit_nama = '';
$edit_deskripsi = '';
$edit_kategori = 'Kuliah';
$edit_deadline = '';

// 1. PROSES TAMBAH ATAU UPDATE DATA (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_tugas = trim($_POST['nama_tugas']);
    $deskripsi = trim($_POST['deskripsi']);
    $kategori   = $_POST['kategori'];
    $deadline   = !empty($_POST['deadline']) ? $_POST['deadline'] : null;

    if ($nama_tugas !== '') {
        if (!empty($_POST['edit_id'])) {
            // Update data ke tabel daftar_tugas
            $id = (int)$_POST['edit_id'];
            $stmt = mysqli_prepare($koneksi, "UPDATE daftar_tugas SET nama_tugas = ?, deskripsi = ?, kategori = ?, deadline = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "ssssi", $nama_tugas, $deskripsi, $kategori, $deadline, $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        } else {
            // Tambah data baru ke tabel daftar_tugas
            $stmt = mysqli_prepare($koneksi, "INSERT INTO daftar_tugas (nama_tugas, deskripsi, kategori, deadline, status) VALUES (?, ?, ?, ?, 0)");
            mysqli_stmt_bind_param($stmt, "ssss", $nama_tugas, $deskripsi, $kategori, $deadline);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }
    header("Location: index.php");
    exit;
}

// 2. PROSES AKSI SELESAI, HAPUS, & AMBIL DATA EDIT (GET)
if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    if ($_GET['aksi'] === 'selesai') {
        mysqli_query($koneksi, "UPDATE daftar_tugas SET status = 1 - status WHERE id = $id");
        header("Location: index.php");
        exit;
    } elseif ($_GET['aksi'] === 'hapus') {
        mysqli_query($koneksi, "DELETE FROM daftar_tugas WHERE id = $id");
        header("Location: index.php");
        exit;
    } elseif ($_GET['aksi'] === 'edit') {
        $result_edit = mysqli_query($koneksi, "SELECT * FROM daftar_tugas WHERE id = $id");
        if ($row_edit = mysqli_fetch_assoc($result_edit)) {
            $edit_id       = $row_edit['id'];
            $edit_nama     = $row_edit['nama_tugas'];
            $edit_deskripsi = $row_edit['deskripsi'] ?? '';
            $edit_kategori = $row_edit['kategori'];
            $edit_deadline = $row_edit['deadline'] ?? '';
        }
    }
}

// 3. AMBIL SEMUA DATA TUGAS DARI TABEL daftar_tugas
$query_tugas = mysqli_query($koneksi, "SELECT * FROM daftar_tugas ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tugas</title>
    <link rel="icon" href="assets/icons/todo-list.png">
    <!-- Bootstrap 5.3.3 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
</head>

<body class="bg-light" style="overflow-y: scroll;">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                <!-- PEMBUNGKUS UTAMA (1 BOX BESAR) -->
                <div class="card shadow border-0 rounded-4">
                    <div class="card-body p-4 p-md-5">

                        <?php
                        // Hitung statistik ringkas langsung dari database
                        $stat_total   = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM daftar_tugas"))['jml'];
                        $stat_selesai = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM daftar_tugas WHERE status = 1"))['jml'];
                        $stat_belum   = $stat_total - $stat_selesai;
                        ?>

                        <!-- HEADER JUDUL + STATISTIK RINGKAS -->
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center border-bottom pb-4 mb-4 gap-3">

                            <!-- Sisi Kiri: Ikon, Judul Utama & Tanggal -->
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-primary bg-gradient text-white rounded-4 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0" style="width: 56px; height: 56px;">
                                    <i class="bi bi-check2-square fs-2"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold text-dark mb-0">Daftar Tugas</h2>
                                    <p class="text-muted small mb-0">
                                        <i class="bi bi-calendar3 me-1"></i> <?= date('l, d F Y') ?> &bull; Kelola tugas kuliah & pribadi
                                    </p>
                                </div>
                            </div>


                            <!-- Sisi Kanan: Lencana Ringkasan Tugas -->
                            <div class="d-flex gap-2">
                                <div class="bg-light border rounded-3 px-3 py-2 text-center">
                                    <div class="fw-bold text-primary fs-5 lh-1"><?= $stat_total ?></div>
                                    <small class="text-muted" style="font-size: 0.75rem;">Total</small>
                                </div>
                                <div class="bg-warning-subtle border border-warning-subtle rounded-3 px-3 py-2 text-center">
                                    <div class="fw-bold text-warning-emphasis fs-5 lh-1"><?= $stat_belum ?></div>
                                    <small class="text-muted" style="font-size: 0.75rem;">Proses</small>
                                </div>
                                <div class="bg-success-subtle border border-success-subtle rounded-3 px-3 py-2 text-center">
                                    <div class="fw-bold text-success fs-5 lh-1"><?= $stat_selesai ?></div>
                                    <small class="text-muted" style="font-size: 0.75rem;">Selesai</small>
                                </div>
                            </div>

                        </div>

                        <!-- FORM INPUT / EDIT -->
                        <div class="card border mb-4">
                            <div class="card-header bg-primary-subtle text-primary-emphasis fw-bold">
                                <?= $edit_id !== null ? 'Edit Tugas' : 'Tambah Tugas Baru' ?>
                            </div>
                            <div class="card-body bg-white">
                                <form method="POST" action="index.php" class="row g-2 align-items-center">
                                    <input type="hidden" name="edit_id" value="<?= $edit_id !== null ? $edit_id : '' ?>">

                                    <div class="col-md-4">
                                        <input type="text" name="nama_tugas" class="form-control"
                                            placeholder="Tulis nama tugas..."
                                            value="<?= htmlspecialchars($edit_nama) ?>" required>
                                    </div>

                                    <div class="col-md-3">
                                        <select name="kategori" class="form-select">
                                            <option value="Kuliah" <?= $edit_kategori === 'Kuliah' ? 'selected' : '' ?>>Kuliah</option>
                                            <option value="Pribadi" <?= $edit_kategori === 'Pribadi' ? 'selected' : '' ?>>Pribadi</option>
                                            <option value="Lainnya" <?= $edit_kategori === 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <input type="date" name="deadline" class="form-control"
                                            value="<?= htmlspecialchars($edit_deadline) ?>"
                                            title="Pilih tanggal deadline">
                                    </div>

                                    <div class="col-md-2 d-flex gap-1">
                                        <button type="submit" class="btn <?= $edit_id !== null ? 'btn-warning' : 'btn-success' ?> w-100">
                                            <?= $edit_id !== null ? 'Update' : 'Simpan' ?>
                                        </button>
                                        <?php if ($edit_id !== null): ?>
                                            <a href="index.php" class="btn btn-secondary px-1">Batal</a>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-12 mt-2">
                                        <textarea name="deskripsi" class="form-control" rows="2"
                                            placeholder="Tulis detail atau catatan tambahan tugas (opsional)..."><?= htmlspecialchars($edit_deskripsi) ?></textarea>
                                    </div>

                                </form>
                            </div>
                        </div>

                        <!-- BARIS FILTER KATEGORI & PENCARIAN INSTAN -->
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">

                            <!-- Tombol Filter Kategori -->
                            <div class="btn-group btn-group-sm" role="group" id="filterKategori">
                                <button type="button" class="btn btn-primary active" data-filter="Semua">Semua</button>
                                <button type="button" class="btn btn-outline-primary" data-filter="Kuliah">Kuliah</button>
                                <button type="button" class="btn btn-outline-primary" data-filter="Pribadi">Pribadi</button>
                                <button type="button" class="btn btn-outline-primary" data-filter="Lainnya">Lainnya</button>
                            </div>

                            <!-- Kotak Pencarian Instan (Lebar Penuh di HP, Ramping di Laptop) -->
                            <div class="input-group input-group-sm w-100" style="max-width: 100%;">
                                <span class="input-group-text bg-white border-secondary-subtle"><i class="bi bi-search text-muted"></i></span>
                                <input type="text" id="cariTugas" class="form-control border-secondary-subtle shadow-none" placeholder="Cari nama tugas...">
                            </div>


                        </div>

                        <!-- TABEL DAFTAR TUGAS -->
                        <div class="table-responsive border rounded">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="table-primary text-primary-emphasis">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th>Nama Tugas</th>
                                        <th width="13%">Kategori</th>
                                        <th width="16%">Deadline</th>
                                        <th width="12%">Status</th>
                                        <th width="24%" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($query_tugas) === 0): ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">Belum ada tugas tersimpan di database.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php $no = 1; ?>
                                        <?php while ($item = mysqli_fetch_assoc($query_tugas)): ?>
                                            <?php
                                            $badge_warna = 'bg-secondary';
                                            if ($item['kategori'] === 'Kuliah') $badge_warna = 'bg-primary';
                                            elseif ($item['kategori'] === 'Pribadi') $badge_warna = 'bg-info text-dark';

                                            $is_selesai = ($item['status'] == 1);

                                            // Format tanggal deadline & cek apakah sudah lewat
                                            $teks_deadline = '<span class="text-muted">-</span>';
                                            if (!empty($item['deadline'])) {
                                                $tgl_format = date('d M Y', strtotime($item['deadline']));
                                                $lewat = (!$is_selesai && $item['deadline'] < date('Y-m-d'));
                                                $teks_deadline = $lewat
                                                    ? "<span class='text-danger fw-bold'>$tgl_format (Telat)</span>"
                                                    : $tgl_format;
                                            }
                                            ?>
                                            <tr class="baris-tugas <?= $is_selesai ? 'table-success' : '' ?>" data-kategori="<?= htmlspecialchars($item['kategori']) ?>">
                                                <td><?= $no++ ?></td>
                                                <td class="<?= $is_selesai ? 'text-decoration-line-through text-muted' : '' ?>">
                                                    <?= htmlspecialchars($item['nama_tugas']) ?>
                                                </td>
                                                <td>
                                                    <span class="badge <?= $badge_warna ?>">
                                                        <?= htmlspecialchars($item['kategori']) ?>
                                                    </span>
                                                </td>
                                                <td><?= $teks_deadline ?></td>
                                                <td>
                                                    <?= $is_selesai ? '<span class="badge bg-success">Selesai</span>' : '<span class="badge bg-warning text-dark">Belum</span>' ?>
                                                </td>
                                                <td class="text-center text-nowrap">
                                                    <a href="index.php?aksi=selesai&id=<?= $item['id'] ?>" class="btn btn-sm btn-outline-success">
                                                        <?= $is_selesai ? 'Batal' : 'Selesai' ?>
                                                    </a>
                                                    <a href="index.php?aksi=edit&id=<?= $item['id'] ?>" class="btn btn-sm btn-outline-warning">
                                                        Edit
                                                    </a>
                                                    <a href="index.php?aksi=hapus&id=<?= $item['id'] ?>" class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirm('Yakin ingin menghapus tugas ini?')">
                                                        Hapus
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-outline-primary btn-detail"
                                                        data-bs-toggle="modal" data-bs-target="#modalDeskripsi"
                                                        data-judul="<?= htmlspecialchars($item['nama_tugas']) ?>"
                                                        data-deskripsi="<?= htmlspecialchars($item['deskripsi'] ?? '') ?>">
                                                        Detail
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                        <tr id="barisKosong" style="display: none;">
                                            <td colspan="6" class="text-center text-muted py-4">Tidak ada tugas yang sesuai dengan filter atau pencarian.</td>
                                        </tr>

                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
                <!-- AKHIR PEMBUNGKUS UTAMA -->

            </div>
        </div>
    </div>

    <!-- POP-UP MODAL DESKRIPSI TUGAS -->
    <div class="modal fade" id="modalDeskripsi" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header bg-primary-subtle text-primary-emphasis">
                    <h5 class="modal-title fw-bold" id="modalJudulTugas">Detail Tugas</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="modalIsiDeskripsi" class="mb-0 text-dark" style="white-space: pre-line;"></p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js?v=2"></script>
</body>

</html>