<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Routing\Controller as BaseController;
use App\Models\Steadfast;
use Flasher\Toastr\Prime\ToastrInterface;
use Illuminate\Http\Request;

class SteadfastController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    protected $toastr;

    public function __construct(ToastrInterface $toastr)
    {
        $this->toastr = $toastr;
        $this->middleware('permission:update steadfast')->only(['edit','update']);
    }
    public function index()
    {
        $data = Steadfast::firstOrCreate([]);
        return view('admin.setting.steadfast', compact('data'));
    }

    public function update(Request $request, Steadfast $steadfast)
    {
        Steadfast::updateSteadfast($request, $steadfast);
        $this->toastr->success('Steadfast updated successfully!');
        return back();
    }

}
