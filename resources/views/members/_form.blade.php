@csrf
<div class="grid">
    <div>
        <label for="name">Nome / Razão social</label>
        <input id="name" name="name" value="{{ old('name', $member->name) }}">
        @error('name') <small class="err">{{ $message }}</small> @enderror
    </div>
    <div>
        <label for="cpf_cnpj">CPF / CNPJ</label>
        <input id="cpf_cnpj" name="cpf_cnpj" value="{{ old('cpf_cnpj', $member->cpf_cnpj_formatado) }}">
        @error('cpf_cnpj') <small class="err">{{ $message }}</small> @enderror
    </div>
    <div>
        <label for="email">E-mail</label>
        <input id="email" type="email" name="email" value="{{ old('email', $member->email) }}">
        @error('email') <small class="err">{{ $message }}</small> @enderror
    </div>
    <div>
        <label for="phone">Telefone</label>
        <input id="phone" name="phone" placeholder="(11) 91234-5678" value="{{ old('phone', $member->phone) }}">
        @error('phone') <small class="err">{{ $message }}</small> @enderror
    </div>
    <div>
        <label for="plan">Plano contratado</label>
        <select id="plan" name="plan">
            @foreach (\App\Models\Member::PLANS as $k => $v)
                <option value="{{ $k }}" @selected(old('plan', $member->plan) === $k)>{{ $v }}</option>
            @endforeach
        </select>
        @error('plan') <small class="err">{{ $message }}</small> @enderror
    </div>
</div>
<p><button class="btn" type="submit">Salvar</button> <a class="btn sec" href="{{ route('members.index') }}">Cancelar</a></p>
