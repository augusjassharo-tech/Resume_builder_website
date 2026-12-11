<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=resume_builder;charset=utf8mb4", 'root', '');
    $messages = $pdo->query("SELECT * FROM contact_messages ORDER BY submitted_at DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact Messages</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        h2 { color: #1e40af; }
        table { width: 100%; background: #fff; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #1e40af; color: #fff; }
        tr:nth-child(even) { background: #f9fafb; }
       .msg-cell { max-width: 300px; word-wrap: break-word; }
    </style>
</head>
<body>
    <h2>Contact Form Submissions</h2>
    <p>Total messages: <?= count($messages) ?></p>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Date</th>
        </tr>
        <?php foreach($messages as $msg): ?>
        <tr>
            <td><?= $msg['id'] ?></td>
            <td><?= htmlspecialchars($msg['name']) ?></td>
            <td><?= htmlspecialchars($msg['email']) ?></td>
            <td><?= htmlspecialchars($msg['subject']) ?></td>
            <td class="msg-cell"><?= nl2br(htmlspecialchars($msg['message'])) ?></td>
            <td><?= $msg['submitted_at'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>