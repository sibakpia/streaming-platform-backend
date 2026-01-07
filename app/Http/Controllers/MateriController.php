<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MateriController extends Controller
{
    private $materis = [
        0 => [
            'judul' => 'Materi Arduino',
            'caption' => 'Apa sih itu Arduino  UNO?',
            'materi' => 'Arduino Uno adalah papan mikrokontroler sumber terbuka yang populer, mudah digunakan, dan terjangkau untuk membuat proyek elektronik, menjadi pilihan utama bagi pemula karena kemudahan pemrograman melalui kabel USB ke komputer menggunakan perangkat lunak Arduino IDE, serta dilengkapi mikrokontroler ATmega328P, pin input/output digital dan analog, dan beragam fitur lain untuk mengontrol sensor, motor, LED, dan komponen lainnya dalam otomatisasi atau robotika.',
            'video' => ['video1.mp4'], // video utama materi
            'file'  => ['file1.pdf'],  // file utama materi
            'chapters' => [
                0 => [
                    'judul' => 'Chapter 1',
                    'video' => ['m1_ch1_1.mp4',],
                    'file'  => ['PengenalanArduino.pdf']
                ],
                1 => [
                    'judul' => 'Chapter 2',
                    'video' => ['m1_ch2_1.mp4', 'm1_ch2_2.mp4'],
                    
                ],
                2 => [
                    'judul' => 'Chapter 3',
                    'video' => ['m1_ch3_1.mp4'],
                    'file'  => ['PanduanSensor.pdf', 'PanduanSensor2.pdf']
                ],
            ],
        ],
        1 => [
            'judul' => 'Materi ESP32',
            'caption' => 'Apa sih itu ESP32?',
            'materi' => 'ESP32 adalah keluarga mikrokontroler System-on-Chip (SoC) berbiaya rendah dari Espressif Systems yang mengintegrasikan Wi-Fi dan Bluetooth, menjadikannya ideal untuk proyek Internet of Things (IoT) karena kemampuannya untuk terhubung ke internet dan perangkat lain secara nirkabel. Ini adalah penerus ESP8266 yang lebih kuat, menawarkan prosesor yang lebih cepat (seperti CPU dual-core), lebih banyak pin I/O, serta fitur hemat daya seperti mode deep sleep. ',
            'video' => ['video2.mp4'],
            'file'  => ['file2.pdf'],
            'chapters' => [
                0 => [
                    'judul' => 'Chapter 1',
                    'video' => ['m2_ch1.mp4'],
                    
                ],
                1 => [
                    'judul' => 'Chapter 2',
                    'video' => ['m2_ch2.mp4'],
                    'file'  => ['m2_ch2_1.pdf']
                ],
                2 => [
                    'judul' => 'Chapter 3',
                    'video' => ['m2_ch3_1.mp4', 'm2_ch3_2.mp4'],
                    'file'  => ['CodingESP32.pdf', 'CodingESP32(2).pdf']
                ],
            ],
        ],
        2 => [
            'judul' => 'Materi Crimping',
            'caption' => 'Apa sih itu Crimping?',
            'materi' => 'Crimping adalah proses menyambungkan kabel ke konektor (seperti RJ45 untuk jaringan atau terminal listrik) dengan cara dijepit atau dibentuk secara plastis menggunakan alat khusus (tang crimping), menciptakan koneksi yang kuat, stabil, dan andal sebagai pengganti solder atau pengelasan, sangat penting untuk memastikan aliran listrik atau data berjalan lancar, terutama pada kabel LAN. ',
            'video' => ['video3.mp4'],
            'file'  => ['file3.pdf'],
            'chapters' => [
                0 => [
                    'judul' => 'Chapter 1',
                    'video' => ['m3_ch1.mp4'],
                    
                ],
                1 => [
                    'judul' => 'Chapter 2',
                    'video' => ['m3_ch2.mp4'],
                    'file'  => ['Crimping.pdf', 'Crimping2.pdf']
                ],
                2 => [
                    'judul' => 'Chapter 3',
                    'video' => ['m3_ch3.mp4'],
                    
                ],
            ],
        ],
    ];

    // Dashboard → list semua materi
    public function dashboard() {
        $materis = $this->materis;
        return view('dashboard', compact('materis'));
    }

    // Halaman materi tertentu
    public function showMateri($id) {
        if (!isset($this->materis[$id])) abort(404);
        $materi = $this->materis[$id];
        return view('materi', compact('materi', 'id'));
    }

    // Halaman chapter
    public function showChapter($materi_id, $chapter_id) {
        if (!isset($this->materis[$materi_id]['chapters'][$chapter_id])) abort(404);
        $materi = $this->materis[$materi_id];
        $chapter = $materi['chapters'][$chapter_id];
        return view('chapter', compact('materi', 'chapter', 'materi_id', 'chapter_id'));
    }
}
