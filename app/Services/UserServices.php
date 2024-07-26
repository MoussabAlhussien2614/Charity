<?php

namespace App\Services;

use App\Models\EducationalDetail;
use App\Models\EducationalLevel;
use App\Models\P2P_user;
use App\Models\Skill;
use App\Models\User;
use App\Models\Volunteer;
use App\Models\VolunteerAvailable;
use App\Models\VolunteerPreExperience;
use App\Models\VolunteerSkill;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserServices
{
    public function register ($request) : array
    {
        $user = User::query()->create([
            'email' => $request['email'],
            'password' => Hash::make($request['password'])
        ]);


        $volunteer_role = Role::query()->where('name' , 'volunteer')->first();
        $user -> assignRole($volunteer_role);

        $user->load('roles');

        $user = User::query()->find($user['id']);
        $user = $this->appendRolesAndPermissions($user);
        $user['token'] = $user->createToken("token")->plainTextToken;

        /// create volunteer
        ///
        ///
        ///

        /*$skillsString = $request['skills'];
        $skillsArray = explode(',', $skillsString);*/


        $volunteer = Volunteer::query()->create([
            'user_id' => $user->id,
            'first_name' => $request['first_name'],
            'last_name' => $request['last_name'],
            'father_name' => $request['father_name'],
            'mother_name' => $request['mother_name'],
            'address_id' => $request['address_id'],
            'phone_num' => $request['phone_num'],
            'WhatsAPP_num' => $request['WhatsAPP_num'],
            'nationality' => $request['nationality'],
            'birth_date' => $request['birth_date'],
            'has_physical_problems' => $request['has_physical_problems'],
            'volunteering_reasons' => $request['volunteering_reasons'],
            'current_other_charities' => $request['current_other_charities'],
            'courses_taken' => $request['courses_taken'],
            'potential_gains' => $request['potential_gains']
        ]);




        foreach ($request['skills'] as $skillId) {
            VolunteerSkill::create([
                'v_id' => $volunteer->id,
                'skill_id' => $skillId,
            ]);
        }


        /// create levels
        ///
        ///
        $educational_levels = EducationalLevel::query()->create([
            'v_id' => $volunteer->id  ,
            'level_name' => $request['level_name'],
        ]);


        /// create educational_details
        ///
        ///
        $educational_details = EducationalDetail::query()->create([
            'educational_level_id' => $educational_levels->id,
            'school' => $request['school'],
            'from' => $request['from'],
            'to' => $request['to'],
            'certificate' => $request['certificate'],
            'specialization' => $request['specialization'],
            'graduation_rate' => $request['graduation_rate'],
        ]);


        $education = [
            'educational_levels' => $educational_levels,
            'educational_details' => $educational_details,
        ];


        /// create  volunteer_pre_experiences
        ///
        ///

        $volunteer_pre_experiences =  VolunteerPreExperience::query()->create([
            'v_id' => $volunteer->id ,
            'organization' => $request['organization'],
            'period' => $request['period'],
            'role' => $request['role'],
        ]);

        /// create  available times
        ///
        ///

        $available_time =  VolunteerAvailable::query()->create([
            'v_id' => $volunteer->id ,
            'day_id' => $request['day_id'],
            'time_id' => $request['time_id'],
        ]);

        $message = "User created successfully";

        $userr=[
            'user:' => $user ,
            'volunteer details:' => $volunteer,
            'education:' => $education,
            'volunteer previous experiences' => $volunteer_pre_experiences,
            'available time' => $available_time
        ];

        return [
            'user' => $userr,
            'message' => $message,
            ];
    }

    public function login($request): array
    {
        $user = User::query()->where('email',$request['email'])->first();

        if(!is_null($user)){

            if(!Auth::attempt($request->only(['email', 'password']))) {
                $message = 'email and password are not in our records';
                $code = 401;
            }else{
                $user = $this->appendRolesAndPermissions($user);
                $user['token'] = $user->createToken('token')->plainTextToken;
                $message = 'user logged in successfully!';
                $code = 200;
            }
        }else{
            $message = 'user not found';
            $code = 404;
        }

        return ['user' => $user , 'message' => $message , 'code' => $code];
    }

    public function logout(): array
    {
        $user = Auth::user();

        if (!is_null($user)) {

            if (Auth::check()) {
                Auth::user()->currentAccessToken()->delete();
                $message = 'Logged out successfully!';
                $code = 200;
            } else {
                $message = 'Invalid token!';
                $code = 401;
            }
        } else {
            $message = 'User not found';
            $code = 404;
        }

        return ['user' => $user, 'message' => $message, 'code' => $code];
    }



    // **************   P2P FUNCTIONS ****************

    public function p2p_register ($request): array
    {
        $user = User::query()->create([
            'email' => $request['email'],
            'password' => Hash::make($request['password'])
        ]);

        $p2p_role = Role::query()->where('name','p2p')->first();
        $user -> assignRole($p2p_role);

        $user->load('roles');

        $user = User::query()->find($user['id']);
        $user = $this->appendRolesAndPermissions($user);
        $user['token'] = $user->createToken("token")->plainTextToken;

        $p2p_user = P2P_user::query()->create([
            'user_id' => $user->id,
            'user_name' => $request['user_name']
        ]);

        $message = "User created successfully";

        $p2puser=[
            'user:' => $user ,
            'p2p admin details:' => $p2p_user,
        ];

        return [
            'user' => $p2puser,
            'message' => $message,
        ];

    }





    private function appendRolesAndPermissions($user)
    {
        $roles = [];
        foreach ($user -> roles as $role){
            $roles[] = $role -> name;
        }

        unset($user['roles']);
        $user['roles'] = $roles;

        $permissions = [];
        foreach ($user -> permissions as $permission){
            $permissions[] = $permission -> name;
        }

        unset($user['permissions']);
        $user['permissions'] = $permissions;

        return $user;

    }

}
