<?php
$pageTitle = 'Event Details';
require __DIR__ . '/includes/header.php';

$eventId = $_GET['id'] ?? '';
$event = get_event_by_id($eventId);
?>

<?php if ($event === null): ?>
    <section class="page-hero compact-hero">
        <div>
            <p class="eyebrow">Event not found</p>
            <h1>We could not find that event</h1>
            <p>Please return to the full event list and choose an available activity.</p>
            <a class="button primary" href="events.php">Back to events</a>
        </div>
    </section>
<?php else: ?>
    <section class="page-hero detail-hero">
        <div>
            <p class="eyebrow"><?php echo h($event['category']); ?></p>
            <h1><?php echo h($event['title']); ?></h1>
            <p><?php echo h($event['summary']); ?></p>
        </div>
    </section>

    <section class="section detail-layout">
        <article class="detail-panel">
            <h2>Event Details</h2>
            <p><?php echo h($event['description']); ?></p>
            <ul class="feature-list compact">
                <li><strong>Date:</strong> <?php echo h(format_event_date($event['event_date'])); ?></li>
                <li><strong>Time:</strong> <?php echo h($event['event_time']); ?></li>
                <li><strong>Location:</strong> <?php echo h($event['location']); ?></li>
                <li><strong>Capacity:</strong> <?php echo h($event['capacity']); ?> students</li>
                <li><strong>Seats remaining:</strong> <?php echo h(seats_remaining($event)); ?></li>
                <li><strong>Organizer:</strong> <?php echo h($event['organizer']); ?></li>
            </ul>
        </article>

        <aside class="signup-panel">
            <p class="eyebrow">Ready to join?</p>
            <h2>Reserve your place</h2>
            <p>Registration takes less than a minute and is saved to the project CSV file.</p>
            <a class="button primary" href="register.php?event=<?php echo h($event['id']); ?>">Register for this event</a>
        </aside>
    </section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
