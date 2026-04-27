<!DOCTYPE html>
<html>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>店舗詳細</title>
    <link rel="stylesheet" href="/css/style.css">
</head>

<body>

    <div class="container">

        <div class="detail-container">

            <h2>{{ $shop['name'] }}</h2>

            <img src="{{ $shop['photo']['pc']['l'] }}">

            <p>住所：{{ $shop['address'] }}</p>
            <p>営業時間：{{ $shop['open'] }}</p>
            <p>定休日：{{ $shop['close'] }}</p>

            <a href="{{ $shop['urls']['pc'] }}" class="outline-btn" target="_blank">
                公式ページを見る
            </a>

        </div>

        <a href="/result?{{ http_build_query(request()->all()) }}" class="back-link">
            ← 一覧に戻る
        </a>

    </div>

</body>

</html>