<?php

namespace App\Http\Controllers;

use App\Http\Requests\MemberRequest;
use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $busca = trim((string) $request->query('search'));
        $digitos = preg_replace('/\D/', '', $busca);

        $members = Member::query()
            ->withCount('bookings') // evita N+1 na contagem de reservas
            ->when($busca !== '', function ($q) use ($busca, $digitos) {
                $q->where(function ($q) use ($busca, $digitos) {
                    $q->where('name', 'ilike', "%{$busca}%")
                      ->orWhere('email', 'ilike', "%{$busca}%");
                    if ($digitos !== '') {
                        $q->orWhere('cpf_cnpj', 'like', "%{$digitos}%");
                    }
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create', ['member' => new Member(['plan' => 'avulso'])]);
    }

    public function store(MemberRequest $request)
    {
        Member::create($request->validated());

        return redirect()->route('members.index')->with('success', 'Membro cadastrado com sucesso!');
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(MemberRequest $request, Member $member)
    {
        $member->update($request->validated());

        return redirect()->route('members.index')->with('success', 'Membro atualizado com sucesso!');
    }

    public function destroy(Member $member)
    {
        if ($member->bookings()->exists()) {
            return back()->with('error', 'Não é possível excluir: o membro possui agendamentos.');
        }

        $member->delete();

        return redirect()->route('members.index')->with('success', 'Membro excluído.');
    }
}
