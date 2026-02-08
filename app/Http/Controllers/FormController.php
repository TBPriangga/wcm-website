<?php

namespace App\Http\Controllers;

use App\Models\FormSubmission;
use Illuminate\Http\Request;

class FormController extends Controller
{
    // Baptism Form
    public function baptism()
    {
        return view('forms.baptism');
    }

    public function submitBaptism(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'birth_place' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'parent_name' => 'nullable|string|max:255',
            'testimony' => 'required|string',
        ]);

        FormSubmission::create([
            'user_id' => auth()->id(),
            'form_type' => 'baptism',
            'form_data' => $validated,
            'status' => 'pending',
        ]);

        return redirect()->route('profile.show')
            ->with('success', 'Formulir baptisan berhasil dikirim! Kami akan menghubungi Anda segera.');
    }

    // Wedding Form
    public function wedding()
    {
        return view('forms.wedding');
    }

    public function submitWedding(Request $request)
    {
        $validated = $request->validate([
            'groom_name' => 'required|string|max:255',
            'groom_birth_date' => 'required|date',
            'groom_baptized' => 'required|boolean',
            'bride_name' => 'required|string|max:255',
            'bride_birth_date' => 'required|date',
            'bride_baptized' => 'required|boolean',
            'wedding_date' => 'required|date',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
        ]);

        FormSubmission::create([
            'user_id' => auth()->id(),
            'form_type' => 'wedding',
            'form_data' => $validated,
            'status' => 'pending',
        ]);

        return redirect()->route('profile.show')
            ->with('success', 'Formulir pernikahan berhasil dikirim! Kami akan menghubungi Anda segera.');
    }

    // Child Dedication Form
    public function childDedication()
    {
        return view('forms.child-dedication');
    }

    public function submitChildDedication(Request $request)
    {
        $validated = $request->validate([
            'child_name' => 'required|string|max:255',
            'child_birth_date' => 'required|date',
            'child_gender' => 'required|in:Laki-laki,Perempuan',
            'father_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'dedication_date' => 'required|date',
        ]);

        FormSubmission::create([
            'user_id' => auth()->id(),
            'form_type' => 'child_dedication',
            'form_data' => $validated,
            'status' => 'pending',
        ]);

        return redirect()->route('profile.show')
            ->with('success', 'Formulir penyerahan anak berhasil dikirim! Kami akan menghubungi Anda segera.');
    }

    // Prayer Request Form
    public function prayerRequest()
    {
        return view('forms.prayer-request');
    }

    public function submitPrayerRequest(Request $request)
    {
        $validated = $request->validate([
            'request_type' => 'required|in:pribadi,keluarga,pekerjaan,kesehatan,lainnya',
            'prayer_request' => 'required|string',
            'is_urgent' => 'boolean',
            'is_anonymous' => 'boolean',
        ]);

        FormSubmission::create([
            'user_id' => auth()->id(),
            'form_type' => 'prayer_request',
            'form_data' => $validated,
            'status' => 'pending',
        ]);

        return redirect()->route('profile.show')
            ->with('success', 'Permintaan doa berhasil dikirim! Kami akan mendoakan Anda.');
    }

    // Counseling Form
    public function counseling()
    {
        return view('forms.counseling');
    }

    public function submitCounseling(Request $request)
    {
        $validated = $request->validate([
            'counseling_type' => 'required|in:pribadi,pernikahan,keluarga,karir,lainnya',
            'preferred_date' => 'required|date',
            'preferred_time' => 'required|in:pagi,siang,sore',
            'issue_description' => 'required|string',
            'phone' => 'required|string|max:20',
        ]);

        FormSubmission::create([
            'user_id' => auth()->id(),
            'form_type' => 'counseling',
            'form_data' => $validated,
            'status' => 'pending',
        ]);

        return redirect()->route('profile.show')
            ->with('success', 'Formulir konseling berhasil dikirim! Kami akan menghubungi Anda untuk jadwal konseling.');
    }
}