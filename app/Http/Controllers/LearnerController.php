<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Organization;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\StoreLearnerRequest;

class LearnerController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {

            $learners = User::role('learner')
                ->with('organization')
                ->get();

        } else {

            $learners = User::role('learner')
                ->where(
                    'organization_id',
                    $user->organization_id
                )
                ->with('organization')
                ->get();
        }

        return view(
            'learners.index',
            compact('learners')
        );
    }

    public function create()
    {
        $user = auth()->user();

        $organizations = $user->isSuperAdmin()
            ? Organization::all()
            : Organization::where(
                'id',
                $user->organization_id
            )->get();

        return view('learners.create', compact('organizations'));
    }

    public function store(StoreLearnerRequest $request)
    {
        $user = auth()->user();

        $learner = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'organization_id' => $user->isSuperAdmin()
                ? ($request->organization_id ?: null)
                : $user->organization_id,
            'user_type' => $request->organization_id
                ? 'organization'
                : 'independent',
        ]);

        $learner->assignRole('learner');

        return redirect()->route('learners.index');
    }
}
