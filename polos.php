<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penilaian Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            background-color: #f8f9fa;
        }
        .card-header {
            background-color: #007bff;
            color: white;
        }
        .form-label {
            font-weight: bold;
        }
        /* Style tambahan untuk tampilan hasil */
        .hasil-container {
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container mt-4 mb-5 px-5">
        <div class="card shadow-sm">
            <div class="card-header text-center">
                <h1 class="h4 mb-0">Form Penilaian Mahasiswa</h1>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Masukkan Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Agus" required>
                    </div>
                    <div class="mb-3">
                        <label for="nim" class="form-label">Masukkan NIM</label>
                        <input type="text" class="form-control" id="nim" name="nim" placeholder="202332xxx" required>
                    </div>
                    <div class="mb-3">
                        <label for="kehadiran" class="form-label">Nilai Kehadiran (10%)</label>
                        <input type="number" class="form-control" id="kehadiran" name="kehadiran" placeholder="Untuk Lulus minimal 70%" min="0" max="100" required>
                    </div>
                    <div class="mb-3">
                        <label for="tugas" class="form-label">Nilai Tugas (20%)</label>
                        <input type="number" class="form-control" id="tugas" name="tugas" placeholder="0 - 100" min="0" max="100" required>
                    </div>
                    <div class="mb-3">
                        <label for="uts" class="form-label">Nilai UTS (30%)</label>
                        <input type="number" class="form-control" id="uts" name="uts" placeholder="0 - 100" min="0" max="100" required>
                    </div>
                    <div class="mb-3">
                        <label for="uas" class="form-label">Nilai UAS (40%)</label>
                        <input type="number" class="form-control" id="uas" name="uas" placeholder="0 - 100" min="0" max="100" required>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" name="proses" class="btn btn-primary">Proses</button>
                    </div>
                </form>

                <?php
                if (isset($_POST['proses'])) {
                    // Ambil data dari form
                    $nama = $_POST['nama'];
                    $nim = $_POST['nim'];
                    $absen = $_POST['kehadiran'];
                    $tugas = $_POST['tugas'];
                    $uts = $_POST['uts'];
                    $uas = $_POST['uas'];

                    // 1. Hitung Nilai Akhir sesuai bobot
                    $nilai_akhir = ($absen * 0.1) + ($tugas * 0.2) + ($uts * 0.3) + ($uas * 0.4);

                    // 2. Tentukan Grade
                    if ($nilai_akhir >= 85) {
                        $grade = "A";
                    } elseif ($nilai_akhir >= 70) {
                        $grade = "B";
                    } elseif ($nilai_akhir >= 55) {
                        $grade = "C";
                    } elseif ($nilai_akhir >= 40) {
                        $grade = "D";
                    } else {
                        $grade = "E";
                    }

                    // 3. Logika Kelulusan
                    // Syarat: Nilai Akhir >= 60, Absen > 70, dan semua komponen >= 40
                    $lulus = false;
                    if ($nilai_akhir >= 60 && $absen > 70 && $tugas >= 40 && $uts >= 40 && $uas >= 40) {
                        $lulus = true;
                    }

                    // Jika absen dibawah 70% otomatis tidak lulus
                    if ($absen < 70) {
                        $lulus = false;
                    }

                    // Tentukan warna dan status
                    $bg_color = $lulus ? "bg-success" : "bg-danger";
                    $btn_color = $lulus ? "btn-success" : "btn-danger";
                    $status = $lulus ? "LULUS" : "TIDAK LULUS";

                    // Tampilkan Hasil Penilaian
                    echo "
                    <div class='hasil-container'>
                        <div class='card text-white $bg_color mb-3'>
                            <div class='card-header text-center'>Hasil Penilaian</div>
                            <div class='card-body bg-light text-dark'>
                                <div class='row'>
                                    <div class='col-md-6'><strong>Nama:</strong> $nama</div>
                                    <div class='col-md-6'><strong>NIM:</strong> $nim</div>
                                </div>
                                <hr>
                                <p>Nilai Kehadiran: $absen%</p>
                                <p>Nilai Tugas: $tugas</p>
                                <p>Nilai UTS: $uts</p>
                                <p>Nilai UAS: $uas</p>
                                <p><strong>Nilai Akhir:</strong> " . number_format($nilai_akhir, 2) . "</p>
                                <p><strong>Grade:</strong> $grade</p>
                                <p><strong>Status:</strong> $status</p>
                                <div class='d-grid'>
                                    <button class='btn $btn_color'>Selesai</button>
                                </div>
                            </div>
                        </div>
                    </div>";
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>