<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PolylineController extends Controller
{
    public function geojson()
{
    $rows = DB::select('SELECT id, nama as name, kategori, deskripsi as description, foto as image, created_at, updated_at, ST_AsGeoJSON(geometry) as geometry FROM polylines');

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
    }, $rows);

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
        INSERT INTO polylines (nama, kategori, deskripsi, foto, geometry, created_at, updated_at)
        VALUES (?, ?, ?, ?, ST_GeomFromGeoJSON(?), NOW(), NOW())
    ", [$request->name, $request->kategori, $request->description, $foto, $request->geometry_polyline]);

    return redirect()->route('map')->with('success', 'Jalur wisata berhasil disimpan!');
}

public function edit($id)
{
    $polyline = DB::selectOne('SELECT id, nama as name, kategori, deskripsi as description, foto as image FROM polylines WHERE id = ?', [$id]);
    $geom     = DB::selectOne('SELECT ST_AsGeoJSON(geometry) as geometry FROM polylines WHERE id = ?', [$id]);
    $geometry = $geom ? json_decode($geom->geometry)->coordinates : null;
    return view('map.edit.polylines', compact('polyline', 'geometry'));
}

public function update(Request $request, $id)
{
    if ($request->hasFile('image')) {
        $foto = basename($request->file('image')->store('images', 'public'));
        DB::statement("UPDATE polylines SET nama=?, kategori=?, deskripsi=?, foto=?, geometry=ST_GeomFromGeoJSON(?), updated_at=NOW() WHERE id=?",
            [$request->name, $request->kategori, $request->description, $foto, $request->geometry_polyline, $id]);
    } else {
        DB::statement("UPDATE polylines SET nama=?, kategori=?, deskripsi=?, geometry=ST_GeomFromGeoJSON(?), updated_at=NOW() WHERE id=?",
            [$request->name, $request->kategori, $request->description, $request->geometry_polyline, $id]);
    }

    return redirect()->route('map')->with('success', 'Jalur wisata berhasil diupdate!');
}

public function destroy($id)
{
    DB::statement('DELETE FROM polylines WHERE id = ?', [$id]);
    return redirect()->route('map')->with('success', 'Jalur wisata berhasil dihapus!');
}
}
