<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Category;
use App\Models\Rare;
use App\Models\Bullet;
use App\Models\Civilization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Card::query();

        // カテゴリー検索
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        //カード名検索
        if ($request->filled('name')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->name . '%')
                    ->orWhere('description', 'like', '%' . $request->name . '%');
            });      
        }

        // 文明検索（多色含む）
        if ($request->filled('civilization_id')) {
            $query->whereHas('civilizations', function ($q) use ($request) {
                $q->whereIn('civilization_id', $request->civilization_id);
            });
        }

        // 種族検索
        if ($request->filled('race')) {
            $query->where('race', 'like', '%' . $request->race . '%');
        }

        //コスト範囲検索
        if ($request->filled('cost_min')) {
            $query->where('cost', '>=', $request->cost_min);
        }

        if ($request->filled('cost_max')) {
            $query->where('cost', '<=', $request->cost_max);
        }

        // パワー範囲検索
        if ($request->filled('power_min')) {
            $query->whereRaw('CAST(power AS UNSIGNED) >= ?', [$request->power_min]);
        }

        if ($request->filled('power_max')) {
            $query->whereRaw('CAST(power AS UNSIGNED) <= ?', [$request->power_max]);
        }

        // レアリティ検索
        if ($request->filled('rare_id')) {
            $query->where('rare_id', $request->rare_id);
        }

        // 弾（エデュケーション）選択
        if ($request->filled('bullet_id')) {
            $query->where('bullet_id', $request->bullet_id);
        }

        // イラスト作成者検索
        if ($request->filled('illust')) {
            $query->where('illust', 'like', $request->illust);
        }

        // 殿堂・プレミアム殿堂検索
        if ($request->filled('note')) {
            if ($request->note == '殿堂') {
                $query->where('note', '殿堂');
            } else if ($request->note == 'プレミアム殿堂') {
                $query->where('note', 'プレミアム殿堂');
            } else if ($request->note == 'none') {
                $query->whereNull('note')->orWhere('note', '');
            }
        }

        // ソート処理
        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'number_asc':
                    $query->orderBy('number', 'asc');
                    break;
                case 'number_desc':
                    $query->orderBy('number', 'desc');
                    break;
                case 'cost_asc':
                    $query->orderBy('cost', 'asc');
                    break;
                case 'cost_desc':
                    $query->orderBy('cost', 'desc');
                    break;
                case 'name_asc':
                    $query->orderBy('name', 'asc');
                    break;
                case 'name_desc':
                    $query->orderBy('name', 'desc');
                    break;
                case 'power_asc':
                    $query->orderByRaw('CAST(power AS UNSIGNED) ASC');
                    break;
                case 'power_desc':
                    $query->orderByRaw('CAST(power AS UNSIGNED) DESC');
                    break;
                case 'create_asc':
                    $query->orderBy('created_at', 'asc');
                    break;
                case 'create_desc':
                    $query->orderBy('created_at', 'desc');
                    break;
            }
        } else {
            $query->orderByDesc('created_at');
        }

        // ページネーション
        $cards = $query->with(['civilizations', 'rare'])->paginate(60)->appends($request->query());

        return view('cards.index', [
            'cards' => $cards,
            'civilizations' => Civilization::all(),
            'rares' => Rare::all(),
            'categories' => Category::all(),
            'bullets' => Bullet::all(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $rares = Rare::all();
        $bullets = Bullet::all();
        $civilizations = Civilization::all();

        return view('cards.create', compact('categories', 'rares', 'bullets', 'civilizations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'cost' => 'required|max:99|min:0|integer',
            'name' => 'required|string',
            'race' => 'nullable|string',
            'image' => 'required|image|mimes:png,jpg,jpeg',
            'description' => 'nullable|string',
            'power' => 'nullable|string',
            'rare_id' => 'required|exists:rares,id',
            'bullet_id' => 'required|exists:bullets,id',
            'civilizations' => 'required|array',
            'civilizations.*' => 'exists:civilizations,id',
            'is_multicolor' => 'boolean',
            'illust' => 'nullable|string',
            'number' => 'required|integer',
            'note' => 'nullable|string',
        ]);

        // 画像の保存処理
        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('cards', 'public');
        } else {
            $image = null;
        }

        $card = Card::create([
            'category_id' => $request->category_id,
            'cost' => $request->cost,
            'name' => $request->name,
            'race' => $request->race,
            'image' => $image,
            'description' => $request->description,
            'power' => $request->power,
            'rare_id' => $request->rare_id,
            'bullet_id' => $request->bullet_id,
            'is_multicolor' => count($request->civilizations) > 1 ? true : false,
            'illust' => $request->illust,
            'number' => $request->number,
            'note' => $request->note,
        ]);

        $card->civilizations()->attach($request->civilizations);

        return redirect()->route('cards.index')->with('success', 'カードが正常にアップロードされました。');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $card = Card::findOrFail($id);

        return view('cards.show', compact('card'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $card = Card::findOrFail($id);
        $categories = Category::all();
        $rares = Rare::all();
        $bullets = Bullet::all();
        $civilizations = Civilization::all();

        return view('cards.edit', compact('card', 'categories', 'rares', 'bullets', 'civilizations'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'cost' => 'required|max:99|min:0|integer',
            'name' => 'required|string',
            'race' => 'nullable|string',
            'image' => 'nullable|image|mimes:png,jpg,jpeg',
            'description' => 'nullable|string',
            'power' => 'nullable|string',
            'rare_id' => 'required|exists:rares,id',
            'bullet_id' => 'required|exists:bullets,id',
            'civilizations' => 'required|array',
            'civilizations.*' => 'exists:civilizations,id',
            'is_multicolor' => 'boolean',
            'illust' => 'nullable|string',
            'number' => 'required|integer|min:1',
            'note' => 'nullable|string',
        ]);

        $card = Card::findOrFail($id);

        // 画像の更新処理
        if ($request->hasFile('image')) {
            if ($card->image) {
                Storage::disk('public')->delete($card->image);
            }
            $image = $request->file('image')->store('cards', 'public');
            $card->image = $image;
        }

        $isMulticolor = count($request->civilizations) > 1 ? 1 : 0;

        $card->update([
            'category_id' => $request->category_id,
            'cost' => $request->cost,
            'name' => $request->name,
            'race' => $request->race,
            'description' => $request->description,
            'power' => $request->power,
            'rare_id' => $request->rare_id,
            'bullet_id' => $request->bullet_id,
            'illust' => $request->illust,
            'number' => $request->number,
            'note' => $request->note,
            'is_multicolor' => $isMulticolor,
        ]);

        // 文明の更新（同期）
        $card->civilizations()->sync($request->civilizations);

        return redirect()->route('cards.show', $card->id)->with('success', 'カード情報を更新しました。');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $card = Card::findOrFail($id);

        $card->delete();

        return redirect()->route('cards.index')->with('success', 'カードの削除に成功しました。');
    }
}
