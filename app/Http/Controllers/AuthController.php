<?php

namespace App\Http\Controllers;

use App\Models\User;
use http\Env\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $request->validate([
            //ولا تخزن بالداتا       هذه الطريقة لا تحتاج  مديل يوزر
            "username" => ['required ', 'string '],
            "mobile" => ["required", 'unique:users,mobile','digits:10'],// here in word "users" inaddintion 's' its name table
            "password" => ['required']
        ], [
            'mobile.unique' => 'mobile is not unique'
        ]);
    //    return $request;

//        User::query()->create([
//            "username"=>"shsh", //بدون ما تدخلن بإيدك ابعتن حسب المصفوفة الريكويست
//           "mobile"=>"+963912345678" ,
//            "password"=>"111"
//        ]);
        $user = User::query()->create([
            "username" => $request["username"],
            "mobile" => $request["mobile"],
            "password" => $request["password"]
        ]);
        /*  to return token after use sanctum or any thing other  */
        $token = $user->createToken("EX:user TOKEN")->plainTextToken;//createToken have some atribute we need only number of token without other atribute

//           $data=[
//           "user"=>[$user],
//           "token"=>[$token]
//         ];
        /*   this or this      */
        $data = [];
        $data['user'] = $user;
        $data['token'] = $token;

//         return $user;
//         return response("hi",201);// without use -> between return and response ,the number will write in postman in up
        return response()->json([
            "status" => "200",
            "data" => $data,
            "message" => 'user Register successfuly'
        ]);

//        find()تمرر له id يعطيك معلوماته
//        first  أول سطر
//        update بعدلك سطر معين
//       with بجبلك relation
//        latest بجبلك ياها بالمقلوب معكوسين من تحت لفوق
//        order برتب
//        select بحدد لك ال value يلي برجعها
//        where , create لأن url
    }

    public function login(Request $request)
    {
        $request->validate([
            "mobile" => ['required','digits:10','exists:users,mobile'],
            "password" => ["required"]
        ]);
        if (!Auth::attempt($request->only(['mobile', 'password']))) { // if has same name and same moblie but not together=> false
            $message = 'mobile & Password does not match with our record.';
            return response()->json([
                'data' => [],
                "status" => 0,
                "message" => $message
            ], 500);

        }
        $user = User::where("mobile", "=", $request['mobile'])->first();

        // i dont need all the line, i need user only
//   $user =User::query()->find(1);  ياخد id ويرجع السطر تبعها

//    if mobile = mobile => else exist or not exist so it has once or not has so you can use "function first"

                             /*   to return  token      */
        $token = $user->createToken("EX:user TOKEN")->plainTextToken;//createToken have some atribute we need only number of token without other atribute

        $data = [];
        $data['user'] = $user;
        $data['token'] = $token;

        return response()->json([
            "status" => "200",
            "data" => $data,
            "message" => 'user logged in successfuly'
        ]);

    }

    public function logout()
      //  return Auth::user();    => null because middleware function in api you don't but your route in it
        //so it will don't read a token in the function so it dont know currentAccessToken

    {//         show token to user =>delete
        Auth::user()->currentAccessToken()->delete();
        $delete = "user logged out successfuly";
        return response()->json([
            'status' => 200,
            "data"=>[],
            "message" => $delete//"user logged out successfuly //

        ]);
    }


}
/*
users
id ,name,password,mobile


student->->cours
    cours->->techers
        techer->->courses

    course    course_teachers    teacher
      title          id           name
       id        id_teacher        id
                course_teachers



    students            course_teachers_student
        id                  course_teachers
        name                ID
        mobile              student_id
  */
