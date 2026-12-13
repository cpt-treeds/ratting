<?php
/**
 * @version 0.2.0
 */

return [
    'ratting' => [
        'name' => 'Ratting Tracker',
        'icon' => 'fas fa-chart-line',
        'route_segment' => 'ratting',
        'entries' => [
            ['name' => 'Dashboard', 'icon' => 'fas fa-chart-line', 'route' => 'seat-ratting::dashboard'],
            ['name' => 'Ratting Statistieken', 'icon' => 'fas fa-chart-bar', 'route' => 'seat-ratting::statistics'],
            ['name' => 'Characters', 'icon' => 'fas fa-user-astronaut', 'route' => 'seat-ratting::characters'],
            ['name' => 'Geschiedenis', 'icon' => 'fas fa-history', 'route' => 'seat-ratting::history'],
        ],
    ],
];
