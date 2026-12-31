<script src="{{ url('js/jquery-3.3.1.min.js') }}" defer></script>
<script src="{{ url('js/jquery-migrate-3.0.1.js') }}" defer></script>
<script src="{{ url('js/popper.min.js') }}" defer></script>
<script src="{{ url('js/bootstrap.min.js') }}" defer></script>
<script src="{{ url('js/mobile-nav.js') }}" defer></script>
<script src="{{ url('js/owl.carousel.min.js') }}" defer></script>
<script src="{{ url('js/isotope.js') }}" defer></script>
<script src="{{ url('js/jquery.prettyPhoto.js') }}" defer></script>
<script src="{{ url('js/jquery.countdown.js') }}" defer></script>
<script src="{{ url('js/custom.js') }}" defer></script>
<script src="{{ url('js/jquery.steps.js') }}" defer></script>

@if(\Request::is('admin/album*'))
<script src="{{ url('js/image-album-wizard.js') }}" defer></script>
@elseif(\Request::is('image_gallery*'))
<!--Nano GALLERY plugins start-->
<script src="{{ url('bootstrap/js/bootstrap.min.js') }}" defer></script>
<script src="{{ url('nanogallery/jquery.nanogallery2.min.js') }}" defer></script>
<script src="{{ url('nanogallery/jquery.nanogallery2.core.min.js') }}" defer></script>
<script src="{{ url('nanogallery/jquery.nanogallery2.data_flickr.min.js') }}" defer></script>
<script src="{{ url('nanogallery/jquery.nanogallery2.data_google3.min.js') }}" defer></script>
<script src="{{ url('nanogallery/jquery.nanogallery2.data_nano_photos_provider2.min.js') }}" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (window.jQuery && jQuery.fn.nanogallery2) {
    jQuery('#nanogallery2').nanogallery2({
      galleryTheme: {
        thumbnail: { background: 'rgba(0,0,0,0.5)', borderColor: '#E81F3E' }
      },
      viewerTheme: { barColor: '#E81F3E' }
    });
  }
});
</script>
<!--Nano GALLERY plugins end-->
@elseif(\Request::is('admin/video_album*'))
<script src="{{ url('js/video-album-wizard.js') }}" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (window.jQuery) jQuery('#addYoutubeLinkToFinalObjectButton').trigger('click');
});
</script>
@elseif(\Request::is('admin/committee*'))
<script src="{{ url('js/committee-wizard.js') }}" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (window.jQuery) jQuery('#addCommitteeMembersToFinalObjectButton').trigger('click');
});
</script>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
  if (window.jQuery && jQuery('#myCarousel').length && jQuery.fn.carousel) {
    jQuery('#myCarousel').carousel({ interval: 5000 });
  }
});
</script>

<!-- Sports theme UI interactions -->
<script src="{{ url('js/cinematic.js') }}?v=13" defer></script>
<!-- Lightweight site analytics (downloads, UID clicks, outbound) -->
<script src="{{ url('js/analytics-tracker.js') }}?v=1" defer></script>
