<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Text;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin', [
            'texts' => Text::with(['category', 'user'])->latest()->get(),
            'users' => User::with('role')->orderBy('login')->get(),
            'roles' => Role::all(),
        ]);
    }

    public function destroy(Text $text): RedirectResponse
    {
        $text->delete();

        return back()->with('ok', 'Статья удалена.');
    }

    public function toggleBlock(Text $text): RedirectResponse
    {
        $text->update(['is_blocked' => !$text->is_blocked]);

        return back()->with('ok', $text->is_blocked ? 'Статья заблокирована.' : 'Статья разблокирована.');
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['role_id' => 'required|exists:roles,id']);

        // Защита: администратор не может снять роль сам с себя
        if ($user->id === Auth::id()) {
            return back()->withErrors(['role_id' => 'Нельзя изменить собственную роль.']);
        }

        $user->update($data);

        return back()->with('ok', "Роль пользователя «{$user->login}» изменена.");
    }
}
