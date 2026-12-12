<?php
/**
 * @version 0.1.0
 */

return [
    'ratting' => [
        'name' => 'Ratting Tracker',
        'icon' => 'fas fa-chart-line',
        'route_segment' => 'ratting',
        'entries' => [
            [
                'name' => 'Dashboard',
                'icon' => 'fas fa-chart-line',
                'route' => 'seat-ratting::dashboard',
            ],
        ],
    ],
];
