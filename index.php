<?php
require __DIR__ . "/data/courses.php";
require __DIR__ . "/data/slots.php";
require __DIR__ . "/functions/constraint.php";
require __DIR__ . "/algorithm/backtracking.php";

// FLAG
$isGenerated = isset($_POST["generate"]);

// Ambil mata kuliah terpilih
$selectedCourses = [];
if ($isGenerated && isset($_POST["mk"])) {
    foreach ($allCourses as $c) {
        if (isset($_POST["mk"][$c["kode"]])) {
            $selectedCourses[] = $c;
        }
    }
}

// Proses backtracking
$solutions = [];
$MIN_SOLUTIONS = 10;
$MAX_SOLUTIONS = 20;

if ($isGenerated && count($selectedCourses) > 0) {

    // SOLUSI 3: Acak slot waktu agar solusi cepat ditemukan
    shuffle($slots);

    $schedule = [];
    backtrackingAll(
        0,
        $schedule,
        $selectedCourses,
        $slots,
        $solutions,
        $MAX_SOLUTIONS
    );
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistem Penjadwalan Mata Kuliah</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
            margin: 0;
            padding: 40px 20px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        /* HEADER KAMPUS */
        .header {
            background: white;
            border-radius: 14px;
            padding: 25px;
            text-align: center;
            margin-bottom: 30px;
            box-shadow: 0 10px 25px rgba(0,0,0,.15);
        }

        .header h1 {
            margin: 0;
            color: #1e3a8a;
            font-size: 28px;
            font-weight: 700;
        }

        .subtitle {
            color: #475569;
            margin-top: 8px;
            font-size: 15px;
        }

        /* CARD */
        .card {
            background: white;
            padding: 28px;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0,0,0,.15);
            margin-bottom: 30px;
        }

        .card h3 {
            margin-top: 0;
            color: #1e3a8a;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 10px;
        }

        /* GRID MATA KULIAH */
        .course-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 12px;
            margin-top: 15px;
        }

        .course-item {
            background: #f8fafc;
            padding: 12px 14px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            cursor: pointer;
            transition: .2s;
        }

        .course-item:hover {
            background: #e0e7ff;
            border-color: #6366f1;
        }

        .course-item input {
            margin-right: 8px;
        }

        /* BUTTON */
        button {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: white;
            border: none;
            padding: 14px 28px;
            font-size: 16px;
            border-radius: 10px;
            cursor: pointer;
            margin-top: 25px;
            font-weight: 600;
            box-shadow: 0 6px 15px rgba(37,99,235,.4);
        }

        button:hover {
            opacity: .9;
        }

        /* TABEL */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            background: white;
        }

        th {
            background: #1e3a8a;
            color: white;
            padding: 12px;
            font-weight: 600;
        }

        td {
            padding: 10px;
            border: 1px solid #e5e7eb;
            color: #334155;
        }

        tr:nth-child(even) {
            background: #f8fafc;
        }

        h4 {
            color: #1e40af;
            margin-top: 25px;
        }

        /* ALERT */
        .alert {
            background: #fee2e2;
            color: #991b1b;
            padding: 18px;
            border-radius: 10px;
            font-weight: 500;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            color: #c7d2fe;
            font-size: 13px;
            margin-top: 40px;
        }
    </style>
</head>

</head>
<body>

<div class="container">

<h1>Sistem Penjadwalan Mata Kuliah</h1>
<!-- <div class="subtitle">Simulasi KRS Mahasiswa dengan Backtracking</div> -->

<div class="card">
<h3>Pilih Mata Kuliah</h3>

<form method="post">
<div class="course-grid">
<?php foreach ($allCourses as $c): ?>
    <label class="course-item">
        <input type="checkbox" name="mk[<?= $c["kode"] ?>]">
        <?= $c["kode"] ?> - <?= $c["nama"] ?>
    </label>
<?php endforeach; ?>
</div>

<button name="generate">Generate Jadwal</button>
</form>
</div>

<?php if ($isGenerated): ?>
<div class="card">
<h3>Hasil Jadwal</h3>

<?php if (count($solutions) >= $MIN_SOLUTIONS): ?>
<!-- <p>
    Ditemukan <b><?= count($solutions) ?></b> solusi jadwal
    (minimal <?= $MIN_SOLUTIONS ?>).
</p> -->

<?php foreach ($solutions as $i => $sol): ?>
<h4>Solusi <?= $i + 1 ?></h4>
<table>
<tr>
    <th>Kode</th>
    <th>Nama Mata Kuliah</th>
    <th>Hari</th>
    <th>Jam</th>
</tr>

<?php foreach ($sol as $kode => $data): ?>
<tr>
    <td><?= $kode ?></td>
    <td><?= $data["nama"] ?></td>
    <td><?= $data["hari"] ?></td>
    <td><?= $data["jam"] ?></td>
</tr>
<?php endforeach; ?>
</table>
<?php endforeach; ?>

<?php else: ?>
<div class="alert">
    Solusi kurang dari <?= $MIN_SOLUTIONS ?>.
    Silakan kurangi mata kuliah atau tambahkan slot waktu.
</div>
<?php endif; ?>

</div>
<?php endif; ?>

</div>
</body>
</html>
