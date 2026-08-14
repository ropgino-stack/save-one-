<?php

namespace App\Http\Controllers;


use App\Models\Shop;

use App\Models\Live;


class AdminController extends Controller
{


public function index()
{


return view(
'admin.dashboard',
[

'shops'=>Shop::count(),

'lives'=>Live::count()

]

);


}


}