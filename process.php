<?php
require_once 'config.php';

function sanitize_text($value) {
    return trim(preg_replace('/\s+/', ' ', (string)$value));
}

function validate_inputs($data) {
    $errors = [];

    $company = sanitize_text($data['company_name'] ?? '');
    $position = sanitize_text($data['open_position'] ?? '');
    $description = trim((string)($data['job_description'] ?? ''));
    $hr = sanitize_text($data['hr_contact'] ?? '');

    if ($company === '' || mb_strlen($company) < 2) {
        $errors[] = 'Введите название компании (мин. 2 символа).';
    }
    if ($position === '' || mb_strlen($position) < 2) {
        $errors[] = 'Введите должность (мин. 2 символа).';
    }
    if ($description === '' || mb_strlen($description) < 10) {
        $errors[] = 'Добавьте описание (мин. 10 символов).';
    }
    if ($hr === '' || mb_strlen($hr) < 3) {
        $errors[] = 'Укажите контакт HR (минимум 3 символа).';
    }

    // Optional: simple email/phone/telegram heuristic
    if ($hr !== '') {
        $isEmail = filter_var($hr, FILTER_VALIDATE_EMAIL);
        $isPhone = preg_match('/^[+]?\d[\d\s\-()]{6,}$/u', $hr);
        $isHandle = preg_match('/^@([A-Za-z0-9_]{4,})$/u', $hr);
        if (!$isEmail && !$isPhone && !$isHandle) {
            $errors[] = 'Контакт HR должен быть email, телефоном или @никнеймом.';
        }
    }

    return [$errors, $company, $position, $description, $hr];
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    list($errors, $company_name, $open_position, $job_description, $hr_contact) = validate_inputs($_POST);

    echo '<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8">'
       . '<title>Результат добавления</title>'
       . '<link rel="stylesheet" href="style.css">'
       . '<meta name="viewport" content="width=device-width, initial-scale=1">'
       . '<meta name="color-scheme" content="dark light">'
       . '</head><body><div class="container">'
       . '<div class="app-header"><div class="app-title">'
       . '<span class="emoji">📝</span> Результат отправки формы'
       . '</div><div class="actions"><a class="btn secondary" href="index.php">К списку</a></div></div>';

    echo '<div class="card">';
    if (!empty($errors)) {
        echo '<div class="alert error"><strong>Проверьте поля:</strong><ul class="list">';
        foreach ($errors as $e) {
            echo '<li>' . htmlspecialchars($e) . '</li>';
        }
        echo '</ul></div>';

        echo '<a class="btn" href="form.html">← Вернуться и исправить</a>';
        echo '</div></div></body></html>';
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO employee_search (company_name, open_position, job_description, hr_contact) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $company_name, $open_position, $job_description, $hr_contact);

    if ($stmt->execute()) {
        echo '<div class="alert success">✅ Вакансия успешно добавлена!</div>';
        echo '<div class="actions-bar">'
           . '<a class="btn" href="index.php">Перейти к списку</a>'
           . '<a class="btn secondary" href="form.html">Добавить ещё</a>'
           . '</div>';
    } else {
        echo '<div class="alert error">❌ Ошибка: ' . htmlspecialchars($stmt->error) . '</div>';
        echo '<a class="btn" href="form.html">← Вернуться к форме</a>';
    }

    echo '</div></div></body></html>';

    $stmt->close();
    $conn->close();
}
?>
