<?php

namespace App\Http\Controllers;

use App\Models\FinalProjectCustomer;
use App\Models\FinalProjectProduct;
use App\Models\FinalProjectSale;
use App\Models\FinalProjectUser;
use Illuminate\View\View;

class FinalProjectPageController extends Controller
{
    public function index(): View
    {
        return view('final-project.home', [
            'productCount' => FinalProjectProduct::query()->count(),
            'customerCount' => FinalProjectCustomer::query()->count(),
            'staffCount' => FinalProjectUser::query()->count(),
            'salesCount' => FinalProjectSale::query()->count(),
        ]);
    }
}
