document.addEventListener('DOMContentLoaded', function () {
    getLocation();

    const btn = document.getElementById('btn-location');
    if (btn) {
        btn.onclick = function () {
            getLocation(); 
        };
    }
});

function getLocation() {
    const status = document.getElementById('location-status');
    if (status) status.textContent = "現在地を取得中...";
    if (!navigator.geolocation) {
        setDefaultLocation();
        return;
    }

    navigator.geolocation.getCurrentPosition(successCallback, errorCallback);
}

function successCallback(position) {
    const lat = position.coords.latitude;
    const lng = position.coords.longitude;

    document.getElementById('lat_input').value = lat;
    document.getElementById('lng_input').value = lng;

    const latEl = document.getElementById('lat');
    const lngEl = document.getElementById('lng');

    const status = document.getElementById('location-status');
    if (status) status.textContent = "現在地を取得しました";

    const btn = document.getElementById('btn-search');
    if (btn) btn.disabled = false;
}

function errorCallback() {
    setDefaultLocation();
    const status = document.getElementById('location-status');
    if (status) status.textContent = "位置情報が取得できなかったため、デフォルト位置を使用します";
    const btn = document.getElementById('btn-search');
    if (btn) btn.disabled = false;
}

function setDefaultLocation() {
    document.getElementById('lat_input').value = 35.681236;
    document.getElementById('lng_input').value = 139.767125;
}
