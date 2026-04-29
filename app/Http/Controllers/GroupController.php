<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGroupRequest;
use App\Http\Requests\UpdateGroupRequest;
use App\Models\Group;
use App\Models\GroupUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GroupController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('groups.index', [
            'memberGroups' => $user->groups()
                ->with('creator')
                ->withCount('members')
                ->orderBy('name')
                ->get(),
            'discoverGroups' => Group::query()
                ->with('creator')
                ->withCount('members')
                ->public()
                ->whereDoesntHave('members', fn ($query) => $query->where('users.id', $user->id))
                ->orderBy('name')
                ->get(),
            'canCreateGroups' => $user->isStudent() || $user->isTutor(),
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isStudent() || $request->user()->isTutor(), 403);

        return view('groups.create');
    }

    public function store(StoreGroupRequest $request): RedirectResponse
    {
        $group = Group::create([
            'creator_id' => $request->user()->id,
            'name' => $request->validated('name'),
            'description' => $request->validated('description'),
            'is_private' => $request->boolean('is_private'),
        ]);

        $group->members()->attach($request->user()->id, [
            'role' => GroupUser::ROLE_ADMIN,
        ]);

        return redirect()
            ->route('groups.show', $group)
            ->with('success', 'Study group created successfully.');
    }

    public function show(Request $request, Group $group): View
    {
        abort_unless($group->hasMember($request->user()), 403);

        $group->load([
            'creator',
            'members' => fn ($query) => $query->orderByPivot('role')->orderBy('name'),
        ])->loadCount('members');

        return view('groups.show', [
            'group' => $group,
            'user' => $request->user(),
        ]);
    }

    public function edit(Request $request, Group $group): View
    {
        abort_unless($group->isAdmin($request->user()), 403);

        return view('groups.edit', [
            'group' => $group,
        ]);
    }

    public function update(UpdateGroupRequest $request, Group $group): RedirectResponse
    {
        abort_unless($group->isAdmin($request->user()), 403);

        $group->update([
            'name' => $request->validated('name'),
            'description' => $request->validated('description'),
            'is_private' => $request->boolean('is_private'),
        ]);

        return redirect()
            ->route('groups.show', $group)
            ->with('success', 'Study group updated successfully.');
    }

    public function join(Request $request, Group $group): RedirectResponse
    {
        $user = $request->user();

        if ($group->is_private) {
            return redirect()
                ->route('groups.index')
                ->with('error', 'Private groups require an invite from a group admin.');
        }

        if ($group->hasMember($user)) {
            return redirect()
                ->route('groups.index')
                ->with('error', 'You are already a member of this group.');
        }

        $group->members()->attach($user->id, [
            'role' => GroupUser::ROLE_MEMBER,
        ]);

        return redirect()
            ->route('groups.show', $group)
            ->with('success', 'You joined the study group.');
    }

    public function leave(Request $request, Group $group): RedirectResponse
    {
        $user = $request->user();

        abort_unless($group->hasMember($user), 403);

        if ($group->isAdmin($user) && $group->admins()->count() === 1) {
            return redirect()
                ->route('groups.show', $group)
                ->with('error', 'Assign another admin before leaving this group.');
        }

        $group->members()->detach($user->id);

        return redirect()
            ->route('groups.index')
            ->with('success', 'You left the study group.');
    }
}
