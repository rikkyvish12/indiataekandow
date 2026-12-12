@extends('layouts.main.main')

@section('title')
    Governance
@endsection

@section('content')
<!--Main Slider Start-->
<div class="inner-banner-header wf100 default-banner">
  <h1 >Governance</h1>
  <div class="gt-breadcrumbs">
    <ul>
      <li> <a href="{{ url('/') }}"> <i class="fas fa-home"></i> Home </a> </li>
      <!-- <li >  Governance </li> -->
      <li> <a href="{{ url('/governance') }}"	  class="active"> Governance </a> </li>

    </ul>
  </div>
</div>
<!--Main Slider Start-->
<!--Main Content Start-->
<div class="main-content innerpagebg wf100 p80 default-bg">
  <!--News Large Page Start-->
  <!--Start-->
  <div class="news-details">
    <div class="container">
      <div class="row">
        <!--News Start-->
        <div class="col-lg-12">
          <div class="news-details-wrap">
            <div class="news-large-post">
              <div class="post-txt">
                @php
                    $structureItems = collect();
                    $memberItems = collect();
                    if (!empty($governance) && count($governance) > 0) {
                        foreach ($governance as $item) {
                            $cleanName = trim(str_ireplace('STRUCRURE', 'STRUCTURE', (string) ($item->name ?? '')));
                            $cleanDesig = trim(str_ireplace('STRUCRURE', 'STRUCTURE', (string) ($item->designation ?? '')));
                            $isStructure = preg_match('/structure|chart|organi[sz]ation|hierarchy/i', $cleanName . ' ' . $cleanDesig)
                                || count($governance) === 1;
                            $entry = (object) [
                                'name'        => $cleanName ?: 'Taekwondo Structure',
                                'designation' => $cleanDesig,
                                'image'       => $item->image,
                            ];
                            if ($isStructure) {
                                $structureItems->push($entry);
                            } else {
                                $memberItems->push($entry);
                            }
                        }
                    }
                @endphp

                @if ($structureItems->isEmpty() && $memberItems->isEmpty())
                  <div class="tkd-gov-empty">
                    <i class="fas fa-sitemap"></i>
                    <p>No governance information added yet.</p>
                  </div>
                @endif

                {{-- Full-Page Organizational Structure Image Showcase --}}
                @foreach ($structureItems as $sIdx => $struct)
                  <div class="tkd-gov-structure-card">
                    <div class="tkd-gov-structure-head">
                      <div>
                        <span class="tkd-gov-kicker">India Taekwondo &middot; Governance</span>
                        <h2 class="tkd-gov-title">{{ $struct->name }}</h2>
                        @if ($struct->designation && strcasecmp($struct->designation, $struct->name) !== 0)
                          <p class="tkd-gov-sub">{{ $struct->designation }}</p>
                        @endif
                      </div>
                      @if (!empty($struct->image))
                        <div class="tkd-gov-actions">
                          <button type="button" class="tkd-gov-btn is-primary" data-gov-zoom="{{ $struct->image }}" data-gov-title="{{ $struct->name }}">
                            <i class="fas fa-search-plus"></i>
                            <span>Zoom View</span>
                          </button>
                          <a href="{{ $struct->image }}" target="_blank" rel="noopener noreferrer" class="tkd-gov-btn">
                            <i class="fas fa-external-link-alt"></i>
                            <span>Full Resolution</span>
                          </a>
                        </div>
                      @endif
                    </div>

                    @if (!empty($struct->image))
                      <div class="tkd-gov-diagram-wrap">
                        <img src="{{ $struct->image }}"
                             alt="{{ $struct->name }} — India Taekwondo Governance"
                             class="tkd-gov-diagram-img"
                             data-gov-zoom="{{ $struct->image }}"
                             data-gov-title="{{ $struct->name }}">
                        <div class="tkd-gov-hint">
                          <i class="fas fa-expand-arrows-alt"></i> Click image to expand fullscreen
                        </div>
                      </div>
                    @endif
                  </div>
                @endforeach

                {{-- Additional Governance Members (if added in Admin) --}}
                @if ($memberItems->isNotEmpty())
                  <div class="tkd-gov-members-section">
                    <h3 class="tkd-gov-members-heading">Office Bearers &amp; Executive Members</h3>
                    <div class="tkd-gov-members-grid">
                      @foreach ($memberItems as $member)
                        <div class="tkd-gov-member-card">
                          @if (!empty($member->image))
                            <div class="tkd-gov-member-photo">
                              <img src="{{ $member->image }}" alt="{{ $member->name }}" loading="lazy">
                            </div>
                          @endif
                          <div class="tkd-gov-member-info">
                            <h4>{{ $member->name }}</h4>
                            @if ($member->designation)
                              <span>{{ $member->designation }}</span>
                            @endif
                          </div>
                        </div>
                      @endforeach
                    </div>
                  </div>
                @endif
              </div>
            </div>
          </div>
        </div>
        <!--News End-->
      </div>
    </div>
  </div>
  <!--End-->
</div>
<!--Main Content End-->

{{-- Fullscreen Zoom Lightbox Modal --}}
<div class="tkd-gov-lightbox" id="tkdGovLightbox" aria-hidden="true" role="dialog" aria-label="Governance Structure Fullscreen View">
  <div class="tkd-gov-lb-bar">
    <span id="tkdGovLbTitle">Taekwondo Structure</span>
    <div class="tkd-gov-lb-btns">
      <a href="#" id="tkdGovLbOpen" target="_blank" rel="noopener noreferrer" class="tkd-gov-lb-action">
        <i class="fas fa-external-link-alt"></i> Open Original
      </a>
      <button type="button" id="tkdGovLbClose" class="tkd-gov-lb-close" aria-label="Close fullscreen view">&times;</button>
    </div>
  </div>
  <div class="tkd-gov-lb-body">
    <img src="" id="tkdGovLbImg" alt="India Taekwondo Governance Structure">
  </div>
</div>

<script>
(function () {
  var lb = document.getElementById('tkdGovLightbox');
  var lbImg = document.getElementById('tkdGovLbImg');
  var lbTitle = document.getElementById('tkdGovLbTitle');
  var lbOpen = document.getElementById('tkdGovLbOpen');
  var lbClose = document.getElementById('tkdGovLbClose');
  if (!lb || !lbImg) return;

  function openLb(src, title) {
    lbImg.src = src;
    if (lbTitle) lbTitle.textContent = title || 'Taekwondo Structure';
    if (lbOpen) lbOpen.href = src;
    lb.classList.add('is-open');
    lb.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  }

  function closeLb() {
    lb.classList.remove('is-open');
    lb.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }

  document.querySelectorAll('[data-gov-zoom]').forEach(function (el) {
    el.addEventListener('click', function () {
      openLb(el.getAttribute('data-gov-zoom'), el.getAttribute('data-gov-title'));
    });
  });

  if (lbClose) lbClose.addEventListener('click', closeLb);
  lb.addEventListener('click', function (e) {
    if (e.target === lb || e.target.classList.contains('tkd-gov-lb-body')) closeLb();
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && lb.classList.contains('is-open')) closeLb();
  });
})();
</script>
@endsection
