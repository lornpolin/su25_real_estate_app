<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AgentController extends Controller
{
    public function index()
    {
        $agents = User::where('role', 'agent')->latest()->get();

        return view('Backend.agent.index', compact('agents'));
    }

    public function create()
    {
        return view('Backend.agent.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:255'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:99'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $data['role'] = 'agent';
        $data['password'] = Hash::make($data['password']);

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/agents'), $filename);
            $data['avatar'] = 'uploads/agents/' . $filename;
        }

        User::create($data);

        return redirect()->route('admin.agent.index')->with('success', 'Agent created successfully.');
    }

    public function edit(User $agent)
    {
        abort_if($agent->role !== 'agent', 404);

        return view('Backend.agent.edit', compact('agent'));
    }

    public function update(Request $request, User $agent)
    {
        abort_if($agent->role !== 'agent', 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($agent->id)],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:255'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:99'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        if ($request->hasFile('avatar')) {
            if ($agent->avatar && file_exists(public_path($agent->avatar))) {
                unlink(public_path($agent->avatar));
            }

            $file = $request->file('avatar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/agents'), $filename);
            $data['avatar'] = 'uploads/agents/' . $filename;
        }

        $agent->update($data);

        return redirect()->route('admin.agent.index')->with('success', 'Agent updated successfully.');
    }

    public function destroy(User $agent)
    {
        abort_if($agent->role !== 'agent', 404);

        if ($agent->properties()->exists()) {
            return redirect()->route('admin.agent.index')->with('error', 'This agent still has assigned properties.');
        }

        if ($agent->avatar && file_exists(public_path($agent->avatar))) {
            unlink(public_path($agent->avatar));
        }

        $agent->delete();

        return redirect()->route('admin.agent.index')->with('success', 'Agent deleted successfully.');
    }
}
