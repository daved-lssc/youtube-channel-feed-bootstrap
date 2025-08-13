<?php
add_shortcode('youtube_channel_feed', 'ytcfb_render_feed_api');

function ytcfb_render_feed_api($atts)
{
    $options = get_option('ytcfb_options');
    $api_key = $options['ytcfb_api_key'] ?? '';
    $max_videos = intval($options['ytcfb_max_videos'] ?? 4);
    $layout = $options['ytcfb_layout'] ?? 'grid';

    $atts = shortcode_atts(
        array(
            'type' => $options['ytcfb_feed_type'] ?? 'channel',
            'id' => $options['ytcfb_feed_id'] ?? '',
        ),
        $atts,
        'youtube_channel_feed'
    );

    $feed_type = $atts['type'];
    $feed_id = $atts['id'];

    if (empty($api_key) || empty($feed_id)) return '<p>Missing API key or feed ID.</p>';

    if ($feed_type === 'channel') {
        $channel_api = "https://www.googleapis.com/youtube/v3/channels?part=contentDetails&id={$feed_id}&key={$api_key}";
        $channel_data = json_decode(wp_remote_retrieve_body(wp_remote_get($channel_api)), true);
        if (empty($channel_data['items'][0]['contentDetails']['relatedPlaylists']['uploads'])) return '<p>Invalid channel ID or API key.</p>';
        $playlist_id = $channel_data['items'][0]['contentDetails']['relatedPlaylists']['uploads'];
    } else {
        $playlist_id = $feed_id;
    }

    $videos_api = "https://www.googleapis.com/youtube/v3/playlistItems?part=snippet&playlistId={$playlist_id}&maxResults={$max_videos}&key={$api_key}";
    $videos_data = json_decode(wp_remote_retrieve_body(wp_remote_get($videos_api)), true);

    if (empty($videos_data['items'])) return '<p>No videos found or invalid API key.</p>';

    ob_start();
    echo '<div class="container my-4">';
    echo $layout === 'grid' ? '<div class="row row-cols-1 row-cols-md-3 g-4">' : '<ul class="list-group">';

    foreach ($videos_data['items'] as $video) {
        $snippet = $video['snippet'];
        if (isset($snippet['title']) && in_array(strtolower($snippet['title']), ['deleted video', 'private video'])) {
            continue;
        }
        $title = esc_html($snippet['title']);
        $description = esc_html(wp_trim_words($snippet['description'], 30));
        $video_id = $snippet['resourceId']['videoId'];

        $thumbnail = '';
        if (isset($snippet['thumbnails']) && is_array($snippet['thumbnails'])) {
            if (isset($snippet['thumbnails']['high']['url'])) {
                $thumbnail = esc_url($snippet['thumbnails']['high']['url']);
            } elseif (isset($snippet['thumbnails']['medium']['url'])) {
                $thumbnail = esc_url($snippet['thumbnails']['medium']['url']);
            } elseif (isset($snippet['thumbnails']['default']['url'])) {
                $thumbnail = esc_url($snippet['thumbnails']['default']['url']);
            }
        }

        $pub_date = date('F j, Y', strtotime($snippet['publishedAt']));

        if ($layout === 'grid') {
            echo '<div class="col">';
            echo "<div class='card h-100'><a href='#' data-bs-toggle='modal' data-bs-target='#ytModal{$video_id}'>";
            echo "<div class='ytcfb-thumbnail-wrapper'>";
            echo "<div class='ytcfb-play-icon'><svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'><path d='M8 5v14l11-7z'/></svg></div>";
            echo "<img src='{$thumbnail}' class='card-img-top' alt='{$title}' loading='lazy'/></a></div>";
            echo "<div class='card-body'><h2 class='card-title h6'><a href='#' data-bs-toggle='modal' data-bs-target='#ytModal{$video_id}'>{$title}</a></h2>";
            echo "<p class='card-subtitle fw-bold mb-4'><small class='text-muted'>Published on {$pub_date}</small></p>";
            echo "</div></div></div>";
            echo "<div class='modal fade' id='ytModal{$video_id}' tabindex='-1'>";
            echo "<div class='modal-dialog modal-lg modal-dialog-centered'>";
            echo "<div class='modal-content position-relative'>";
            echo "<div class='ytcfb-modal-backdrop-close' data-bs-dismiss='modal' aria-label='Close'>&times;</div>";
            echo "<div class='modal-body p-0'>";
            echo "<div class='ratio ratio-16x9'><iframe src='https://www.youtube.com/embed/{$video_id}' frameborder='0' allowfullscreen></iframe></div>";
            echo "</div></div></div></div>";
        } else {
            echo "<li class='list-group-item'>";
            echo "<strong>{$title}</strong><br><small class='text-muted'>Published on {$pub_date}</small>";
            echo "<p>{$description}</p>";
            echo "<a href='#' data-bs-toggle='modal' data-bs-target='#ytModal{$video_id}'>Watch</a>";
            echo "</li>";
            echo "<div class='modal fade' id='ytModal{$video_id}' tabindex='-1'>";
            echo "<div class='modal-dialog modal-lg modal-dialog-centered'>";
            echo "<div class='modal-content position-relative'>";
            echo "<div class='ytcfb-modal-backdrop-close' data-bs-dismiss='modal' aria-label='Close'>&times;</div>";
            echo "<div class='modal-body p-0'>";
            echo "<div class='ratio ratio-16x9'><iframe src='https://www.youtube.com/embed/{$video_id}' frameborder='0' allowfullscreen></iframe></div>";
            echo "</div></div></div></div>";
        }
    }

    echo $layout === 'grid' ? '</div>' : '</ul>';
    echo '</div>';

    return ob_get_clean();
}
