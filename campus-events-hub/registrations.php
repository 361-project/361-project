<?php
$pageTitle = 'Registrations';
require __DIR__ . '/includes/header.php';

$registrations = read_registrations();
?>

<section class="page-hero compact-hero">
    <div>
        <p class="eyebrow">Stored CSV records</p>
        <h1>Registrations List</h1>
        <p>This page reads submitted registrations and displays them in an HTML table.</p>
    </div>
</section>

<section class="section">
    <div class="table-wrap">
        <table>
            <caption>Saved student registrations</caption>
            <thead>
                <tr>
                    <th scope="col">Submitted</th>
                    <th scope="col">Name</th>
                    <th scope="col">Student ID</th>
                    <th scope="col">Email</th>
                    <th scope="col">Event</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$registrations): ?>
                    <tr>
                        <td colspan="5" class="empty-cell">No registrations have been submitted yet.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($registrations as $registration): ?>
                        <tr>
                            <td><?php echo h($registration['submitted_at']); ?></td>
                            <td><?php echo h($registration['name']); ?></td>
                            <td><?php echo h($registration['student_id']); ?></td>
                            <td><?php echo h($registration['email']); ?></td>
                            <td><?php echo h($registration['event_title']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
