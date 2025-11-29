@extends('layouts.app')

@section('content')
    <div class="container"> 
        <h2 class="text-center">新弾の作成</h2>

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

        <form action="{{ route('bullets.store') }}" method="POST">
            @csrf

            <div class="form-group my-4 row">
                <label class="form-label fw-bold" for="name">新弾名</label>
                <div class="">
                    <input class="form-control" id="name" type="text" name="name" required>
                </div>
            </div>

            <div class="d-flex justify-content-center my-5">
                <button class="btn btn-primary" type="submit">新弾を作成する</button>
            </div>
        </form>
    </div>  
@endsection
