@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="text-center">カード一覧</h2>

        <!-- 成功メッセージ -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div id="formWrap">
            <button class="btn btn-secondary w-100 mb-2" type="button" data-bs-toggle="collapse" data-bs-target="#searchForm">
                詳細検索を開く / 閉じる
            </button>
            <div id="searchForm" class="collapse">
                <form action="{{ route('cards.index') }}" method="GET">
                    <div class="row g-2">
                        <div class="form-group mt-4 mb-2">
                            <label for="category_id" class="fw-bold">カテゴリー</label>
                            <select name="category_id" id="category_id" class="form-control">
                                <option value="">カテゴリーを選択</option>
                                @foreach ($categories as $category) 
                                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-2">
                            <label for="name" class="fw-bold">カード名 / 効果</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ request('name') }}">
                        </div>

                        <div class="form-group mb-2">
                            <label for="race" class="fw-bold">種族</label>
                            <input type="text" name="race" id="race" class="form-control" value="{{ request('race') }}">
                        </div>

                        <div class="form-group mb-4">
                            <label for="civilization_id" class="fw-bold">文明</label>
                            <select name="civilization_id[]" id="civilization_id" class="form-control" multiple>
                                @foreach ($civilizations as $civilization)
                                    <option value="{{ $civilization->id }}" {{ in_array($civilization->id, (array) request('civilization_id')) ? 'selected' : '' }}>
                                        {{ $civilization->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <input type="number" name="cost_min" class="form-control" placeholder="コスト最小" value="{{ request('cost_min') }}" min="0" max="99">
                        </div>
                        <div class="col-md-3">
                            <input type="number" name="cost_max" class="form-control" placeholder="コスト最大" value="{{ request('cost_max') }}" min="0" max="99">
                        </div>

                        <div class="col-md-3">
                            <input type="text" name="power_min" class="form-control" placeholder="パワー最小" value="{{ request('power_min') }}">
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="power_max" class="form-control" placeholder="パワー最大" value="{{ request('power_max') }}">
                        </div>

                        <div class="form-group mb-2">
                            <label for="bullet_id" class="fw-bold">収録弾</label>
                            <select name="bullet_id" id="bullet_id" class="form-control">
                                <option value="">収録弾を選択</option>
                                @foreach ($bullets as $bullet)
                                    <option value="{{ $bullet->id }}" {{ request('bullet_id') == $bullet->id ? 'selected' : '' }}>
                                        {{ $bullet->name }}
                                    </option>                        
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label for="rare_id" class="fw-bold">レアリティ</label>
                            <select name="rare_id" id="rare_id" class="form-control">
                                <option value="">レアリティを選択</option>
                                @foreach ($rares as $rare)
                                    <option value="{{ $rare->id }}" {{ request('rare_id') == $rare->id ? 'selected' : ''}}>
                                        {{ $rare->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label for="illust" class="fw-bold">イラスト作成者</label>
                            <input type="text" name="illust" id="illust" class="form-control" value="{{ request('illust') }}">
                        </div>

                        <div class="col-md-3">
                            <label for="note" class="fw-bold">殿堂・プレミアム殿堂</label>
                            <select name="note" id="note" class="form-control">
                                <option value="">すべて含む</option>
                                <option value="殿堂" {{ request('note') == '殿堂' ? 'selected' : '' }}>殿堂</option>
                                <option value="プレミアム殿堂" {{ request('note') == 'プレミアム殿堂' ? 'selected' : '' }}>プレミアム殿堂</option>
                                <option value="none" {{ request('note') == 'none' ? 'selected' : '' }}>含めない</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label for="sort" class="fw-bold">ソート</label>
                            <select name="sort" id="sort" class="form-control">
                                <option value="">ソート順</option>
                                <option value="number_asc" {{ request('sort') == 'number_asc' ? 'selected' : '' }}>カード番号昇順</option>
                                <option value="number_desc" {{ request('sort') == 'number_desc' ? 'selected' : '' }}>カード番号降順</option>
                                <option value="cost_asc" {{ request('sort') == 'cost_asc' ? 'selected' : '' }}>コスト昇順</option>
                                <option value="cost_desc" {{ request('sort') == 'cost_desc' ? 'selected' : '' }}>コスト降順</option>
                                <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>名前昇順</option>
                                <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>名前降順</option>
                                <option value="power_asc" {{ request('sort') == 'power_asc' ? 'selected' : ''}}>パワー昇順</option>
                                <option value="power_desc" {{ request('sort') == 'power_desc' ? 'selected' : '' }}>パワー降順</option>
                                <option value="create_asc" {{ request('sort') == 'create_asc' ? 'selected' : '' }}>追加日が古い順</option>
                                <option value="create_desc" {{ request('sort') == 'create_desc' ? 'selected' : '' }}>追加日が新しい順</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-center my-4">
                            <button class="btn btn-primary" type="submit">検索</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <h2 class="my-3 text-center">検索結果: {{ $cards->total() }} 枚</h2>
    
        <div class="cards-wrap my-5">
            @foreach($cards as $card)
                <div class="">
                    <div class="card-hover">
                        <a href="{{ route('cards.show', $card->id) }}" class="">
                            <img src="{{ asset('storage/' . $card->image) }}" class="" alt="{{ $card->name }}">
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="d-flex justify-content-center duelmastars-margin">{{ $cards->links() }}</div>
    </div>

    <style>
        .cards-wrap {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin: auto;
        }
        .card-hover {
            position: relative;
            width: 174.72px; /* カードの幅 */
            height: 244.33px; /* カードの高さ */
            margin: 10px; /* カード間の余白 */
            overflow: hidden;
            transition: transform 0.2s ease-in-out;
            z-index: 1; /* 初期状態で全てのカードが同じz-index */
        }

        .card-hover img {
            width: 100%;
            height: 100%;
            transition: transform 0.2s ease-in-out;
        }

        /* カードホバー時に拡大し、前面に表示 */
        .card-hover:hover {
            z-index: 10; /* 拡大したカードを前面に出す */
            transform: scale(1.5); /* ホバー時にカードを拡大 */
        }

        .duelmastars-margin {
            margin-top: 100px;
        }
    </style>
@endsection
