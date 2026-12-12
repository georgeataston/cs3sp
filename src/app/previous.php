<?php
require '../db.php';
require '../session.php';

if (!isset($_SESSION['id'])) {
    header("Location: /auth/login.php");
    exit;
}

$pdo = get_db();

$statement = $pdo->prepare("SELECT * FROM `scores` WHERE `user_id` = ?");
$statement->execute([$_SESSION['id']]);
$statement->execute();
$rows = $statement->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Results | Cross-Site Quizzing</title>
    <link rel="stylesheet" href="/app.css">
  </head>
  <body>
    <?php include('../nav.php') ?>
    <section class="section">
        <div class="container">
            <h1 class="title">
                Previous Answers
            </h1>
            <p class="subtitle">
                See what you answered for previous days!
            </p>
            <table class="table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Q1</th>
                        <th>Q2</th>
                        <th>Q3</th>
                        <th>Q4</th>
                        <th>Q5</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                    <tr>
                        <?php if ($secure): ?>
                            <th><?= htmlspecialchars($row['date'] ?? '') ?></th>
                            <td><?= htmlspecialchars($row['q1_answer'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['q2_answer'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['q3_answer'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['q4_answer'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['q5_answer'] ?? '') ?></td>
                        <?php else: ?>
                            <th><?= $row['date'] ?></th>
                            <td><?= $row['q1_answer'] ?></td>
                            <td><?= $row['q2_answer'] ?></td>
                            <td><?= $row['q3_answer'] ?></td>
                            <td><?= $row['q4_answer'] ?></td>
                            <td><?= $row['q5_answer'] ?></td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <a class="button is-light" href="/app/results.php">
                See today's results
            </a>
        </div>
    </section>
  </body>
</html>