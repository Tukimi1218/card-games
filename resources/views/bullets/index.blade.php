@extends('layouts.app')

@section('content')
    <div class="container"> 
        <h2 class="text-center">弾（エデュケーション）一覧</h2>

        <!-- 成功メッセージ -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
    </div> 
@endsection
