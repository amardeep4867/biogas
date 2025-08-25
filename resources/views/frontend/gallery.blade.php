@extends('layouts.masters.home')
@section('content')
<section class="bio_Faq_section">
    <style>
        .video-thumbnail {
          width: 300px;
          cursor: pointer;
          margin: 10px;
        }
        .video-container {
          margin-top: 20px;
        }
      </style>


<div id="thumbnails">
    <!-- Add video IDs in data-video -->
    <img src="https://img.youtube.com/vi/VIDEO_ID_1/0.jpg" class="video-thumbnail" data-video="vrQsl9FXN7M" alt="Video 1">
    <img src="https://img.youtube.com/vi/VIDEO_ID_2/0.jpg" class="video-thumbnail" data-video="RFANk3cFIKY" alt="Video 2">
    <img src="https://img.youtube.com/vi/VIDEO_ID_3/0.jpg" class="video-thumbnail" data-video="HxGH67wm-KY" alt="Video 3">
    <!-- Add more as needed -->
  </div>

  <div class="video-container" id="player-container">
    <!-- iframe will be injected here -->


  </div>

  
    
     {{-- <h1 class="text-center text-danger">  Coming Soon </h1> --}}

</section>



   

        


@endsection
@section('scripts')
<script src="{{ URL::asset('public/js/faq.js') }}"></script>

<script>
    const thumbnails = document.querySelectorAll('.video-thumbnail');
    const container = document.getElementById('player-container');

    thumbnails.forEach(thumb => {
      thumb.addEventListener('click', () => {
        const videoId = thumb.getAttribute('data-video');
        container.innerHTML = `
          <iframe width="640" height="360" 
            src="https://www.youtube.com/embed/${videoId}?autoplay=1" 
            frameborder="0" 
            allow="autoplay; encrypted-media" 
            allowfullscreen>
          </iframe>
        `;
        window.scrollTo({ top: container.offsetTop, behavior: 'smooth' });
      });
    });
  </script>
@endsection