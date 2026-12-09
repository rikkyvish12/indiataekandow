@extends('layouts.main.main')

@section('title')
{{ $title }}
@endsection

@section('content')
@include('layouts.admin.title',['title'=>$title])
<!--Main Content Start-->
<div class="main-content innerpagebg wf100 p80 default-bg">
  <!--News Large Page Start-->
  <!--Start-->
  <div class="news-details">
    <div class="container">
      <div class="row">
              <!--Player Biography Start-->
                @php
                  $isCompetitionRules = stripos($title, 'COMPETITION RULES') !== false;
                @endphp
                <div class="player-bio">
                  <h4>
                    About {{ $title }}
                    @if(!$isCompetitionRules && !empty($rnr) && !empty($rnr->pdf))
                      <a href="{{ $rnr->pdf }}" class="float-right" style="margin-right: 20px; font-size: 18px;" target="_blank" rel="noopener noreferrer"><u>Click here to download .pdf</u> <i class="fas fa-download"></i></a>
                    @endif
                  </h4>
                  <div class="txt">
                    @if(!empty($rnr) && !empty($rnr->description))
                      <p>{!! $rnr->description !!}</p>
                    @endif
                    @if($isCompetitionRules && stripos($rnr->description ?? '', 'KYORUGI') === false)
                      <ol class="competition-rules-list" style="margin: 18px 0 6px; padding-left: 0; list-style: none;">
                        <li style="padding: 12px 16px; margin-bottom: 10px; background: #f8f9fc; border-left: 4px solid #e81f3e; border-radius: 4px; font-weight: 700; font-size: 16px; color: #20273f; letter-spacing: 0.03em;">1. KYORUGI</li>
                        <li style="padding: 12px 16px; margin-bottom: 10px; background: #f8f9fc; border-left: 4px solid #e81f3e; border-radius: 4px; font-weight: 700; font-size: 16px; color: #20273f; letter-spacing: 0.03em;">2. POOMSAE</li>
                        <li style="padding: 12px 16px; margin-bottom: 0; background: #f8f9fc; border-left: 4px solid #e81f3e; border-radius: 4px; font-weight: 700; font-size: 16px; color: #20273f; letter-spacing: 0.03em;">3. PARA</li>
                      </ol>
                    @endif
                  </div>
                </div>
                <!--Player Biography End-->
      </div>
    </div>
  </div>
  <!--End-->
</div>
<!--Main Content End-->
@endsection

