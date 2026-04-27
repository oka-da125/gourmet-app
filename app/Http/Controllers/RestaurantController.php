<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RestaurantController extends Controller
{
    public function showSearch()
    {
        return view('search');
    }

    public function result(Request $request)
    {
        $page = $request->input('page', 1);
        $start = ($page - 1) * 10 + 1;
        $sort = $request->input('sort', 'distance');
        $specials = $request->input('special', []);
        if (!is_array($specials)) {
            $specials = [$specials];
        }
        $baseParams = [
            'key' => config('services.hotpepper.key'),
            'lat' => $request->input('lat'),
            'lng' => $request->input('lng'),
            'keyword' => $request->input('keyword'),
            'budget' => $request->input('budget'),
            'range' => $request->input('range'),
            'start' => $start,
            'format' => 'json',
        ];

        if ($sort === 'recommend') {
            $baseParams['order'] = 4;
        }
        $shops = [];
        $total = 0;

        if (!empty($specials)) {
            foreach ($specials as $sp) {
                $params = $baseParams;
                if ($sp === 'SA01') {
                    $params['keyword'] = '飲み放題';
                } elseif ($sp === 'SA02') {
                    $params['keyword'] = 'デート';
                } elseif ($sp === 'SA03') {
                    $params['keyword'] = '個室';
                } elseif ($sp === 'SA04') {
                    $params['keyword'] = 'ランチ';
                }
                $response = Http::get('http://webservice.recruit.co.jp/hotpepper/gourmet/v1/', $params);
                $data = $response->json();
                $shops = array_merge($shops, $data['results']['shop'] ?? []);
                $total += $data['results']['results_available'] ?? 0;
            }
            $shops = collect($shops)->unique('id')->values()->all();
        } else {
            $response = Http::get('http://webservice.recruit.co.jp/hotpepper/gourmet/v1/', $baseParams);
            $data = $response->json();
            $shops = $data['results']['shop'] ?? [];
            $total = $data['results']['results_available'] ?? 0;
        }
        foreach ($shops as &$shop) {
            $distance = $this->calculateDistance(
                $baseParams['lat'],
                $baseParams['lng'],
                $shop['lat'],
                $shop['lng']
            );

            $shop['distance'] = $distance;

            $shop['walking_time'] = $this->calculateWalkingTime($distance);
        }
        unset($shop);

        if ($sort === null || $sort === '' || $sort === 'distance') {
            usort($shops, function ($a, $b) {
                return $a['distance'] <=> $b['distance'];
            });
        }
        return view('result', compact('baseParams', 'shops', 'total', 'page'));
    }

    private function calculateDistance($lat1, $lng1, $lat2, $lng2)
    {
        $dLat = ($lat2 - $lat1) * 111000;
        $dLng = ($lng2 - $lng1) * 91000;

        return sqrt($dLat * $dLat + $dLng * $dLng);
    }

    private function calculateWalkingTime($distance)
    {
        $walkingSpeed = 80;

        $realDistance = $distance * 1.25;

        return ceil($realDistance / $walkingSpeed);
    }

    public function detail($id, Request $request)
    {
        $params = [
            'key' => 'f73ea4f7ee2c48a0',
            'id' => $id,
            'format' => 'json',
        ];
        $response = Http::get('http://webservice.recruit.co.jp/hotpepper/gourmet/v1/', $params);
        $data = $response->json();
        $shop = $data['results']['shop'][0] ?? null;

        if (!$shop) {
            abort(404);
        }

        return view('detail', compact('shop'));
    }
}
