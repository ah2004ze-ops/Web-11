<?php
require_once "db.php";

$limit = 10;
$page = isset($_GET["page"]) ? (int)$_GET["page"] : 1;
if ($page < 1) {
    $page = 1;
}
$offset = ($page - 1) * $limit;

$countStmt = $pdo->query("SELECT COUNT(*) FROM students");
$totalStudents = $countStmt->fetchColumn();
$totalPages = ceil($totalStudents / $limit);

$stmt = $pdo->prepare("SELECT * FROM students ORDER BY id DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(":limit", $limit, PDO::PARAM_INT);
$stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Management System</title>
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
    <div class="top-bar">
        <h1>Student Management System</h1>
        <div>
            <a class="btn" href="add.php">Add Student</a>
            <a class="btn btn-secondary" href="search.php">Search</a>
        </div>
    </div>

    <?php showMessage(); ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Major</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>

        <?php if (count($students) > 0): ?>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><?php echo $student["id"]; ?></td>
                    <td><?php echo htmlspecialchars($student["name"]); ?></td>
                    <td><?php echo htmlspecialchars($student["email"]); ?></td>
                    <td><?php echo htmlspecialchars($student["major"]); ?></td>
                    <td><?php echo htmlspecialchars($student["phone"]); ?></td>
                    <td class="actions">
                        <a href="edit.php?id=<?php echo $student["id"]; ?>">Edit</a>
                        <a href="delete.php?id=<?php echo $student["id"]; ?>" class="btn-danger" style="padding:6px 10px;border-radius:6px;">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6">No students found.</td>
            </tr>
        <?php endif; ?>
    </table>

    <div class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a class="<?php echo ($i == $page) ? 'active' : ''; ?>" href="index.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
        <?php endfor; ?>
    </div>
</div>
</body>
</html>
