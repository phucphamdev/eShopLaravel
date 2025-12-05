<?php $current_url = current_url(); ?>
<main>
    <h4 class="border-bottom section-title">
        <?= label('my_account', 'My Account') ?></h4>
    <ul class="list-unstyled">
        <a href="<?= base_url('my-account') ?>">
            <li class="dashboard <?= ($current_url == base_url('my-account')) ? 'myaccount-navigation-link-selected' : '' ?>">
                <i class="ionicon-person-circle-outline me-2"></i><?= label('account_detail', 'Profile') ?>
            </li>
        </a>
        <a href="<?= base_url('my-account/orders') ?>">
            <li class="<?= ($current_url == base_url('my-account/orders')) ? 'myaccount-navigation-link-selected' : '' ?>">
                <i class="ionicon-receipt-outline me-2"></i><?= label('orders', 'Orders') ?>
            </li>
        </a>
        <a href="<?= base_url('my-account/notifications') ?>">
            <li class="<?= ($current_url == base_url('my-account/notifications')) ? 'myaccount-navigation-link-selected' : '' ?>">
                <i class="ionicon-notifications-outline me-2"></i><?= label('notification', 'Notifications') ?>
            </li>
        </a>
        <a href="<?= base_url('my-account/manage-address') ?>">
            <li class="<?= ($current_url == base_url('my-account/manage-address')) ? 'myaccount-navigation-link-selected' : '' ?>">
                <i class="ionicon-location-outline me-2"></i><?= label('address', 'Addresses') ?>
            </li>
        </a>
        <a href="<?= base_url('my-account/chat') ?>">
            <li class="<?= ($current_url == base_url('my-account/chat')) ? 'myaccount-navigation-link-selected' : '' ?>">
                <i class="ionicon-chatbubble-outline me-2"></i><?= label('chat', 'Chat') ?>
            </li>
        </a>
        <a href="<?= base_url('my-account/favorites') ?>">
            <li class="<?= ($current_url == base_url('my-account/favorites')) ? 'myaccount-navigation-link-selected' : '' ?>">
                <i class="ionicon-heart-outline-2 me-2"></i><?= label('wishlist', 'Wishlist') ?>
            </li>
        </a>
        <a href="<?= base_url('my-account/transactions') ?>">
            <li class="<?= ($current_url == base_url('my-account/transactions')) ? 'myaccount-navigation-link-selected' : '' ?>">
                <i class="ionicon-map-outline me-2"></i><?= label('transactions', 'Transactions') ?>
            </li>
        </a>
        <a href="<?= base_url('my-account/tickets') ?>">
            <li class="<?= ($current_url == base_url('my-account/tickets')) ? 'myaccount-navigation-link-selected' : '' ?>">
                <i class="ionicon-headset-outline me-2"></i><?= label('customer_support', 'Customer Support') ?>
            </li>
        </a>
        <a href="<?= base_url('my-account/refer_and_earn') ?>">
            <li class="<?= ($current_url == base_url('my-account/refer_and_earn')) ? 'myaccount-navigation-link-selected' : '' ?>">
                <i class="ionicon-cash-outline me-2"></i><?= label('refer_and_earn', 'Refer and earn') ?>
            </li>
        </a>
        <a href="<?= base_url('my-account/wallet') ?>">
            <li class="<?= ($current_url == base_url('my-account/wallet')) ? 'myaccount-navigation-link-selected' : '' ?>">
                <i class="ionicon-wallet-outline me-2"></i><?= label('wallet', 'wallet') ?>
            </li>
        </a>
        <a href="<?= base_url('my-account/delete_user') ?>">
            <li class="<?= ($current_url == base_url('my-account/delete_user')) ? 'myaccount-navigation-link-selected' : '' ?>">
                <i class="ionicon-trash-outline me-2"></i><?= label('delete_account', 'Delete Account') ?>
            </li>
        </a>
        <a href="#" class="logout-link">
            <li class="<?= ($current_url == base_url('login/logout')) ? 'myaccount-navigation-link-selected' : '' ?>">
                <i class="ionicon-log-out-outline me-2"></i><?= label('logout', 'Logout') ?>
            </li>
        </a>
    </ul>
</main>