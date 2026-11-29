@extends('admin.layout')

@section('title', 'Tambah Kegiatan - CMS E-Certify')
@section('heading', 'Tambah Data Kegiatan (Batch)')
@section('subheading', 'Buat data kegiatan baru beserta daftar peserta sertifikat')

@section('content')
    <form method="POST" action="{{ route('admin.batches.store') }}">
        @csrf
        @include('admin.batches._form', ['submitLabel' => 'Simpan Kegiatan'])
    </form>
@endsection
