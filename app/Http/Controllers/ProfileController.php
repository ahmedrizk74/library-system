<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;

use App\Http\Requests\ProfileStoreRequest;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Support\Facades\Auth;

use App\Models\profile;
// use Illuminate\Container\Attributes\Storage;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
 public function index()
{
    $user = Auth::user();  

    if ($user->role === 'admin') {
        $profiles = Profile::all();
        return response()->json([
            'profiles' => $profiles
        ], 200);
    }

    $profile = Profile::where('user_id', $user->id)->first();

    return response()->json([
        'profile' => $profile
    ], 200);
}


   

        public function store(ProfileStoreRequest $request)
    {
        $data=$request->validated();
        if($request->hasFile('image')){
            return $request->file('image')->store('profile_images', 'public');
        }
           $profile=profile::create($data);
           return response()->json([
            'message' => 'Profile created successfully',
            'data' => $profile
        ], 201);
    }



   
    
    public function update(ProfileUpdateRequest $request, $id)
    {
                $profile = Profile::findOrFail($id);
                $data=$request->validated();
                $user = Auth::user();  
                 if ($user->role !== 'admin' && $user->id != $profile->user_id) {
            return response()->json([
                'message' => 'You can only update your own profile'
            ], 403);
        }
              if ($request->hasFile('image')) {
            if ($profile->image && Storage::disk('public')->exists($profile->image)) {
                Storage::disk('public')->delete($profile->image);
            }
         $data['image'] = $request->file('image')->store('profiles', 'public');
        }
           $profile->update($data);

        return response()->json([
            'message' => 'Profile updated successfully',
            'data' => $profile
        ], 200);
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
                $profile = Profile::findOrFail($id);
                        $profile->delete();
      return response()->json([
            'message' => 'Profile deleted successfully'
        ]);

    }
}
