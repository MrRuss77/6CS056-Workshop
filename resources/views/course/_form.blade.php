@csrf

<div class="space-y-2">
    <label for="name" class="block text-sm font-semibold text-slate-700">Course name</label>
    <input type="text" id="name" name="name" value="{{ old('name', $course->name ?? '') }}"
           class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
    @error('name') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
</div>
<div class="space-y-2">
    <label for="description" class="block text-sm font-semibold text-slate-700">Description</label>
    <textarea id="description" name="description" rows="4"
              class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">{{ old('description', $course->description ?? '') }}</textarea>
    @error('description') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
</div>
<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <div class="space-y-2">
        <label for="duration" class="block text-sm font-semibold text-slate-700">Duration (weeks)</label>
        <input type="number" id="duration" name="duration" min="1" value="{{ old('duration', $course->duration ?? '') }}"
               class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
        @error('duration') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div class="space-y-2">
        <label for="fee" class="block text-sm font-semibold text-slate-700">Fee</label>
        <div class="relative">
            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm text-slate-500">Rs.</span>
            <input type="number" id="fee" name="fee" step="0.01" min="0" value="{{ old('fee', $course->fee ?? '') }}"
                   class="block w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-10 pr-3.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
        </div>
        @error('fee') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
</div>
<div class="space-y-2">
    <label for="difficulty" class="block text-sm font-semibold text-slate-700">Difficulty</label>
    <select id="difficulty" name="difficulty"
            class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
        <option value="">-- Select --</option>
        @foreach(['Easy', 'Medium', 'Hard'] as $level)
            <option value="{{ $level }}"
                {{ old('difficulty', $course->difficulty ?? '') === $level ? 'selected' : '' }}>
                {{ $level }}
            </option>
        @endforeach
    </select>
    @error('difficulty') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
</div>
<div class="rounded-xl bg-slate-50 p-4">
    <input type="hidden" name="is_active" value="0">
    <label class="flex cursor-pointer items-center gap-3 text-sm font-medium text-slate-700">
        <input type="checkbox" name="is_active" value="1"
            class="size-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
            {{ old('is_active', $course->is_active ?? true) ? 'checked' : '' }}>
        <span>Keep this course active</span>
    </label>
</div>
