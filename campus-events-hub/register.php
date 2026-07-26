<?php
$pageTitle = 'Register';
require __DIR__ . '/includes/header.php';

$events = read_events();
$values = [
    'name' => '',
    'student_id' => '',
    'email' => '',
    'event_id' => $_GET['event'] ?? '',
];
$errors = [];
$confirmation = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$errors, $values, $event] = validate_registration($_POST);

    if (!$errors && registration_exists($values['student_id'], $values['event_id'])) {
        $errors['form'] = 'This student ID is already registered for the selected event.';
    }

    if (!$errors && $event !== null) {
        $saved = append_registration([
            'submitted_at' => date('Y-m-d H:i:s'),
            'name' => $values['name'],
            'student_id' => $values['student_id'],
            'email' => $values['email'],
            'event_id' => $event['id'],
            'event_title' => $event['title'],
        ]);

        if ($saved) {
            $confirmation = 'Registration confirmed for ' . $event['title'] . '.';
            $values = ['name' => '', 'student_id' => '', 'email' => '', 'event_id' => ''];
        } else {
            $errors['form'] = 'The registration could not be saved. Please check that the data folder is writable.';
        }
    }
}
?>

<section class="page-hero compact-hero">
    <div>
        <p class="eyebrow">Student registration</p>
        <h1>Register for an Event</h1>
        <p>Complete the form and PHP will validate the fields before saving the registration.</p>
    </div>
</section>

<section class="section form-layout">
    <form class="form-panel" action="register.php" method="post" novalidate>
        <h2>Registration form</h2>

        <?php if ($confirmation): ?>
            <div class="notice success" role="status"><?php echo h($confirmation); ?></div>
        <?php endif; ?>

        <?php if (isset($errors['form'])): ?>
            <div class="notice error" role="alert"><?php echo h($errors['form']); ?></div>
        <?php endif; ?>

        <div class="field">
            <label for="name">Full name</label>
            <input type="text" id="name" name="name" value="<?php echo h($values['name']); ?>" required>
            <?php if (isset($errors['name'])): ?><p class="field-error"><?php echo h($errors['name']); ?></p><?php endif; ?>
        </div>

        <div class="field">
            <label for="student_id">Student ID</label>
            <input type="text" id="student_id" name="student_id" value="<?php echo h($values['student_id']); ?>" placeholder="S230034086" required pattern="S[0-9]{9}">
            <?php if (isset($errors['student_id'])): ?><p class="field-error"><?php echo h($errors['student_id']); ?></p><?php endif; ?>
        </div>

        <div class="field">
            <label for="email">Email address</label>
            <input type="email" id="email" name="email" value="<?php echo h($values['email']); ?>" required>
            <?php if (isset($errors['email'])): ?><p class="field-error"><?php echo h($errors['email']); ?></p><?php endif; ?>
        </div>

        <div class="field">
            <label for="event_id">Selected event</label>
            <select id="event_id" name="event_id" required>
                <option value="">Choose an event</option>
                <?php foreach ($events as $eventOption): ?>
                    <option value="<?php echo h($eventOption['id']); ?>"<?php echo selected($values['event_id'], $eventOption['id']); ?>>
                        <?php echo h($eventOption['title']); ?> - <?php echo h(format_event_date($eventOption['event_date'])); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['event_id'])): ?><p class="field-error"><?php echo h($errors['event_id']); ?></p><?php endif; ?>
        </div>

        <button class="button primary" type="submit">Submit registration</button>
    </form>

    <aside class="info-panel">
        <h2>Registration notes</h2>
        <ul class="feature-list compact">
            <li>The form uses POST data and validates each field on the server.</li>
            <li>Valid records are appended to <code>data/registrations.csv</code>.</li>
            <li>The registration list page reads the saved CSV file and prints a table.</li>
        </ul>
    </aside>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
