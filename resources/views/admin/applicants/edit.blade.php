@extends('layouts.admin')

@section('title', 'Edit Pendaftar')
@section('breadcrumb', 'Magang / Edit')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.applicants.show', $applicant) }}" class="rounded-lg border border-slate-200 p-2 text-slate-500 transition hover:bg-white">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/></svg>
            </a>
            <div>
                <h2 class="text-lg font-semibold text-navy-900">Edit Data Pendaftar</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $applicant->registration_number }} &middot; {{ $applicant->full_name }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.applicants.update', $applicant) }}" enctype="multipart/form-data" data-loading class="card card-body space-y-6">
            @csrf
            @method('PUT')
            @include('admin.applicants._form')

            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
                <a href="{{ route('admin.applicants.show', $applicant) }}" class="btn-secondary">Batal</a>
                <button type="submit" data-submit class="btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
