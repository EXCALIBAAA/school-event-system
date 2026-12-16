<?php

/*
|--------------------------------------------------------------------------
| Prototype sample data
|--------------------------------------------------------------------------
| Static data used by the frontend prototype. No database is involved.
| Financial totals are pre-computed so every Blade page reads the same
| values instead of duplicating logic.
*/

// The faculty member who owns the sample event proposals.
$facultyName = 'Maria Lopez';

/*
 * carryOver is cash that was already in an event fund before the itemised
 * payment ledger starts (for example, earlier offline collections). It is
 * counted in `collected` but has no matching row in `$payments`.
 */
$events = [
    [
        'id' => 1,
        'title' => 'Foundation Day',
        'date' => '2027-01-22',
        'venue' => 'School Gymnasium',
        'desc' => 'Booths, games, and performances for the whole school.',
        'fee' => 500,
        'students' => 60,
        'attending' => 45,
        'budget' => 25000,
        'carryOver' => 25500,
        'status' => 'Approved',
        'phase' => 'Upcoming',
        'report' => 'Draft',
        'remarks' => '',
        'author' => $facultyName,
        'postedAt' => 'Nov 20, 2026',
        'cover' => ['icon' => 'bi-flag-fill', 'gradient' => 'graphite'],
    ],
    [
        'id' => 2,
        'title' => 'Science Fair',
        'date' => '2027-02-15',
        'venue' => 'AVR Hall',
        'desc' => 'Student research exhibits and science demonstrations.',
        'fee' => 150,
        'students' => 40,
        'attending' => 28,
        'budget' => 5000,
        'carryOver' => 0,
        'status' => 'Pending',
        'phase' => 'Upcoming',
        'report' => 'Draft',
        'remarks' => '',
        'author' => $facultyName,
        'postedAt' => 'Dec 05, 2026',
        'cover' => ['icon' => 'bi-flask-fill', 'gradient' => 'steel'],
    ],
    [
        'id' => 3,
        'title' => 'Intramurals',
        'date' => '2026-12-10',
        'venue' => 'Sports Complex',
        'desc' => 'Inter-class sports competitions and cheer dance.',
        'fee' => 200,
        'students' => 80,
        'attending' => 62,
        'budget' => 18000,
        'carryOver' => 4000,
        'status' => 'Approved',
        'phase' => 'Ongoing',
        'report' => 'Submitted',
        'remarks' => '',
        'author' => $facultyName,
        'postedAt' => 'Nov 28, 2026',
        'cover' => ['icon' => 'bi-trophy-fill', 'gradient' => 'vermilion'],
    ],
    [
        'id' => 4,
        'title' => 'Christmas Concert',
        'date' => '2026-12-18',
        'venue' => 'School Auditorium',
        'desc' => 'Choral and band performances to close the term.',
        'fee' => 250,
        'students' => 50,
        'attending' => 38,
        'budget' => 12000,
        'carryOver' => 0,
        'status' => 'Approved',
        'phase' => 'Upcoming',
        'report' => 'Approved',
        'remarks' => '',
        'author' => $facultyName,
        'postedAt' => 'Dec 01, 2026',
        'cover' => ['icon' => 'bi-music-note-beamed', 'gradient' => 'slate'],
    ],
];

$payments = [
    ['id' => 1, 'eventId' => 1, 'student' => 'Ana Cruz', 'amount' => 500, 'ref' => 'GC-1001', 'status' => 'Verified', 'date' => '2027-01-05'],
    ['id' => 2, 'eventId' => 1, 'student' => 'Ben Reyes', 'amount' => 500, 'ref' => 'GC-1002', 'status' => 'Verified', 'date' => '2027-01-06'],
    ['id' => 3, 'eventId' => 1, 'student' => 'Carla Diaz', 'amount' => 500, 'ref' => 'CASH-014', 'status' => 'Verified', 'date' => '2027-01-07'],
    ['id' => 4, 'eventId' => 1, 'student' => 'Dan Lim', 'amount' => 500, 'ref' => 'GC-1003', 'status' => 'Pending', 'date' => '2027-01-08'],
    ['id' => 5, 'eventId' => 3, 'student' => 'Ana Cruz', 'amount' => 200, 'ref' => 'GC-2001', 'status' => 'Verified', 'date' => '2026-12-01'],
    ['id' => 6, 'eventId' => 3, 'student' => 'Ben Reyes', 'amount' => 200, 'ref' => 'GC-2002', 'status' => 'Verified', 'date' => '2026-12-01'],
    ['id' => 7, 'eventId' => 3, 'student' => 'Carla Diaz', 'amount' => 200, 'ref' => 'GC-2003', 'status' => 'Pending', 'date' => '2026-12-02'],
    ['id' => 8, 'eventId' => 4, 'student' => 'Dan Lim', 'amount' => 250, 'ref' => 'GC-3001', 'status' => 'Verified', 'date' => '2026-12-10'],
    ['id' => 9, 'eventId' => 4, 'student' => 'Ana Cruz', 'amount' => 250, 'ref' => 'GC-3002', 'status' => 'Verified', 'date' => '2026-12-11'],
    ['id' => 10, 'eventId' => 1, 'student' => 'Juan Santos', 'amount' => 500, 'ref' => 'GC-1000', 'status' => 'Verified', 'date' => '2027-01-09'],
    ['id' => 11, 'eventId' => 4, 'student' => 'Juan Santos', 'amount' => 250, 'ref' => 'GC-3003', 'status' => 'Pending', 'date' => '2026-12-09'],
];

$expenses = [
    ['id' => 1, 'eventId' => 1, 'item' => 'Sound system rental', 'category' => 'Equipment', 'amount' => 12000, 'date' => '2027-01-10'],
    ['id' => 2, 'eventId' => 1, 'item' => 'Snacks', 'category' => 'Food', 'amount' => 5000, 'date' => '2027-01-12'],
    ['id' => 3, 'eventId' => 1, 'item' => 'Decorations', 'category' => 'Materials', 'amount' => 3000, 'date' => '2027-01-15'],
    ['id' => 4, 'eventId' => 3, 'item' => 'Sports equipment', 'category' => 'Equipment', 'amount' => 6000, 'date' => '2026-12-01'],
    ['id' => 5, 'eventId' => 3, 'item' => 'Water and snacks', 'category' => 'Food', 'amount' => 2500, 'date' => '2026-12-02'],
    ['id' => 6, 'eventId' => 4, 'item' => 'Sound and lights', 'category' => 'Equipment', 'amount' => 3000, 'date' => '2026-12-12'],
];

foreach ($events as $index => $event) {
    $verified = 0;
    foreach ($payments as $payment) {
        if ($payment['eventId'] === $event['id'] && $payment['status'] === 'Verified') {
            $verified += $payment['amount'];
        }
    }

    $spent = 0;
    foreach ($expenses as $expense) {
        if ($expense['eventId'] === $event['id']) {
            $spent += $expense['amount'];
        }
    }

    $expected = $event['fee'] * $event['students'];
    $collected = $event['carryOver'] + $verified;

    $events[$index]['expected'] = $expected;
    $events[$index]['collected'] = $collected;
    $events[$index]['spent'] = $spent;
    $events[$index]['balance'] = $collected - $spent;
    $events[$index]['unpaid'] = max($expected - $collected, 0);
}

/*
 * One source of truth for people. `users` and `profiles` below are derived
 * from this list, so a name or email only has to change in one place.
 */
$people = [
    [
        'id' => 1,
        'name' => 'Juan Santos',
        'email' => 'juan@example.com',
        'role' => 'Student',
        'status' => 'Active',
        'section' => 'Grade 12 — STEM A',
    ],
    [
        'id' => 2,
        'name' => 'Maria Lopez',
        'email' => 'maria@example.com',
        'role' => 'Faculty',
        'status' => 'Active',
        'position' => 'Student Council Treasurer',
        'organization' => 'Supreme Student Government',
    ],
    ['id' => 3, 'name' => 'Ana Cruz', 'email' => 'ana@example.com', 'role' => 'Student', 'status' => 'Active'],
    ['id' => 4, 'name' => 'Ben Reyes', 'email' => 'ben@example.com', 'role' => 'Student', 'status' => 'Active'],
    ['id' => 5, 'name' => 'Carla Diaz', 'email' => 'carla@example.com', 'role' => 'Student', 'status' => 'Active'],
    ['id' => 6, 'name' => 'Dan Lim', 'email' => 'dan@example.com', 'role' => 'Student', 'status' => 'Active'],
    [
        'id' => 7,
        'name' => 'Admin User',
        'email' => 'admin@example.com',
        'role' => 'Administrator',
        'status' => 'Active',
        'office' => 'Office of Student Affairs',
    ],
];

$profiles = [];
foreach ($people as $person) {
    $profiles[$person['role']] ??= $person;
}

$users = array_map(fn (array $person) => [
    'id' => $person['id'],
    'name' => $person['name'],
    'email' => $person['email'],
    'role' => $person['role'],
    'status' => $person['status'],
], $people);

return [
    /*
     * Fixed "today" for the prototype, so "Upcoming Events" does not change
     * meaning as time passes. Move it forward when you update the sample data.
     */
    'referenceDate' => '2026-12-16',

    'events' => $events,
    'payments' => $payments,
    'expenses' => $expenses,

    'users' => $users,

    'notes' => [
        ['to' => 'Administrator', 'text' => 'Science Fair is waiting for approval.', 'date' => 'Dec 08, 2026'],
        ['to' => 'Faculty', 'text' => 'Dan Lim submitted a payment for Foundation Day.', 'date' => 'Dec 08, 2026'],
        ['to' => 'Student', 'text' => 'Foundation Day contributions are open. Settle yours before Jan 15.', 'date' => 'Dec 07, 2026'],
        ['to' => 'All', 'text' => 'Intramurals liquidation report is due this week.', 'date' => 'Dec 06, 2026'],
        ['to' => 'Administrator', 'text' => 'Carla Diaz has a pending payment that needs verification.', 'date' => 'Dec 05, 2026'],
    ],

    'logs' => [
        ['time' => '09:15', 'text' => 'Maria Lopez created the Science Fair proposal.'],
        ['time' => '08:40', 'text' => 'Dan Lim submitted a payment for Foundation Day.'],
        ['time' => 'Yesterday', 'text' => 'Admin approved the Christmas Concert proposal.'],
        ['time' => 'Yesterday', 'text' => 'Maria Lopez submitted the Intramurals liquidation report.'],
        ['time' => 'Dec 05', 'text' => 'Sample data loaded.'],
    ],

    /*
    |----------------------------------------------------------------------
    | Dashboard widgets
    |----------------------------------------------------------------------
    | Month labels and relative weights for the funds chart. The last
    | weight is always 1, so each chart ends at the real computed total.
    */
    'dashboard' => [
        'months' => ['Sep', 'Oct', 'Nov', 'Dec'],
        'funds' => [
            'Administrator' => [0.26, 0.47, 0.72, 1.0],
            'Faculty' => [0.31, 0.52, 0.76, 1.0],
            'Student' => [0.2, 0.38, 0.62, 1.0],
        ],
        'activity' => [
            ['icon' => 'bi-cash-coin', 'tone' => 'gold', 'text' => 'New contribution received', 'amount' => '₱500', 'time' => '2m ago'],
            ['icon' => 'bi-pencil-square', 'tone' => 'blue', 'text' => 'Foundation Day details were updated', 'amount' => '', 'time' => '1h ago'],
            ['icon' => 'bi-people', 'tone' => 'green', 'text' => 'Intramurals attendance list updated', 'amount' => '', 'time' => '3h ago'],
            ['icon' => 'bi-check2-circle', 'tone' => 'green', 'text' => 'Christmas Concert liquidation approved', 'amount' => '', 'time' => 'Yesterday'],
        ],
    ],

    'profiles' => $profiles,
];
