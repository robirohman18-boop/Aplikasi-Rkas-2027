@extends('layouts.app')
@section('title', $item['title'])
@section('breadcrumb')<li class="breadcrumb-item active">{{ $item['title'] }}</li>@endsection
@section('content')
<div class="card-x text-center py-5">
    <i class="bi bi-tools display-3 text-primary"></i>
    <h4 class="mt-3">{{ $item['title'] }}</h4>
    <p class="text-muted mb-0">Modul ini dijadwalkan pada tahap pengembangan berikutnya dan belum aktif.</p>
</div>
@endsection
