<?php $autoplay = get_sub_field('autoplay'); ?>

<?php if ( $autoplay == 0 ) : ?>
<div class="customControls" data-video-id="<?php echo $code?>">
        <!-- <button class="mobile-play" style="font-size: 50px;">
            mobile play
        </button> -->
        <div class="button-wrapper">
                <button class="toggleBtn playBtn playPauseBtn" id="playPauseBtn">
                    <img class="play" src="<?php echo get_template_directory_uri() ?>/images/Play_Orange.svg" alt="">
                    <img class="pause alternate" src="<?php echo get_template_directory_uri() ?>/images/Pause_Orange.svg" alt="">
                </button>
        </div>
    <div class="progressContainer">
        <div class="progressBar"></div> <!-- Overlay bar -->
    </div>
    <div class="button-wrapper volume">
            <input type="range" class="volumeSlider" min="0" max="1" step="0.05" value="0">
            <button class="toggleBtn muteBtn" id="">
                <img class="unmute" src="<?php echo get_template_directory_uri() ?>/images/Mute_Orange.svg" alt="Mute">
                <img class="mute alternate" src="<?php echo get_template_directory_uri() ?>/images/Sound_Orange.svg" alt="Unmute">
            </button>
        </div>
        <div class="button-wrapper">
        <button class="toggleBtn fullscreenBtn open-fullscreen" id="">
                <img class="" src="<?php echo get_template_directory_uri() ?>/images/Full_Screen_Orange.svg" alt="Fullscreen">
            </button>
        </div>
</div>
<?php endif; ?>