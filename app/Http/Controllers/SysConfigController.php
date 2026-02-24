<?php

namespace App\Http\Controllers;

use App\Http\Requests\Setting\PaymentRequest;
use App\Http\Requests\Setting\StoreRequest;
use App\Models\SysConfig;

class SysConfigController extends Controller
{
    public function index()
    {
        return view('pages.setting');
    }

    public function updateStore(StoreRequest $request)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        foreach ($request->validated() as $code => $value) {
            SysConfig::setValue($code, $value);
        }

        $res['status'] = true;
        $res['icon'] = 'success';
        $res['title'] = 'Updated Data!';
        $res['message'] = "Data updated successfully.";
        return response()->json($res);
    }

    public function updatePayment(PaymentRequest $request)
    {
        $res = ['message' => 'Internal Server Error', 'errors' => [], 'status' => false, 'icon' => 'error'];

        foreach ($request->validated() as $code => $value) {
            SysConfig::setValue($code, $value);
        }

        $res['status'] = true;
        $res['icon'] = 'success';
        $res['title'] = 'Updated Data!';
        $res['message'] = "Data updated successfully.";
        return response()->json($res);
    }
}
