<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bullet;
use App\Models\Card;

class BulletController extends Controller
{
    public function index() {
        $bullets = Bullet::all();

        return view('bullets.index', compact('bullets'));
    }

    public function create() {
        return view('bullets.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string',
        ]);

        Bullet::create([
            'name' => $request->name,
        ]);

        return redirect()->route('bullets.index')->with('success', '新弾の作成に成功しました。');
    }
}
