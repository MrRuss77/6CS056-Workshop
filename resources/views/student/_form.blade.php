@csrf

<div class="space-y-2">
    <label for="name" class="block text-sm font-semibold text-slate-700">Full name</label>
    <input type="text" id="name" name="name" value="{{ old('name', $student->name ?? '') }}"
           class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
    @error('name') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
</div>
<div class="space-y-2">
    <label for="email" class="block text-sm font-semibold text-slate-700">Email address</label>
    <input type="email" id="email" name="email" value="{{ old('email', $student->email ?? '') }}"
           class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
    @error('email') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
</div>
<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <div class="space-y-2">
        <label for="phone" class="block text-sm font-semibold text-slate-700">Phone number</label>
        <input type="text" id="phone" name="phone" value="{{ old('phone', $student->phone ?? '') }}"
               class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
        @error('phone') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div class="space-y-2">
        <label for="date_of_birth" class="block text-sm font-semibold text-slate-700">Date of birth</label>
        <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', isset($student->date_of_birth) ? \Illuminate\Support\Carbon::parse($student->date_of_birth)->format('Y-m-d') : '') }}"
               class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
        @error('date_of_birth') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
</div>
<div class="space-y-2">
    <label for="address" class="block text-sm font-semibold text-slate-700">Address</label>
    <textarea id="address" name="address" rows="4"
              class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">{{ old('address', $student->address ?? '') }}</textarea>
    @error('address') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
</div>
