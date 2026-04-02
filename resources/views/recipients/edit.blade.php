@extends('layouts.dashboard')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Edit Mustahik</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('recipients.update', $recipient->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>No Induk</label>
               <input type="text" name="no_induk" class="form-control" value="{{ old('no_induk', $recipient->no_induk ?? '') }}">

            </div>

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="name" value="{{ $recipient->name }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Kategori</label>
                <input type="text" name="category" value="{{ $recipient->category }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Pendidikan</label>
                <input type="text" name="education_level" value="{{ $recipient->education_level }}" class="form-control">
            </div>

            <button class="btn btn-warning">Update</button>
        </form>
    </div>
</div>
@endsection
