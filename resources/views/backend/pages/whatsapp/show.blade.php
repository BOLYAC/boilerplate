@extends('backend.app')

@section('content')
<div class="content-wrapper">
    <div class="content">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1>{{ __('Conversation') }}: {{ $contact->name }} ({{ $contact->phone }})</h1>
                <a href="{{ route('admin.whatsapp.index') }}" class="btn btn-link">{{ __('Back to conversations') }}</a>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card card-body mb-3" style="max-height: 500px; overflow-y: auto;">
                @forelse ($messages as $message)
                    <div class="mb-2 {{ $message->direction === 'out' ? 'text-right' : '' }}">
                        <div class="d-inline-block text-left p-2 rounded {{ $message->direction === 'out' ? 'bg-primary text-white' : 'bg-light' }}" style="max-width: 75%;">
                            <div>
                                <small>
                                    {{ $message->direction === 'out' ? __('You') : $contact->name }}
                                    · {{ __($message->type) }} · {{ __($message->status) }}
                                    @if ($message->lead) · {{ __('Lead') }} #{{ $message->lead->id }} @endif
                                </small>
                            </div>
                            @if ($message->body)
                                <div>{{ $message->body }}</div>
                            @endif
                            @if ($message->media_path)
                                <div><a href="{{ asset('storage/'.$message->media_path) }}" target="_blank">{{ __('Media') }}</a></div>
                            @endif
                            @if ($message->type === 'template')
                                <div><small>{{ __('Template') }}: {{ $message->template_name }} ({{ $message->template_language }})</small></div>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-muted">{{ __('No messages yet.') }}</p>
                @endforelse
            </div>

            <div class="card card-body">
                <h5>{{ __('Send message') }}</h5>
                <form method="POST" action="{{ route('admin.whatsapp.send', $contact) }}" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label for="type">{{ __('Type') }}</label>
                        <select name="type" id="type" class="form-control" required>
                            @foreach (['text', 'image', 'document', 'template'] as $type)
                                <option value="{{ $type }}">{{ __($type) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="body">{{ __('Body (text messages and media captions)') }}</label>
                        <textarea name="body" id="body" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="media">{{ __('Media file (image/document messages)') }}</label>
                        <input type="file" name="media" id="media" class="form-control-file">
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="template_name">{{ __('Template name') }}</label>
                            <input type="text" name="template_name" id="template_name" class="form-control">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="template_language">{{ __('Template language') }}</label>
                            <input type="text" name="template_language" id="template_language" class="form-control" placeholder="en">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="lead_id">{{ __('Link lead (optional)') }}</label>
                            <select name="lead_id" id="lead_id" class="form-control">
                                <option value="">{{ __('None') }}</option>
                                @foreach ($leads as $lead)
                                    <option value="{{ $lead->id }}">{{ '#'.$lead->id }} ({{ __($lead->status) }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="template_components">{{ __('Template components JSON (optional)') }}</label>
                        <textarea name="template_components" id="template_components" class="form-control" rows="2" placeholder='[{"type":"body","parameters":[{"type":"text","text":"Name"}]}]'></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">{{ __('Send') }}</button>
                </form>
            </div>
        </div>
    </div>
</div>
@stop
