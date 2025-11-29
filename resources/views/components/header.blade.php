<nav class="navbar">
    <div class="ps-3">
        <a href="{{ route('cards.index') }}" class="navbar-brand text-dark text-decoration-none ps-3">
            <h5>{{ config('app.name', 'DuelMastarsOriginalCardSite') }}</h5>
        </a>
    </div>
    <div>
        <button class="navbar-toggler me-5" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
           <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <div class="my-3 me-4">
                <a class="text-success text-decoration-none fw-bold" href="{{ route('cards.create') }}">カードアップロード</a>
            </div>

            <div class="my-3 me-4">
                <a class="text-success text-decoration-none fw-bold" href="{{ route('bullets.index') }}">弾（エデュケーション）一覧</a>
            </div>

            <div class="my-3 me-4">
                <a class="text-success text-decoration-none fw-bold" href="{{ route('bullets.create') }}">新しい弾の作成～New Edition～</a>
            </div>

            <div class="my-3 me-4">
                <a class="text-success text-decoration-none fw-bold" href=""></a>
            </div>
        </div>
    </div>
</nav>
