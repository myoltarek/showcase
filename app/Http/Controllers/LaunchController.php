<?php

namespace App\Http\Controllers;

class LaunchController extends Controller
{
    public function launch($slug)
    {
        $baseUrl = 'https://showcase.myolcrm.com/';

        $routes = [
            'ticketing-solutioin'                      => ['portfolio/iticketing'],
            'database-management-system'               => ['portfolio/idms-back'],
            'idms2'                                    => ['idms_demo', 601],
            'hams1'                                    => ['portfolio/eye-hospital'],
            'hams2'                                    => ['portfolio/hams'],
            'automotive-appointment-management-system' => ['portfolio/automotive-service-solution'],
            'sales-360'                                => ['portfolio/sales-360', 2],
            'inventory-and-pos-management-solution'    => ['portfolio/Stock_Master'],
            'foodordermanagementsolution'              => ['portfolio/foodordermanagementsolution'],
            'customer-satisfaction-survey-system'      => ['portfolio/survey-crm'],
            'bp-admin'                                 => ['portfolio/bpAdmin'],
            'bp-app'                                   => ['portfolio/bpAdmin/BP_APP', 17],
            'nps-csat'                                 => ['portfolio/score'],
            'crm-system'                               => ['portfolio/suzuki-crm'],
            'automobile-service-management-system'     => ['portfolio/vehicle-solution'],
        ];

        // Special URLs
        if ($slug === 'motorsheba') {
            return view('home', ['finalUrl' => 'https://motorsheba.com']);
        }

        if ($slug === 'cc') {
            return view('home', [
                'finalUrl' => $baseUrl . 'idialeragent/idialer.php?relogin=YES'
            ]);
        }

        if ($slug === 'agro') {
            $url = 'https://myai.myolcrm.com/accl-v1';
            $userId = 1;
        } else {
            if (!isset($routes[$slug])) {
                abort(404);
            }

            [$path, $userId] = array_pad($routes[$slug], 2, 1);
            $url = $baseUrl . $path;
        }

        $token = base64_encode(json_encode([
            'user_id' => $userId,
            'time' => time(),
        ]));

        $finalUrl = "{$url}/autologin?token=" . urlencode($token);

        return view('home', compact('finalUrl'));
    }
}
