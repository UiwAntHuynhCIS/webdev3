<?php 
/**
* @title		JT Playlist module
* @website		http://www.joomlatema.net
* @version     1.2
* @copyright	Copyright (C) 2008 -2023 JoomlaTema.net. All rights reserved.
* @license		http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
**/

defined('_JEXEC') or die;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;

$music_items = $params->get('music_items');
$limit_items = $params->get('limit_items', 0);
$order_by = $params->get('order_by', 'filename');
$order_dir = $params->get('order_dir', 'asc');
?>
<div class="mod-jt-playlist<?php echo $module->id; ?>">
    <div class="playlist-wrap <?php echo $order_dir = $params->get('modulestyle'); ?>" style="padding:<?php echo $params->get('modulepadding'); ?>; border-radius:<?php echo $params->get('PlayListBorderRad'); ?>;">
    <!-- (B) PLAYLIST -->
    <div class="PlayList" style="padding:<?php echo $params->get('PlayListPadding'); ?>;">
	<div class="jt-playlist-container">
	<?php if ($params->get('ShowAudioImage')==1):?>
    <div id="audio-image<?php echo $module->id; ?>" class="audio-image"><img class="cover" alt="Album Cover"></div>
		<?php endif ?>
<div id="audio-player">
<?php if ($params->get('ShowAudioInfo')==1):?><div id="audio-info"><div class="scrolltext"><span id="title<?php echo $module->id; ?>" class="title<?php echo $module->id; ?>"></span></div></div><?php endif ?>
<?php if ($params->get('ShowAudiDesc')==1):?><div id="audio-desc"><div id="description-text<?php echo $module->id; ?>" class="description-text"><span class="description"></span></div></div><?php endif ?>
  <audio id="JtAudio<?php echo $module->id; ?>">
    <source src="">
  </audio>
</div>
 <div class="clearfix"></div>
 <div  class="buttons-volume-wrap">
 <div class="volume">
  <i aria-hidden="true" class="fas fa-volume-up"></i>
  <input id="volume<?php echo $module->id; ?>" class="volume" type="range" min="0" max="10" value="4">
</div>
<div id="audio-controls" class="buttons">
 <?php if ($params->get('ShowShuffle')==1):?><button title="Shuffle" id="shuffle-button<?php echo $module->id; ?>"><i class="fas fa-random"></i></button><?php endif ?>
    <?php if ($params->get('ShowRepeat')==1):?><button title="Repeat" id="repeat-button<?php echo $module->id; ?>"><i class="fas fa-redo"></i></button><?php endif ?>
	<?php if ($params->get('ShowPrev')==1):?><button title="Previous" id="prev-button<?php echo $module->id; ?>"><i class="fas fa-step-backward"></i></button><?php endif ?>
    <button title="Play/Pause" id="play-pause-button<?php echo $module->id; ?>"><i class="fas fa-play"></i></button>
    <?php if ($params->get('ShowStop')==1):?><button  title="Stop" id="stop-button<?php echo $module->id; ?>"><i class="fas fa-stop"></i></button><?php endif ?>
    <?php if ($params->get('ShowNext')==1):?><button title="Next" id="next-button<?php echo $module->id; ?>"><i class="fas fa-step-forward"></i></button><?php endif ?>
<?php if ($params->get('ShowAutoplay')==1):?><button title="Autoplay" id="autoplay-button<?php echo $module->id; ?>"><i class="fas fa-caret-square-right"></i></button><?php endif ?>
  </div>
</div>
  <div id="time-controls">
    <?php if ($params->get('ShowProgressBar')==1):?>
    <div id="progress-bar<?php echo $module->id; ?>" class="progress-bar" style="cursor:pointer;">
  <div id="progress<?php echo $module->id; ?>" class="progress"></div>
</div>
<?php endif ?>
	 <?php if ($params->get('ShowDuration')==1):?>
    <div class="time-wrap"><div id="time-elapsed<?php echo $module->id; ?>" class="duration">0:00</div>
	<div id="time-remaining<?php echo $module->id; ?>" class="duration">--:--</div></div><?php endif ?>
  </div> 
   <?php if ($params->get('ShowAlbumInfo')==1):?>
  <div class="albuminfo"><?php echo $params->get('AlbumInfo'); ?></div>
  <?php endif ?>
   <ul id="playlist<?php echo $module->id; ?>" class="playlist-items">
<?php foreach ($music_items as $k => $item): $k = str_replace("music_items", "", $k); $k = ($k + 1); ?>
  <li class="jt-playlist" data-src="<?php
    // Check if the source is a remote URL
    if (filter_var($item->source, FILTER_VALIDATE_URL) !== false) {
      echo $item->source; // Use the remote URL directly
    } else {
      // Check if the source starts with http or https (remote file) or it's a local file
      if (strpos($item->source, 'http') === 0 || strpos($item->source, 'https') === 0) {
        echo $item->source; // Use the remote URL directly
      } else {
        echo Uri::root() . '/' . $item->source; // Append the base URL for local files
      }
    }
  ?>" data-desc="<?php if ($params->get('ShowAudiDesc') == 1) { echo htmlspecialchars($item->description); } ?>" data-img="<?php
    $imgUrl = '';
    if (!empty($item->jtcimage)) {
        $imgClean = HTMLHelper::cleanImageURL($item->jtcimage);
        if ($imgClean->url != '') {
            $imgUrl = $imgClean->url;
            // Only add root if it's not already a full URL
            if (strpos($imgUrl, 'http') !== 0) {
                // Remove leading slash from image path if present
                $imgUrl = ltrim($imgUrl, '/');
                $imgUrl = rtrim(Uri::root(), '/') . '/' . $imgUrl;
            }
        }
    }
    echo htmlspecialchars($imgUrl); ?>">
    <span><i class="fa fa-music"></i><?php echo $k; ?>. <?php echo htmlspecialchars($item->title); ?></span>
    <span class="duration">--:--</span>
  </li>
<?php endforeach; ?>


</ul>
 
      </div><!--//PlayList-->
        </div><!--//playlist-wrap-->
  </div>
</div><!--//mod_jt_playlist-->
<style type="text/css">
ul#playlist<?php echo $module->id ?> {height:<?php echo $params->get('PlaylistHeight'); ?>; overflow:auto}
.mod-jt-playlist<?php echo $module->id; ?> .playlist-wrap.customstyle{background-color:<?php echo $params->get('modulebackground'); ?>;}
.mod-jt-playlist<?php echo $module->id; ?> .playlist-wrap.customstyle .PlayList{
background:<?php echo $params->get('PlayListBg1'); ?>;; /* Old browsers */
background: -moz-linear-gradient(top, <?php echo $params->get('PlayListBg1'); ?> 0%, <?php echo $params->get('PlayListBg2'); ?> 100%); /* FF3.6-15 */
background: -webkit-linear-gradient(top, <?php echo $params->get('PlayListBg1'); ?> 0%,<?php echo $params->get('PlayListBg2'); ?> 100%); /* Chrome10-25,Safari5.1-6 */
background: linear-gradient(to bottom, <?php echo $params->get('PlayListBg1'); ?> 0%,<?php echo $params->get('PlayListBg2'); ?> 100%); /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='<?php echo $params->get('PlayListBg1'); ?>', endColorstr='<?php echo $params->get('PlayListBg2'); ?>',GradientType=0 );/* IE6-9 */
border-radius:<?php echo $params->get('PlayListBorderRad'); ?>;
border:<?php echo $params->get('PlayListBorder'); ?>;}
.mod-jt-playlist<?php echo $module->id; ?> .playlist-wrap.customstyle .progress-bar{background:<?php echo $params->get('ProgressbarbG'); ?>; }
.mod-jt-playlist<?php echo $module->id; ?> .playlist-wrap.customstyle .progress{background:<?php echo $params->get('ProgressbG'); ?>; }
.mod-jt-playlist<?php echo $module->id; ?> .playlist-wrap.customstyle .buttons button{
background:<?php echo $params->get('ButtonBg1'); ?>;; /* Old browsers */
background: -moz-linear-gradient(top, <?php echo $params->get('ButtonBg1'); ?> 0%, <?php echo $params->get('ButtonBg2'); ?> 100%); /* FF3.6-15 */
background: -webkit-linear-gradient(top, <?php echo $params->get('ButtonBg1'); ?> 0%,<?php echo $params->get('ButtonBg2'); ?> 100%); /* Chrome10-25,Safari5.1-6 */
background: linear-gradient(to bottom, <?php echo $params->get('ButtonBg1'); ?> 0%,<?php echo $params->get('ButtonBg2'); ?> 100%); /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='<?php echo $params->get('ButtonBg1'); ?>', endColorstr='<?php echo $params->get('ButtonBg2'); ?>',GradientType=0 ); /* IE6-9 */
border-radius:<?php echo $params->get('ButtonBorderRad'); ?>;
color:<?php echo $params->get('ButtonTextColor'); ?>;}
.mod-jt-playlist<?php echo $module->id; ?> .playlist-wrap.customstyle .buttons button:hover{
background:<?php echo $params->get('ButtonBg1'); ?>;; /* Old browsers */
background: -moz-linear-gradient(top, <?php echo $params->get('ButtonBg2'); ?> 0%, <?php echo $params->get('ButtonBg1'); ?> 100%); /* FF3.6-15 */
background: -webkit-linear-gradient(top, <?php echo $params->get('ButtonBg2'); ?> 0%, <?php echo $params->get('ButtonBg1'); ?> 100%); /* Chrome10-25,Safari5.1-6 */
background: linear-gradient(to bottom, <?php echo $params->get('ButtonBg2'); ?> 0%, <?php echo $params->get('ButtonBg1'); ?> 100%); /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='<?php echo $params->get('ButtonBg2'); ?>', endColorstr='<?php echo $params->get('ButtonBg1'); ?>',GradientType=0 ); /* IE6-9 */
}
.mod-jt-playlist<?php echo $module->id; ?> .playlist-wrap.customstyle .buttons button.active{background:<?php echo $params->get('ButtonBg2'); ?>;}
.mod-jt-playlist<?php echo $module->id; ?> .audio-image{height:<?php echo $params->get('thumb_height'); ?>;width:<?php echo $params->get('thumb_width'); ?>;}
.mod-jt-playlist<?php echo $module->id; ?> .playlist-wrap.customstyle .jt-playlist-container,.mod-jt-playlist<?php echo $module->id; ?> .playlist-wrap.customstyle .buttons i{color:<?php echo $params->get('text_color'); ?>;}
.mod-jt-playlist<?php echo $module->id; ?> .playlist-wrap.customstyle .jt-playlist-container li{ border-bottom:<?php echo $params->get('PlaylistItemBorderBottom');?>;}
.mod-jt-playlist<?php echo $module->id; ?> .playlist-wrap.customstyle .jt-playlist-container li.active {background:<?php echo $params->get('PlaylistActiveBg'); ?>;color:<?php echo $params->get('PlaylistActiveColor'); ?>;border-radius:<?php echo $params->get('PlaylistActiveBorderRad'); ?>;border:  <?php echo $params->get('PlaylistActiveBorder'); ?>;}
.mod-jt-playlist<?php echo $module->id; ?> .audio-image{border-radius:  <?php echo $params->get('ThumbBorderRad'); ?>;}
</style>
<script type="text/javascript">
var audioPlayer<?php echo $module->id; ?> = document.getElementById("JtAudio<?php echo $module->id; ?>");
var playlistItems<?php echo $module->id; ?> = document.querySelectorAll("#playlist<?php echo $module->id; ?> li");
var playPauseButton<?php echo $module->id; ?> = document.getElementById("play-pause-button<?php echo $module->id; ?>");
var stopButton<?php echo $module->id; ?> = document.getElementById("stop-button<?php echo $module->id; ?>");
var prevButton<?php echo $module->id; ?> = document.getElementById("prev-button<?php echo $module->id; ?>");
var nextButton<?php echo $module->id; ?> = document.getElementById("next-button<?php echo $module->id; ?>");
var shuffleButton<?php echo $module->id; ?> = document.getElementById("shuffle-button<?php echo $module->id; ?>");
var repeatButton<?php echo $module->id; ?> = document.getElementById("repeat-button<?php echo $module->id; ?>");
var progressBar<?php echo $module->id; ?> = document.getElementById("progress<?php echo $module->id; ?>");

var currentTrack<?php echo $module->id; ?> = 0;
var isPlaying<?php echo $module->id; ?> = false;
var isShuffle<?php echo $module->id; ?> = false;
var isRepeat<?php echo $module->id; ?> = false;

var autoplayButton<?php echo $module->id; ?> = document.getElementById("autoplay-button<?php echo $module->id; ?>");
if (autoplayButton<?php echo $module->id; ?> !== null) {
  autoplayButton<?php echo $module->id; ?>.addEventListener("click", autoplayTracks<?php echo $module->id; ?>);
}

function autoplayTracks<?php echo $module->id; ?>() {
  // Toggle autoplay active state
  if (autoplayButton<?php echo $module->id; ?>.classList.contains('active')) {
    // Autoplay is currently ON, turn it OFF
    autoplayButton<?php echo $module->id; ?>.classList.remove('active');
    // Remove the ended event listener to stop autoplay
    audioPlayer<?php echo $module->id; ?>.removeEventListener("ended", autoplayHandler<?php echo $module->id; ?>);
    return;
  }
  
  // Turn autoplay ON
  autoplayButton<?php echo $module->id; ?>.classList.add('active');
  
  // Set the current track to the first item in the playlist
  currentTrack<?php echo $module->id; ?> = 0;

  // Play the first track
  playTrack<?php echo $module->id; ?>();

  // Update the current track index to play the next track
  currentTrack<?php echo $module->id; ?>++;

  // Play the next track every time the current track ends
  audioPlayer<?php echo $module->id; ?>.addEventListener("ended", autoplayHandler<?php echo $module->id; ?>);
}

// Create a named handler function for autoplay so we can remove it
function autoplayHandler<?php echo $module->id; ?>() {
  if (currentTrack<?php echo $module->id; ?> < playlistItems<?php echo $module->id; ?>.length) {
    playTrack<?php echo $module->id; ?>();
    currentTrack<?php echo $module->id; ?>++;
  } else {
    // Playlist ended, remove active class
    if (autoplayButton<?php echo $module->id; ?> !== null) {
      autoplayButton<?php echo $module->id; ?>.classList.remove('active');
    }
  }
}
function playTrack<?php echo $module->id; ?>() {
  if (isShuffle<?php echo $module->id; ?>) {
    currentTrack<?php echo $module->id; ?> = Math.floor(Math.random() * playlistItems<?php echo $module->id; ?>.length);
  }
  

  // Pause if currently playing
  if (!audioPlayer<?php echo $module->id; ?>.paused) {
    audioPlayer<?php echo $module->id; ?>.pause();
  }

  // Load the new track and start from beginning
  audioPlayer<?php echo $module->id; ?>.src = playlistItems<?php echo $module->id; ?>[currentTrack<?php echo $module->id; ?>].getAttribute("data-src");
  audioPlayer<?php echo $module->id; ?>.currentTime = 0;
  audioPlayer<?php echo $module->id; ?>.play();
  
  isPlaying<?php echo $module->id; ?> = true;
  playPauseButton<?php echo $module->id; ?>.innerHTML = "<i class='fas fa-pause'></i>";

  for (var i = 0; i < playlistItems<?php echo $module->id; ?>.length; i++) {
    if (i === currentTrack<?php echo $module->id; ?>) {
      playlistItems<?php echo $module->id; ?>[i].classList.add("active");
    } else {
      playlistItems<?php echo $module->id; ?>[i].classList.remove("active");
    }
  }
    
  var trackTitle = playlistItems<?php echo $module->id; ?>[currentTrack<?php echo $module->id; ?>].querySelector('span').textContent;  
  var trackDesc = playlistItems<?php echo $module->id; ?>[currentTrack<?php echo $module->id; ?>].getAttribute("data-desc");
  var trackImage = playlistItems<?php echo $module->id; ?>[currentTrack<?php echo $module->id; ?>].getAttribute("data-img");
  
  if(document.getElementById("title<?php echo $module->id; ?>") !== null) {  
    document.querySelector('.title<?php echo $module->id; ?>').textContent = trackTitle;
  }
  if(document.getElementById("description-text<?php echo $module->id; ?>") !== null) {      
    document.querySelector('#description-text<?php echo $module->id; ?> .description').textContent = trackDesc;
  }
  if(document.getElementById("audio-image<?php echo $module->id; ?>") !== null) {      
    var imageElement = document.querySelector('#audio-image<?php echo $module->id; ?> img.cover');
    if (imageElement && trackImage && trackImage.trim() !== '') {
      imageElement.src = trackImage;
    }
  }

  audioPlayer<?php echo $module->id; ?>.addEventListener("timeupdate", function() {
    var durationMinutes = Math.floor(audioPlayer<?php echo $module->id; ?>.duration / 60);
    var durationSeconds = Math.floor(audioPlayer<?php echo $module->id; ?>.duration - durationMinutes * 60);
    var elapsedMinutes = Math.floor(audioPlayer<?php echo $module->id; ?>.currentTime / 60);
    var elapsedSeconds = Math.floor(audioPlayer<?php echo $module->id; ?>.currentTime - elapsedMinutes * 60);
    var progressBar<?php echo $module->id; ?> = document.getElementById("progress<?php echo $module->id; ?>");

    if (durationSeconds < 10) {
      durationSeconds = "0" + durationSeconds;
    }
    if (elapsedSeconds < 10) {
      elapsedSeconds = "0" + elapsedSeconds;
    }

    if (document.getElementById("time-elapsed<?php echo $module->id; ?>") !== null && document.getElementById("time-remaining<?php echo $module->id; ?>") !== null) {
      document.getElementById("time-elapsed<?php echo $module->id; ?>").innerHTML = elapsedMinutes + ":" + elapsedSeconds;
      document.getElementById("time-remaining<?php echo $module->id; ?>").innerHTML = durationMinutes + ":" + durationSeconds;
    }

    var progress = audioPlayer<?php echo $module->id; ?>.currentTime / audioPlayer<?php echo $module->id; ?>.duration * 100;
    if (progressBar<?php echo $module->id; ?> !== null) {
      progressBar<?php echo $module->id; ?>.style.width = progress + "%";
    }
  });
}

function pauseTrack<?php echo $module->id; ?>() {
  audioPlayer<?php echo $module->id; ?>.pause();
  isPlaying<?php echo $module->id; ?> = false;
  playPauseButton<?php echo $module->id; ?>.innerHTML = "<i class='fas fa-play'></i>";
}

function stopTrack<?php echo $module->id; ?>() {
  audioPlayer<?php echo $module->id; ?>.pause();
  audioPlayer<?php echo $module->id; ?>.currentTime = 0;
  isPlaying<?php echo $module->id; ?> = false;
  playPauseButton<?php echo $module->id; ?>.innerHTML = "<i class='fas fa-play'></i>";
}

function prevTrack<?php echo $module->id; ?>() {
  if (currentTrack<?php echo $module->id; ?> > 0) {
    currentTrack<?php echo $module->id; ?>--;
  } else {
    currentTrack<?php echo $module->id; ?> = playlistItems<?php echo $module->id; ?>.length - 1;
  }
  playTrack<?php echo $module->id; ?>();
}

function nextTrack<?php echo $module->id; ?>() {
  if (isShuffle<?php echo $module->id; ?>) {
    currentTrack<?php echo $module->id; ?> = Math.floor(Math.random() * playlistItems<?php echo $module->id; ?>.length);
  } else if (currentTrack<?php echo $module->id; ?> < playlistItems<?php echo $module->id; ?>.length - 1) {
    currentTrack<?php echo $module->id; ?>++;
  } else {
    currentTrack<?php echo $module->id; ?> = 0;
  }
  playTrack<?php echo $module->id; ?>();
}

function repeatTrack<?php echo $module->id; ?>() {
  isRepeat<?php echo $module->id; ?> = !isRepeat<?php echo $module->id; ?>;
  if (isRepeat<?php echo $module->id; ?>) {
    repeatButton<?php echo $module->id; ?>.classList.add("active");
  } else {
    repeatButton<?php echo $module->id; ?>.classList.remove("active");
  }
}

function updateProgressBar<?php echo $module->id; ?>() {
  var percent = (audioPlayer<?php echo $module->id; ?>.currentTime / audioPlayer<?php echo $module->id; ?>.duration) * 100;
  if (progressBar<?php echo $module->id; ?> !== null) {
    progressBar<?php echo $module->id; ?>.value = percent;
  }
}

function formatTime(time) {
  var minutes = Math.floor(time / 60);
  var seconds = Math.floor(time % 60);
  return minutes + ":" + (seconds < 10 ? "0" + seconds : seconds);
}

playPauseButton<?php echo $module->id; ?>.addEventListener("click", function() {
  if (isPlaying<?php echo $module->id; ?>) {
    pauseTrack<?php echo $module->id; ?>();
  } else {
    playTrack<?php echo $module->id; ?>();
  }
});

if (stopButton<?php echo $module->id; ?> !== null) {
  stopButton<?php echo $module->id; ?>.addEventListener("click", function() {
    stopTrack<?php echo $module->id; ?>();
  });
}

if (prevButton<?php echo $module->id; ?> !== null) {
  prevButton<?php echo $module->id; ?>.addEventListener("click", function() {
    prevTrack<?php echo $module->id; ?>();
  });
}

if (nextButton<?php echo $module->id; ?> !== null) {
  nextButton<?php echo $module->id; ?>.addEventListener("click", function() {
    nextTrack<?php echo $module->id; ?>();
  });
}

audioPlayer<?php echo $module->id; ?>.addEventListener("timeupdate", function() {
  updateProgressBar<?php echo $module->id; ?>();
});

if (progressBar<?php echo $module->id; ?> !== null) {
  progressBar<?php echo $module->id; ?>.addEventListener("click", function(event) {
    var percent = event.offsetX / this.offsetWidth;
    audioPlayer<?php echo $module->id; ?>.currentTime = audioPlayer<?php echo $module->id; ?>.duration * percent;
  });
}

var volumeSlider = document.getElementById("volume<?php echo $module->id; ?>");
volumeSlider.addEventListener("input", function() {
  audioPlayer<?php echo $module->id; ?>.volume = this.value / 10;
});

for (var i = 0; i < playlistItems<?php echo $module->id; ?>.length; i++) {
  playlistItems<?php echo $module->id; ?>[i].addEventListener("click", function() {
    currentTrack<?php echo $module->id; ?> = Array.from(playlistItems<?php echo $module->id; ?>).indexOf(this);
    playTrack<?php echo $module->id; ?>();
  });
}

if (repeatButton<?php echo $module->id; ?> !== null) {
  repeatButton<?php echo $module->id; ?>.addEventListener('click', function() {
    isRepeat<?php echo $module->id; ?> = !isRepeat<?php echo $module->id; ?>;
    if (isRepeat<?php echo $module->id; ?>) {
      repeatButton<?php echo $module->id; ?>.classList.add('active');
    } else {
      repeatButton<?php echo $module->id; ?>.classList.remove('active');
    }
  });
}

audioPlayer<?php echo $module->id; ?>.addEventListener('ended', function() {
  if (isRepeat<?php echo $module->id; ?>) {
    audioPlayer<?php echo $module->id; ?>.currentTime = 0;
    audioPlayer<?php echo $module->id; ?>.play();
  }
});

if (shuffleButton<?php echo $module->id; ?> !== null) {
  shuffleButton<?php echo $module->id; ?>.addEventListener('click', function() {
    isShuffle<?php echo $module->id; ?> = !isShuffle<?php echo $module->id; ?>;
    if (isShuffle<?php echo $module->id; ?>) {
      shuffleButton<?php echo $module->id; ?>.classList.add('active');
    } else {
      shuffleButton<?php echo $module->id; ?>.classList.remove('active');
    }
  });
}

playlistItems<?php echo $module->id; ?>.forEach(function(item, index) {
  var audio = new Audio();
  audio.src = item.getAttribute('data-src');
  audio.addEventListener('loadedmetadata', function() {
    var duration = audio.duration;
    var minutes = Math.floor(duration / 60);
    var seconds = Math.floor(duration % 60);
    item.querySelector('.duration').textContent = minutes + ":" + (seconds < 10 ? '0' : '') + seconds;
  });
});

// Initialize playlist
(function() {
  function initializePlaylist<?php echo $module->id; ?>() {
    if (playlistItems<?php echo $module->id; ?>.length === 0) {
      return;
    }
    
    playlistItems<?php echo $module->id; ?>[0].classList.add("active");
    
    var firstItem = playlistItems<?php echo $module->id; ?>[0];
    var coverImg = firstItem.getAttribute('data-img');
    var dataDesc = firstItem.getAttribute('data-desc');
    var firstSpan = firstItem.querySelector('span');
    var trackTitle = firstSpan ? firstSpan.textContent : '';
    
    // Set cover image
    var audioImageDiv = document.getElementById("audio-image<?php echo $module->id; ?>");
    if (audioImageDiv) {
      var imgElement = audioImageDiv.querySelector('img.cover') || 
                       audioImageDiv.querySelector('img') || 
                       audioImageDiv.getElementsByTagName('img')[0];
      
      if (imgElement && coverImg && coverImg.trim() !== '') {
        imgElement.src = coverImg;
      }
    }
    
    // Set title
    var titleElement = document.getElementById("title<?php echo $module->id; ?>");
    if (titleElement && trackTitle) {
      titleElement.textContent = trackTitle;
    }
    
    // Set description
    var descElement = document.getElementById("description-text<?php echo $module->id; ?>");
    if (descElement && dataDesc) {
      var descSpan = descElement.querySelector('.description');
      if (descSpan) {
        descSpan.textContent = dataDesc;
      }
    }
  }
  
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializePlaylist<?php echo $module->id; ?>);
  } else {
    initializePlaylist<?php echo $module->id; ?>();
  }
  
  // Fallback initialization after short delay
  setTimeout(initializePlaylist<?php echo $module->id; ?>, 250);
})();
</script>