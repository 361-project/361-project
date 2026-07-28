<?php
$pageTitle = 'About';
require __DIR__ . '/includes/header.php';

$errors = [];
$values = [
    'contact_name' => '',
    'contact_email' => '',
    'topic' => '',
    'message' => '',
];
$contactConfirmation = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$errors, $values] = validate_contact($_POST);

    if (!$errors) {
        $contactConfirmation = 'Thank you. Your ' . $values['topic'] . ' message passed validation and is ready for staff review.';
        $values = ['contact_name' => '', 'contact_email' => '', 'topic' => '', 'message' => ''];
    }
}
?>

<section class="page-hero compact-hero">
    <div>
        <p class="eyebrow">About the project</p>
        <h1>Team and Contact</h1>
        <p>Campus Pulse is a fictional website created for IT361 Web Programming.</p>
    </div>
</section>

<section class="section split-section align-start">
    <div>
        <p class="eyebrow">Student details</p>
        <h2>Project team</h2>
        <div class="team-list">
            <?php foreach (team_members() as $member): ?>
                <article class="member-card">
                    <h3><?php echo h($member['name']); ?></h3>
                    <p class="student-id"><?php echo h($member['id']); ?></p>
                    <p><?php echo h($member['role']); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>

    <form class="form-panel contact-form" action="about.php" method="post" novalidate>
        <h2>Contact form</h2>

        <?php if ($contactConfirmation): ?>
            <div class="notice success" role="status"><?php echo h($contactConfirmation); ?></div>
        <?php endif; ?>

        <div class="field">
            <label for="contact_name">Name</label>
            <input type="text" id="contact_name" name="contact_name" value="<?php echo h($values['contact_name']); ?>" required>
            <?php if (isset($errors['contact_name'])): ?><p class="field-error"><?php echo h($errors['contact_name']); ?></p><?php endif; ?>
        </div>

        <div class="field">
            <label for="contact_email">Email</label>
            <input type="email" id="contact_email" name="contact_email" value="<?php echo h($values['contact_email']); ?>" required>
            <?php if (isset($errors['contact_email'])): ?><p class="field-error"><?php echo h($errors['contact_email']); ?></p><?php endif; ?>
        </div>

        <div class="field">
            <label for="topic">Topic</label>
            <select id="topic" name="topic" required>
                <option value="">Choose a topic</option>
                <option value="Events"<?php echo selected($values['topic'], 'Events'); ?>>Events</option>
                <option value="Registration"<?php echo selected($values['topic'], 'Registration'); ?>>Registration</option>
                <option value="Partnership"<?php echo selected($values['topic'], 'Partnership'); ?>>Partnership</option>
            </select>
            <?php if (isset($errors['topic'])): ?><p class="field-error"><?php echo h($errors['topic']); ?></p><?php endif; ?>
        </div>

        <div class="field">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5" required><?php echo h($values['message']); ?></textarea>
            <?php if (isset($errors['message'])): ?><p class="field-error"><?php echo h($errors['message']); ?></p><?php endif; ?>
        </div>

        <button class="button primary" type="submit">Validate message</button>
    </form>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
