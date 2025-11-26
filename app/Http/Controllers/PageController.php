<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function processLogin(Request $request)
    {
        $username = $request->input('username');
        return redirect()->route('dashboard', ['username' => $username]);
    }

    public function dashboard(Request $request)
    {
        $username = $request->query('username', 'Guest');
        return view('dashboard', compact('username'));
    }

    public function pengelolaan(Request $request)
    {
        $username = $request->query('username', 'Guest');


        $resepKue = [
            [
                'id' => 1,
                'nama' => 'Brownies Kukus',
                'kategori' => 'Kue Basah',
                'waktu_masak' => '45 menit',
                'tingkat_kesulitan' => 'Mudah',
                'porsi' => '8 potong'
            ],
            [
                'id' => 2,
                'nama' => 'Nastar',
                'kategori' => 'Kue Kering',
                'waktu_masak' => '60 menit',
                'tingkat_kesulitan' => 'Sedang',
                'porsi' => '50 buah'
            ],
            [
                'id' => 3,
                'nama' => 'Red Velvet Cake',
                'kategori' => 'Kue Ulang Tahun',
                'waktu_masak' => '90 menit',
                'tingkat_kesulitan' => 'Sulit',
                'porsi' => '12 slice'
            ],
            [
                'id' => 4,
                'nama' => 'Cookies Coklat Chip',
                'kategori' => 'Kue Kering',
                'waktu_masak' => '30 menit',
                'tingkat_kesulitan' => 'Mudah',
                'porsi' => '24 buah'
            ],
            [
                'id' => 5,
                'nama' => 'Bolu Pandan',
                'kategori' => 'Kue Basah',
                'waktu_masak' => '50 menit',
                'tingkat_kesulitan' => 'Mudah',
                'porsi' => '10 potong'
            ],
            [
                'id' => 6,
                'nama' => 'Cheese Cake Jepang',
                'kategori' => 'Kue Premium',
                'waktu_masak' => '120 menit',
                'tingkat_kesulitan' => 'Sulit',
                'porsi' => '8 slice'
            ]
        ];

        return view('pengelolaan', compact('resepKue', 'username'));
    }

    public function profile(Request $request)
    {
        $username = $request->query('username', 'Guest');
        return view('profile', compact('username'));
    }
}
