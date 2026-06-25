<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Organization;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\StoreTrainerRequest;

class TrainerController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $trainers = User::role('trainer')
            ->when(
                !$user->isSuperAdmin(),
                fn ($q) => $q->where(
                    'organization_id',
                    $user->organization_id
                )
            )
            ->get();

        return view('trainers.index', compact('trainers'));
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

        return view('trainers.create', compact('organizations'));
    }

    public function store(StoreTrainerRequest $request)
    {
        $user = auth()->user();

        $trainer = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'organization_id' => $user->isSuperAdmin()
                ? $request->organization_id
                : $user->organization_id,
            'user_type' => 'organization',
        ]);

        $trainer->assignRole('trainer');

        return redirect()->route('trainers.index');
    }
}
