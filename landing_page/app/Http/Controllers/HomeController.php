<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Link;
use App\Models\Banner;
use App\Models\Berita;
use App\Models\Pengumuman;
use App\Models\Agenda;
use App\Models\Wisata;
use App\Models\Kuliner;
use App\Models\Video;

class HomeController extends Controller
{
    public function index()
    {
        $menu = [
            ['title' => '', 'url' => '/', 'icon' => 'fa-home'],
            ['title' => 'Profil', 'url' => '#', 'submenu' => [
                ['title' => 'Maklumat', 'url' => '/maklumat'],
                ['title' => 'Sejarah', 'url' => '/sejarah'],
                ['title' => 'Visi & Misi', 'url' => '/visi-misi'],
                ['title' => '10 Budaya Malu', 'url' => '/sepuluh-budaya-malu'],
                ['title' => 'Struktur Organisasi', 'url' => '/struktur-organisasi'],
            ]],
            ['title' => 'Layanan', 'url' => '#', 'submenu' => [
                ['title' => 'Layanan Pustaka', 'url' => '/layanan/layanan-pustaka'],
                ['title' => 'Layanan Umum', 'url' => '/layanan/layanan-umum'],
            ]],
            ['title' => 'Download', 'url' => '#', 'submenu' => [
                ['title' => 'Download UU, Peraturan, dll', 'url' => '/download/1'],
            ]],
            ['title' => 'Media & Informasi', 'url' => '#', 'submenu' => [
                ['title' => 'Berita & Artikel', 'url' => '/berita-artikel'],
                ['title' => 'Agenda', 'url' => '/agenda'],
            ]],
            ['title' => 'Deposit', 'url' => '#','submenu' => [
                ['title' => 'Layanan Deposit', 'url' => '/deposit/layanan-deposit'],
                ['title' => 'Terbitan Deposit', 'url' => '/deposit/terbitan-deposit'],
                ['title' => 'Pustaka Jateng Gayeng PUJANGGA', 'url' => '/deposit/pustaka-jateng-gayeng-pujangga'],
            ]],
            ['title' => 'Pengolahan', 'url' => '#', 'submenu' => [
                ['title' => 'Pengolahan Bahan Pustaka', 'url' => '/pengolahan/pengolahan-bahan-pustaka'],
            ]],
            ['title' => 'Layanan Aduan Masyarakat', 'url' => '/aduan'],
        ];

        $banners = Banner::all();
        $links = Link::all();
        $berita = Berita::all();
        $pengumuman = Pengumuman::all();
        $agenda = Agenda::all();
        $wisata = Wisata::all();
        $kuliner = Kuliner::all();
        $videos = Video::all();
        return view('home', compact('menu', 'banners', 'links', 'berita', 'pengumuman', 'agenda', 'wisata', 'kuliner', 'videos'));
    }
}
