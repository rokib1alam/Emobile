<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Routing\Controller as BaseController;
use App\Models\Bkash;
use Flasher\Toastr\Prime\ToastrInterface;
use Illuminate\Http\Request;

class BkashController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    protected $toastr;

    public function __construct(ToastrInterface $toastr)
    {
        $this->toastr = $toastr;
        $this->middleware('permission:update bkash')->only(['edit','update']);
    }
    public function index()
    {
        $data = Bkash::firstOrCreate([]);
        return view('admin.setting.bkash', compact('data'));
    }

    public function update(Request $request, Bkash $bkash)
    {
        Bkash::updateBkash($request, $bkash);
        $this->toastr->success('bKash updated successfully!');
        return back();
    }

}
