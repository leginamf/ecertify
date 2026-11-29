@extends('admin.layout')

@section('title', 'Edit Kegiatan - CMS E-Certify')
@section('heading', 'Edit Data Kegiatan (Batch)')
@section('subheading', 'Perbarui informasi kegiatan, penandatangan, atau daftar peserta')

@section('content')
    <form method="POST" action="{{ route('admin.batches.update', $batch) }}">
        @csrf
        @method('PUT')
        @include('admin.batches._form', ['batch' => $batch, 'submitLabel' => 'Perbarui Kegiatan'])
    </form>
@endsection
