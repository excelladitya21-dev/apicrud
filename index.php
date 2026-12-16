<?php
$db = mysqli_connect("localhost", "root", "", "data_api");
if (!$db) {
    http_response_code(500);
    die("Koneksi database gagal: " . htmlspecialchars(mysqli_connect_error()));
}
mysqli_set_charset($db, "utf8mb4");
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    $name = trim($_POST["name"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $address = trim($_POST["address"] ?? "");

    if ($action === "delete") {
        $id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);
        if ($id) {
            $stmt = mysqli_prepare($db, "DELETE FROM users WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
        header("Location: index.php");
        exit;
    }

    if (($action === "create" || $action === "update") && $name !== "" && $username !== "" && $address !== "") {
        if ($action === "create") {
            $stmt = mysqli_prepare($db, "INSERT INTO users (name, username, address) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sss", $name, $username, $address);
        } else {
            $id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);
            $stmt = mysqli_prepare($db, "UPDATE users SET name = ?, username = ?, address = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "sssi", $name, $username, $address, $id);
        }
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: index.php");
            exit;
        }
        $error = "Gagal menyimpan data: " . mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
    } else {
        $error = "Semua kolom wajib diisi.";
    }
}

$editing = null;
if (isset($_GET["edit"]) && ctype_digit($_GET["edit"])) {
    $id = (int) $_GET["edit"];
    $stmt = mysqli_prepare($db, "SELECT id, name, username, address FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $editing = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
}
$result = mysqli_query($db, "SELECT id, name, username, address FROM users ORDER BY id");
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8"); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Users - CRUD</title>
    <style>
        :root{--blue:#2563eb;--dark:#1d4ed8;--ink:#172033;--muted:#64748b;--line:#e2e8f0}
        *{box-sizing:border-box}body{margin:0;padding:36px 18px;background:linear-gradient(135deg,#eef4ff,#f8fafc);font:15px Arial,sans-serif;color:var(--ink)}
        .container{max-width:1100px;margin:auto;padding:28px;background:white;border-radius:18px;box-shadow:0 12px 30px #2563eb1a}
        h1{margin:0 0 6px;font-size:28px;color:var(--dark)}.subtitle{margin:0 0 24px;color:var(--muted)}
        .form-card{padding:20px;background:#f8fbff;border:1px solid var(--line);border-radius:12px;margin-bottom:24px}
        .form-grid{display:grid;grid-template-columns:1fr 1fr 2fr auto;gap:12px;align-items:end}label{display:block;font-weight:600;font-size:13px;margin-bottom:7px}
        input{width:100%;padding:11px 12px;border:1px solid #cbd5e1;border-radius:8px;font:inherit}input:focus{outline:2px solid #93c5fd;border-color:var(--blue)}
        button,.btn{display:inline-block;border:0;border-radius:8px;padding:11px 14px;background:var(--blue);color:white;font-weight:600;text-decoration:none;cursor:pointer;font-size:14px}button:hover,.btn:hover{background:var(--dark)}
        .cancel{background:#64748b;margin-left:6px}.table-wrapper{overflow-x:auto;border:1px solid var(--line);border-radius:12px}table{width:100%;border-collapse:collapse;background:white}th,td{padding:13px 15px;text-align:left;border-bottom:1px solid var(--line)}th{background:linear-gradient(135deg,var(--blue),var(--dark));color:white;font-size:12px;letter-spacing:.04em}tbody tr:nth-child(even){background:#f9fbff}tbody tr:hover{background:#eff6ff}td{line-height:1.45}.actions{white-space:nowrap}.edit{padding:8px 11px}.delete{padding:8px 11px;background:#dc2626}.delete:hover{background:#b91c1c}.alert{padding:12px 14px;margin-bottom:16px;border-radius:8px;background:#fef2f2;color:#b91c1c}.empty{text-align:center;color:var(--muted);padding:24px}
        @media(max-width:760px){body{padding:16px 10px}.container{padding:18px}.form-grid{grid-template-columns:1fr}.actions{white-space:normal}.actions form{display:inline}}
    </style>
</head>
<body>
<main class="container">
    <h1>Data Users</h1>
    <p class="subtitle">XII RPL 1 · Kelola data pengguna (Create, Read, Update, Delete)</p>
    <?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
    <section class="form-card">
        <h2><?= $editing ? "Edit Data User #" . e($editing["id"]) : "Tambah User" ?></h2>
        <form method="post" action="index.php">
            <input type="hidden" name="action" value="<?= $editing ? "update" : "create" ?>">
            <?php if ($editing): ?><input type="hidden" name="id" value="<?= e($editing["id"]) ?>"><?php endif; ?>
            <div class="form-grid">
                <div><label for="name">Nama</label><input id="name" name="name" maxlength="150" required value="<?= e($editing["name"] ?? "") ?>"></div>
                <div><label for="username">Username</label><input id="username" name="username" maxlength="100" required value="<?= e($editing["username"] ?? "") ?>"></div>
                <div><label for="address">Alamat</label><input id="address" name="address" maxlength="255" required value="<?= e($editing["address"] ?? "") ?>"></div>
                <div><button type="submit"><?= $editing ? "Simpan Perubahan" : "Tambah Data" ?></button><?php if ($editing): ?><a class="btn cancel" href="index.php">Batal</a><?php endif; ?></div>
            </div>
        </form>
    </section>
    <div class="table-wrapper"><table>
        <thead><tr><th>ID</th><th>Nama</th><th>Username</th><th>Alamat</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php if ($result && mysqli_num_rows($result) > 0): while ($user = mysqli_fetch_assoc($result)): ?>
            <tr><td><?= e($user["id"]) ?></td><td><?= e($user["name"]) ?></td><td><?= e($user["username"]) ?></td><td><?= e($user["address"]) ?></td>
                <td class="actions"><a class="btn edit" href="?edit=<?= e($user["id"]) ?>">Edit</a>
                    <form method="post" action="index.php" onsubmit="return confirm('Yakin ingin menghapus data ini?')" style="display:inline"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= e($user["id"]) ?>"><button class="delete" type="submit">Hapus</button></form>
                </td></tr>
        <?php endwhile; else: ?><tr><td class="empty" colspan="5">Belum ada data user. Silakan tambahkan data.</td></tr><?php endif; ?>
        </tbody>
    </table></div>
</main>
</body>
</html>
