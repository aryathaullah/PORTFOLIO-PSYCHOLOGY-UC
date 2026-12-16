<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GaleriController extends Controller{

    public function index(Request $request){

        // Data sementara (dummy), nanti diganti query ke tabel projects
        // contoh nanti: Project::with(['category', 'assignment', 'members'])->where('status', 'approved')->latest()->paginate(9)
        $projects = collect([
            (object) [
                'judul' => 'Aplikasi Jurnal Emosi Remaja',
                'kategori' => 'Aplikasi',
                'thumbnail' => null,
                'ada_video' => false,
                'matkul' => 'Psikologi Perkembangan',
                'tugas' => 'ALP 1',
                'periode' => 'Ganjil 2026/2027',
                'anggota' => ['Nadia', 'Kevin', 'Sarah'],
            ],
            (object) [
                'judul' => 'Kampanye Sehat Mental di Sekolah',
                'kategori' => 'Kegiatan Sosial',
                'thumbnail' => null,
                'ada_video' => true,
                'matkul' => 'Psikologi Komunitas',
                'tugas' => 'ALP 2',
                'periode' => 'Genap 2025/2026',
                'anggota' => ['Jessica', 'Michael'],
            ],
            (object) [
                'judul' => 'Kartu Permainan Regulasi Emosi',
                'kategori' => 'Produk',
                'thumbnail' => null,
                'ada_video' => true,
                'matkul' => 'Psikologi Pendidikan',
                'tugas' => 'ALP',
                'periode' => 'Genap 2025/2026',
                'anggota' => ['Clara', 'Daniel', 'Felicia'],
            ],
            (object) [
                'judul' => 'Chatbot Konseling Awal',
                'kategori' => 'Aplikasi',
                'thumbnail' => null,
                'ada_video' => false,
                'matkul' => 'Psikologi Klinis',
                'tugas' => 'ALP 2',
                'periode' => 'Ganjil 2026/2027',
                'anggota' => ['Vincent'],
            ],
            (object) [
                'judul' => 'Buku Saku Mindfulness',
                'kategori' => 'Produk',
                'thumbnail' => null,
                'ada_video' => false,
                'matkul' => 'Psikologi Positif',
                'tugas' => 'ALP 1',
                'periode' => 'Ganjil 2025/2026',
                'anggota' => ['Angela', 'Ryan'],
            ],
            (object) [
                'judul' => 'Pendampingan Lansia Panti Wreda',
                'kategori' => 'Kegiatan Sosial',
                'thumbnail' => null,
                'ada_video' => false,
                'matkul' => null, // project di luar tugas kuliah
                'tugas' => null,
                'periode' => '2026',
                'anggota' => ['Grace', 'Steven', 'Olivia'],
            ],
        ]);

        return view('pages.galeri', [
            'title' => 'Galeri Project | Psikologi UC',
            'projects' => $projects,
            'categories' => ['Aplikasi', 'Kegiatan Sosial', 'Produk'],
        ]);
    }
}
