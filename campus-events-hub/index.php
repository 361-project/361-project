<?php
$pageTitle = 'Home';
require __DIR__ . '/includes/header.php';

$featuredEvents = upcoming_events(3);
?>

<section class="hero">
    <div class="hero-content">
        <p class="eyebrow">Student Engagement Department</p>
        <h1>Campus Pulse Events Hub</h1>
        <p>Discover workshops, seminars, competitions, and student trips in one friendly place.</p>
        <div class="hero-actions">
            <a class="button primary" href="events.php">Browse events</a>
            <a class="button secondary" href="register.php">Register now</a>
        </div>
    </div>
</section>

<section class="section section-light">
    <div class="section-heading">
        <p class="eyebrow">Next on campus</p>
        <h2>Upcoming highlights</h2>
        <p>The next three events are pulled from the CSV event data source by PHP.</p>
    </div>

    <div class="event-grid">
        <?php foreach ($featuredEvents as $event): ?>
            <article class="event-card">
                <div class="event-date">
                    <span><?php echo h(date('M', strtotime($event['event_date']))); ?></span>
                    <strong><?php echo h(date('j', strtotime($event['event_date']))); ?></strong>
                </div>
                <div>
                    <p class="tag"><?php echo h($event['category']); ?></p>
                    <h3><?php echo h($event['title']); ?></h3>
                    <p><?php echo h($event['summary']); ?></p>
                    <p class="capacity-note"><?php echo h(seats_remaining($event)); ?> seats remaining</p>
                    <a class="text-link" href="event.php?id=<?php echo h($event['id']); ?>">View details</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="section split-section">
    <div>
        <p class="eyebrow">Why this hub exists</p>
        <h2>One page for every student opportunity</h2>
        <p>Campus Pulse helps students find activities that support academic skills, career readiness, creativity, and community connection.</p>
        <figure class="campus-photo">
            <img src="assets/images/campus-events-hero.png" alt="Students walking through a campus events area with welcome tables">
            <figcaption>Campus event atmosphere used as the visual theme for the website.</figcaption>
        </figure>
    </div>
    <ul class="feature-list">
        <li>Events are read from a CSV file and displayed with PHP loops.</li>
        <li>Students can register online with server-side validation.</li>
        <li>Stored registrations are shown in a separate HTML table.</li>
    </ul>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
