<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CryptoRecord;

class ConversionController extends Controller
{
    public function index()
    {
        $conversions = CryptoRecord::with('user')
            ->latest()
            ->paginate(20);

        return view('admin.conversions', [
            'title'       => 'Conversion Records',
            'conversions' => $conversions,
        ]);
    }
}
