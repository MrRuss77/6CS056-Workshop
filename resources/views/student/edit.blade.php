@extends('layouts.app')
@section('title', 'Edit Student')

@section('content')
<section class="mx-auto w-full max-w-3xl">
    <div class="mb-6">
        <a href="/students" class="text-sm font-semibold text-blue-700 hover:text-blue-900">← Back to students</a>
        <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-950">Edit student</h1>
        <p class="mt-2 text-sm text-slate-600">Update the information for {{ $student->name }}.</p>
    </div>

    <form action="/students/{{ $student->id }}" method="POST" class="space-y-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        @method('PUT')
        @include('student._form')
        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
            <a href="/students" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-500">Cancel</a>
            <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">Save changes</button>
        </div>
    </form>
</section>
@endsection
