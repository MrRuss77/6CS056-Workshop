@extends('layouts.app')
@section('title', 'Course Details')

@section('content')
<section>
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <a href="/courses" class="text-sm font-semibold text-blue-700 hover:text-blue-900">← Back to courses</a>
            <div class="mt-3 flex flex-wrap items-center gap-3">
                <h1 class="text-3xl font-bold tracking-tight text-slate-950">{{ $course->name }}</h1>
                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $course->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>
            <p class="mt-2 text-sm text-slate-600">Course details and current status.</p>
        </div>
        <a href="/courses/{{ $course->id }}/edit" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">Edit course</a>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <dl class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Course ID</dt>
                <dd class="mt-1.5 text-base font-semibold text-slate-900">{{ $course->id }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Duration</dt>
                <dd class="mt-1.5 text-base font-semibold text-slate-900">{{ $course->duration }} weeks</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Fee</dt>
                <dd class="mt-1.5 text-base font-semibold text-slate-900">Rs. {{ number_format($course->fee, 2) }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Difficulty</dt>
                <dd class="mt-1.5 text-base font-semibold text-slate-900">{{ $course->difficulty }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Description</dt>
                <dd class="mt-1.5 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $course->description ?: 'No description provided.' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Created</dt>
                <dd class="mt-1.5 text-sm text-slate-700">{{ $course->created_at }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Last updated</dt>
                <dd class="mt-1.5 text-sm text-slate-700">{{ $course->updated_at }}</dd>
            </div>
        </dl>
    </div>
</section>
@endsection
