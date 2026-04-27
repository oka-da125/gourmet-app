<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>検索結果</title>
    <link rel="stylesheet" href="/css/style.css">
</head>

<body>
    <div class="container">
        <h1>検索結果</h1>
        <div class="search-box">
            @include('partials.search')
        </div>
        <p>ヒット店舗数：{{ $total}}</p>

        <form method="GET" action="{{ route('result')}}">
            <input type="hidden" name="keyword" value="{{ request()->input('keyword') }}">
            <input type="hidden" name="range" value="{{ request()->input('range') }}">
            <input type="hidden" name="budget" value="{{ request()->input('budget') }}">
            <input type="hidden" name="lat" value="{{ request('lat') }}">
            <input type="hidden" name="lng" value="{{ request('lng') }}">

            <div class="sort-toggle">
                <a href="?{{ http_build_query(array_merge(request()->all(), ['sort' => 'distance'])) }}"
                    class="sort-btn {{ request('sort','distance') === 'distance' ? 'active' : '' }}">
                    📍 距離順
                </a>

                <a href="?{{ http_build_query(array_merge(request()->all(), ['sort' => 'recommend'])) }}"
                    class="sort-btn {{ request('sort') === 'recommend' ? 'active' : '' }}">
                    ⭐ おすすめ
                </a>
            </div>
        </form>
        <div class="shop-list">
            @foreach($shops as $shop)
            <div class="shop-card">
                <div class="shop-image">
                    <img src="{{ $shop['photo']['pc']['l'] }}" alt="{{ $shop['name'] }}">
                </div>
                <div class="shop-info">
                    <a href="/detail/{{ $shop['id'] }}?{{ http_build_query(request()->all()) }}" class="shop-link">
                        <h3>{{ $shop['name'] }}</h3>
                    </a>
                    <p>アクセス：{{ $shop['access'] }}</p>
                    <p>徒歩：{{ $shop['walking_time'] }}分</p>
                    <p>ジャンル：{{ $shop['genre']['name'] }}</p>
                    @php
                    $budgetText = $shop['budget']['name'] ?? '';

                    preg_match('/(\d+)[^\d]+(\d+)/', $budgetText, $m);
                    $avg = isset($m[2]) ? ((int)$m[1] + (int)$m[2]) / 2 : 0;

                    if ($avg <= 1000) {
                        $level=1;
                        } elseif ($avg <=2000) {
                        $level=2;
                        } elseif ($avg <=3000) {
                        $level=3;
                        } elseif ($avg <=4000) {
                        $level=4;
                        } else {
                        $level=5;
                        }
                        @endphp

                        <p class="budget">
                        予算：{{ str_repeat('¥', $level) }}
                        （{{ $shop['budget']['name'] }}）
                        </p>
                </div>
            </div>

            @endforeach
        </div>

        <div class="pagination">
            @php
            $perPage = 10;
            $totalPages = ceil($total / $perPage);
            @endphp

            @if ($page > 1)
            <a href="?page={{ $page - 1 }}&{{ http_build_query(request()->except('page')) }}">
                ← 前へ
            </a>
            @endif

            @for ($i = max(1, $page-2); $i <= min($totalPages, $page+2); $i++)
                @if ($i==$page)
                <span class="current">{{ $i }}</span>
                @else
                <a href="?page={{ $i }}&{{ http_build_query(request()->except('page')) }}">
                    {{ $i }}
                </a>
                @endif
                @endfor

                @if ($page < $totalPages)
                    <a href="?page={{ $page + 1 }}&{{ http_build_query(request()->except('page')) }}">
                    次へ →
                    </a>
                    @endif
                    <p>全{{ $totalPages }}ページ</p>
        </div>
    </div>
</body>

</html>