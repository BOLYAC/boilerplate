@extends('backend.app')

@section('content')
<div class="content-wrapper">
    <div class="content">
        <div class="container-fluid">
            <h1 class="mb-3">{{ __('WhatsApp Conversations') }}</h1>

            <div class="card">
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('Contact') }}</th>
                                <th>{{ __('Phone') }}</th>
                                <th>{{ __('Messages') }}</th>
                                <th>{{ __('Last message') }}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($contacts as $contact)
                                @php($last = $contact->whatsappMessages->first())
                                <tr>
                                    <td>{{ $contact->name }}</td>
                                    <td>{{ $contact->phone }}</td>
                                    <td>{{ $contact->whatsapp_messages_count }}</td>
                                    <td>
                                        @if ($last)
                                            {{ $last->direction === 'out' ? __('You') : $contact->name }}:
                                            {{ \Illuminate\Support\Str::limit($last->body ?: $last->type, 60) }}
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('admin.whatsapp.show', $contact) }}" class="btn btn-sm btn-primary">{{ __('Open') }}</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5">{{ __('No WhatsApp conversations yet.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@stop
