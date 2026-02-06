<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<div class="leagues-panel">

    <!-- Logo -->
    <div id="logo" style="text-align: center;">
        <img src="/resources/images/icon.png"
             alt="Logo"
             style="width:70px;height:70px;border-radius:50%;">
    </div>

    <h2 style="text-align: center;">DASHBOARD</h2>
<hr>
    <?php
                
$menu = [
    [
        'title' => 'Home',
        'icon'  => 'fa-home',
        'items' => [
            ['name'=>'Dashboard', 'url'=>'/']
        ]
    ],

    [
        'title' => 'Users & Accounts',
        'icon'  => 'fa-users',
        'items' => [
            ['name'=>'Admin Users', 'url'=>'/users'],
            ['name'=>'KYC Verification', 'url'=>'/kyc'],
            ['name'=>'Suspended Accounts', 'url'=>'/users/suspended'],
        ]
    ],
    [
        'title' => 'Bets & Tickets',
        'icon'  => 'fa-ticket',
        'items' => [
            ['name'=>'All Bets', 'url'=>'/bets'],
            ['name'=>'Open Bets', 'url'=>'/bets/open'],
            ['name'=>'Settled Bets', 'url'=>'/bets/settled'],
        ]
    ],
    [
        'title' => 'Events & Markets',
        'icon'  => 'fa-futbol',
        'items' => [
            ['name'=>'Events', 'url'=>'/events'],
            ['name'=>'Markets', 'url'=>'/markets'],
            ['name'=>'Odds Management', 'url'=>'/odds'],
        ]
    ],
    [
        'title' => 'Finance & Payments',
        'icon'  => 'fa-wallet',
        'items' => [
            ['name'=>'Deposits', 'url'=>'/deposits'],
            ['name'=>'Withdrawals', 'url'=>'/withdrawals'],
            ['name'=>'Transactions', 'url'=>'/transactions'],
        ]
    ],
    [
        'title' => 'Risk Management',
        'icon'  => 'fa-shield-halved',
        'items' => [
            ['name'=>'Exposure', 'url'=>'/risk/exposure'],
            ['name'=>'Suspicious Bets', 'url'=>'/risk/suspicious'],
            ['name'=>'Bet Limits', 'url'=>'/risk/limits'],
        ]
    ],
    [
        'title' => 'Reports',
        'icon'  => 'fa-chart-line',
        'items' => [
            ['name'=>'Profit & Loss', 'url'=>'/reports/pnl'],
            ['name'=>'Turnover', 'url'=>'/reports/turnover'],
            ['name'=>'User Activity', 'url'=>'/reports/users'],
        ]
    ],
    [
        'title' => 'System Settings',
        'icon'  => 'fa-cogs',
        'items' => [
            ['name'=>'Admin Roles', 'url'=>'/settings/roles'],
            ['name'=>'Audit Logs', 'url'=>'/logs'],
            ['name'=>'Configuration', 'url'=>'/settings'],
        ]
    ],
    [
        'title' => 'My Account',
        'icon'  => 'fa-user',
        'items' => [
            ['name'=>'Change Theme', 'url'=>'/users/change_theme'],
            ['name'=>'Change Password', 'url'=>'/users/change_password'],
            ['name'=>'Logout', 'url'=>'/logout'],
        ]
    ],
];
                ?>

    <?php foreach ($menu as $section): ?>
    <div class="section">
        <div class="section-header collapsed">
            <span class="section-title">
                <i class="fa <?= $section['icon'] ?>"></i>
                <?= esc($section['title']) ?>
            </span>
            <i class="fa fa-chevron-down collapse-icon"></i>
        </div>
        <div class="section-content collapsed">
            <?php foreach ($section['items'] as $item): ?>
                <div class="country-item">
                    <a href="<?= base_url($item['url']) ?>" class="country-header">
                        <span class="country-name"><?= esc($item['name']) ?></span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endforeach; ?>


</div>


