'use strict';
// Call the youtube api

// Is the api ready

(function () {
    var player;
    var videoId;
    var iframeId;
    var autoplay = 0;
    setTimeout(function () {
        jQuery("body").on("click", ".video-thumbnail-shortcode", function () {
            iframeId = this.dataset.yt_iframeid;
            videoId = this.dataset.videoid;
            autoplay = this.dataset.autoplay;
            player = new YT.Player('video_shortcode-modal', {
                height: '600',
                width: '700',
                videoId: videoId,
                playerVars: {
                    'rel': 0,
                    'mute': 0,
                    'autoplay': autoplay ? 1 : 0
                },
                events: {
                    'onReady': function (event) {
                        event.target.playVideo();
                    }
                }
            });
        });
// Function to destroy the player instance
        function destroyPlayer() {
            if (player) {
                player.destroy();
                player = null;
            }
        }
        jQuery("#youtube_shortcode_iframe").on('hidden.bs.modal', function () {
            destroyPlayer();
        });
    }, 1000);
})();    