<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    private function dataMahasiswa()
    {
        return [
            [
                'nama' => 'Budi',
                'nim' => '242520074',
                'ipk' => 3.85,
            ],
            [
                'nama' => 'Santi',
                'nim' => '242520075',
                'ipk' => 3.70,
            ],
            [
                'nama' => 'Upin',
                'nim' => '242520076',
                'ipk' => 3.45,
            ],
            [
                'nama' => 'Fizi',
                'nim' => '242520077',
                'ipk' => 2.85,
            ],
            [
                'nama' => 'Dzul',
                'nim' => '242520078',
                'ipk' => 1.85,
            ],
        ];
    }

    public function profil()
    {
        $nama = 'Adhe Irma Suryani';
        $nim = '242520074';
        $prodi = 'Teknik Informatika';

        return view('mahasiswa.profil', compact(
            'nama',
            'nim',
            'prodi'
        ));
    }

    public function daftar()
    {
        $mahasiswa = $this->dataMahasiswa();

        return view('mahasiswa.daftar', compact('mahasiswa'));
    }

    public function detail($nim)
    {
        $mahasiswa = collect($this->dataMahasiswa())
            ->firstWhere('nim', $nim);

        abort_if(!$mahasiswa, 404);

        return view('mahasiswa.detail', compact('mahasiswa'));
    }
}
