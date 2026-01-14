<?php

namespace App\Http\Controllers;

use App\Models\ProductOther;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use App\Models\Barcode;
use App\Models\Category;
use App\Models\ProductLine;
use App\Models\ProductType;

class ProductOtherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $isSuperAdmin = (Auth::user()->id === 26) ? true : false;
        // $userpermission = Auth::user()->getUserPermission->name_position;
        // $namePosition  = explode('-', $userpermission);
        // $userpermission = trim(end($namePosition));
        // dd($data);

        // if ($userpermission == $isSuperAdmin) {
            $brands = Barcode::select(
            'BRAND')
            ->pluck('BRAND')
            ->toArray();
        // } 

        $categorys = Category::select('categories.ID', 'categories.SERIES_ID', 'categories.DESCRIPTION', 'categories.BRAND', 'categories.EDIT_DT')
            ->join('product_lines', 'product_lines.CATEGORY_ID', '=', 'categories.ID')
            ->where('categories.BRAND', 'CPS')
            ->where('product_lines.BRAND', 'CPS')
            ->groupBy('categories.ID', 'categories.SERIES_ID', 'categories.DESCRIPTION', 'categories.BRAND', 'categories.EDIT_DT')
            ->orderBy('categories.DESCRIPTION')
            ->get();

        // dd($brands);
        return view('product_other.index', compact('brands', 'categorys'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductOther $productOther)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductOther $productOther)
    {
        //
    }

    public function productOtherCategory(Request $request)
    {
        // ดึงเฉพาะ Category ที่มี Product Line อยู่จริง และ BRAND = CPS
        $data = Category::select('categories.ID', 'categories.SERIES_ID', 'categories.DESCRIPTION', 'categories.BRAND', 'categories.EDIT_DT')
            ->join('product_lines', 'product_lines.CATEGORY_ID', '=', 'categories.ID')
            ->where('categories.BRAND', 'CPS')
            ->where('product_lines.BRAND', 'CPS')
            ->groupBy('categories.ID', 'categories.SERIES_ID', 'categories.DESCRIPTION', 'categories.BRAND', 'categories.EDIT_DT')
            ->orderBy('categories.DESCRIPTION')
            ->get();

        return response()->json($data);
    }

    public function productLine(Request $request) 
    {
        // ถ้ามี Product Type จริงจะดึงเฉพาะที่มี
        $data = ProductLine::select('product_lines.ID', 'product_lines.CATEGORY_ID', 'product_lines.DESCRIPTION', 'product_lines.BRAND', 'product_lines.EDIT_DT')
            ->join('product_types', 'product_types.PRODUCT_LINE_ID', '=', 'product_lines.ID')
            ->where('product_lines.CATEGORY_ID', $request->category_id)
            ->where('product_lines.BRAND', 'CPS')
            ->where('product_types.BRAND', 'CPS')
            ->groupBy('product_lines.ID', 'product_lines.CATEGORY_ID', 'product_lines.DESCRIPTION', 'product_lines.BRAND', 'product_lines.EDIT_DT')
            ->orderBy('product_lines.DESCRIPTION')
            ->get();

        return response()->json($data);
    }

    public function productType(Request $request) 
    {
        // กรอง Product Type ตาม Product Line และ BRAND = CPS
        $data = ProductType::select('ID', 'PRODUCT_LINE_ID', 'DESCRIPTION', 'BRAND', 'EDIT_DT')
            ->where('PRODUCT_LINE_ID', $request->line_id)
            ->where('BRAND', 'CPS')
            ->orderBy('DESCRIPTION')
            ->get();

        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProductOther $productOther)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductOther $productOther)
    {
        //
    }
}
