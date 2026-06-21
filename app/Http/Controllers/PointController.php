<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PointController extends Controller
{
    public function geojson()
{
    $points = DB::select('SELECT id, nama as name, kategori, deskripsi as description, foto as image, created_at, updated_at, ST_AsGeoJSON(geometry) as geometry FROM points');

    $features = array_map(function($p) {
        return [
            'type' => 'Feature',
            'geometry' => json_decode($p->geometry),
            'properties' => [
                'id' => $p->id,
                'name' => $p->name,
                'kategori' => $p->kategori,
                'description' => $p->description,
                'image' => $p->image,
                'created_at' => $p->created_at,
                'updated_at' => $p->updated_at,
            ]
        ];
    }, $points);

    return response()->json(['type' => 'FeatureCollection', 'features' => $features]);
}

public function store(Request $request)
{
    $foto = null;
    if ($request->hasFile('image')) {
        $foto = $request->file('image')->store('images', 'public');
        $foto = basename($foto);
    }

    DB::statement("
        INSERT INTO points (nama, kategori, deskripsi, foto, geometry, created_at, updated_at)
        VALUES (?, ?, ?, ?, ST_GeomFromGeoJSON(?), NOW(), NOW())
    ", [$request->name, $request->kategori, $request->description, $foto, $request->geometry_point]);

    return redirect()->route('map')->with('success', 'Titik wisata berhasil disimpan!');
}

public function update(Request $request, $id)
{
    $geometry = $request->geometry_point;

    if ($request->hasFile('image')) {
        $foto = basename($request->file('image')->store('images', 'public'));
        DB::statement("UPDATE points SET nama=?, kategori=?, deskripsi=?, foto=?, geometry=ST_GeomFromGeoJSON(?), updated_at=NOW() WHERE id=?",
            [$request->name, $request->kategori, $request->description, $foto, $geometry, $id]);
    } else {
        DB::statement("UPDATE points SET nama=?, kategori=?, deskripsi=?, geometry=ST_GeomFromGeoJSON(?), updated_at=NOW() WHERE id=?",
            [$request->name, $request->kategori, $request->description, $geometry, $id]);
    }

    return redirect()->route('map')->with('success', 'Titik wisata berhasil diupdate!');
}

public function edit($id)
{
    $point = DB::selectOne('SELECT id, nama as name, kategori, deskripsi as description, foto as image FROM points WHERE id = ?', [$id]);
    $geom  = DB::selectOne('SELECT ST_AsGeoJSON(geometry) as geometry FROM points WHERE id = ?', [$id]);
    $geometry = $geom ? json_decode($geom->geometry)->coordinates : null;
    return view('map.edit.point', compact('point', 'geometry'));
}

public function destroy($id)
{
    DB::statement('DELETE FROM points WHERE id = ?', [$id]);
    return redirect()->route('map')->with('success', 'Titik wisata berhasil dihapus!');
}
}
