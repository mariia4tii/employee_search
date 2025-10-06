<?php
require_once 'config.php';

// Получаем все вакансии
$sql = "SELECT id, company_name, open_position, job_description, hr_contact, created_at 
        FROM employee_search ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Список вакансий</title>
  <link rel="stylesheet" href="style.css">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="dark light">
</head>
<body>
  <div class="container">
    <div class="app-header">
      <div class="app-title"><span class="emoji">📋</span> Список опубликованных вакансий</div>
      <div class="actions">
        <a href="form.html" class="btn">+ Добавить вакансию</a>
      </div>
    </div>

    <div class="card table-wrap">
      <?php if ($result->num_rows > 0): ?>
        <table>
          <tr>
            <th>Компания</th>
            <th>Должность</th>
            <th>Описание</th>
            <th>Контакт HR</th>
            <th>Дата добавления</th>
          </tr>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['company_name']) ?></td>
              <td><?= htmlspecialchars($row['open_position']) ?></td>
              <td><?= nl2br(htmlspecialchars($row['job_description'])) ?></td>
              <td><?= htmlspecialchars($row['hr_contact']) ?></td>
              <td><?= $row['created_at'] ?></td>
            </tr>
          <?php endwhile; ?>
        </table>
      <?php else: ?>
        <div class="muted">Пока вакансий нет. Нажмите кнопку выше, чтобы добавить первую.</div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>

<?php $conn->close(); ?>
