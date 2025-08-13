# YouTube Channel Feed Bootstrap

## Description

The YouTube Channel Feed Bootstrap plugin displays YouTube videos from a specified channel or playlist using Bootstrap cards. It integrates with the YouTube Data API to fetch video data, supports AJAX-powered "Load More" functionality, and features a lightbox modal for viewing videos directly on your site. This plugin provides an easy and elegant way to showcase YouTube content on your WordPress website.

## Features

- Integration with YouTube Data API v3 for fetching videos
- Supports displaying videos from a YouTube channel or playlist
- Shortcode attributes to override default settings per instance
- Displays video title, description, and published date
- Lightbox modal for playing videos without leaving the page
- AJAX "Load More" functionality to load additional videos dynamically
- Built with Bootstrap 5 for responsive and modern card layouts
- Automatically skips deleted or private videos to avoid broken content

## Installation

1. Upload the `youtube-channel-feed-bootstrap` plugin folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Navigate to the plugin settings page and enter your YouTube Data API key.
4. Configure any additional settings as needed.

## Usage

Add the shortcode `[youtube_channel_feed]` to any post, page, or widget area to display the YouTube feed. Use the plugin settings page to set default channel or playlist IDs and other options.

## Shortcode Attributes

- `type` (string): Specify the source type. Accepts `channel` or `playlist`. Defaults to the plugin setting.
- `id` (string): The ID of the YouTube channel or playlist to display. Overrides the plugin default.

Examples:

```
[youtube_channel_feed type="channel" id="YOUR_CHANNEL_ID"]

[youtube_channel_feed type="playlist" id="YOUR_PLAYLIST_ID"]
```

## Changelog

### 1.1
- Added YouTube Data API integration
- Introduced lightbox modal for video playback
- Implemented AJAX "Load More" button for loading more videos
- Added shortcode attributes for `type` and `id` overrides
- Improved error handling for API requests and video loading

### 1.0
- Initial release with basic Bootstrap card layout for YouTube channel videos

## License

This plugin is licensed under the GNU General Public License v2 or later (GPLv2+). You are free to use, modify, and distribute it under the terms of this license.
