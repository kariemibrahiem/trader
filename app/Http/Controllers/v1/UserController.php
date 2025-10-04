<?php

namespace App\Http\Controllers\v1;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiTrait;
use App\Models\User;
use App\Models\UserMail;
use App\Traits\FirebaseNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Exception;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    use ApiTrait , FirebaseNotification;

    protected User $user;
    protected UserMail $userMail;

    public function __construct(User $user, UserMail $userMail)
    {
        $this->user = $user;
        $this->userMail = $userMail;
    }

    /**
     * Display a listing of the users.
     */


    public function getDate()
    {
        $user = $this->user->where("id" , auth("user-api")->id())->with('UserMail')->get();

        return $this->successResponse([
            'user' => $user
        ]);
    }

    /**
     * Store a newly created user in storage.
     */
    
    /**
     * Display the specified user.
     */
    public function show()
    {
        $user = $this->user->where("id" , auth("user-api")->id())->with('UserMail')->get();

        if(!$user){
            return $this->errorResponse("User not found" , 404);
        }

        return $this->successResponse([
            'user' => $user
        ]);
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request)
    {
        try {
            $user = $this->user->findOrFail(auth("user-api")->id());

            $request->validate([
                "name" => "sometimes|string|max:255",
                "email" => "sometimes|email|unique:users,email," . $user->id,
                "password" => "nullable|string|min:6|confirmed",
                "image" => "nullable|image|max:2048",
                "phone" => "sometimes|string|max:20",
            ]);

            $path = $user->image;
            if ($request->hasFile('image')) {
                $path = $this->handleFile($request->file('image'), $this->route, 'image');
            }

            if ($request->has("email")) {
                $user->userMail()->update([
                    "email" => $request->email,
                ]);
            }


            if($request->email && $request->email != null){
                $user->update([
                    "email" => $request->email ?? $user->email,
                ]);
            }
            if($request->phone && $request->phone != null){
                $user->update([
                    "phone" => $request->phone ?? $user->phone,
                ]);
            }
            if($request->has("password") && $request->password != null){
                $user->update([
                    "password" => $request->password,
                ]);
            }
            if($request->has("name") && $request->name != null){
                $user->update([
                    "name" => $request->name,
                ]);
            }
            if($request->has("image") && $request->image != null){
                $user->update([
                    "image" => $path,
                ]);
            }
            
            
        
            return $this->successResponse(['user' => $user], "User updated successfully");
        } catch (Exception $e) {
            return $this->errorResponse("Update failed: " . $e->getMessage(), 500);
        }
    }


    /**
     * Remove the specified user from storage.
     */
    public function destroy($id)
    {
        try {
            $user = $this->user->findOrFail($id);
            $user->delete();

            return $this->successResponse([], "User deleted successfully");
        } catch (Exception $e) {
            return $this->errorResponse("Delete failed: " . $e->getMessage(), 500);
        }
    }
}
