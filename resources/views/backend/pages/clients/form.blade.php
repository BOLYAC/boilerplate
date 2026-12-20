@extends('backend.app')

@section('content')
<div class="content-wrapper">
    <div class="content">
        <div class="container-fluid">
            <h1 class="mb-3">{{ $client->exists ? __('Edit client') : __('Add client') }}</h1>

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
                <form method="POST" action="{{ $client->exists ? route('admin.clients.update', $client) : route('admin.clients.store') }}">
                    @csrf
                    @if ($client->exists)
                        @method('PUT')
                    @endif

                    <div class="form-group">
                        <label for="contact_id">{{ __('Contact') }}</label>
                        <select name="contact_id" id="contact_id" class="form-control" required>
                            <option value="">{{ __('Select a contact') }}</option>
                            @foreach ($contacts as $contact)
                                <option value="{{ $contact->id }}" @selected(old('contact_id', $client->contact_id) == $contact->id)>{{ $contact->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="lead_id">{{ __('Lead (optional)') }}</label>
                        <select name="lead_id" id="lead_id" class="form-control">
                            <option value="">{{ __('None') }}</option>
                            @foreach ($leads as $lead)
                                <option value="{{ $lead->id }}" @selected(old('lead_id', $client->lead_id) == $lead->id)>{{ '#'.$lead->id }} — {{ $lead->contact?->name }} ({{ __($lead->status) }})</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
                    <a href="{{ route('admin.clients.index') }}" class="btn btn-link">{{ __('Cancel') }}</a>
                </form>
            </div>
        </div>
    </div>
</div>
@stop
