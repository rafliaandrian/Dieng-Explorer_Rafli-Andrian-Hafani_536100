<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
    public function home()
{
    $points_count    = DB::table('points')->count();
    $polylines_count = DB::table('polylines')->count();
    $polygons_count  = DB::table('polygons')->count();
    $users_count     = DB::table('users')->count();

    $points_by_kategori   = DB::select('SELECT kategori, COUNT(*) as total FROM points GROUP BY kategori');
    $polylines_by_kategori = DB::select('SELECT kategori, COUNT(*) as total FROM polylines GROUP BY kategori');

    return view('home', compact(
        'points_count', 'polylines_count', 'polygons_count', 'users_count',
        'points_by_kategori', 'polylines_by_kategori'
    ));
}

    public function map()
    {
        return view('map');
    }

    public function about()
{
    return view('about');
}

    public function table()
    {
        $points = DB::select('SELECT id, nama as name, kategori, deskripsi as description, foto as image, created_at FROM points');
        $polylines = DB::select('SELECT id, nama as name, kategori, deskripsi as description, foto as image, created_at FROM polylines');
        $polygons  = DB::select('SELECT id, nama as name, deskripsi as description, foto as image, created_at FROM polygons');

        return view('table', compact('points', 'polylines', 'polygons'));
    }
}
