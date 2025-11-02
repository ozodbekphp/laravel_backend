<?php


namespace App\Repositoriy;

use App\Http\Requests\UserStoreRequest;
use App\Interface\UserInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserRepository implements UserInterface
{
    public function register($request)
    {
        $email = User::where('email' , $request->email)->first();

        if($email)
        {
            return response()->json(["message" => "Bunday email mavjud ekan"]);
        }

        

        User::create([
               'name' => $request->name,
               'email' => $request->email,
               'password' => Hash::make($request->password)
        ]);

        return response()->json(["message" => "Muvaffaqiyatli ro'yxatdan o'tdigniz"]);
    }
}