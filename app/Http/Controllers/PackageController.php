<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(): View
    {
        $packages = Package::where('is_active', true)
            ->orderBy('category')
            ->get()
            ->groupBy('category');

        return view('packages.index', compact('packages'));
    }

    public function show($id): View
    {
        $package = Package::findOrFail($id);
        return view('packages.show', compact('package'));
    }
}
