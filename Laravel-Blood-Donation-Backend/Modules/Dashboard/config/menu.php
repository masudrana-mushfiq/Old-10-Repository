<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Dashboard Sidebar Menu Configuration
    |--------------------------------------------------------------------------
    |
    | This configuration defines the sidebar menu items for the dashboard.
    | Each menu item consists of:
    |
    | - icon: Bootstrap icon class
    | - label: Display name
    | - route: Route name or '#' for inactive items
    | - badge: Optional badge text
    | - badge_color: Badge color (primary, success, warning, danger, info)
    |
    */

    'items' => [
        [
            'icon' => 'bi-speedometer2',
            'label' => 'Dashboard',
            'route' => 'dashboard.index',
        ],
        [
            'type' => 'divider',
        ],
        [
            'icon' => 'bi-people',
            'label' => 'User Management',
            'route' => '#',
            'badge' => '',
            'badge_color' => 'success',
            'submenu' => [
                [
                    'icon' => 'bi-person-check',
                    'label' => 'All Users',
                    'route' => 'users.index',
                ],
                [
                    'icon' => 'bi-person-plus',
                    'label' => 'Add User',
                    'route' => 'users.create',
                ],
            ],
        ],
        [
            'icon' => 'bi-heart-pulse',
            'label' => 'Blood Requests',
            'route' => '#',
            'badge' => '',
            'badge_color' => 'danger',
            'submenu' => [
                [
                    'icon' => 'bi-list-check',
                    'label' => 'All Requests',
                    'route' => 'blood-requests.index',
                ],
                [
                    'icon' => 'bi-plus-circle',
                    'label' => 'Add New Request',
                    'route' => 'blood-requests.create',
                ],
            ],
        ],
        [
            'icon' => 'bi-person-vcard',
            'label' => 'Donor Management',
            'route' => '#',
            'badge' => '',
            'badge_color' => 'info',
            'submenu' => [
                [
                    'icon' => 'bi-clock-history',
                    'label' => 'Donor Requests',
                    'route' => 'donar.requests',
                ],
                [
                    'icon' => 'bi-people',
                    'label' => 'All Donors',
                    'route' => 'donar.index',
                ],
                [
                    'icon' => 'bi-person-plus',
                    'label' => 'Create Donor',
                    'route' => 'donar.create',
                ],
            ],
        ],
        [
            'icon' => 'bi-droplet',
            'label' => 'Donations',
            'route' => '#',
            'badge' => '',
            'badge_color' => 'success',
            'submenu' => [
                [
                    'icon' => 'bi-list-check',
                    'label' => 'All Donations',
                    'route' => 'donations.index',
                ],
            ],
        ],
        [
            'type' => 'divider',
        ],
        [
            'icon' => 'bi-bell',
            'label' => 'Reminders',
            'route' => '#',
            'submenu' => [
                [
                    'icon' => 'bi-send',
                    'label' => 'Send Now',
                    'route' => 'reminders.send',
                ],
                [
                    'icon' => 'bi-calendar',
                    'label' => 'Scheduled',
                    'route' => 'reminders.scheduled.index',
                ],
                [
                    'icon' => 'bi-clock-history',
                    'label' => 'History',
                    'route' => 'reminders.sent.index',
                ],
                [
                    'icon' => 'bi-tags',
                    'label' => 'Reminder Categories',
                    'route' => 'genarel.reminder-categories.index',
                ],
                [
                    'icon' => 'bi-plus-circle',
                    'label' => 'Create Reminder Category',
                    'route' => 'genarel.reminder-categories.create',
                ],
            ],
        ],
        [
            'icon' => 'bi-geo-alt',
            'label' => 'Location Management',
            'route' => '#',
            'submenu' => [
                [
                    'icon' => 'bi-map',
                    'label' => 'All Zilas',
                    'route' => 'locations.zilas',
                ],
                [
                    'icon' => 'bi-plus-circle',
                    'label' => 'Add New Zila',
                    'route' => 'locations.create-zila',
                ],
                [
                    'icon' => 'bi-geo-alt-fill',
                    'label' => 'All Upazilas',
                    'route' => 'locations.upazilas',
                ],
                [
                    'icon' => 'bi-plus-circle',
                    'label' => 'Add New Upazila',
                    'route' => 'locations.create-upazila',
                ],
            ],
        ],
        [
            'icon' => 'bi-images',
            'label' => 'Hero Slider',
            'route' => '#',
            'submenu' => [
                [
                    'icon' => 'bi-list-check',
                    'label' => 'All Sliders',
                    'route' => 'hero-sliders.index',
                ],
                [
                    'icon' => 'bi-plus-circle',
                    'label' => 'Add New Slider',
                    'route' => 'hero-sliders.create',
                ],
            ],
        ],
        [
            'icon' => 'bi-telephone',
            'label' => 'Emergency Contacts',
            'route' => '#',
            'submenu' => [
                [
                    'icon' => 'bi-list-check',
                    'label' => 'All Emergency Contacts',
                    'route' => 'emergencies.index',
                ],
                [
                    'icon' => 'bi-plus-circle',
                    'label' => 'Add New Emergency Contact',
                    'route' => 'emergencies.create',
                ],
            ],
        ],
        [
            'type' => 'divider',
        ],
        [
            'icon' => 'bi-building',
            'label' => 'Organization',
            'route' => '#',
            'submenu' => [
                [
                    'icon' => 'bi-list-check',
                    'label' => 'All Organizations',
                    'route' => 'organizations.index',
                ],
                [
                    'icon' => 'bi-plus-circle',
                    'label' => 'Create Organization',
                    'route' => 'organizations.create',
                ],
            ],
        ],
        [
            'icon' => 'bi-phone',
            'label' => 'App Versions',
            'route' => '#',
            'submenu' => [
                [
                    'icon' => 'bi-list-check',
                    'label' => 'All Versions',
                    'route' => 'app-versions.index',
                ],
                [
                    'icon' => 'bi-cloud-arrow-up',
                    'label' => 'Upload New Version',
                    'route' => 'app-versions.create',
                ],
            ],
        ]
    ],
];
