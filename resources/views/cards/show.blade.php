@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-center mb-3" style="background-color: black;">
            <h2 class="my-3 text-light">{{ $card->name }} ( {{ $card->bullet->name }} / {{ $card->number }} )</h2>
        </div>

        <!-- 成功メッセージ -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="my-5 row align-items-center">
            <!-- カード画像 -->
            <div class="col-lg-5 d-flex justify-content-center mb-5 mb-lg-0 mb mx-auto">
                <div class="image-wrap">
                    <img src="{{ asset('storage/' . $card->image) }}" alt="{{ $card->name }}" class="image-show img-fluid" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#imageModal">
                </div>
            </div>

            <!-- カード情報 -->
            <div class="col-lg-7">
                <table class="table table-bordered show-table mb-0">
                    <tbody>
                        <tr>
                            <th>カテゴリー</th>
                            <td>{{ $card->category->name }}</td>
                            <th>文明</th>
                            <td>
                                @foreach($card->civilizations as $civilization)
                                    {{ $civilization->name }}
                                @endforeach
                            </td>
                        </tr>

                        <tr>
                            <th>レアリティ</th>
                            <td>{{ $card->rare->name }}</td>
                            <th>パワー</th>
                            <td>{{ $card->power }}</td>
                        </tr>

                        <tr>
                            <th>コスト</th>
                            <td>{{ $card->cost }}</td>
                            <th>カード番号</th>
                            <td>{{ $card->number }}</td>
                        </tr>

                        <tr>
                            <th>種族</th>
                            <td colspan="3">
                                <a href="{{ route('cards.index', ['race' => $card->race]) }}" class="text-primary text-decoration-none show-td-text">{{ $card->race }}</a>
                            </td>
                        </tr>

                        <tr>
                            <th>イラストレーター</th>
                            <td colspan="3">
                                <a href="{{ route('cards.index', ['illust' => $card->illust]) }}" class="text-primary text-decoration-none show-td-text">{{ $card->illust }}</a>
                            </td>
                        </tr>

                        <tr class="show-tr">
                            <th>特殊能力</th>
                            <td colspan="3">
                                {!! nl2br(e($card->description)) !!}
                            </td>
                        </tr>

                        <tr>
                            <th>備考</th>
                            <td colspan="3">
                                <a href="{{ route('cards.index', ['note' => $card->note]) }}" class="text-primary text-decoration-none show-td-text">{{ $card->note }}</a>
                            </td>
                        </tr>

                        <tr>
                            <th>収録弾</th>
                            <td colspan="3">
                                <a href="{{ route('cards.index', ['bullet_id' => $card->bullet->id]) }}" class="text-primary text-decoration-none show-td-text">{{ $card->bullet->name }}</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="my-5 d-flex justify-content-end">
            <small class="mx-5 py-5"><a href="{{ route('cards.edit', $card->id) }}">編集</a></small>
            <small class="ms-5 me-3 py-5"><a href="{{ route('cards.destroy', $card->id) }}" onclick="event.preventDefault(); confirmDelete({{ $card->id }});">カードの削除</a></small>

            <form class="d-none" id="delete-form-{{ $card->id }}" action="{{ route('cards.destroy', $card->id) }}" method="POST">
                @csrf
                @method('DELETE')
            </form>
        </div>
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
                    <img id="modalImage" src="{{ asset('storage/' . $card->image) }}" alt="拡大プレビュー" class="img-fluid">
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(cardId) {
            if (confirm('本当に削除してもよろしいですか？')) {
                document.getElementById(`delete-form-${cardId}`).submit();
            }
        }
    </script>
@endsection
