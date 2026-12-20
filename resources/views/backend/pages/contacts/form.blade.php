@extends('backend.app')

@section('content')
<div class="content-wrapper">
    <div class="content">
        <div class="container-fluid">
            <h1 class="mb-3">{{ $contact->exists ? __('Edit contact') : __('Add contact') }}</h1>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card card-body">
                <form method="POST" action="{{ $contact->exists ? route('admin.contacts.update', $contact) : route('admin.contacts.store') }}">
                    @csrf
                    @if ($contact->exists)
                        @method('PUT')
                    @endif

                    <div class="form-group">
                        <label for="name">{{ __('Name') }}</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $contact->name) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">{{ __('Phone') }}</label>
                        <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $contact->phone) }}">
                    </div>
                    <div class="form-group">
                        <label for="email">{{ __('Email') }}</label>
                        <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $contact->email) }}">
                    </div>
                    <div class="form-group">
                        <label for="notes">{{ __('Notes') }}</label>
                        <textarea name="notes" id="notes" class="form-control" rows="3">{{ old('notes', $contact->notes) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
                    <a href="{{ route('admin.contacts.index') }}" class="btn btn-link">{{ __('Cancel') }}</a>
                </form>
            </div>
        </div>
    </div>
</div>
@stop
