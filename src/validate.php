<?php
declare(strict_types=1);
error_reporting(E_ALL);

require_once __DIR__ . '/../src/validate.php';

/** Escape text so it is safe to print in HTML (stops XSS). */
function e(string $v): string
{
    return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Get a POST field as a trimmed string ('' if missing). */
function post_field(string $key): string
{
    $v = $_POST[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}

$values = ['name' => '', 'email' => '', 'message' => ''];
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    foreach (array_keys($values) as $key) {
        $values[$key] = post_field($key);
    }

    // Name: required, 2-60 characters
    if (!validate_required($values['name'])) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($values['name'], 2, 60)) {
        $errors['name'] = 'Name must be between 2 and 60 characters.';
    }

    // Email: required and valid
    if (!validate_required($values['email'])) {
        $errors['email'] = 'Email is required.';
    } elseif (!validate_email($values['email'])) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // Message: required, 10-1000 characters
    if (!validate_required($values['message'])) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($values['message'], 10, 1000)) {
        $errors['message'] = 'Message must be between 10 and 1000 characters.';
    }

    // All valid -> redirect (Post/Redirect/Get)
    if ($errors === []) {
        header('Location: success.php', true, 303);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
  <style>
    body { font-family: sans-serif; max-width: 520px; margin: 2rem auto; }
    label { display: block; margin-top: 1rem; }
    input, textarea { width: 100%; padding: .4rem; box-sizing: border-box; }
    textarea { min-height: 120px; }
    .error { color: #b00020; font-size: .9rem; }
    button { margin-top: 1rem; padding: .5rem 1.2rem; }
  </style>
</head>
<body>
  <h1>Contact Us</h1>

  <?php if ($errors !== []): ?>
    <p class="error">Please fix the errors below and try again.</p>
  <?php endif; ?>

  <form method="post" action="index.php" novalidate>
    <label for="name">Name</label>
    <input type="text" id="name" name="name" value="<?= e($values['name']) ?>">
    <?php if (isset($errors['name'])): ?>
      <div class="error"><?= e($errors['name']) ?></div>
    <?php endif; ?>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= e($values['email']) ?>">
    <?php if (isset($errors['email'])): ?>
      <div class="error"><?= e($errors['email']) ?></div>
    <?php endif; ?>

    <label for="message">Message</label>
    <textarea id="message" name="message"><?= e($values['message']) ?></textarea>
    <?php if (isset($errors['message'])): ?>
      <div class="error"><?= e($errors['message']) ?></div>
    <?php endif; ?>

    <button type="submit">Send</button>
  </form>
</body>
</html>