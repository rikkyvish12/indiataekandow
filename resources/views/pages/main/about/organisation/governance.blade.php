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
                <div class="point-table-widget">
                  <table>
                    <thead>
                       <tr>
                          <th>Sr. no.</th>
                          <th>Name</th>
                          <th>Designation</th>
                          <th>Image</th>
                       </tr>
                    </thead>
                    <tbody>
                      @if (count($governance)>0)
                        @foreach ($governance as $item)
                        <tr>
                          <td>{{ $no++ }}</td>
                          <td>{{ str_ireplace('STRUCRURE', 'STRUCTURE', $item->name) }}</td>
                          <td>{{ str_ireplace('STRUCRURE', 'STRUCTURE', $item->designation) }}</td>
                          <td>
                            <a target="_blank" rel="noopener noreferrer" href="{{ $item->image }}" title="Click to view full resolution image">
                              <img src="{{ $item->image }}" alt="{{ str_ireplace('STRUCRURE', 'STRUCTURE', $item->name) }}" style="width: 160px; height: auto; max-height: 120px; object-fit: contain; border-radius: 6px; border: 1px solid #e2e6ef; display: block;" />
                              <small style="display: inline-block; margin-top: 4px; font-size: 11px; color: #e81f3e;">View full size</small>
                            </a>
                          </td>
                       </tr>
                        @endforeach
                        @else
                       <tr>
                          <td colspan="4" style="text-align: center">No governance added yet</td>
                       </tr>
                    @endif
                     {{-- <tr>
                         <td>1</td>
                         <td>Sunil Raghunath Purnapatre</td>
                         <td>President</td>
                         <td><img src="http://demo.taekwondoindia.com/storage/governance/auser.jpg" alt="image" style="width: 50px" /></td>
                     </tr>
                                                   <tr>
                         <td>2</td>
                         <td>Balasaheb Landge</td>
                         <td>Vice President</td>
                         <td><img src="http://demo.taekwondoindia.com/storage/governance/auser.jpg" alt="image" style="width: 50px" /></td>
                     </tr>
                                                   <tr>
                         <td>3</td>
                         <td>Rajesh Mishra</td>
                         <td>Vice President</td>
                         <td><img src="http://demo.taekwondoindia.com/storage/governance/auser.jpg" alt="image" style="width: 50px" /></td>
                     </tr>
                                                   <tr>
                         <td>4</td>
                         <td>                        Balvinayakam                             </td>
                         <td>Vice President </td>
                         <td><img src="http://demo.taekwondoindia.com/storage/governance/auser.jpg" alt="image" style="width: 50px" /></td>
                     </tr>
                                                   <tr>
                         <td>5</td>
                         <td>                        Bipin Suryawanshi
                         </td>
                         <td>Vice President</td>
                         <td><img src="http://demo.taekwondoindia.com/storage/governance/auser.jpg" alt="image" style="width: 50px" /></td>
                     </tr>
                                                   <tr>
                         <td>6</td>
                         <td>Vitthal Sampat Shirgaonkar  </td>
                         <td>Gen. Secretary</td>
                         <td><img src="http://demo.taekwondoindia.com/storage/governance/auser.jpg" alt="image" style="width: 50px" /></td>
                     </tr>
                                                   <tr>
                         <td>7</td>
                         <td>Jitendra Khasina </td>
                         <td>Jt. Secretary</td>
                         <td><img src="http://demo.taekwondoindia.com/storage/governance/auser.jpg" alt="image" style="width: 50px" /></td>
                     </tr>
                                                   <tr>
                         <td>8</td>
                         <td>Krishnaiah K.</td>
                         <td>Jt. Secretary</td>
                         <td><img src="http://demo.taekwondoindia.com/storage/governance/auser.jpg" alt="image" style="width: 50px" /></td>
                     </tr>
                                                   <tr>
                         <td>9</td>
                         <td>Vinay Marathe – </td>
                         <td>Jt. Secretary</td>
                         <td><img src="http://demo.taekwondoindia.com/storage/governance/auser.jpg" alt="image" style="width: 50px" /></td>
                     </tr>
                         <tr>
                         <td>10</td>
                         <td> Jitendra Sonyabapu Chabukswar </td>
                         <td>Jt. Secretary</td>
                         <td><img src="http://demo.taekwondoindia.com/storage/governance/auser.jpg" alt="image" style="width: 50px" /></td>
                     </tr>
                         <tr>
                         <td>11</td>
                         <td>  Satyavir Singh</td>
                         <td>Treasurer</td>
                         <td><img src="http://demo.taekwondoindia.com/storage/governance/auser.jpg" alt="image" style="width: 50px" /></td>
                     </tr>
                     <tr>
                         <td>11</td>
                         <td> Sunil Bharti</td>
                         <td>Member</td>
                         <td><img src="http://demo.taekwondoindia.com/storage/governance/auser.jpg" alt="image" style="width: 50px" /></td>
                     </tr> --}}
                 </tbody>
                 </table>
                 </div>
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
@endsection
