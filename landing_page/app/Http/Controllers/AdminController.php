<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Banner;
use App\Models\Berita;
use App\Models\Kuliner;
use App\Models\Link;
use App\Models\Pengumuman;
use App\Models\Video;
use App\Models\Wisata;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function dashboard()
    {
        $stats = [
            ['agenda' => Agenda::count()],
            ['banners' => Banner::count()],
            ['berita' => Berita::count()],
            ['pengumuman' => Pengumuman::count()],
            ['wisata' => Wisata::count()],
            ['kuliner' => Kuliner::count()],
            ['links' => Link::count()],
            ['videos' => Video::count()]
        ];

        return view('admin.dashboard', compact('stats'));
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $menus = Menu::with('children')->whereNull('parent_id')->orderBy('order')->get();
        return view('admin.menu.index', compact('menus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $parentMenus = Menu::whereNull('parent_id')->get();
        return view('admin.menu.create', compact('parentMenus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'nullable|max:255',
            'icon' => 'nullable|max:50',
            'parent_id' => 'nullable|exists:menus,id',
            'order' => 'required|integer',
        ]);
        Menu::create($validated);

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Menu $menu)
    {
        //
        $parentMenus = Menu::whereNull('parent_id')->here('id', '!=', $menu->id)->get();
        return view('admin.menu.edit', compact('menu', 'parentMenus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $validated = $request->validate([
            'title' => 'required|max:255',
            'tanggal' => 'required|date',
            'tautan' => 'required|url',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('img')) {
            if ($pengumuman->img) {
                Storage::disk('public')->delete($pengumuman->img);
            }

            $imagePath = $request->file('img')->store('pengumuman', 'public');
            $validated['img'] = $imagePath;
        }

        $pengumuman = update($validated);

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        if ($pengumuman->img) {
            Storage::disk('public')->delete($pengumuman->img);
        }

        $pengumuman->delete();
        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil dihapus.');
    }
}
