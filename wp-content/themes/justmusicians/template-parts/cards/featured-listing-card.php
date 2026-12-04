<?php
$number             = $args['number'];
$post_id            = $args['post_id'];
$name               = $args['name'];
$thumbnail_url      = $args['thumbnail_url'];
$youtube_video_data = $args['youtube_video_data'] ?? [];
$copy               = $args['copy'];
$has_thumbnail      = $args['has_thumbnail'] ?? ! empty( $thumbnail_url );
?>

<div class="flex flex-col">

    <h3>
        <?php echo esc_html( "$number. $name" ); ?>
    </h3>

    <div class="flow-root">
        <?php if ( $has_thumbnail ) { ?>
            <div class="w-full mb-6 md:mb-0 md:float-right md:ml-8 md:w-1/3 [&>div]:!w-full">
                <?php get_template_part('template-parts/cards/card-components/media-modal-thumbnail', '', [
                    'post_id'            => $post_id,
                    'name'               => $name,
                    'lazyload_thumbnail' => true,
                    'thumbnail_url'      => $thumbnail_url,
                    'youtube_video_data' => $youtube_video_data,
                ]); ?>
            </div>
        <?php } ?>
        <?php if ( ! empty( $copy ) ) { ?>
            <p class="whitespace-pre-wrap"><?php echo wp_kses_post( $copy ); ?></p>
        <?php } ?>
    </div>

</div>
