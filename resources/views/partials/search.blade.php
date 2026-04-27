<form action="/result" method="GET">

    <input type="hidden" name="lat" id="lat_input" value="{{ request('lat') }}">
    <input type="hidden" name="lng" id="lng_input" value="{{ request('lng') }}">

    <div class="location-info">
        <p id="location-status">現在地を取得中...</p>
        <button type="button" class="secondary-btn" id="btn-location">現在地を再取得</button>
    </div>

    @php
    $selected = request()->input('special', []);
    if (!is_array($selected)) {
    $selected = [$selected];
    }
    @endphp

    <div class="special-chips">
        @foreach([
        'SA01' => '🍻 飲み放題',
        'SA02' => '❤️ デート',
        'SA03' => '👥 個室',
        'SA04' => '🍽 ランチ'
        ] as $code => $label)
        <a href="{{ route('result', array_merge(
                request()->all(),
                [
                    'special' => in_array($code, $selected)
                        ? array_values(array_diff($selected, [$code]))
                        : array_merge($selected, [$code])
                ]
            )) }}"
            class="chip {{ in_array($code, $selected) ? 'active' : '' }}">
            {{ $label }}
        </a>

        @endforeach
    </div>

    <label>キーワード</label>
    <input type="text" name="keyword" id="keyword_input"
        value="{{ request('keyword') }}"
        placeholder="例：ラーメン、カフェなど">

    <label>検索範囲</label>
    <select name="range">
        <option value="1" {{ request('range')==1 ? 'selected' : '' }}>300m（徒歩約5分）</option>
        <option value="2" {{ request('range')==2 ? 'selected' : '' }}>500m（徒歩約8分）</option>
        <option value="3" {{ request('range',3)==3 ? 'selected' : '' }}>1000m（徒歩約16分）</option>
        <option value="4" {{ request('range')==4 ? 'selected' : '' }}>2000m（徒歩約31分）</option>
        <option value="5" {{ request('range')==5 ? 'selected' : '' }}>3000m（徒歩約47分）</option>
    </select>

    <label>予算</label>
    <select name="budget">
        <option value="">指定なし</option>
        <option value="B010" {{ request('budget')=='B010' ? 'selected' : '' }}>501〜1000円</option>
        <option value="B001" {{ request('budget')=='B001' ? 'selected' : '' }}>1501〜2000円</option>
        <option value="B002" {{ request('budget')=='B002' ? 'selected' : '' }}>2001〜3000円</option>
        <option value="B003" {{ request('budget')=='B003' ? 'selected' : '' }}>3001〜4000円</option>
    </select>

    <button type="submit" class="primary-btn" id="btn-search" disabled>検索</button>

    <script src="/js/geolocation.js"></script>
</form>