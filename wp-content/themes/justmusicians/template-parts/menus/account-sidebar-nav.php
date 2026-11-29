<div class="bg-white font-regular font-sans text-16 flex flex-col -ml-2">

<?php
$current_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$is_my_events = $current_path === '/my-events/' || $current_path === '/event-form/' || preg_match('#^/event/#', $current_path);
$is_applications = $current_path === '/applications/' || $current_path === '/application-form/' || preg_match('#^/application/#', $current_path);
?>

    <hr class="my-2 border-black/10" />
    <span class="px-2 py-1 mt-1 text-13 font-bold text-black/40 uppercase tracking-wider pointer-events-none select-none" x-text="showSidebar ? 'For Musicians' : 'M'"></span>
    <a class="px-2 py-1.5 flex items-center gap-2 rounded-sm hover:bg-yellow-light/50 opacity-80 hover:opacity-100<?php echo $current_path === '/listings/' ? ' bg-yellow-light/50' : ''; ?>" href="<?php echo site_url('/listings/'); ?>" rel="nofollow">
        <img class="w-4" src="<?php echo get_template_directory_uri() . '/lib/images/icons/icon-bands.svg'; ?>" />
        <span class="inline-block pr-6" x-show="showSidebar" x-transition x-cloak>My Listings</span>
    </a>
    <a class="relative px-2 py-1.5 flex items-center gap-2 rounded-sm hover:bg-yellow-light/50 opacity-80 hover:opacity-100<?php echo $current_path === '/my-gigs/' ? ' bg-yellow-light/50' : ''; ?>" href="<?php echo site_url('/my-gigs/'); ?>" rel="nofollow">
        <img class="w-4" src="<?php echo get_template_directory_uri() . '/lib/images/icons/calendar.svg'; ?>" />
        <span class="absolute top-0 left-0 -translate-x-1/4 -translate-y-1/4 bg-red text-white text-12 w-4 h-4 p-[.6rem] flex items-center justify-center rounded-full"
            x-show="get_gig_notification_count(notifications) > 0" x-cloak
            x-text="get_gig_notification_count(notifications) ?? 0"
        ></span>
        <span class="inline-block pr-6" x-show="showSidebar" x-transition x-cloak>My Gigs</span>
    </a>
    <a class="px-2 py-1.5 flex items-center gap-2 rounded-sm hover:bg-yellow-light/50 opacity-80 hover:opacity-100<?php echo $current_path === '/submitted-applications/' ? ' bg-yellow-light/50' : ''; ?>" href="<?php echo site_url('/submitted-applications/'); ?>" rel="nofollow">
        <img class="w-4" src="<?php echo get_template_directory_uri() . '/lib/images/icons/clipboard.svg'; ?>" />
        <span class="inline-block pr-6" x-show="showSidebar" x-transition x-cloak>Submitted Applications</span>
    </a>

    <hr class="my-2 border-black/10" />
    <span class="px-2 py-1 mt-1 text-13 font-bold text-black/40 uppercase tracking-wider pointer-events-none select-none" x-text="showSidebar ? 'For Buyers' : 'B'"></span>
    <a class="px-2 py-1.5 flex items-center gap-2 rounded-sm hover:bg-yellow-light/50 opacity-80 hover:opacity-100<?php echo $current_path === '/collections/' ? ' bg-yellow-light/50' : ''; ?>" href="<?php echo site_url('/collections/'); ?>" rel="nofollow">
        <img class="h-4" src="<?php echo get_template_directory_uri() . '/lib/images/icons/album-collection-solid.svg'; ?>" />
        <span class="inline-block pr-6" x-show="showSidebar" x-transition x-cloak>Collections</span>
    </a>
    <a class="relative px-2 py-1.5 flex items-center gap-2 rounded-sm hover:bg-yellow-light/50 opacity-80 hover:opacity-100<?php echo $is_my_events ? ' bg-yellow-light/50' : ''; ?>" href="<?php echo site_url('/my-events/'); ?>" rel="nofollow">
        <img class="w-4" src="<?php echo get_template_directory_uri() . '/lib/images/icons/calendar.svg'; ?>" />
        <span class="absolute top-0 left-0 -translate-x-1/4 -translate-y-1/4 bg-red text-white text-12 w-4 h-4 p-[.6rem] flex items-center justify-center rounded-full"
            x-show="get_event_notification_count(notifications) > 0" x-cloak
            x-text="get_event_notification_count(notifications) ?? 0"
        ></span>
        <span class="inline-block pr-6" x-show="showSidebar" x-transition x-cloak>My Events</span>
    </a>
    <!-- <a class="px-2 py-1.5 flex items-center gap-2 rounded-sm hover:bg-yellow-light/50 opacity-80 hover:opacity-100" href="#" rel="nofollow"> -->
    <!--     <span class="inline-block pr-6" x-show="showSidebar" x-transition x-cloak>My Venues</span> -->
    <!-- </a> -->
    <a class="relative px-2 py-1.5 flex items-center gap-2 rounded-sm hover:bg-yellow-light/50 opacity-80 hover:opacity-100<?php echo $is_applications ? ' bg-yellow-light/50' : ''; ?>" href="<?php echo site_url('/applications/'); ?>" rel="nofollow">
        <img class="w-4" src="<?php echo get_template_directory_uri() . '/lib/images/icons/clipboard.svg'; ?>" />
        <span class="absolute top-0 left-0 -translate-x-1/4 -translate-y-1/4 bg-red text-white text-12 w-4 h-4 p-[.6rem] flex items-center justify-center rounded-full"
            x-show="get_notification_count(notifications, 'new_applicant') > 0" x-cloak
            x-text="get_notification_count(notifications, 'new_applicant') ?? 0"
        ></span>
        <span class="inline-block pr-6" x-show="showSidebar" x-transition x-cloak>Applications</span>
    </a>

    <?php if (!current_user_can('hm_buyer_pro') && !current_user_can('hm_buyer_pro_lifetime')) { ?>
    <a class="px-2 py-1.5 flex items-center gap-2 rounded-sm hover:bg-yellow-light/50 opacity-80 hover:opacity-100" href="<?php echo site_url('/pricing/'); ?>" rel="nofollow">
        <img class="w-4" src="<?php echo get_template_directory_uri() . '/lib/images/icons/bolt.svg'; ?>" />
        <span class="inline-block pr-6" x-show="showSidebar" x-transition x-cloak>Upgrade</span>
    </a>
    <?php } ?>

    <hr class="my-2 border-black/10" />
    <a class="relative px-2 py-1.5 flex items-center gap-2 rounded-sm hover:bg-yellow-light/50 opacity-80 hover:opacity-100<?php echo $current_path === '/account/' ? ' bg-yellow-light/50' : ''; ?>" href="<?php echo site_url('/account/'); ?>" rel="nofollow">
        <img class="w-4" src="<?php echo get_template_directory_uri() . '/lib/images/icons/contact-info.svg'; ?>" />
        <span class="absolute top-0 left-0 -translate-x-1/4 -translate-y-1/4 bg-red text-white text-12 w-4 h-4 p-[.6rem] flex items-center justify-center rounded-full"
            x-show="get_notification_count(notifications, 'account') > 0" x-cloak
            x-text="get_notification_count(notifications, 'account') ?? 0"
        ></span>
        <span class="inline-block pr-6" x-show="showSidebar" x-transition x-cloak>Account</span>
    </a>
    <a class="px-2 py-1.5 flex items-center gap-2 rounded-sm hover:bg-yellow-light/50 opacity-80 hover:opacity-100<?php echo $current_path === '/subscriptions/' ? ' bg-yellow-light/50' : ''; ?>" href="<?php echo site_url('/subscriptions/'); ?>" rel="nofollow">
        <img class="w-4" src="<?php echo get_template_directory_uri() . '/lib/images/icons/money-bill.svg'; ?>" />
        <span class="inline-block pr-6" x-show="showSidebar" x-transition x-cloak>Subscriptions</span>
    </a>
    <a class="relative px-2 py-1.5 flex items-center gap-2 rounded-sm hover:bg-yellow-light/50 opacity-80 hover:opacity-100<?php echo $current_path === '/messages/' ? ' bg-yellow-light/50' : ''; ?>" href="<?php echo site_url('/messages/'); ?>" rel="nofollow">
        <img class="w-4" src="<?php echo get_template_directory_uri() . '/lib/images/icons/speech-bubble.svg'; ?>" />
        <span class="absolute top-0 left-0 -translate-x-1/4 -translate-y-1/4 bg-red text-white text-12 w-4 h-4 p-[.6rem] flex items-center justify-center rounded-full"
            x-show="get_notification_count(notifications, 'unread_convo') > 0" x-cloak
            x-text="get_notification_count(notifications, 'unread_convo') ?? 0"
        ></span>
        <span class="inline-block pr-6" x-show="showSidebar" x-transition x-cloak>Messages</span>
    </a>
    <a class="px-2 py-1.5 flex items-center gap-2 rounded-sm hover:bg-yellow-light/50 opacity-80 hover:opacity-100" href="<?php echo esc_url( admin_url( 'admin-post.php?action=secure_theme_logout' ) ); ?>" rel="nofollow">
        <img class="w-4" src="<?php echo get_template_directory_uri() . '/lib/images/icons/log-out.svg'; ?>" />
        <span class="inline-block pr-6" x-show="showSidebar" x-transition x-cloak>Log Out</span>
    </a>

</div>
