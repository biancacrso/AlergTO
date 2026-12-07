<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\HealthUnit;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\ResetUserPasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Listar os usuários.
     */
    public function index(): View
    {
        $users = User::with('healthUnit')
            ->orderBy('name')
            ->paginate(10);

        return view('users.index', compact('users'));
    }

    /**
     * Exibir o formulário de cadastro.
     */
    public function create(): View
    {
        $healthUnits = HealthUnit::orderBy('name')->get();

        return view('users.create', compact('healthUnits'));
    }

    /**
     * Cadastrar um novo usuário.
     */
    public function store(
        StoreUserRequest $request
    ): RedirectResponse
    {
        $data = $request->validated();

        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = true;

        User::create($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuário cadastrado com sucesso!');
    }

    /**
     * Exibir o formulário de edição.
     */
    public function edit(User $user): View
    {
        $healthUnits = HealthUnit::orderBy('name')->get();

        return view(
            'users.edit',
            compact('user', 'healthUnits')
        );
    }

    /**
     * Atualizar os dados do usuário.
     */
    public function update(
        UpdateUserRequest $request,
        User $user
    ): RedirectResponse
    {
        $data = $request->validated();

        if (
            Auth::id() === $user->id
            && $data['role'] !== 'admin'
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'role' => 'Você não pode remover seu próprio perfil administrativo.',
                ]);
        }

        $user->update($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuário atualizado com sucesso!');
    }

    /**
     * Ativar ou desativar um usuário.
     */
    public function toggleStatus(User $user): RedirectResponse
    {
        $isActive = DB::transaction(function () use ($user) {

            // Serializa alterações de situação dos usuários.

            DB::statement(
                'LOCK TABLE users IN SHARE ROW EXCLUSIVE MODE'
            );

            // Recupera o administrador responsável.

            $administrator = User::findOrFail(Auth::id());

            abort_unless(
                $administrator->is_active
                    && $administrator->role === 'admin',
                403
            );

            // Recupera a situação atual do usuário.

            $target = User::findOrFail($user->id);

            // Impede a inativação da própria conta.

            if ($target->id === $administrator->id) {

                throw ValidationException::withMessages([
                    'status' => 'Você não pode inativar sua própria conta.',
                ]);

            }

            // Protege o último administrador ativo.

            if (
                $target->is_active
                && $target->role === 'admin'
                && !User::where('role', 'admin')
                    ->where('is_active', true)
                    ->where('id', '!=', $target->id)
                    ->exists()
            ) {

                throw ValidationException::withMessages([
                    'status' => 'Não é permitido inativar o último administrador ativo.',
                ]);

            }

            // Alterna a situação do usuário.

            $target->is_active = !$target->is_active;

            if (!$target->is_active) {

                // Revoga o token de autenticação persistente.

                $target->remember_token = null;

            }

            $target->save();

            // Encerra as sessões do usuário inativado.

            if (!$target->is_active) {

                DB::table('sessions')
                    ->where('user_id', $target->id)
                    ->delete();

            }

            return $target->is_active;

        });

        return redirect()
            ->route('users.index')
            ->with(
                'success',
                $isActive
                    ? 'Usuário reativado com sucesso!'
                    : 'Usuário inativado com sucesso!'
            );
    }

    /**
     * Exibir o formulário de redefinição de senha.
     */
    public function editPassword(User $user): View
    {
        return view('users.password', compact('user'));
    }

    /**
     * Redefinir a senha do usuário.
     */
    public function resetPassword(
        ResetUserPasswordRequest $request,
        User $user
    ): RedirectResponse
    {
        DB::transaction(function () use ($request, $user) {

            $user->forceFill([
                'password' => Hash::make(
                    $request->validated('password')
                ),
                'remember_token' => Str::random(60),
            ])->save();

            DB::table('sessions')
                ->where('user_id', $user->id)
                ->delete();
        });

        if (Auth::id() === $user->id) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->with('success', 'Senha redefinida. Entre novamente.');
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'Senha redefinida com sucesso!');
    }
}