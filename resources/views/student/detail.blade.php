@extends('layouts.app')
@section('title', 'Student Details')

@section('content')
<section>
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <a href="/students" class="text-sm font-semibold text-blue-700 hover:text-blue-900">← Back to students</a>
            <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-950">{{ $student->name }}</h1>
            <p class="mt-2 text-sm text-slate-600">Student profile and contact information.</p>
        </div>
        <a href="/students/{{ $student->id }}/edit" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">Edit student</a>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <dl class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Student ID</dt>
                <dd class="mt-1.5 text-base font-semibold text-slate-900">{{ $student->id }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Date of birth</dt>
                <dd class="mt-1.5 text-sm text-slate-700">{{ $student->date_of_birth ?: 'Not provided' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Email address</dt>
                <dd class="mt-1.5 break-all text-sm font-medium text-slate-900">{{ $student->email }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Phone number</dt>
                <dd class="mt-1.5 text-sm font-medium text-slate-900">{{ $student->phone }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Address</dt>
                <dd class="mt-1.5 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $student->address ?: 'Not provided' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Created</dt>
                <dd class="mt-1.5 text-sm text-slate-700">{{ $student->created_at }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Last updated</dt>
                <dd class="mt-1.5 text-sm text-slate-700">{{ $student->updated_at }}</dd>
            </div>
        </dl>
    </div>
</section>
@endsection
