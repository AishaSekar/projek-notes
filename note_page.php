<?php
include "koneksi.php";
session_start();
// Bypass
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['id'];

// Upsert Catatan
if (isset($_POST['save_note'])) {
    $note_id = intval($_POST['note_id']);
    $title = htmlspecialchars(trim($_POST['title']));
    $content = htmlspecialchars(trim($_POST['content']));

    // Validasi kosong
    if (empty($title) || empty($content)) {
        echo "<script>alert('Judul dan Catatan tidak boleh kosong!'); window.location='note_page.php';</script>";
        exit();
    }

    // Validasi karakter khusus
    $charKhusus = "/[<>@#$%^&*';]/";
    if (preg_match($charKhusus, $title) || preg_match($charKhusus, $content)) {
        echo "<script>alert('Judul dan Catatan tidak boleh menggunakan karakter khusus!'); window.location='note_page.php';</script>";
        exit();
    }

    // Lanjutkan dengan proses upsert
    if ($note_id === 0) {
        $stmt = $koneksi->prepare("INSERT INTO note (id, judul, catatan) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $title, $content);
    } else {
        $stmt = $koneksi->prepare("UPDATE note SET judul = ?, catatan = ?, waktu = NOW() WHERE note_id = ? AND id = ?");
        $stmt->bind_param("ssii", $title, $content, $note_id, $user_id);
    }
    $stmt->execute();
    $stmt->close();
    header("Location: note_page.php");
    exit();
}

// Delete Catatan
if (isset($_GET['delete'])) {
    $note_id = intval($_GET['delete']);
    $stmt = $koneksi->prepare("DELETE FROM note WHERE note_id = ? AND id = ?");
    $stmt->bind_param("ii", $note_id, $user_id);
    $stmt->execute();
    $stmt->close();
    header("Location: note_page.php");
    exit();
}

// Fetch Notes
$stmt = $koneksi->prepare("SELECT * FROM note WHERE id = ? ORDER BY waktu DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$notes = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan Pribadi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to bottom right, #f0f8ff, #e6e6fa);
            color: #333;
            transition: background 0.3s ease, color 0.3s ease;
        }

        .container h2 {
            font-weight: 600;
            color: #007bff;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        .card {
            background: #ffffff;
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s, box-shadow 0.2s, background 0.3s ease;
        }

        .card .card-text {
            color: #555;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 12px rgba(0, 0, 0, 0.2);
        }

        .btn-primary {
            background: linear-gradient(to right, #007bff, #6610f2);
            border: none;
            transition: background 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(to right, #0056b3, #520dc2);
        }

        .card small.text-muted {
            color: #6c757d;
        }
    </style>
</head>
<body>
<div class="container mt-4">
    <h2 class="text-center mb-4 fw-bold">Catatan Pribadiku</h2>
    <a href="logout.php" class="btn btn-danger float-end">Logout</a>
    <button class="btn btn-primary mb-3" onclick="openModal(0, '', '')">+ Tambah Catatan</button>

    <div class="row">
        <?php foreach ($notes as $row): ?>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title fw-bold text-primary"><?= htmlspecialchars($row['judul']) ?></h5>
                    <p class="card-text"><?= nl2br(htmlspecialchars($row['catatan'])) ?></p>
                    <small class="text-muted">📅 <?= date('d-m-Y H:i:s', strtotime($row['waktu'])) ?></small>
                    <div class="mt-3">
                        <button class="btn btn-warning btn-sm" 
                            onclick="openModal('<?= intval($row['note_id']) ?>', '<?= htmlspecialchars($row['judul'], ENT_QUOTES) ?>', '<?= htmlspecialchars($row['catatan'], ENT_QUOTES) ?>')">Edit</button>
                        <a href="note_page.php?delete=<?= intval($row['note_id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus catatan ini?')">Hapus</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div id="noteModal" class="modal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="note_page.php" method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Catatan</h5>
                    <button type="button" class="btn-close" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="note_id" id="note_id" value="0">
                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" name="title" id="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea name="content" id="content" class="form-control" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Close</button>
                    <button type="submit" name="save_note" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openModal(id, title, content) {
        document.getElementById('note_id').value = id;
        document.getElementById('title').value = title;
        document.getElementById('content').value = content;
        document.getElementById('noteModal').style.display = 'block';
    }
    function closeModal() {
        document.getElementById('noteModal').style.display = 'none';
    }
</script>
</body>
</html>