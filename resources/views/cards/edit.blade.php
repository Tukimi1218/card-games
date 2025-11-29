@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="text-center mb-5">カードの編集</h2>

        <!-- エラーメッセージの表示 -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="" action="{{ route('cards.update', $card->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group form-group-create my-4 row">
                <label class="form-label fw-bold" for="image">画像</label>
                <div class="">
                    <input class="form-control" id="image" type="file" accept="image/*" name="image">
                </div>
            </div>

            <div class="d-flex justify-content-center my-5">
                <img id="imageZone" src="{{ asset('storage/' . $card->image) }}" alt="プレビュー画像" class="img-fluid d-none" style="witdh: 278px; height: 389px; cursor: pointer;" data-bs-toggle="modal" data-bs-target="#imageModal">
            </div>

            <div class="form-group form-group-create mb-4 row">
                <label for="category_id" class="form-label fw-bold">カテゴリー</label>
                <select name="category_id" id="category_id" class="form-control" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ $card->category->id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group form-group-create mb-4 row">
                <label for="civilizations" class="form-label fw-bold">文明</label>
                <select name="civilizations[]" id="civilizations" class="form-control" multiple required>
                    @foreach ($civilizations as $civilization)
                        <option value="{{ $civilization->id }}" {{ in_array($civilization->id, $card->civilizations->pluck('id')->toArray()) ? 'selected' : '' }}>
                            {{ $civilization->name }}
                        </option>
                    @endforeach
                </select>
                <small class="form-text text-muted fw-bold">※Ctrlキーを押しながら複数選択可能</small>
            </div>

            <!-- is_multicolor (hidden) -->
            <input type="hidden" name="is_multicolor" id="is_multicolor" value="{{ count($card->civilizations) > 1 ? 1 : 0 }}">

            <div class="form-group form-group-create mb-4 row">
                <label for="cost" class="form-label fw-bold">コスト</label>
                <div class="">
                    <input type="number" name="cost" id="cost" class="form-control" value="{{ $card->cost }}" required max="99" min="0">
                </div>
            </div>

            <div class="form-group form-group-create mb-4 row">
                <label for="name" class="form-label fw-bold">カード名</label>
                <div class="">
                    <input type="text" name="name" id="name" class="form-control" value="{{ $card->name }}" required>
                </div>
            </div>

            <div class="form-group form-group-create mb-4 row">
                <label for="race" class="form-label fw-bold">種族</label>
                <div class="">
                    <input type="text" name="race" id="race" class="form-control" value="{{ $card->race }}">
                </div>
            </div>

            <div class="form-group form-group-create mb-4 row">
                <label for="description" class="form-label fw-bold">効果</label>
                <div class="">
                    <textarea name="description" id="description" class="form-control">{{ $card->description }}</textarea>
                </div>
            </div>

            <div class="form-group form-group-create mb-4 row">
                <label for="power" class="form-label fw-bold">パワー</label>
                <div class="">
                    <input type="text" name="power" id="power" class="form-control" value="{{ $card->power }}">
                </div>
            </div>

            <div class="form-group form-group-create mb-4 row">
                <label for="rare_id" class="form-label fw-bold">レアリティ</label>
                <select name="rare_id" id="rare_id" class="form-control" required>
                    <option value="">レアリティを選択</option>
                    @foreach ($rares as $rare) 
                        <option value="{{  $rare->id  }}" {{ $card->rare_id == $rare->id ? 'selected' : '' }}>
                            {{ $rare->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group form-group-create mb-4 row">
                <label for="bullet_id" class="form-label fw-bold">弾（エディション）</label>
                <select name="bullet_id" id="bullet_id" class="form-control" required>
                    <option value="">弾（エディション）を選択</option>
                    @foreach ($bullets as $bullet)
                        <option value="{{ $bullet->id }}" {{ $card->bullet_id == $bullet->id ? 'selected' : '' }}>
                            {{ $bullet->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group form-group-create mb-4 row">
                <label for="illust" class="form-label fw-bold">イラスト作成者</label>
                <div class="">
                    <input type="text" name="illust" id="illust" class="form-control" value="{{ $card->illust }}">
                </div>
            </div>

            <div class="form-group form-group-create mb-4 row">
                <label for="number" class="form-label fw-bold">カード番号</label>
                <div class="">
                    <input type="number" name="number" id="number" class="form-control" value="{{ $card->number }}" required min="1">
                </div>
            </div>

            <div class="form-group form-group-create mb-4 row">
                <label for="note" class="form-label fw-bold">備考</label>
                <div class="">
                    <textarea name="note" id="note" class="form-control">{{ $card->note }}</textarea>
                </div>
            </div>

            <div class="d-flex justify-content-center my-5">
                <button type="submit" class="btn btn-primary">カードをアップロード</button>
            </div>
        </form>
    </div>

    <!-- モーダル（拡大画像表示用） -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">画像プレビュー</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="閉じる"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="#" alt="拡大プレビュー" class="img-fluid">
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const civilizationSelect = document.getElementById("civilizations");
        const isMulticolorInput = document.getElementById("is_multicolor");
        const imageInput = document.getElementById("image");
        const imagePreview = document.getElementById("imageZone");
        const modalImage = document.getElementById("modalImage");

        civilizationSelect.addEventListener("change", function () {
            const selectedOptions = Array.from(civilizationSelect.selectedOptions);
            isMulticolorInput.value = selectedOptions.length > 1 ? 1 : 0;
        });

        // 画像プレビュー
        imageInput.addEventListener("change", function (event) {
            const file = event.target.files[0];

            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    imagePreview.src = e.target.result;
                    imagePreview.classList.remove("d-none"); // 画像が選択されたら表示
                    modalImage.src = e.target.result; // モーダル用の画像も更新
                };
                reader.readAsDataURL(file);
            } else {
                imagePreview.src = "#";
                imagePreview.classList.add("d-none"); // 画像が未選択の場合は非表示
                modalImage.src = "#";
            }
        });
    });
    </script>
@endsection
