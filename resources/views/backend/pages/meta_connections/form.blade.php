@extends('backend.app')

@section('content')
<div class="content-wrapper">
    <div class="content">
        <div class="container-fluid">
            <h1 class="mb-3">{{ $connection->exists ? __('Edit connection') : __('Add connection') }}</h1>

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
                <form method="POST" action="{{ $connection->exists ? route('admin.meta-connections.update', $connection) : route('admin.meta-connections.store') }}">
                    @csrf
                    @if ($connection->exists)
                        @method('PUT')
                    @endif

                    <div class="form-group">
                        <label for="platform">{{ __('Platform') }}</label>
                        <select name="platform" id="platform" class="form-control" required>
                            @foreach (\App\Models\MetaConnection::PLATFORMS as $platform)
                                <option value="{{ $platform }}" @selected(old('platform', $connection->platform) === $platform)>{{ __($platform) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="name">{{ __('Name (optional)') }}</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $connection->name) }}">
                    </div>
                    <div class="form-group">
                        <label for="page_id">{{ __('Facebook Page ID (optional)') }}</label>
                        <input type="text" name="page_id" id="page_id" class="form-control" value="{{ old('page_id', $connection->page_id) }}">
                    </div>
                    <div class="form-group">
                        <label for="waba_id">{{ __('WhatsApp WABA ID (optional)') }}</label>
                        <input type="text" name="waba_id" id="waba_id" class="form-control" value="{{ old('waba_id', $connection->waba_id) }}">
                    </div>
                    <div class="form-group">
                        <label for="phone_number_id">{{ __('WhatsApp Phone Number ID (optional)') }}</label>
                        <input type="text" name="phone_number_id" id="phone_number_id" class="form-control" value="{{ old('phone_number_id', $connection->phone_number_id) }}">
                    </div>
                    <div class="form-group">
                        <label for="access_token">{{ __('Access token') }}</label>
                        <input type="password" name="access_token" id="access_token" class="form-control" {{ $connection->exists ? '' : 'required' }}>
                        @if ($connection->exists)
                            <small class="form-text text-muted">{{ __('Leave empty to keep the current token.') }}</small>
                        @endif
                    </div>
                    <div class="form-group">
                        <label for="token_expires_at">{{ __('Token expires at (optional)') }}</label>
                        <input type="date" name="token_expires_at" id="token_expires_at" class="form-control" value="{{ old('token_expires_at', $connection->token_expires_at?->toDateString()) }}">
                    </div>
                    <div class="form-group form-check">
                        <input type="hidden" name="active" value="0">
                        <input type="checkbox" name="active" id="active" value="1" class="form-check-input" @checked(old('active', $connection->active ?? true))>
                        <label for="active" class="form-check-label">{{ __('Active') }}</label>
                    </div>

                    <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
                    <a href="{{ route('admin.meta-connections.index') }}" class="btn btn-link">{{ __('Cancel') }}</a>
                </form>
            </div>
        </div>
    </div>
</div>
@stop
