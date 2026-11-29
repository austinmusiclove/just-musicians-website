<!-- Logged in Menu -->
<span class="relative font-sun-motter text-18 items-center gap-2 group hidden lg:flex" data-testid="header-account-menu" x-show="loggedIn" x-cloak>
    <a href="#" rel="nofollow">My Account</a>
    <img src="<?php echo get_template_directory_uri() . '/lib/images/icons/caret-down.svg'; ?>" alt="" width="9" height="14" />
    <span class="absolute top-0 left-0 -translate-x-3/4 -translate-y-1/2 bg-red text-white text-12 w-4 h-4 p-[.6rem] flex items-center justify-center rounded-full"
        x-show="get_total_notification_count(notifications) > 0" x-cloak
        x-text="get_total_notification_count(notifications) ?? 0"
    ></span>

    <!-- Dropdown menu -->
    <div class="absolute top-full w-56 left-0 px-4 py-4 bg-white hidden font-regular font-sans text-16 group-hover:flex flex-col shadow-md rounded-sm z-10">

        <span class="px-2 py-1 mt-1 text-13 font-bold text-black/40 uppercase tracking-wider pointer-events-none select-none">For Musicians</span>
        <a class="px-2 py-1.5 flex items-center gap-2 rounded-sm hover:bg-yellow-light/50" href="<?php echo site_url('/listings/'); ?>" rel="nofollow">
            <img class="w-4" src="<?php echo get_template_directory_uri() . '/lib/images/icons/icon-bands.svg'; ?>" />
            My Listings
        </a>
        <a class="relative px-2 py-1.5 flex items-center gap-2 rounded-sm hover:bg-yellow-light/50" href="<?php echo site_url('/my-gigs/'); ?>" rel="nofollow">
            <img class="w-4" src="<?php echo get_template_directory_uri() . '/lib/images/icons/calendar.svg'; ?>" />
            <span class="absolute top-0 left-0 -translate-x-1/4 -translate-y-1/4 bg-red text-white text-12 w-4 h-4 p-[.6rem] flex items-center justify-center rounded-full"
                x-show="get_gig_notification_count(notifications) > 0" x-cloak
                x-text="get_gig_notification_count(notifications) ?? 0"
            ></span>
            My Gigs
        </a>
        <a class="px-2 py-1.5 flex items-start gap-2 rounded-sm hover:bg-yellow-light/50" href="<?php echo site_url('/submitted-applications/'); ?>" rel="nofollow">
            <img class="w-4" src="<?php echo get_template_directory_uri() . '/lib/images/icons/clipboard.svg'; ?>" />
            Submitted Applications
        </a>

        <hr class="my-2 border-black/10" />
        <span class="px-2 py-1 mt-1 text-13 font-bold text-black/40 uppercase tracking-wider pointer-events-none select-none">For Buyers</span>
        <a class="px-2 py-1.5 flex items-center gap-2 rounded-sm hover:bg-yellow-light/50" href="<?php echo site_url('/collections/'); ?>" rel="nofollow">
            <img class="h-4" src="<?php echo get_template_directory_uri() . '/lib/images/icons/album-collection-solid.svg'; ?>" />
            Collections
        </a>
        <a class="relative px-2 py-1.5 flex items-center gap-2 rounded-sm hover:bg-yellow-light/50" href="<?php echo site_url('/my-events/'); ?>" rel="nofollow">
            <img class="w-4" src="<?php echo get_template_directory_uri() . '/lib/images/icons/calendar.svg'; ?>" />
            <span class="absolute top-0 left-0 -translate-x-1/4 -translate-y-1/4 bg-red text-white text-12 w-4 h-4 p-[.6rem] flex items-center justify-center rounded-full"
                x-show="get_event_notification_count(notifications) > 0" x-cloak
                x-text="get_event_notification_count(notifications) ?? 0"
            ></span>
            My Events
        </a>
        <!-- <a class="px-2 py-1.5 flex items-center gap-2 rounded-sm hover:bg-yellow-light/50" href="#" rel="nofollow">My Venues</a> -->
        <a class="relative px-2 py-1.5 flex items-center gap-2 rounded-sm hover:bg-yellow-light/50" href="<?php echo site_url('/applications/'); ?>" rel="nofollow">
            <img class="w-4" src="<?php echo get_template_directory_uri() . '/lib/images/icons/clipboard.svg'; ?>" />
            <span class="absolute top-0 left-0 -translate-x-1/4 -translate-y-1/4 bg-red text-white text-12 w-4 h-4 p-[.6rem] flex items-center justify-center rounded-full"
                x-show="get_notification_count(notifications, 'new_applicant') > 0" x-cloak
                x-text="get_notification_count(notifications, 'new_applicant') ?? 0"
            ></span>
            Applications
        </a>

        <?php if (!current_user_can('hm_buyer_pro') && !current_user_can('hm_buyer_pro_lifetime')) { ?>
        <a class="px-2 py-1.5 flex items-center gap-2 rounded-sm hover:bg-yellow-light/50" href="<?php echo site_url('/pricing/'); ?>" rel="nofollow">
            <img class="w-4" src="<?php echo get_template_directory_uri() . '/lib/images/icons/bolt.svg'; ?>" />
            Upgrade
        </a>
        <?php } ?>

        <hr class="my-2 border-black/10" />
        <a class="relative px-2 py-1.5 flex items-center gap-2 rounded-sm hover:bg-yellow-light/50" href="<?php echo site_url('/account/'); ?>" rel="nofollow">
            <img class="w-4" src="<?php echo get_template_directory_uri() . '/lib/images/icons/contact-info.svg'; ?>" />
            <span class="absolute top-0 left-0 -translate-x-1/4 -translate-y-1/4 bg-red text-white text-12 w-4 h-4 p-[.6rem] flex items-center justify-center rounded-full"
                x-show="get_notification_count(notifications, 'account') > 0" x-cloak
                x-text="get_notification_count(notifications, 'account') ?? 0"
            ></span>
            Account
        </a>
        <a class="px-2 py-1.5 flex items-center gap-2 rounded-sm hover:bg-yellow-light/50" href="<?php echo site_url('/subscriptions/'); ?>" rel="nofollow">
            <img class="h-4" src="<?php echo get_template_directory_uri() . '/lib/images/icons/money-bill.svg'; ?>" />
            Subscriptions
        </a>
        <a class="relative px-2 py-1.5 flex items-center gap-2 rounded-sm hover:bg-yellow-light/50" href="<?php echo site_url('/messages/'); ?>" rel="nofollow">
            <img class="w-4" src="<?php echo get_template_directory_uri() . '/lib/images/icons/speech-bubble.svg'; ?>" />
            <span class="absolute top-0 left-0 -translate-x-1/4 -translate-y-1/4 bg-red text-white text-12 w-4 h-4 p-[.6rem] flex items-center justify-center rounded-full"
                x-show="get_notification_count(notifications, 'unread_convo') > 0" x-cloak
                x-text="get_notification_count(notifications, 'unread_convo') ?? 0"
            ></span>
            Messages
        </a>
        <a class="px-2 py-1.5 flex items-center gap-2 rounded-sm hover:bg-yellow-light/50" href="<?php echo esc_url( admin_url( 'admin-post.php?action=secure_theme_logout' ) ); ?>" data-testid="desktop-logout-link" rel="nofollow">
            <img class="w-4" src="<?php echo get_template_directory_uri() . '/lib/images/icons/log-out.svg'; ?>" />
            Log Out
        </a>
    </div>
</span>
