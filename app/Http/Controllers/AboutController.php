<?php

namespace App\Http\Controllers;

use App\Models\DiscipleshipClass;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        // Get discipleship classes grouped by category
        $discipleshipClasses = DiscipleshipClass::active()
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        // Church info
        $churchInfo = [
            'vision' => 'Menjadi gereja yang hidup, bertumbuh, dan mengasihi untuk kemuliaan Tuhan',
            'mission' => 'Membawa jiwa-jiwa kepada Kristus dan memuridkan mereka menjadi murid yang dewasa rohani',
            'address' => 'Jl. Contoh No. 123, Jakarta Barat 11220',
            'phone' => '+62 21 1234 5678',
            'email' => 'info@wcmwebsite.com',
            'schedule' => [
                'Minggu Pagi' => '08:00 - 10:00 WIB',
                'Minggu Sore' => '17:00 - 19:00 WIB',
                'Rabu Doa' => '19:00 - 21:00 WIB',
            ]
        ];

        return view('about', compact('discipleshipClasses', 'churchInfo'));
    }
}