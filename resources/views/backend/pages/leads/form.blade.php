@extends('backend.app')

@section('content')
<div class="content-wrapper">
    <div class="content">
        <div class="container-fluid">
            <h1 class="mb-3">{{ $lead->exists ? __('Edit lead') : __('Add lead') }}</h1>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($lead->source)
                <div class="alert alert-info">
                    {{ __('Source') }}: {{ $lead->source }}@if ($lead->source_id) ({{ $lead->source_id }})@endif
                </div>
            @endif

            <div class="card card-body">
                <form method="POST" action="{{ $lead->exists ? route('admin.leads.update', $lead) : route('admin.leads.store') }}">
                    @csrf
                    @if ($lead->exists)
                        @method('PUT')
                    @endif

                    <div class="form-group">
                        <label for="contact_id">{{ __('Contact') }}</label>
                        <select name="contact_id" id="contact_id" class="form-control" required>
                            <option value="">{{ __('Select a contact') }}</option>
                            @foreach ($contacts as $contact)
                                <option value="{{ $contact->id }}" @selected(old('contact_id', $lead->contact_id) == $contact->id)>{{ $contact->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="status">{{ __('Status') }}</label>
                        <select name="status" id="status" class="form-control" required>
                            @foreach (\App\Models\Lead::STATUSES as $status)
                                <option value="{{ $status }}" @selected(old('status', $lead->status ?: 'new') === $status)>{{ __($status) }}</option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted">{{ __('Setting status to converted creates a client automatically.') }}</small>
                    </div>

                    <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
                    <a href="{{ route('admin.leads.index') }}" class="btn btn-link">{{ __('Cancel') }}</a>
                </form>
            </div>
        </div>
    </div>
</div>
@stop
