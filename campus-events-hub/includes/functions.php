<?php
date_default_timezone_set('Asia/Riyadh');

function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function data_path($fileName)
{
    return __DIR__ . '/../data/' . $fileName;
}

function app_config()
{
    static $config = null;

    if ($config !== null) {
        return $config;
    }

    $config = [
        'storage' => 'csv',
        'host' => '',
        'port' => 3306,
        'database' => '',
        'username' => '',
        'password' => '',
        'charset' => 'utf8mb4',
    ];

    $localConfigPath = __DIR__ . '/../config/mysql.local.php';
    $exampleConfigPath = __DIR__ . '/../config/mysql.example.php';

    if (file_exists($localConfigPath)) {
        $config = array_merge($config, require $localConfigPath);
    } elseif (getenv('MYSQL_HOST') && getenv('MYSQL_DATABASE') && getenv('MYSQL_USERNAME')) {
        $config = array_merge($config, [
            'storage' => 'mysql',
            'host' => getenv('MYSQL_HOST'),
            'port' => getenv('MYSQL_PORT') ?: 3306,
            'database' => getenv('MYSQL_DATABASE'),
            'username' => getenv('MYSQL_USERNAME'),
            'password' => getenv('MYSQL_PASSWORD') ?: '',
            'charset' => getenv('MYSQL_CHARSET') ?: 'utf8mb4',
        ]);
    } elseif (file_exists($exampleConfigPath)) {
        $exampleConfig = require $exampleConfigPath;
        $config['host'] = $exampleConfig['host'] ?? '';
        $config['port'] = $exampleConfig['port'] ?? 3306;
        $config['database'] = $exampleConfig['database'] ?? '';
        $config['username'] = $exampleConfig['username'] ?? '';
    }

    return $config;
}

function db_connection()
{
    static $pdo = null;
    static $attempted = false;

    if ($attempted) {
        return $pdo;
    }

    $attempted = true;
    $config = app_config();

    if (($config['storage'] ?? 'csv') !== 'mysql') {
        return null;
    }

    if (!class_exists('PDO') || !in_array('mysql', PDO::getAvailableDrivers(), true)) {
        return null;
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        $config['host'],
        $config['port'],
        $config['database'],
        $config['charset']
    );

    try {
        $pdo = new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $exception) {
        $pdo = null;
    }

    return $pdo;
}

function using_mysql()
{
    return db_connection() instanceof PDO;
}

function team_members()
{
    return [
        [
            'name' => 'Shoug Bader Almugaty',
            'id' => 'S230034086',
            'role' => 'Project coordination, homepage content, and final review',
        ],
        [
            'name' => 'Arwa Faiz Abdullah',
            'id' => 'S240026065',
            'role' => 'Registration workflow, validation rules, and form testing',
        ],
        [
            'name' => 'Reema Khalid Alanazi',
            'id' => 'S230013635',
            'role' => 'Events pages, CSV data source, and page content',
        ],
        [
            'name' => 'Gamar Mamdoh Aldowehe',
            'id' => 'S230036285',
            'role' => 'CSS styling, responsive layout, and visual assets',
        ],
    ];
}

function read_csv_assoc($fileName)
{
    $path = data_path($fileName);

    if (!file_exists($path)) {
        return [];
    }

    $handle = fopen($path, 'r');
    if ($handle === false) {
        return [];
    }

    $headers = fgetcsv($handle);
    if ($headers === false) {
        fclose($handle);
        return [];
    }

    $rows = [];
    while (($data = fgetcsv($handle)) !== false) {
        if (count($data) === 1 && trim($data[0]) === '') {
            continue;
        }

        $data = array_pad($data, count($headers), '');
        $rows[] = array_combine($headers, array_slice($data, 0, count($headers)));
    }

    fclose($handle);
    return $rows;
}

function read_events()
{
    $pdo = db_connection();

    if ($pdo !== null) {
        try {
            $statement = $pdo->query('
                SELECT id, title, category, event_date, TIME_FORMAT(event_time, "%H:%i") AS event_time,
                       location, capacity, summary, description, organizer
                FROM events
                ORDER BY event_date, event_time
            ');
            $events = $statement->fetchAll();

            if ($events) {
                return $events;
            }
        } catch (PDOException $exception) {
            // Fall back to CSV data if the database has not been imported yet.
        }
    }

    $events = read_csv_assoc('events.csv');

    usort($events, function ($a, $b) {
        return strcmp($a['event_date'] . $a['event_time'], $b['event_date'] . $b['event_time']);
    });

    return $events;
}

function event_categories()
{
    $categories = [];

    foreach (read_events() as $event) {
        $categories[] = $event['category'];
    }

    $categories = array_unique($categories);
    sort($categories);

    return $categories;
}

function filter_events_by_category($events, $category)
{
    if ($category === '') {
        return $events;
    }

    return array_values(array_filter($events, function ($event) use ($category) {
        return $event['category'] === $category;
    }));
}

function get_event_by_id($eventId)
{
    foreach (read_events() as $event) {
        if ((string) $event['id'] === (string) $eventId) {
            return $event;
        }
    }

    return null;
}

function upcoming_events($limit = 3)
{
    $today = date('Y-m-d');
    $upcoming = array_filter(read_events(), function ($event) use ($today) {
        return $event['event_date'] >= $today;
    });

    return array_slice(array_values($upcoming), 0, $limit);
}

function format_event_date($date)
{
    $timestamp = strtotime($date);

    if ($timestamp === false) {
        return $date;
    }

    return date('l, F j, Y', $timestamp);
}

function read_registrations()
{
    $pdo = db_connection();

    if ($pdo !== null) {
        try {
            $statement = $pdo->query('
                SELECT submitted_at, name, student_id, email, event_id, event_title
                FROM registrations
                ORDER BY submitted_at DESC
            ');

            return $statement->fetchAll();
        } catch (PDOException $exception) {
            // Fall back to CSV data if the database has not been imported yet.
        }
    }

    return read_csv_assoc('registrations.csv');
}

function registration_exists($studentId, $eventId)
{
    foreach (read_registrations() as $registration) {
        if (
            strtoupper($registration['student_id']) === strtoupper($studentId)
            && (string) $registration['event_id'] === (string) $eventId
        ) {
            return true;
        }
    }

    return false;
}

function registration_count_for_event($eventId)
{
    $count = 0;

    foreach (read_registrations() as $registration) {
        if ((string) $registration['event_id'] === (string) $eventId) {
            $count++;
        }
    }

    return $count;
}

function seats_remaining($event)
{
    $capacity = (int) ($event['capacity'] ?? 0);
    $registered = registration_count_for_event($event['id'] ?? '');

    return max(0, $capacity - $registered);
}

function append_registration($registration)
{
    $pdo = db_connection();

    if ($pdo !== null) {
        try {
            $statement = $pdo->prepare('
                INSERT INTO registrations (submitted_at, name, student_id, email, event_id, event_title)
                VALUES (:submitted_at, :name, :student_id, :email, :event_id, :event_title)
            ');

            return $statement->execute([
                ':submitted_at' => $registration['submitted_at'],
                ':name' => $registration['name'],
                ':student_id' => $registration['student_id'],
                ':email' => $registration['email'],
                ':event_id' => $registration['event_id'],
                ':event_title' => $registration['event_title'],
            ]);
        } catch (PDOException $exception) {
            // Fall back to CSV saving if the database tables have not been imported yet.
        }
    }

    $path = data_path('registrations.csv');
    $isNewFile = !file_exists($path) || filesize($path) === 0;
    $handle = fopen($path, 'a');

    if ($handle === false) {
        return false;
    }

    if ($isNewFile) {
        fputcsv($handle, ['submitted_at', 'name', 'student_id', 'email', 'event_id', 'event_title']);
    }

    $saved = fputcsv($handle, [
        $registration['submitted_at'],
        $registration['name'],
        $registration['student_id'],
        $registration['email'],
        $registration['event_id'],
        $registration['event_title'],
    ]);

    fclose($handle);
    return $saved !== false;
}

function validate_registration($input)
{
    $errors = [];
    $values = [
        'name' => trim($input['name'] ?? ''),
        'student_id' => strtoupper(trim($input['student_id'] ?? '')),
        'email' => trim($input['email'] ?? ''),
        'event_id' => trim($input['event_id'] ?? ''),
    ];

    if ($values['name'] === '' || strlen($values['name']) < 2) {
        $errors['name'] = 'Please enter your full name.';
    }

    if (!preg_match('/^S[0-9]{9}$/', $values['student_id'])) {
        $errors['student_id'] = 'Student ID must start with S followed by 9 digits, such as S230034086.';
    }

    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid university email address.';
    }

    $event = get_event_by_id($values['event_id']);
    if ($event === null) {
        $errors['event_id'] = 'Please select one of the available campus events.';
    }

    return [$errors, $values, $event];
}

function validate_contact($input)
{
    $errors = [];
    $values = [
        'contact_name' => trim($input['contact_name'] ?? ''),
        'contact_email' => trim($input['contact_email'] ?? ''),
        'topic' => trim($input['topic'] ?? ''),
        'message' => trim($input['message'] ?? ''),
    ];

    if ($values['contact_name'] === '') {
        $errors['contact_name'] = 'Please enter your name.';
    }

    if (!filter_var($values['contact_email'], FILTER_VALIDATE_EMAIL)) {
        $errors['contact_email'] = 'Please enter a valid email address.';
    }

    if ($values['topic'] === '') {
        $errors['topic'] = 'Please choose a message topic.';
    }

    if (strlen($values['message']) < 15) {
        $errors['message'] = 'Please write a message of at least 15 characters.';
    }

    return [$errors, $values];
}

function selected($current, $expected)
{
    return (string) $current === (string) $expected ? ' selected' : '';
}

function active_nav($fileName)
{
    $current = basename($_SERVER['SCRIPT_NAME'] ?? '');
    return $current === $fileName ? ' aria-current="page"' : '';
}
