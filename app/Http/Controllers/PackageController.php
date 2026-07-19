<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class PackageController extends Controller
{
    public function show(string $key, Request $request)
    {
        // Master data harga (sinkron dengan register)
        $pricing = [
            'A' => [
                'key' => 'A',
                'name' => 'Paket A',
                'desc' => 'Sekolah Skala Besar',
                'roles' => 'Admin, Owner, Teacher, Student, Parent',
                'normal' => 2000000,  // harga coret tahunan
                'm1'=>140000, 'm3'=>378000, 'm6'=>672000, 'm12'=>1199999,
                'badge' => 'DISKON 40%', 'highlight' => false,
                'extras' => ['Maks. 5 owner/tenant', 'Kontrol penuh multi-tenant'],
            ],
            'B' => [
                'key' => 'B',
                'name' => 'Paket B',
                'desc' => 'Lembaga Skala Menengah',
                'roles' => 'Owner, Teacher, Student, Parent',
                'normal' => 1300000,
                'm1'=>90000, 'm3'=>243000, 'm6'=>432000, 'm12'=>699000,
                'badge' => 'DISKON 77%', 'highlight' => false,
                'extras' => ['Cukup untuk bimbel/kurus menengah', 'Tanpa ribet, fitur inti lengkap'],
            ],
            'C' => [
                'key' => 'C',
                'name' => 'Paket C',
                'desc' => 'Perorangan / Les Privat',
                'roles' => 'Teacher, Student, Parent',
                'normal' => 1000000,
                'm1'=>50000, 'm3'=>135000, 'm6'=>240000, 'm12'=>350000,
                'badge' => 'TERPOPULER', 'highlight' => true, // TERPOPULER → C
                'extras' => ['Fleksibel untuk tutor privat', 'Pengelolaan kelas sederhana'],
            ],
            'D' => [
                'key' => 'D',
                'name' => 'Paket D',
                'desc' => 'Basic Individual',
                'roles' => 'Teacher & Student',
                'normal' => 600000,
                'm1'=>35000, 'm3'=>90000, 'm6'=>162000, 'm12'=>250000,
                'badge' => 'DISKON 60%', 'highlight' => false,
                'extras' => ['Mulai dari yang esensial', 'Cocok untuk pemula'],
            ],
        ];

        abort_unless(isset($pricing[$key]), 404);

        $package = $pricing[$key];

        // durasi default dari query (opsional): m1|m3|m6|m12
        $defaultDuration = $request->query('duration', 'm12');
        if (!in_array($defaultDuration, ['m1','m3','m6','m12'])) $defaultDuration = 'm12';

        return view('auth.package-detail', [
            'package' => $package,
            'defaultDuration' => $defaultDuration,
        ]);
    }
}
