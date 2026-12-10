<?php 
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;

Class AdmhomeController extends Controller
{
    function ShowAdmhome()
    {
        $usuarios = Usuario::all();
        $epis = 
        return view('adm.admhome', compact('usuarios'));
    }


    
}

?>