@php($usr = $user ?? null)
<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label class="label" for="name">Nama</label>
        <input id="name" name="name" type="text" required maxlength="255" value="{{ old('name', $usr?->name) }}" class="input">
    </div>
    <div>
        <label class="label" for="email">Email</label>
        <input id="email" name="email" type="email" required maxlength="255" value="{{ old('email', $usr?->email) }}" class="input">
    </div>
    <div class="md:col-span-2">
        <label class="label" for="role">Peran</label>
        <select id="role" name="role" required class="input">
            @foreach (\App\Models\User::ROLES as $key => $label)
                <option value="{{ $key }}" @selected(old('role', $usr?->role) === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="label" for="password">Kata sandi {{ $usr ? '(kosongkan jika tidak diubah)' : '' }}</label>
        <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" {{ $usr ? '' : 'required' }} class="input">
    </div>
    <div>
        <label class="label" for="password_confirmation">Ulangi kata sandi</label>
        <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" class="input">
    </div>
</div>
