<?php
$post_id            = $args['post_id'];
$heading            = $args['heading'];
$description        = $args['description'] ?? '';
$recommendations    = get_post_meta($post_id, 'recommendations', true);
$recommendation_ids = !empty($recommendations) ? $recommendations : [];
?>

<?php if ( count($recommendation_ids) > 0) { ?>
<section class="container article-body py-16"
    x-data="Object.assign(youTubeIframeContainerData(), mediaModalData())"
    x-on:init-youtube-player="_initPlayer($event.detail.playerId, $event.detail.videoData);"
    x-on:clear-all-youtube-players="_clearAllPlayers()"
    x-on:pause-all-youtube-players="_pauseAllPlayers()"
    x-on:pause-youtube-player="_pausePlayerById($event.detail.playerId)"
    x-on:play-youtube-player="_playPlayer($event.detail.playerId)"
    x-on:mute-youtube-players="_toggleMute()"
    x-init="_setupVisibilityListener()">

    <h2 class="mb-8"><?php echo esc_html( $heading ); ?></h2>

    <?php if ( ! empty( $description ) ) { ?>
        <div class="mb-8">
            <p><?php echo $description; ?></p>
        </div>
    <?php } ?>

    <div class="flex flex-col gap-8">

    <?php $rec_number = 0; foreach ( $recommendation_ids as $rec_id ) {
        $rec_listing = get_post_meta($rec_id, 'listing', true);
        $rec_title   = $rec_listing ? get_post_meta($rec_listing, 'name', true) : '';
        $rec_img_id  = get_field('image', $rec_id);
        $rec_img_url = wp_get_attachment_image_url($rec_img_id, 'medium-small');
        $rec_youtube_video_ids  = get_field('youtube_videos', $rec_listing);
        $rec_youtube_video_data = get_youtube_video_data($rec_youtube_video_ids ?: []);
        $rec_copy    = get_post_meta($rec_id, 'copy', true);
        if ( empty( $rec_copy ) || empty( $rec_title) ) { continue; }
        $rec_number++;

        get_template_part('template-parts/cards/featured-listing-card', '', [
            'number'             => $rec_number,
            'post_id'            => $rec_listing,
            'name'               => $rec_title,
            'thumbnail_url'      => $rec_img_url,
            'youtube_video_data' => $rec_youtube_video_data,
            'copy'               => $rec_copy,
            'has_thumbnail'      => ! empty( $rec_img_id ),
        ]);
    } ?>
    </div>

    <?php get_template_part('template-parts/media-sliders/modal-media-slider', '', []); ?>

</section>
<?php } ?>
