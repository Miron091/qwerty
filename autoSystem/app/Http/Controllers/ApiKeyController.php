<?php

namespace App\Http\Controllers;

//use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
//use Illuminate\Support\Facades\Hash;

class ApiKeyController extends Controller
{
   public function generate(Request $request)
   {
//        $user = $request->user();
       $user = User::first();
        $key = Str::random(64);
//        var_dump($key);
        $user->api_key = $key;
        $user->permissions = json_encode(['create-student', 'update-student']);
        $user->save();

        return response()->json([
            'message' => 'API KEY generated',
            'api-key' => $key,
            'warning' => 'Write out api-key.'
        ],200);
   }
}
