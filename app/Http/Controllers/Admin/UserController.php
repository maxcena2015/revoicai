<?php

namespace App\Http\Controllers\Admin;

use App\Domain\User\Facade\UserRepository;
use App\Domain\User\Facade\UserService;
use App\Domain\User\Model\Team;
use App\Domain\User\Model\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Laravel\Jetstream\Jetstream;

class UserController extends Controller
{
    /**
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return Inertia::render('Admin/Users/Index', [
            'users' => UserRepository::find($request->all()),
        ]);
    }

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function filter(Request $request)
    {
        return response()->json(
            [
                'users' => UserRepository::find($request->all()),
                'message' => 'Success',
            ], 200);
    }

    /**
     * @param  int  $userId
     * @return \Illuminate\Http\Response
     */
    public function show($userId)
    {
        $user = User::findOrFail($userId);

        return Inertia::render('Admin/Users/Show', [
            'user' => $user,
            'personalTeam' => $user->current_team_id ? Team::findOrFail($user->current_team_id)->load(['owner', 'users']) : null,
            'availableRoles' => array_values(Jetstream::$roles),
        ]);
    }

    /**
     * @param  int  $userId
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $userId)
    {
        UserService::update(User::findOrFail($userId), $request->all());

        return back()->with('flash.success', __('app/controller/admin.updateUser'));
    }

    /**
     * @param  int  $userId
     * @return \Illuminate\Http\Response
     */
    public function updateIsAdmin(Request $request, $userId)
    {
        $user = User::findOrFail($userId);
        if (Auth::user()->id != $user->id) {

            UserService::updateIsAdmin($user, $request->all());

            return back()->with('flash.success', __('app/controller/admin.updateUserSettings'));
        }

        return back()->with('flash.error', __('app/controller/admin.noPermissionsTotUpdateUserSettings'));
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return Inertia::render('Admin/Users/Create');
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        UserService::adminCreate($request->all());

        return back()->with('flash.success', __('app/controller/admin.userCreated'));
    }

    /**
     * @param  int  $id
     * @return \Illuminate\Support\Facades\Redirect
     */
    public function impersonate($id)
    {
        $user = User::where('id', $id)->first();

        if (! $user) {
            abort(404);
        }

        Auth::user()->impersonate($user, 'web');

        session()->put('password_hash_web', $user->getAuthPassword());
        session()->put('password_hash_sanctum', $user->getAuthPassword());

        return redirect()->route('jobs.index');
    }

    /**
     * @return \Illuminate\Support\Facades\Redirect
     */
    public function impersonateLeave()
    {
        Auth::user()->leaveImpersonation();

        session()->put('password_hash_web', Auth::user()->getAuthPassword());
        session()->put('password_hash_sanctum', Auth::user()->getAuthPassword());

        return redirect()->route('admin.users.index');
    }
}
