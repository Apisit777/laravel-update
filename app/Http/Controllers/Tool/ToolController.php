<?php

namespace App\Http\Controllers\Tool;

use App\Models\Tool;
use App\Models\ProductGroup;
use App\Models\Solution;
use App\Models\Series;
use App\Models\Category;
use App\Models\Sub_category;
use App\Models\Npd_cos;
use App\Models\Npd_pdms;
use App\Models\MasterBrand;
use App\Models\ProductLine;
use App\Models\ProductType;
use App\Models\CpsSkinType;
use App\Models\CpsCoverageBenefit;
use App\Models\CpsUsageArea;
use App\Models\CpsTextureFormula;
use App\Models\CpsFinish;
use App\Models\CpsPackageType1;
use App\Models\CpsPackageType2;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ToolController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('tool.index');
    }

    public function manageProductLine()
    {
        $data = ProductLine::select('ID', 'CATEGORY_ID', 'DESCRIPTION', 'BRAND', 'EDIT_DT')->get();

        $productLines = ProductLine::select('ID')->where('BRAND', 'CPS')->pluck('ID')->toArray();

        $dataCategories = Category::select(
            'ID',
            'DESCRIPTION',
            'BRAND')
        ->where('BRAND', 'CPS')
        ->orderby('ID', 'ASC')
        ->get();

        // dd($skinTypes);
        return view('tool.product_line.index', compact('data', 'productLines', 'dataCategories'));
    }

    public function productLineCheckId(Request $request)
    {
        // dd($request);
        if ($request->Edit_ProductLine_ID) {
            $data = ProductLine::select('ID')
                ->where('ID', '!=', $request->Edit_ProductLine_ID)
                ->where('ID', $request->ID)
                ->count();
        } else {
            $data = ProductLine::select('ID')
                ->where('ID', $request->ID)
                ->count();
        }
        return response()->json($data > 0 ? false : true);
    }

    public function productLineCheckName(Request $request)
    {
        // dd($request);
        if ($request->Edit_ProductLine_ID) {
            $data = ProductLine::select('ID')
                ->where('ID', '!=', $request->Edit_ProductLine_ID)
                ->where('DESCRIPTION', $request->DESCRIPTION)
                ->count();
        } else {
            $data = ProductLine::select('ID')
                ->where('DESCRIPTION', $request->DESCRIPTION)
                ->count();
        }

        return response()->json($data > 0 ? false : true);
    }
    
    public function manageProductType()
    {
        $data = ProductType::select('ID', 'DESCRIPTION', 'BRAND', 'EDIT_DT')->get();

        $productTypes = ProductType::select('ID')->where('BRAND', 'CPS')->pluck('ID')->toArray();

        $dataProductLines = ProductLine::select(
            'ID',
            'DESCRIPTION',
            'BRAND')
        ->where('BRAND', 'CPS')
        ->orderby('ID', 'ASC')
        ->get();

        // dd($skinTypes);
        return view('tool.product_type.index', compact('data', 'productTypes', 'dataProductLines'));
    }

    public function listProductLine(Request $request)
    {
        $limit = (int) $request->input('length'); // จำนวนต่อหน้า
        $start = (int) $request->input('start', 0);

        $searchProductLineNameAll = $request->input('searchProductLineName', '');

        $data = ProductLine::select(
            'ID',
            'CATEGORY_ID',
            'DESCRIPTION',
            'BRAND',
            'EDIT_DT'
        )
        ->orderBy('ID', 'ASC');

        if ($request->searchProductLineId) {
            $data = $data->where('product_lines.ID', $request->searchProductLineId);
        }

        if (!empty($searchProductLineNameAll)) {
            $data->where(function ($q) use ($searchProductLineNameAll) {
                $q->orWhere('product_lines.DESCRIPTION', 'like', '%' . $searchProductLineNameAll . '%');
            });
        }

        // dd($data->toSql());
        // 🔹 นับจำนวนรายการทั้งหมดก่อน `LIMIT`
        $totalRecords = $data->count();
        if ($limit > 0) {
             $data->limit($limit)->offset($start);
        }
        $records = $data->get();

        return response()->json([
             'draw' => intval($request->draw),
             'iTotalRecords' => $totalRecords, // จำนวนทั้งหมด (ก่อน limit)
             'iTotalDisplayRecords' => $totalRecords, // ควรตรงกับ iTotalRecords
             'aaData' => $records,
        ]);
    }

    public function listProductType(Request $request)
    {
        $limit = (int) $request->input('length'); // จำนวนต่อหน้า
        $start = (int) $request->input('start', 0);

        $searchProductTypeNameAll = $request->input('searchProductTypeName', '');

        $data = ProductType::select(
            'ID',
            'PRODUCT_LINE_ID',
            'DESCRIPTION',
            'BRAND',
            'EDIT_DT'
        )
        ->orderBy('ID', 'ASC');

        if ($request->searchProductTypeId) {
            $data = $data->where('product_types.ID', $request->searchProductTypeId);
        }

        if (!empty($searchProductTypeNameAll)) {
            $data->where(function ($q) use ($searchProductTypeNameAll) {
                $q->orWhere('product_types.DESCRIPTION', 'like', '%' . $searchProductTypeNameAll . '%');
            });
        }

        // dd($data->toSql());
        // 🔹 นับจำนวนรายการทั้งหมดก่อน `LIMIT`
        $totalRecords = $data->count();
        if ($limit > 0) {
             $data->limit($limit)->offset($start);
        }
        $records = $data->get();

        return response()->json([
             'draw' => intval($request->draw),
             'iTotalRecords' => $totalRecords, // จำนวนทั้งหมด (ก่อน limit)
             'iTotalDisplayRecords' => $totalRecords, // ควรตรงกับ iTotalRecords
             'aaData' => $records,
        ]);
    }

    public function supplier()
    {
        return view('tool.supplier.index');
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
    public function show(Tool $tool)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tool $tool)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tool $tool)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tool $tool)
    {
        //
    }
}
