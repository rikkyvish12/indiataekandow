<nav class="main-nav tkd-nsf-nav" aria-label="Main Navigation">
    <ul>
      {{-- 01 About Us --}}
      <li class="nav-item drop-down">
        <a href="{{ url('taekwondo') }}">About Us</a>
        <ul>
          <li><a href="{{ url('taekwondo') }}">History &amp; Taekwondo Overview</a></li>
          <li><a href="{{ url('about/constitution') }}">Constitution, Registration &amp; MoA</a></li>
          <li><a href="{{ url('about/recognition') }}">International &amp; Asian Recognition</a></li>
        </ul>
      </li>

      {{-- 02 Governance --}}
      <li class="nav-item drop-down">
        <a href="{{ url('governance') }}">Governance</a>
        <ul>
          <li><a href="{{ url('governance') }}">Office Bearers &amp; Structure</a></li>
          <li><a href="{{ url('committee_commission') }}">Committees &amp; Commissions</a></li>
          <li><a href="{{ url('governance/elections') }}">Elections &amp; Electoral College</a></li>
          <li><a href="{{ url('election-2027-2031') }}">Election 2027 - 2031</a></li>
          <li><a href="{{ url('secretariat') }}">Secretariat</a></li>
          <li><a href="{{ url('management') }}">Management</a></li>
          <li><a href="{{ url('department') }}">Department</a></li>
          <li><a href="{{ url('petrons_and_advisor') }}">Patrons &amp; Adviser</a></li>
        </ul>
      </li>

      {{-- 03 Affiliations --}}
      <li class="nav-item drop-down">
        <a href="{{ url('members/full_member') }}">Affiliations</a>
        <ul>
          <li><a href="{{ url('members/full_member') }}">State / UT Associations (Full Members)</a></li>
          <li><a href="{{ url('members/district_member') }}">District Associations</a></li>
          <li><a href="{{ url('members/associate_member') }}">Associate Members</a></li>
          <li><a href="{{ url('members/other_member') }}">Clubs &amp; Other Units</a></li>
          <li><a href="{{ url('affiliations/criteria') }}">Affiliation Criteria &amp; Voting Rights</a></li>
        </ul>
      </li>

      {{-- 04 Finance --}}
      <li class="nav-item drop-down">
        <a href="{{ url('finance') }}">Finance</a>
        <ul>
          <li><a href="{{ url('finance') }}#audited-accounts">Audited Accounts &amp; Annual Reports</a></li>
          <li><a href="{{ url('finance') }}#actc">ACTC Details</a></li>
          <li><a href="{{ url('finance') }}#auditor">Statutory Auditor Details</a></li>
          <li><a href="{{ url('finance') }}#funding">Sponsors, Grants &amp; Revenue</a></li>
        </ul>
      </li>

      {{-- 05 Athletes --}}
      <li class="nav-item drop-down">
        <a href="{{ url('athletes') }}">Athletes</a>
        <ul>
          <li><a href="{{ url('athletes') }}">National Athlete Database</a></li>
          <li><a href="{{ url('athletes') }}#id-cards">National Athlete ID Cards</a></li>
          <li><a href="https://portal.indiataekwondo.com/register" target="_blank" rel="noopener noreferrer">UID Registration Portal</a></li>
        </ul>
      </li>

      {{-- 06 Selection --}}
      <li class="nav-item drop-down">
        <a href="{{ url('selection') }}">Selection</a>
        <ul>
          <li><a href="{{ url('selection') }}#criteria">Selection Criteria (6-Month Notice)</a></li>
          <li><a href="{{ url('selection') }}#probables">Core Probables List</a></li>
          <li><a href="{{ url('selection') }}#performance">Performance Criteria &amp; Benchmarks</a></li>
          <li><a href="{{ url('selection') }}#committee">National Selection Committee</a></li>
        </ul>
      </li>

      {{-- 07 Events --}}
      <li class="nav-item drop-down">
        <a href="{{ url('/events/national_event') }}">Events</a>
        <ul>
          <li><a href="{{ url('/events/national_event') }}">National &amp; Zonal Championships</a></li>
          <li><a href="{{ url('events/calendar') }}">Championship Calendar &amp; Venues</a></li>
          <li><a href="{{ url('/events/find_event_near_me') }}">Find Event Near Me</a></li>
          @if(isset($rules) && count($rules) > 0)
            @foreach ($rules->sortBy('name') as $item)
              <li><a href="{{ url('rulesandregulations/'.$item->name) }}">{{ $item->name }}</a></li>
            @endforeach
          @else
            <li><a href="{{ url('rulesandregulations') }}">Competition Rules &amp; Interpretation</a></li>
          @endif
        </ul>
      </li>

      {{-- 08 International --}}
      <li class="nav-item drop-down">
        <a href="{{ url('/events/international_event') }}">International</a>
        <ul>
          <li><a href="{{ url('/events/international_event') }}">International Events</a></li>
          <li><a href="{{ url('international/team-selections') }}">Team Selections &amp; Expenditure Disclosure</a></li>
          <li><a href="{{ url('international_news') }}">International News</a></li>
        </ul>
      </li>

      {{-- 09 Coaching & Camps --}}
      <li class="nav-item">
        <a href="{{ url('coaching-camps') }}">Coaching &amp; Camps</a>
      </li>

      {{-- 10 Results & Certificates --}}
      <li class="nav-item drop-down">
        <a href="{{ url('results') }}">Results &amp; Certificates</a>
        <ul>
          <li><a href="{{ url('results') }}">Competition Results</a></li>
          <li><a href="{{ url('results-certificates/issued') }}">Issued Certificates Register</a></li>
          <li><a href="{{ url('certificate-authenticity') }}">Certificate Authenticity Verification</a></li>
        </ul>
      </li>

      {{-- 11 Anti-Doping --}}
      <li class="nav-item drop-down">
        <a href="{{ url('anti-doping/age-verification') }}">Anti-Doping</a>
        <ul>
          <li><a href="{{ url('anti-doping/age-verification') }}#wada-nada">WADA &amp; NADA Compliance</a></li>
          <li><a href="{{ url('anti-doping/age-verification') }}#age-fraud">Age Verification &amp; Fraud Prevention</a></li>
          <li><a href="{{ url('antidoping') }}">Anti-Doping Notices</a></li>
        </ul>
      </li>

      {{-- 12 Transparency --}}
      <li class="nav-item drop-down nav-align-right">
        <a href="{{ url('transparency') }}">Transparency</a>
        <ul>
          <li><a href="{{ url('transparency') }}">23-Point Ministry Disclosure</a></li>
          <li><a href="{{ url('documentsanddownloads') }}">Downloads &amp; Circulars</a></li>
          <li><a href="{{ url('policies') }}">Policies</a></li>
          <li><a href="{{ url('national_news') }}">National News</a></li>
          <li><a href="{{ url('image_gallery') }}">Photo Gallery</a></li>
          <li><a href="{{ url('video_gallery') }}">Video Gallery</a></li>
        </ul>
      </li>

      {{-- Mobile-only quick actions --}}
      <li class="nav-item d-lg-none"><a href="{{ url('contact') }}">Contact Us</a></li>
      <li class="nav-item d-lg-none"><a href="{{ url('documentsanddownloads') }}">Downloads</a></li>
      <li class="nav-item d-lg-none"><a href="{{ url('policies') }}">Policies</a></li>
      <li class="nav-item uid-register d-lg-none"><a href="https://portal.indiataekwondo.com/register" target="_blank" rel="noopener noreferrer">UID Registration</a></li>
    </ul>
  </nav>
