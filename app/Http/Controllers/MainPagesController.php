<?php

namespace App\Http\Controllers;
use DB;
use App\Models\News;
use App\Models\Album;
use App\Models\Awards;
use App\Models\Events;
use App\Models\Slider;
use App\Models\Patrons;
use App\Models\States;
use App\Models\Districts;
use App\Models\Documents;
use App\Models\Results;
use App\Models\Education;
use App\Models\AssociationNews;
use App\Models\AntiDoping;
use App\Models\Department;
use App\Models\Governance;
use App\Models\HallOfFame;
use App\Models\Management;
use App\Models\NewsEvents;
use App\Models\Taekwondo;
use App\Models\AssociationAlbum;
use App\Models\AssociationVideo;
use App\Models\VideoAlbum;
use App\Models\Association;
use App\Models\EventSlider;
use App\Models\EventsVideo;
use App\Models\Secretariat;
use App\Models\AssociationSlider;
use App\Models\DefaultAssociation;
use App\Models\EventProfile;
use App\Models\MainProfile;
use App\Models\EventResults;
use App\Models\ImageGallery;
use App\Models\AssociationPatrons;
use App\Models\AssociationProfile;
use App\Models\VideoGallery;
use Illuminate\Http\Request;
use App\Models\DefaultEvents;
use App\Models\MemberProfile;
use App\Models\AssociationCommittee;
use App\Models\AssociationEvent;
use App\Models\AssociationDocuments;
use App\Models\Committee;
use App\Models\CommitteeMember;
use App\Models\AssociationGovernance;
use App\Models\AssociationVideoAlbum;
use App\Models\EventsVideoAlbum;
use App\Models\PresidentMessage;
use App\Models\EventImageGallery;
use App\Models\AssociationImageGallery;
use App\Models\AssociationType;
use App\Models\ImportantPDFEvents;
use App\Models\RulesAndRegulations;
use App\Models\AssociationCommitteeMember;
use App\Models\AssociationPresidentMessage;
use App\Models\AssociationSecretaryMessage;
use App\Models\JoinTFI;
use App\Models\ContactUs;
use Carbon\Carbon;


use App\Http\Traits\SocialMediaTrait;
use App\Http\Traits\MailRouter;


class MainPagesController extends Controller
{
    use SocialMediaTrait; // use SocialMediaTrait trait to get the header repeated data
    use MailRouter;
    public function index()
    {
        return view('pages.main.index')->with([
            'sliders'=>Slider::orderBy('position','asc')->get(),
            'news'=>News::orderBy('Date','desc')->get(),
            'images'=>Album::where('parent_id',0)->orderBy('timestamp','asc')->get(),
            'default'=>DefaultAssociation::get(),
            'videos'=>VideoAlbum::orderBy('timestamp','asc')->get(),
            'athlete'=>MemberProfile::orderBy('created_at','desc')->where('type','=','athlete')->get()

        ]);
    }

    public function certificate_authenticity()
    {
        return view('pages.main.certificate_authenticity');
    }

    public function nsfSection($slug)
    {
        $auditDocs = collect();
        $generalDocs = collect();
        $associations = collect();
        $nationalEvents = collect();
        $internationalEvents = collect();
        $antiDopingNote = null;

        try {
            if ($slug === 'finance') {
                $auditDocs = Documents::where('type', '=', 'AUDIT & ACCOUNTING')->orderBy('name')->get();
            } elseif (in_array($slug, ['constitution', 'recognition'], true)) {
                $generalDocs = Documents::where('type', '=', 'DOCUMENTS')->orderBy('name')->get();
            } elseif ($slug === 'affiliations') {
                $associations = Association::orderBy('name')->get();
            } elseif ($slug === 'events_calendar') {
                $natTypeId = DB::table('event_type')->where('event_type', '=', 'national_event')->value('id');
                if ($natTypeId) {
                    $nationalEvents = Events::where('eventType_id', '=', $natTypeId)->orderBy('Date', 'desc')->get();
                }
            } elseif ($slug === 'international') {
                $intlTypeId = DB::table('event_type')->where('event_type', '=', 'international_event')->value('id');
                if ($intlTypeId) {
                    $internationalEvents = Events::where('eventType_id', '=', $intlTypeId)->orderBy('Date', 'desc')->get();
                }
            } elseif ($slug === 'anti_doping') {
                $antiDopingNote = AntiDoping::orderBy('created_at', 'desc')->first();
            }
        } catch (\Throwable $e) {
            // Gracefully render page structure even if optional DB query is unavailable
        }

        return view('pages.main.nsf.section')->with([
            'slug' => $slug,
            'auditDocs' => $auditDocs,
            'generalDocs' => $generalDocs,
            'associations' => $associations,
            'nationalEvents' => $nationalEvents,
            'internationalEvents' => $internationalEvents,
            'antiDopingNote' => $antiDopingNote,
        ]);
    }

    public function transparency()
    {
        $documents = collect();
        $auditDocs = collect();
        $forms = collect();

        try {
            $documents = Documents::where('type', '=', 'DOCUMENTS')->orderBy('name')->get();
            $auditDocs = Documents::where('type', '=', 'AUDIT & ACCOUNTING')->orderBy('name')->get();
            $forms = Documents::where('type', '=', 'FORMS & CIRCULARS')->orderBy('name')->get();
        } catch (\Throwable $e) {
            // Gracefully render matrix
        }

        return view('pages.main.nsf.transparency')->with([
            'documents' => $documents,
            'auditDocs' => $auditDocs,
            'forms' => $forms,
        ]);
    }


     public function taekwondo(){
          return view('pages.main.about.taekwondo')->with(
            [
                'taekwondo'=>Taekwondo::orderBy('created_at','desc')->first(),
            ]
        );
    }
    public function founding_president_message()
    {
        $msg=PresidentMessage::orderBy('created_at','desc')->first();
        return view('pages.main.about.organisation.founding_president_message')->with('msg',$msg);
    }

    public function governance()
    {
        return view('pages.main.about.organisation.governance')->with('governance',Governance::orderBy('position','asc')->get());
    }
    public function election()
    {
        $elections = collect();
        if (\App\Models\Election::ensureTableExists()) {
            $elections = \App\Models\Election::where('is_active', true)
                ->orderBy('display_order', 'asc')
                ->orderByDesc('published_date')
                ->orderByDesc('published_time')
                ->orderByDesc('id')
                ->get();
        }
        return view('pages.main.about.organisation.election', compact('elections'));
    }
    public function secretariat()
    {
        $msg=Secretariat::orderBy('created_at','desc')->first();
        return view('pages.main.about.organisation.secretariat')->with('msg',$msg);
    }

    public function management()
    {
        return view('pages.main.about.organisation.management')->with('management',Management::orderBy('position','asc')->get());
    }
    public function department()
    {
        return view('pages.main.about.organisation.department')->with('department',Department::orderBy('position','asc')->get());
    }
    public function patronsandadviser()
    {
        return view('pages.main.about.organisation.patronsandadviser')->with('patrons',Patrons::orderBy('position','asc')->get());
    }
    public function committee_commission()
    {
        $committees = Committee::get();
        return view('pages.main.about.committee_commission.index')->with('committees',$committees);
    }
 public function committee_commission_detail($commitee_id,$committee_name)
    {
        
        $members=CommitteeMember::where('committee_id','=',$commitee_id)->get();
        // dd($members);
        $title = ucwords(str_replace('_', ' ', $committee_name));
        return view('pages.main.about.committee_commission.detail')->with(['title'=>$title,'members'=> $members]);
    }

    public function documentationanddownloads()
    {

        return view('pages.main.about.documentationanddownloads')->with([
                'documents'=>Documents::orderBy('name')->where('type','=','DOCUMENTS')->get(),
                'audit'=>Documents::orderBy('name')->where('type','=','AUDIT & ACCOUNTING')->get(),
                'forms'=>Documents::orderBy('name')->where('type','=','FORMS & CIRCULARS')->get(),
        ]);
    }

      // rulesandregulations
      public function rulesandregulations()
      {
          $rnr=RulesAndRegulations::orderBy('created_at','desc')->get();
          return view('pages.main.rulesandregulations.index')->with('rnr',$rnr);
      }
      public function rulesandregulationsDetails($rulename)
      {

          $rnr=RulesAndRegulations::where('name','=',$rulename)->first();

          $title = ucwords(str_replace('_', ' ', $rulename));
          return view('pages.main.rulesandregulations.detail')->with(['title'=>$title,'rnr'=>$rnr]);
      }


    // Events
    public function events($event_type)
    {
        // $events=Events::where('eventType','=',ucwords(str_replace('_', ' ', substr($event_type, 0, -1))))->get();
        $event_type_id = DB::table('event_type')->where('event_type','=',$event_type)->value('id');

        $events = Events::where('eventType_id','=',$event_type_id)->orderBy('Date','desc')->get();
        //  dd($events);
        $title = ucwords(str_replace('_', ' ', $event_type));

        $path= url('/').'/events/'.$title;

        $shareComponent  =  $this->socialMedia($path);

        return view('pages.main.events.index')->with(['title'=>$title,'events'=>$events,
                                                    'shareComponent'=>$shareComponent
                                                 ]);
    }

    public function events_details($id,$title_in)
    {
        // dd($id);

        // $events=Events::where('id','=',ucwords(str_replace('_', ' ', substr($event_type, 0, -1))))->get();

        $events=Events::where('id','=',$id)->first();

        $event_type = DB::table('event_type')->where('id','=',$events->eventType_id)->pluck('event_type')[0];
         //  dd($events);
        // $title_in = Events::where('id','=',$id)->pluck('title');

        $title = ucwords(str_replace('_', ' ', $event_type));

                return view('pages.main.events.event_details')->with(['title'=>$title,'events'=>$events]);
    }

    public function news_letter()
    {
        return view('pages.main.media.news_letter');
    }


    public function international_news()
    {
        $news = News::where('type','=','international_news')->get();

        $title = ucwords(str_replace('_', ' ', 'international_news'));

        return view('pages.main.media.news.index')->with(['title'=>$title,'news'=>$news]);
    }

    public function national_news()
    {

        $news =  News::where('type','=','national_news')->get();
        $title = ucwords(str_replace('_', ' ', 'national_news'));



        return view('pages.main.media.news.index')->with(['title'=>$title,'news'=>$news]);

    }
    public function national_news_details($id,$title_in)
    {
        $news=News::where('id','=',$id)->first();

        $title = ucwords(str_replace('_', ' ', 'nataional_news'));
        $path= url('/').'/national_news/'.$id.'/'.$title_in;

        $shareComponent  =  $this->socialMedia($path);

        return view('pages.main.media.news.details')->with(['title'=>$title,'news'=>$news,'shareComponent'=>$shareComponent]);

    }

    public function image_album(){
        $album=Album::where('parent_id',0)->where('status',1)->orderBy('timestamp','desc')->get();
        return view('pages.main.media.photo.index')->with('album',$album);
    }
    public function alblum_folder($album_id){
        $gallery=ImageGallery::orderBy('created_at','desc')->where('album_name','=',$album_name)->paginate(9);
        $title = ucwords(str_replace('_', ' ', $album_name));
        $path= url('/').'/image_gallery/'.$title;

        $shareComponent  =  $this->socialMedia($path);
        return view('pages.main.media.photo.details')->with(['title'=>$title,'gallery'=>$gallery,'shareComponent'=>$shareComponent]);
    }
    public function image_gallery(Request $request,$album_id,$album_name){
        $nested = Album::where('id',$album_id)->value('nested');
        $parent_album_id = $album_id;
        $folder_id = $request->input('folder_id');
        $sub_folder_count = 0; // this is written for future purpose
        $is_folder = 0;
        $first_image =array();
        
        if(isset($folder_id)){
            $album_id = $folder_id;
            $is_folder = 1;
            $child_folders = Album::orderBy('created_at','desc')->where('parent_id','=',$folder_id)->get();
            if(sizeof($child_folders)>0){
                $album_id = $folder_id;
                $nested = 1;
            }else{
                $nested = 0;
            }
        }
 
        if($nested){
            $folders=Album::orderBy('created_at','desc')->where('parent_id','=',$album_id)->get();
            $title = ucwords(str_replace('_', ' ', $album_name));
            $path= url('/').'/image_gallery/'.$title;
            $shareComponent  =  $this->socialMedia($path);
        //    dd($folders);
         
        foreach($folders as $folder){
            $get_path= DB::table('image_galleries')->where('album_id','=',$folder['id'])->latest()->first();
           
            $folder['first_image_path'] =$get_path->image_path;
            // array_push($first_image,$get_path->image_path);
        }

        //    dd($folders);

            return view('pages.main.media.photo.details')->with(['first_image' => $first_image,'nested'=>$nested,'album_name'=>$album_name,'is_folder'=>$is_folder,'title'=>$title,'folders'=>$folders,'shareComponent'=>$shareComponent]);
        }else{
            $gallery=ImageGallery::orderBy('created_at','desc')->where('album_id','=',$album_id)->paginate(9);
            $title = ucwords(str_replace('_', ' ', $album_name));
            $path= url('/').'/image_gallery/'.$title;
            $shareComponent  =  $this->socialMedia($path);
            
            return view('pages.main.media.photo.details')->with(['parent_album_id'=>$parent_album_id,'album_id'=>$album_id,'album_name'=>$album_name,'is_folder'=>$is_folder,'nested'=>$nested,'title'=>$title,'gallery'=>$gallery,'shareComponent'=>$shareComponent]);
        }
       
    }
    public function video_album(){
        $album=VideoAlbum::orderBy('timestamp','asc')->get();
        return view('pages.main.media.video.index')->with('album',$album);
    }
    public function video_gallery($album_id,$album_name){
        $gallery=VideoGallery::orderBy('created_at','desc')->where('album_id','=',$album_id)->get();

        $title = ucwords(str_replace('_', ' ', $album_name));
        $path= url('/').'/video_gallery/'.$album_id.'/'.$title;
        $shareComponentVideoLink =

        $shareComponent  =  $this->socialMedia($path);
        return view('pages.main.media.video.details')->with(['title'=>$title,'gallery'=>$gallery,'shareComponent'=>$shareComponent,'shareComponentVideoLink'=>$shareComponentVideoLink]);
    }

    public function awardsandhonorured()
    {
        $awards=Awards::orderBy('created_at','desc')->get();
        return view('pages.main.tfitent.awardsandhonorured.index')->with(['title'=>'Be a volunteer with India Taekwondo','awards'=>$awards]);
    }
    public function awardsandhonorureddetails($awardname)
    {
        $title = ucwords(str_replace('_', ' ', $awardname));
        $awards=Awards::where('title','=',$title)->first();
        return view('pages.main.tfitent.awardsandhonorured.details')->with(['title'=>$title,'award'=>$awards]);
    }

    public function halloffame()
    {
        $awards=HallOfFame::orderBy('created_at','desc')->get();
        return view('pages.main.tfitent.halloffame.index')->with(['title'=>'Get Newsletters','awards'=>$awards]);

    }
    public function halloffamedetails($awardname)
    {
        $title = ucwords(str_replace('_', ' ', $awardname));
        $awards=HallOfFame::where('title','=',$title)->first();
        return view('pages.main.tfitent.halloffame.details')->with(['title'=>$title,'award'=>$awards]);
    }

    public function antidoping()
    {
        $title = 'Anti-Doping (WADA & NADA)';
        $antidoping=AntiDoping::orderBy('created_at','desc')->first();
        return view('pages.main.tfitent.antidoping.index')->with(['antidoping'=>$antidoping,'title'=>$title]);
    }


    public function education()
    {
        // $title = ucwords(str_replace('_', ' ', $educationName));
        // $antidoping=Education::orderBy('created_at','desc')->where('title','=',$educationName)->first();
        return view('pages.main.tfitent.education.index');
    }

    // public function JoinTFI(){

    //     return view('pages.main.create_tfi');
    // }

    public function contact()
    {
        return view('pages.main.contact');
    }
    public function contactUpload(Request $request)
    {
        // dd($request->input('contactName'));
        return view('pages.main.contact')->with('success','We have recieved your message and will contact you soon');
    }
    public function association($associationType)
    {
        $title = ucwords(str_replace('_', ' ', $associationType));

        $type = substr($title, 0, -1);
        $member_type_id = AssociationType::where('name','=',$associationType)->value('id');
        $associations = Association::orderBy('name')->where('assoc_type_id','=',$member_type_id)->get();
        // dd($associations);
        return view('pages.main.about.members.association')->with(['title'=>$title,'type'=>$associationType,'associations'=>$associations]);
    }

    public function associationDetails($associationType,$associationName)
    {
        $associations = Association::where('name','=',$associationName)->first();
        // dd($associations);
        $title = ucwords(str_replace('_', ' ', $associationType));
        return view('pages.main.about.members.detail')->with(
            [
                'title'=>$title,
                'type'=>$associationType,
                'name'=>$associationName,
                'association'=>$associations,
            ]
        );
    }


    public function athlete_ranking()
    {
        return view('pages.main.tfitent.ranking')->with('athlete',MemberProfile::orderBy('created_at','desc')->where('type','=','athlete')->get());
    }
    public function memberprofile($type)
    {
        return view('pages.main.tfitent.memberprofile')->with(
            [
            'member'=>MemberProfile::orderBy('created_at','desc')->where('type','=',$type)->get(),
            'title'=>ucwords($type)
            ]
           );
    }

    public function results()
    {
       $results=  Results::orderBy('created_at','desc')->get();
        foreach($results as $value){
            $value['event_name'] = Events::where('id','=',$value['event_id'])->value('title');
        }
        return view('pages.main.events.results')->with('results',$results);

    }

    public function event_main($event_type,$event_name)
    {

        return view('events.index')->with([
            'event_type'=>$event_type,
            'event_name'=>$event_name,
            'event'=>Events::where('title','=',$event_name)->first(),
            'event_profile'=>EventProfile::where('event_name','=',$event_name)->first(),
            'slider'=>EventSlider::orderBy('position','asc')->where('event_name','=',$event_name)->get(),
            'news'=>NewsEvents::orderBy('date','asc')->where('event_name','=',$event_name)->get(),
            'pdf'=>ImportantPDFEvents::where('event_name','=',$event_name)->get(),
            'default'=>DefaultEvents::where('event_name','=',$event_name)->first(),
            'image'=>Album::orderBy('timestamp','asc')->where('event_name','=',$event_name)->get(),
            'video'=>EventsVideoAlbum::orderBy('timestamp','asc')->where('event_name','=',$event_name)->get()
        ]);
    }
    public function event_albums($event_type,$event_name)
    {
        return view('events.image')->with([
            'event_type'=>$event_type,
            'event_name'=>$event_name,
            'event'=>Events::where('title','=',$event_name)->first(),
            'event_profile'=>EventProfile::where('event_name','=',$event_name)->first(),
            'slider'=>EventSlider::orderBy('position','asc')->where('event_name','=',$event_name)->get(),
            'news'=>NewsEvents::orderBy('date','asc')->where('event_name','=',$event_name)->get(),
            'pdf'=>ImportantPDFEvents::where('event_name','=',$event_name)->get(),
            'default'=>DefaultEvents::where('event_name','=',$event_name)->first(),
            'image'=>Album::orderBy('timestamp','asc')->where('event_name','=',$event_name)->get(),
            'video'=>EventsVideoAlbum::orderBy('timestamp','asc')->where('event_name','=',$event_name)->get(),
        ]);
    }
    public function event_image_gallery($event_type,$event_name,$album_name)
    {
        return view('events.gallery')->with([
            'event_type'=>$event_type,
            'event_name'=>$event_name,
            'event'=>Events::where('title','=',$event_name)->first(),
            'event_profile'=>EventProfile::where('event_name','=',$event_name)->first(),
            'slider'=>EventSlider::orderBy('position','asc')->where('event_name','=',$event_name)->get(),
            'news'=>NewsEvents::orderBy('date','asc')->where('event_name','=',$event_name)->get(),
            'pdf'=>ImportantPDFEvents::where('event_name','=',$event_name)->get(),
            'default'=>DefaultEvents::where('event_name','=',$event_name)->first(),
            'image'=>Album::orderBy('timestamp','asc')->where('event_name','=',$event_name)->get(),
            'gallery'=>EventImageGallery::orderBy('created_at','asc')->where('album_name','=',$album_name)->where('event_name','=',$event_name)->get(),
            'video'=>EventsVideoAlbum::orderBy('timestamp','asc')->where('event_name','=',$event_name)->get(),
        ]);
    }
    public function event_video_albums($event_type,$event_name)
    {
        return view('events.video')->with([
            'event_type'=>$event_type,
            'event_name'=>$event_name,
            'event'=>Events::where('title','=',$event_name)->first(),
            'event_profile'=>EventProfile::where('event_name','=',$event_name)->first(),
            'slider'=>EventSlider::orderBy('position','asc')->where('event_name','=',$event_name)->get(),
            'news'=>NewsEvents::orderBy('date','asc')->where('event_name','=',$event_name)->get(),
            'pdf'=>ImportantPDFEvents::where('event_name','=',$event_name)->get(),
            'default'=>DefaultEvents::where('event_name','=',$event_name)->first(),
            'image'=>Album::orderBy('timestamp','asc')->where('event_name','=',$event_name)->get(),
            'video'=>EventsVideoAlbum::orderBy('timestamp','asc')->where('event_name','=',$event_name)->get(),
        ]);
    }
    public function event_video_gallery($event_type,$event_name,$album_name)
    {
        return view('events.video_gallery')->with([
            'event_type'=>$event_type,
            'event_name'=>$event_name,
            'album_name'=>$album_name,
            'event'=>Events::where('title','=',$event_name)->first(),
            'event_profile'=>EventProfile::where('event_name','=',$event_name)->first(),
            'slider'=>EventSlider::orderBy('position','asc')->where('event_name','=',$event_name)->get(),
            'news'=>NewsEvents::orderBy('date','asc')->where('event_name','=',$event_name)->get(),
            'pdf'=>ImportantPDFEvents::where('event_name','=',$event_name)->get(),
            'default'=>DefaultEvents::where('event_name','=',$event_name)->first(),
            'image'=>Album::orderBy('timestamp','asc')->where('event_name','=',$event_name)->get(),
            'gallery'=>EventsVideo::orderBy('created_at','asc')->where('album_name','=',$album_name)->where('event_name','=',$event_name)->get(),
            'video'=>EventsVideoAlbum::orderBy('timestamp','asc')->where('event_name','=',$event_name)->get(),
        ]);
    }

    public function event_news($event_type,$event_name)
    {
        return view('events.news')->with([
            'event_type'=>$event_type,
            'event_name'=>$event_name,
            'event'=>Events::where('title','=',$event_name)->first(),
            'event_profile'=>EventProfile::where('event_name','=',$event_name)->first(),
            'slider'=>EventSlider::orderBy('position','asc')->where('event_name','=',$event_name)->get(),
            'news'=>NewsEvents::orderBy('date','asc')->where('event_name','=',$event_name)->get(),
            'pdf'=>ImportantPDFEvents::where('event_name','=',$event_name)->get(),
            'default'=>DefaultEvents::where('event_name','=',$event_name)->first(),
            'image'=>Album::orderBy('timestamp','asc')->where('event_name','=',$event_name)->get(),
            'video'=>EventsVideoAlbum::orderBy('timestamp','asc')->where('event_name','=',$event_name)->get(),
        ]);
    }
    public function event_results($event_type,$event_name)
    {
        return view('events.results')->with([
            'event_type'=>$event_type,
            'event_name'=>$event_name,
            'event'=>Events::where('title','=',$event_name)->first(),
            'event_profile'=>EventProfile::where('event_name','=',$event_name)->first(),
            'slider'=>EventSlider::orderBy('position','asc')->where('event_name','=',$event_name)->get(),
            'news'=>NewsEvents::orderBy('date','asc')->where('event_name','=',$event_name)->get(),
            'pdf'=>ImportantPDFEvents::where('event_name','=',$event_name)->get(),
            'default'=>DefaultEvents::where('event_name','=',$event_name)->first(),
            'image'=>Album::orderBy('timestamp','asc')->where('event_name','=',$event_name)->get(),
            'video'=>EventsVideoAlbum::orderBy('timestamp','asc')->where('event_name','=',$event_name)->get(),
            'results'=>EventResults::orderBy('date','asc')->where('event_name','=',$event_name)->get(),
        ]);
    }




    public function state_main($state_name)
    {
        return view('state.index')->with([
            'committee'=>AssociationCommittee::where('state_name','=',$state_name)->get(),
            'state_name'=>$state_name,
            'slider'=>AssociationSlider::orderBy('position','asc')->where('state_name','=',$state_name)->get(),
            'state_profile'=>AssociationProfile::where('state_name','=',$state_name)->first(),
            'news'=>AssociationNews::where('state_name','=',$state_name)->get(),
            'default'=>DefaultAssociation::where('state_name','=',$state_name)->first(),
            'image'=>AssociationAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'video'=>AssociationVideoAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),

        ]);
    }
    public function state_president_message($state_name)
    {
        return view('state.president_message')->with([
            'committee'=>AssociationCommittee::where('state_name','=',$state_name)->get(),
            'state_name'=>$state_name,
            'title'=>' President Message',
            'slider'=>AssociationSlider::orderBy('position','asc')->where('state_name','=',$state_name)->get(),
            'state_profile'=>AssociationProfile::where('state_name','=',$state_name)->first(),
            'news'=>AssociationNews::where('state_name','=',$state_name)->get(),
            'default'=>DefaultAssociation::where('state_name','=',$state_name)->first(),
            'image'=>AssociationAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'video'=>AssociationVideoAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'context'=>AssociationPresidentMessage::where('state_name','=',$state_name)->first(),

        ]);
    }
    public function state_secretary_message($state_name)
    {
        return view('state.president_message')->with([
            'committee'=>AssociationCommittee::where('state_name','=',$state_name)->get(),
            'state_name'=>$state_name,
            'title'=>' Secretary Message',
            'slider'=>AssociationSlider::orderBy('position','asc')->where('state_name','=',$state_name)->get(),
            'state_profile'=>AssociationProfile::where('state_name','=',$state_name)->first(),
            'news'=>AssociationNews::where('state_name','=',$state_name)->get(),
            'default'=>DefaultAssociation::where('state_name','=',$state_name)->first(),
            'image'=>AssociationAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'video'=>AssociationVideoAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'context'=>AssociationSecretaryMessage::where('state_name','=',$state_name)->first(),

        ]);
    }
    public function state_governacne($state_name)
    {
        return view('state.governance')->with([
            'committee'=>AssociationCommittee::where('state_name','=',$state_name)->get(),
            'state_name'=>$state_name,
            'title'=>'Governance',
            'slider'=>AssociationSlider::orderBy('position','asc')->where('state_name','=',$state_name)->get(),
            'state_profile'=>AssociationProfile::where('state_name','=',$state_name)->first(),
            'news'=>AssociationNews::where('state_name','=',$state_name)->get(),
            'default'=>DefaultAssociation::where('state_name','=',$state_name)->first(),
            'image'=>AssociationAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'video'=>AssociationVideoAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'context'=>AssociationSecretaryMessage::where('state_name','=',$state_name)->first(),
            'member'=>AssociationGovernance::where('state_name','=',$state_name)->get(),

        ]);
    }
    public function state_patrons($state_name)
    {
        return view('state.governance')->with([
            'committee'=>AssociationCommittee::where('state_name','=',$state_name)->get(),
            'state_name'=>$state_name,
            'title'=>'Patrons and Adviser',
            'slider'=>AssociationSlider::orderBy('position','asc')->where('state_name','=',$state_name)->get(),
            'state_profile'=>AssociationProfile::where('state_name','=',$state_name)->first(),
            'news'=>AssociationNews::where('state_name','=',$state_name)->get(),
            'default'=>DefaultAssociation::where('state_name','=',$state_name)->first(),
            'image'=>AssociationAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'video'=>AssociationVideoAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'context'=>AssociationSecretaryMessage::where('state_name','=',$state_name)->first(),
            'member'=>AssociationPatrons::where('state_name','=',$state_name)->get(),

        ]);
    }
    public function state_committee($state_name,$committee_name)
    {
        return view('state.governance')->with([
            'committee'=>AssociationCommittee::where('state_name','=',$state_name)->get(),
            'member'=>AssociationCommitteeMember::where('state_name','=',$state_name)->where('committee','=',$committee_name)->get(),
            'state_name'=>$state_name,
            'title'=>$committee_name,
            'slider'=>AssociationSlider::orderBy('position','asc')->where('state_name','=',$state_name)->get(),
            'state_profile'=>AssociationProfile::where('state_name','=',$state_name)->first(),
            'news'=>AssociationNews::where('state_name','=',$state_name)->get(),
            'default'=>DefaultAssociation::where('state_name','=',$state_name)->first(),
            'image'=>AssociationAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'video'=>AssociationVideoAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'context'=>AssociationSecretaryMessage::where('state_name','=',$state_name)->first(),
            'member'=>AssociationPatrons::where('state_name','=',$state_name)->get(),

        ]);
    }
    public function state_documents($state_name)
    {
        return view('state.documents')->with([
            'committee'=>AssociationCommittee::where('state_name','=',$state_name)->get(),
            'audit'=>AssociationDocuments::where('state_name','=',$state_name)->where('type','=','AUDIT & ACCOUNTING')->get(),
            'forms'=>AssociationDocuments::where('state_name','=',$state_name)->where('type','=','FORMS & CIRCULARS')->get(),
            'documents'=>AssociationDocuments::where('state_name','=',$state_name)->where('type','=','DOCUMENTS')->get(),
            'state_name'=>$state_name,
            'title'=>'Documents and Downloads',
            'slider'=>AssociationSlider::orderBy('position','asc')->where('state_name','=',$state_name)->get(),
            'state_profile'=>AssociationProfile::where('state_name','=',$state_name)->first(),
            'news'=>AssociationNews::where('state_name','=',$state_name)->get(),
            'default'=>DefaultAssociation::where('state_name','=',$state_name)->first(),
            'image'=>AssociationAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'video'=>AssociationVideoAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'context'=>AssociationSecretaryMessage::where('state_name','=',$state_name)->first(),
            'member'=>AssociationPatrons::where('state_name','=',$state_name)->get(),
        ]);
    }
    public function state_contact($state_name)
    {
        return view('state.contact')->with([
            'committee'=>AssociationCommittee::where('state_name','=',$state_name)->get(),
            'audit'=>AssociationDocuments::where('state_name','=',$state_name)->where('type','=','AUDIT & ACCOUNTING')->get(),
            'forms'=>AssociationDocuments::where('state_name','=',$state_name)->where('type','=','FORMS & CIRCULARS')->get(),
            'documents'=>AssociationDocuments::where('state_name','=',$state_name)->where('type','=','DOCUMENTS')->get(),
            'state_name'=>$state_name,
            'title'=>'Documents and Downloads',
            'slider'=>AssociationSlider::orderBy('position','asc')->where('state_name','=',$state_name)->get(),
            'state_profile'=>AssociationProfile::where('state_name','=',$state_name)->first(),
            'news'=>AssociationNews::where('state_name','=',$state_name)->get(),
            'default'=>DefaultAssociation::where('state_name','=',$state_name)->first(),
            'image'=>AssociationAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'video'=>AssociationVideoAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'context'=>AssociationSecretaryMessage::where('state_name','=',$state_name)->first(),
            'member'=>AssociationPatrons::where('state_name','=',$state_name)->get(),
        ]);
    }
    public function state_news($state_name)
    {
        return view('state.news')->with([
            'committee'=>AssociationCommittee::where('state_name','=',$state_name)->get(),
            'audit'=>AssociationDocuments::where('state_name','=',$state_name)->where('type','=','AUDIT & ACCOUNTING')->get(),
            'forms'=>AssociationDocuments::where('state_name','=',$state_name)->where('type','=','FORMS & CIRCULARS')->get(),
            'documents'=>AssociationDocuments::where('state_name','=',$state_name)->where('type','=','DOCUMENTS')->get(),
            'state_name'=>$state_name,
            'title'=>'Documents and Downloads',
            'slider'=>AssociationSlider::orderBy('position','asc')->where('state_name','=',$state_name)->get(),
            'state_profile'=>AssociationProfile::where('state_name','=',$state_name)->first(),
            'news'=>AssociationNews::where('state_name','=',$state_name)->get(),
            'default'=>DefaultAssociation::where('state_name','=',$state_name)->first(),
            'image'=>AssociationAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'video'=>AssociationVideoAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'context'=>AssociationSecretaryMessage::where('state_name','=',$state_name)->first(),
            'member'=>AssociationPatrons::where('state_name','=',$state_name)->get(),
        ]);
    }
    public function state_image_album($state_name)
    {
        return view('state.image_album')->with([
            'committee'=>AssociationCommittee::where('state_name','=',$state_name)->get(),
            'state_name'=>$state_name,
            'title'=>'Image Albums',
            'slider'=>AssociationSlider::orderBy('position','asc')->where('state_name','=',$state_name)->get(),
            'state_profile'=>AssociationProfile::where('state_name','=',$state_name)->first(),
            'news'=>AssociationNews::where('state_name','=',$state_name)->get(),
            'default'=>DefaultAssociation::where('state_name','=',$state_name)->first(),
            'image'=>AssociationAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'video'=>AssociationVideoAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'context'=>AssociationSecretaryMessage::where('state_name','=',$state_name)->first(),
            'member'=>AssociationPatrons::where('state_name','=',$state_name)->get(),
        ]);
    }
    public function state_image_gallery($state_name,$album_name)
    {
        return view('state.image_gallery')->with([
            'committee'=>AssociationCommittee::where('state_name','=',$state_name)->get(),
            'state_name'=>$state_name,
            'gallery'=>AssociationImageGallery::where('album_name','=',$album_name)->where('state_name','=',$state_name)->get(),
            'title'=>$album_name,
            'slider'=>AssociationSlider::orderBy('position','asc')->where('state_name','=',$state_name)->get(),
            'state_profile'=>AssociationProfile::where('state_name','=',$state_name)->first(),
            'news'=>AssociationNews::where('state_name','=',$state_name)->get(),
            'default'=>DefaultAssociation::where('state_name','=',$state_name)->first(),
            'image'=>AssociationAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'video'=>AssociationVideoAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'context'=>AssociationSecretaryMessage::where('state_name','=',$state_name)->first(),
            'member'=>AssociationPatrons::where('state_name','=',$state_name)->get(),
        ]);
    }

    public function state_video_album($state_name)
    {
        return view('state.video_album')->with([
            'committee'=>AssociationCommittee::where('state_name','=',$state_name)->get(),
            'state_name'=>$state_name,
            'title'=>'Image Albums',
            'slider'=>AssociationSlider::orderBy('position','asc')->where('state_name','=',$state_name)->get(),
            'state_profile'=>AssociationProfile::where('state_name','=',$state_name)->first(),
            'news'=>AssociationNews::where('state_name','=',$state_name)->get(),
            'default'=>DefaultAssociation::where('state_name','=',$state_name)->first(),
            'image'=>AssociationAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'video'=>AssociationVideoAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'context'=>AssociationSecretaryMessage::where('state_name','=',$state_name)->first(),
            'member'=>AssociationPatrons::where('state_name','=',$state_name)->get(),
        ]);
    }

    public function state_video_gallery($state_name,$album_name)
    {
        return view('state.video_gallery')->with([
            'committee'=>AssociationCommittee::where('state_name','=',$state_name)->get(),
            'state_name'=>$state_name,
            'gallery'=>AssociationVideo::where('album_name','=',$album_name)->where('state_name','=',$state_name)->get(),
            'title'=>$album_name,
            'slider'=>AssociationSlider::orderBy('position','asc')->where('state_name','=',$state_name)->get(),
            'state_profile'=>AssociationProfile::where('state_name','=',$state_name)->first(),
            'news'=>AssociationNews::where('state_name','=',$state_name)->get(),
            'default'=>DefaultAssociation::where('state_name','=',$state_name)->first(),
            'image'=>AssociationAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'video'=>AssociationVideoAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'context'=>AssociationSecretaryMessage::where('state_name','=',$state_name)->first(),
            'member'=>AssociationPatrons::where('state_name','=',$state_name)->get(),
        ]);
    }
    public function state_district($state_name)
    {
        return view('state.district')->with([
            'committee'=>AssociationCommittee::where('state_name','=',$state_name)->get(),
            'association'=>Association::where('type','=','district_association')->where('state_name','=',$state_name)->get(),
            'audit'=>AssociationDocuments::where('state_name','=',$state_name)->where('type','=','AUDIT & ACCOUNTING')->get(),
            'forms'=>AssociationDocuments::where('state_name','=',$state_name)->where('type','=','FORMS & CIRCULARS')->get(),
            'documents'=>AssociationDocuments::where('state_name','=',$state_name)->where('type','=','DOCUMENTS')->get(),
            'state_name'=>$state_name,
            'title'=>'Documents and Downloads',
            'slider'=>AssociationSlider::orderBy('position','asc')->where('state_name','=',$state_name)->get(),
            'state_profile'=>AssociationProfile::where('state_name','=',$state_name)->first(),
            'news'=>AssociationNews::where('state_name','=',$state_name)->get(),
            'default'=>DefaultAssociation::where('state_name','=',$state_name)->first(),
            'image'=>AssociationAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'video'=>AssociationVideoAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'context'=>AssociationSecretaryMessage::where('state_name','=',$state_name)->first(),
            'member'=>AssociationPatrons::where('state_name','=',$state_name)->get(),
        ]);
    }
    public function state_other($state_name)
    {
        return view('state.other')->with([
            'committee'=>AssociationCommittee::where('state_name','=',$state_name)->get(),
            'association'=>Association::where('type','=','other_association')->where('state_name','=',$state_name)->get(),
            'audit'=>AssociationDocuments::where('state_name','=',$state_name)->where('type','=','AUDIT & ACCOUNTING')->get(),
            'forms'=>AssociationDocuments::where('state_name','=',$state_name)->where('type','=','FORMS & CIRCULARS')->get(),
            'documents'=>AssociationDocuments::where('state_name','=',$state_name)->where('type','=','DOCUMENTS')->get(),
            'state_name'=>$state_name,
            'title'=>'Documents and Downloads',
            'slider'=>AssociationSlider::orderBy('position','asc')->where('state_name','=',$state_name)->get(),
            'state_profile'=>AssociationProfile::where('state_name','=',$state_name)->first(),
            'news'=>AssociationNews::where('state_name','=',$state_name)->get(),
            'default'=>DefaultAssociation::where('state_name','=',$state_name)->first(),
            'image'=>AssociationAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'video'=>AssociationVideoAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'context'=>AssociationSecretaryMessage::where('state_name','=',$state_name)->first(),
            'member'=>AssociationPatrons::where('state_name','=',$state_name)->get(),
        ]);
    }
    public function state_events($state_name)
    {
        return view('state.event')->with([
            'committee'=>AssociationCommittee::where('state_name','=',$state_name)->get(),
            'association'=>Association::where('type','=','other_association')->where('state_name','=',$state_name)->get(),
            'audit'=>AssociationDocuments::where('state_name','=',$state_name)->where('type','=','AUDIT & ACCOUNTING')->get(),
            'forms'=>AssociationDocuments::where('state_name','=',$state_name)->where('type','=','FORMS & CIRCULARS')->get(),
            'documents'=>AssociationDocuments::where('state_name','=',$state_name)->where('type','=','DOCUMENTS')->get(),
            'event'=>AssociationEvent::where('eventType','=','state_event')->get(),
            'state_name'=>$state_name,
            'title'=>'Documents and Downloads',
            'slider'=>AssociationSlider::orderBy('position','asc')->where('state_name','=',$state_name)->get(),
            'state_profile'=>AssociationProfile::where('state_name','=',$state_name)->first(),
            'news'=>AssociationNews::where('state_name','=',$state_name)->get(),
            'default'=>DefaultAssociation::where('state_name','=',$state_name)->first(),
            'image'=>AssociationAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'video'=>AssociationVideoAlbum::orderBy('timestamp','asc')->where('state_name','=',$state_name)->get(),
            'context'=>AssociationSecretaryMessage::where('state_name','=',$state_name)->first(),
            'member'=>AssociationPatrons::where('state_name','=',$state_name)->get(),
        ]);
    }


}
