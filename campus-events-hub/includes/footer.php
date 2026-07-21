    </main>

    <footer class="site-footer">
        <div>
            <strong>Campus Pulse Events Hub</strong>
            <p>Fictional university event registration website for IT361 Web Programming.</p>
        </div>
        <div>
            <span>Team members</span>
            <ul>
                <?php foreach (team_members() as $member): ?>
                    <li><?php echo h($member['name']); ?> - <?php echo h($member['id']); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </footer>
</body>
</html>
