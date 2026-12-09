<?php

namespace App\Http\Controllers\Web\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Settings\Users\StoreRequest;
use App\Http\Requests\Web\Settings\Users\UpdateRequest;
use App\Jobs\Auth\SendEmailToDoFirstAccess;
use App\Jobs\Auth\SendEmailToDoFirstAccessOther;
use App\Repositories\Parametros\ParametrosRepository;
use App\Repositories\Settings\Roles\RolesRepository;
use App\Repositories\Settings\User\UsersRepository;
use App\Repositories\Tokens\UserTokens\UsersTokensRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class UsersController extends Controller
{
    private $data = [];
    private $usersRepository;
    private $rolesRepository;
    private $userTokensRepository;
    private $parametrosRepository;

    public function __construct(
        UsersRepository $usersRepository,
        RolesRepository $rolesRepository,
        UsersTokensRepository $userTokensRepository,
        ParametrosRepository $parametrosRepository
    ) {
        $this->usersRepository = $usersRepository;
        $this->rolesRepository = $rolesRepository;
        $this->userTokensRepository = $userTokensRepository;
        $this->parametrosRepository = $parametrosRepository;
    }

    public function index(Request $request)
    {
        $sort = $request->get('sort', 'name');
        $direction = $request->get('dir', 'desc') === 'asc' ? 'asc' : 'desc';

        $allowedFields = ['name', 'email', 'phone', 'centro_departamento', 'matricula_siape', 'group', 'status'];

        if (!in_array($sort, $allowedFields)) $sort = 'name';

        $this->data['users'] = $this->usersRepository->getAll($request->query(), $sort, $direction);
        $this->data['parametros'] = $this->parametrosRepository->getAllActiveByFunctions(['CENTRO'])->groupBy('function');
        $this->data['roles'] = $this->rolesRepository->getAll();

        return view('pages.users.index')->with($this->data);
    }

    public function create()
    {

        $this->data['roles'] = $this->rolesRepository->getAll();

        return view('pages.users.create')->with($this->data);
    }

    public function store(StoreRequest $request)
    {

        try {
            $password = "null";

            if ($request->method == "1") {
                $password = Str::random(10);
                $user = $this->usersRepository->store_all($request, $password);
            }

            if ($request->method == "2") {
                $user = $this->usersRepository->store($request);
            }

            $this->rolesRepository->set($user, $request->role);
            $token = $this->userTokensRepository->store($user, "first_access");

            if($request->method == "1"){
                SendEmailToDoFirstAccess::dispatch(
                    $user,
                    $token->created_at,
                    $token->id,
                    $password
                );
            }

            if($request->method == "2"){
                SendEmailToDoFirstAccessOther::dispatch(
                    $user,
                    $token->created_at,
                    $token->id
                );
            }
            

            return redirect()->back()->with("success", "Usuário inserido, peça-o para verificar o email para cadastrar uma senha.");
        } catch (\Throwable $th) {
            return redirect()->back()->with("error", "Erro ao inserir usuário, tente novamente em alguns instantes.")->withInput();
        }
    }

    public function update(UpdateRequest $request, $id)
    {
        try {

            $user = $this->usersRepository->update($id, $request);
            $this->rolesRepository->update($user, $request->role);

            return redirect()->back()->with('success', 'Usuário atualizado com sucesso.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Erro ao atualizar usuário, tente novamente em alguns instantes');
        }
    }

    public function destroy($id)
    {
        try {
            $this->usersRepository->delete($id);
            return redirect()->route('users.index')->with('success', 'Usuário removido com sucesso.');
        } catch (\Throwable $th) {
            return redirect()->route('users.index')->with('error', 'Usuário não encontrado.');
        }
    }

    public function logout()
    {
        Auth::logout();
        return to_route('vitrine.home');
    }

    public function show($id)
    {
        try {
            $user = $this->usersRepository->getByUuid($id);
            
            if (!$user) {
                throw new \Exception('Usuário não encontrado.');
            }

            $this->data['user'] = $user;
            $this->data['roles'] = $this->rolesRepository->getAll();

            return view('pages.users.show')->with($this->data);
            
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Usuário não encontrado.');
        }
    }

    public function updateRole(Request $request, $uuid){
        try {
            $user = $this->usersRepository->getByUuid($uuid);
        
            if (!$user) {
                throw new \Exception('User not found');
            }

            $request->validate([
                'role' => 'required|string|exists:roles,name',
                'is_admin' => 'required|in:1,0',
                'email' => ['sometimes', 'required', 'email', 'unique:users,email'],
            ]);
            
            $user->is_admin = $request->is_admin;
             if ($request->filled('email')) {
                $user->email = $request->email;
            }
            $user->save();

            if (!$user->hasRole($request->role)) {
                $this->rolesRepository->update($user, $request->role);
            }

            return redirect()->back()->with('success', 'Grupo de permissões atualizado com sucesso!');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Erro ao alterar permissões do usuário');
        }
    }
}
