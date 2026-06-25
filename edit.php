<?php
require_once "db.php";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    setMessage("error", "Student not found.");
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $major = trim($_POST["major"]);
    $phone = trim($_POST["phone"]);

    if ($name == "" || $email == "" || $major == "" || $phone == "") {
        setMessage("error", "All fields are required.");
    } else {
        $update = $pdo->prepare("UPDATE students SET name = ?, email = ?, major = ?, phone = ? WHERE id = ?");
        $update->execute([$name, $email, $major, $phone, $id]);
        setMessage("success", "Student updated successfully.");
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <style>
    body { background: #0f0f1a; color: #e0e0e0; font-family: Arial, sans-serif; margin: 0; padding: 20px; }
    .container { max-width: 1100px; margin: auto; background: #17172a; padding: 25px; border-radius: 16px; box-shadow: 0 0 25px rgba(0,0,0,0.4); }
    h1, h2 { color: #ce93d8; }
    a { color: #ce93d8; text-decoration: none; font-weight: bold; }
    a:hover { text-decoration: underline; }
    .top-bar { display: flex; justify-content: space-between; align-items: center; gap: 15px; flex-wrap: wrap; margin-bottom: 20px; }
    .btn { background: #ce93d8; color: #1a1a2e; padding: 10px 16px; border-radius: 8px; border: none; cursor: pointer; display: inline-block; font-weight: bold; }
    .btn:hover { background: #e1bee7; text-decoration: none; }
    .btn-danger { background: #f44336; color: white; }
    .btn-danger:hover { background: #d32f2f; }
    .btn-secondary { background: #33334d; color: #fff; }
    table { width: 100%; border-collapse: collapse; margin-top: 18px; background: #1f1f33; border-radius: 10px; overflow: hidden; }
    th { background: #ce93d8; color: #1a1a2e; padding: 12px; text-align: left; }
    td { padding: 12px; border-bottom: 1px solid #33334d; }
    tr:nth-child(even) { background: #25253a; }
    input, select { width: 100%; padding: 12px; margin: 8px 0 16px; border-radius: 8px; border: 1px solid #555; background: #fff; color: #000; }
    label { font-weight: bold; color: #ce93d8; }
    .success { background: #4caf50; color: white; padding: 12px; border-radius: 8px; margin-bottom: 15px; }
    .error { background: #f44336; color: white; padding: 12px; border-radius: 8px; margin-bottom: 15px; }
    .pagination { margin-top: 20px; text-align: center; }
    .pagination a { margin: 4px; padding: 8px 12px; background: #33334d; border-radius: 6px; display: inline-block; }
    .pagination .active { background: #ce93d8; color: #1a1a2e; }
    .actions a { margin-right: 8px; }
</style>
</head>
<body>
<div class="container">
    <h1>Edit Student</h1>
    <?php showMessage(); ?>

    <form method="post">
        <label>Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($student["name"]); ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($student["email"]); ?>" required>

        <label>Major</label>
        <input type="text" name="major" value="<?php echo htmlspecialchars($student["major"]); ?>" required>

        <label>Phone</label>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($student["phone"]); ?>" required>

        <button class="btn" type="submit">Update Student</button>
        <a class="btn btn-secondary" href="index.php">Back</a>
    </form>
</div>
</body>
</html>
