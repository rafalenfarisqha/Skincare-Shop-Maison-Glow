<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    // menampilkan daftar role
    public function index()
    {
        $role = DB::select("
            SELECT *
            FROM v_role
            ORDER BY `Nomor Role` ASC
        ");

        return view('admin.role.index', [
            'role' => $role
        ]);
    }
}
