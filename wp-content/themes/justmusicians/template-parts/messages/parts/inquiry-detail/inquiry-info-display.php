<!-- Deprecated -->
<!-- Heading and edit button -->
<div class="flex flex-row justify-between items-start">
    <h2 class="mb-8 font-bold text-20" x-text="inquiry.subject"></h2>
    <img class="h-4 opacity-50 hover:opacity-100" src="<?php echo get_template_directory_uri() . '/lib/images/icons/pencil-solid.svg'; ?>" x-on:click="editInquiryMode = true" alt="" />
</div>

<!-- Date -->
<div class="flex items-center gap-1 pb-4">
    <img style="height: 1rem" src="<?php echo get_template_directory_uri() . '/lib/images/icons/calendar.svg'; ?>" alt="" />
    <span class="text-16 whitespace-nowrap overflow-hidden text-ellipsis block" x-text="_showDate(inquiry)" ></span>
</div>

<!-- Time -->
<div class="flex items-center gap-1 pb-4">
    <img style="height: 1rem" src="<?php echo get_template_directory_uri() . '/lib/images/icons/clock.svg'; ?>" alt="" />
    <span class="text-16 whitespace-nowrap overflow-hidden text-ellipsis block" x-text="_showTime(inquiry)" ></span>
</div>

<!-- Location -->
<div class="flex items-center gap-1 pb-4">
    <img style="height: 1rem" src="<?php echo get_template_directory_uri() . '/lib/images/icons/location-2.svg'; ?>" alt="" />
    <span class="text-16 whitespace-nowrap overflow-hidden text-ellipsis block" x-text="inquiry.location"></span>
</div>

<!-- Budget -->
<div class="flex items-center gap-1 pb-4">
    <img style="height: 1rem" src="<?php echo get_template_directory_uri() . '/lib/images/icons/money-bill.svg'; ?>" alt="" />
    <span class="text-16 whitespace-nowrap overflow-hidden text-ellipsis block" x-text="_showBudget(inquiry)"></span>
</div>

<!-- Divider -->
<div class="border-t border-black/20 "></div>

<!-- Genres -->
<template x-if="inquiry.genres && inquiry.genres.length > 0">
    <div class="py-4">
        <h3 class="my-2 font-bold text-16">Genres</h3>
        <div class="flex flex-wrap items-center gap-1">
            <template x-for="genre in inquiry.genres">
                <span class="bg-yellow-light cursor-pointer hover:bg-yellow px-2 py-0.5 rounded-full font-bold text-12" x-text="genre"></span>
            </template>
        </div>
    </div>
</template>

<!-- Details -->
<template x-if="inquiry.details && inquiry.details != ''">
    <div class="py-4">
        <h3 class="my-2 font-bold text-16">Details</h3>
        <p class="text-16" x-html="inquiry.details"></p>
    </div>
</template>
