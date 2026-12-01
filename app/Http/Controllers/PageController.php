<?php

namespace App\Http\Controllers;

use App\Models\Campus;
use App\Models\Courses;
use App\Models\Dormitory;
use App\Models\Events;
use App\Models\Facultys;
use App\Models\Grant;
use App\Models\Major;
use App\Models\News;
use App\Models\Teacher;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function index()
    {
        $courses = Courses::latest()->take(3)->get();
        $teachers = Teacher::latest()->take(3)->get();
        $majors = Major::latest()->take(5)->skip(1)->get();
        $major = Major::latest()->take(1)->get();// faqat bitta
        $programs = Major::count();
        $students = Major::sum('students');
        $majorsCount = Major::count();
        $campusImage = Campus::latest()->take(1)->get();
        $galleries = Campus::whereNotNull('image')->latest()->take(3)->get();
        $studentsNews = News::where('category', 'Talabalar')->latest()->take(3)->get();
        $studentNews = News::where('category', 'Talabalar')->latest()->take(1)->get();
        $Allnews = News::orderBy('created_at', 'asc')->get();
        $events = Events::orderBy('created_at', 'asc')->get();
        $totalTeachers = Teacher::count();
        $user = Auth::user();

        $notifications = $user ? $user->notifications()->latest()->get() : collect();
        $unread = $user ? $user->unreadNotifications()->count() : 0;
        $ratio = $totalTeachers > 0 ? round($students / $totalTeachers) : 0;
        $ratioFormatted = $ratio . ':1';
        return view("front-end.welcome", compact(
            'notifications',
            'unread',
            'courses',
            'teachers',
            'majors',
            'major',
            'programs',
            'students',
            'studentsNews',
            'studentNews',
            'majorsCount',
            'campusImage',
            'Allnews',
            'events',
            'galleries',
            'ratio'
        ));
    }

    public function about()
    {
        $majorsCount = Major::count();
        $campusImage = Dormitory::whereNotNull('image')->get();
        $teachers = Teacher::latest()->get();
        return view("front-end.about", compact('majorsCount', 'campusImage', 'teachers'));
    }

    public function events()
    {
        $events = Events::paginate(10);

        $categoryCounts = Events::select('category')
            ->selectRaw('count(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        return view("front-end.event", compact('events', 'categoryCounts', ));
    }

    public function contact()
    {
        return view("front-end.contact");
    }

    public function courseDetails($id)
    {
        $cource = Courses::findOrFail($id);
        return view("front-end.courses-details");
    }

    public function courses()
    {
        $cources = Courses::latest()->get();
        return view("front-end.courses", compact('cources'));
    }

    public function pricing()
    {
        $majors = Major::orderBy('created_at', 'desc')->get();


        return view("front-end.pricing", [
            'majors' => $majors,
        ]);
    }


    public function grant()
    {
        $majors = Major::all();
        return view("front-end.grants", compact('majors'));
    }

    public function myapps()
    {
        $applications = Grant::where('user_id', auth()->id())->get();
        return view('front-end.apps-show', compact('applications'));
    }

    public function dormitory()
    {
        $dormitories = Dormitory::latest()->take(3)->get();
        $studentsNews = News::where('category', 'Talabalar')->get();
        $campuses = Campus::latest()->get();
        return view('front-end.students-life', compact('dormitories', 'studentsNews', 'campuses'));
    }

    public function news()
    {
        $news = News::orderBy('created_at', 'desc')->paginate(6);
        $news_skip1 = News::orderBy('created_at', 'desc')->offset(6)->take(5)->get();
        $latest = News::latest()->take(1)->get();

        return view('front-end.news', compact('news', 'news_skip1', 'latest'));
    }

    public function clearAll()
    {
        $user = auth()->user();

        // Barcha notificationlarni o‘chirish
        $user->notifications()->delete();

        return back()->with('success', 'Barcha bildirishnomalar o‘chirildi.');
    }


    public function academicCalendar()
    {
        return view('front-end.academic_calendar');
    }
    public function paymentStructure()
    {
        return view('front-end.payment_structure');
    }
    public function academicPrograms()
    {
        return view('front-end.academic_programs');
    }
    public function academicLogin()
    {
        return view('front-end.academic_login');
    }
    public function lhccBooking()
    {
        return view('front-end.lhcc_booking');
    }
    public function academicDocsRequest()
    {
        return view('front-end.academic_docs_request');
    }
    public function researchAwards()
    {
        return view('front-end.research_awards');
    }
    public function director()
    {
        $direktors = Teacher::where('role', 'Direktor')->get();
        return view('front-end.director', [
            'direktors' => $direktors,
        ]);
    }
    public function rector()
    {
        $rektors = Teacher::where('role', 'Rektor')->get();
        return view('front-end.rector', [
            'rektors' => $rektors,
        ]);
    }
    public function viceRectors()
    {
        $vice_rectors = Teacher::where('role', 'Prorektor')->get();
        return view('front-end.vice_rectors', [
            'vice_rectors' => $vice_rectors,
        ]);
    }
    public function deans()
    {
        $deans = Teacher::whereIn('role', ['Dekan', "Dekan o'rinbosari"])->get();

        return view('front-end.deans', [
            'deans' => $deans,
        ]);
    }
    public function departmentHead()
    {
        $departmentHead = Teacher::where('role', 'Kanfedra mudiri')->get();
        return view('front-end.department_head', [
            'departmentHead' => $departmentHead
        ]);
    }
    public function professors()
    {
        $professors = Teacher::whereIn('teacher_position', [
            'Professor',
            "Qo'shma Professor",
            'Emeritus Professor',
            'Mehmon Professor',
        ])->get();

        return view('front-end.professors', [
            'professors' => $professors,
        ]);

    }
    public function allTeachers()
    {
        $allTeachers = Teacher::all();

        return view('front-end.all_teachers', [
            'allTeachers' => $allTeachers
        ]);
    }
    public function registrarOffice()
    {
        $registrator = Teacher::where('role', 'Registrator')->get();
        return view('front-end.registrar_office', [
            'registrator' => $registrator
        ]);
    }
    public function premiumClub()
    {
        $premium  = News::where('category','Talabalar premium klubi')->paginate(10);
        return view('front-end.premium_club',[
            'premium'=>$premium,
        ]);
    }
    public function locations()
    {
        $campus = Campus::latest()->get();
        return view('front-end.locations',[
            'campus'=>$campus,
        ]);
    }
    public function faculties()
    {
        $faculties = Facultys::latest()->get();
        return view('front-end.faculties',[
            'faculties'=>$faculties,
        ]);
    }
    public function faq()
    {
        return view('front-end.faq');
    }
    public function studentResidence()
    {
        $ttj = Dormitory::where('category', 'Talabalar turar joyi')->get();
        return view('front-end.student_residence', [
            'ttj' => $ttj,
        ]);
    }
    public function temporaryApartments()
    {
        $ttj = Dormitory::where('category', 'Vaqtinchalik turarjoy uylari (kvratira)')->get();
        return view('front-end.temporary_apartments', [
            'ttj' => $ttj,
        ]);
    }
    public function sports()
    {
        $sport = News::where('category', 'sport')->paginate(10);
        return view('front-end.sports', [
            'sport' => $sport
        ]);
    }
    public function decanat()
    {
        return view('front-end.decanat');
    }
    public function masterAdmission()
    {
        return view('front-end.master_admission');
    }
    public function phdAdmission()
    {
        return view('front-end.phd_admission');
    }
    public function resources()
    {
        return view('front-end.resources');
    }
    public function library()
    {
        return view('front-end.library');
    }
    public function alumni()
    {
        return view('front-end.alumni');
    }


    public function healthService()
    {
        return view('front-end.health_service');
    }
    public function internalCommittees()
    {
        return view('front-end.internal_committees');
    }
    public function administration()
    {
        return view('front-end.administration');
    }
    public function initiativesFunds()
    {
        return view('front-end.initiatives_funds');
    }
    public function grantsAwards()
    {
        return view('front-end.grants_awards');
    }
    public function bachelorAdmission()
    {
        return view('front-end.bachelor_admission');
    }
    public function masterAdmissionYear()
    {
        return view('front-end.master_admission_year');
    }
    public function phdAdmissionYear()
    {
        return view('front-end.phd_admission_year');
    }




}
