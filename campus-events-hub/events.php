<?php
$pageTitle = 'Events';
require __DIR__ . '/includes/header.php';

$selectedCategory = trim($_GET['category'] ?? '');
$categories = event_categories();
$events = filter_events_by_category(read_events(), $selectedCategory);
?>

<section class="page-hero compact-hero">
    <div>
        <p class="eyebrow">Calendar</p>
        <h1>All Campus Events</h1>
        <p>Every listing on this page is generated from the CSV data file.</p>
    </div>
</section>

<section class="section">
    <form class="filter-bar" action="events.php" method="get">
        <label for="category">Filter by category</label>
        <select id="category" name="category">
            <option value="">All categories</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?php echo h($category); ?>"<?php echo selected($selectedCategory, $category); ?>>
                    <?php echo h($category); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button class="button small" type="submit">Apply filter</button>
        <?php if ($selectedCategory !== ''): ?>
            <a class="text-link reset-link" href="events.php">Clear filter</a>
        <?php endif; ?>
    </form>

    <div class="table-wrap">
        <table>
            <caption>
                Campus event schedule
                <?php if ($selectedCategory !== ''): ?>
                    for <?php echo h($selectedCategory); ?> events
                <?php endif; ?>
            </caption>
            <thead>
                <tr>
                    <th scope="col">Event</th>
                    <th scope="col">Category</th>
                    <th scope="col">Date</th>
                    <th scope="col">Time</th>
                    <th scope="col">Location</th>
                    <th scope="col">Capacity</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$events): ?>
                    <tr>
                        <td colspan="7" class="empty-cell">No events match this category.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($events as $event): ?>
                        <tr>
                            <th scope="row"><?php echo h($event['title']); ?></th>
                            <td><?php echo h($event['category']); ?></td>
                            <td><?php echo h(format_event_date($event['event_date'])); ?></td>
                            <td><?php echo h($event['event_time']); ?></td>
                            <td><?php echo h($event['location']); ?></td>
                            <td><?php echo h(seats_remaining($event)); ?> of <?php echo h($event['capacity']); ?></td>
                            <td class="table-actions">
                                <a href="event.php?id=<?php echo h($event['id']); ?>">Details</a>
                                <a href="register.php?event=<?php echo h($event['id']); ?>">Register</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="section section-light">
    <div class="event-grid two-column">
        <?php if (!$events): ?>
            <p>No event cards to show for this filter.</p>
        <?php else: ?>
            <?php foreach ($events as $event): ?>
                <article class="event-card">
                    <div class="event-date">
                        <span><?php echo h(date('M', strtotime($event['event_date']))); ?></span>
                        <strong><?php echo h(date('j', strtotime($event['event_date']))); ?></strong>
                    </div>
                    <div>
                        <p class="tag"><?php echo h($event['category']); ?></p>
                        <h2><?php echo h($event['title']); ?></h2>
                        <p><?php echo h($event['summary']); ?></p>
                        <a class="button small" href="event.php?id=<?php echo h($event['id']); ?>">Open event</a>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
