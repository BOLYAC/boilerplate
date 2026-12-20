@extends('backend.app')

@section('content')
<div class="content-wrapper">
    <div class="content">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1>{{ __('Clients') }}</h1>
                <a href="{{ route('admin.clients.create') }}" class="btn btn-primary">{{ __('Add client') }}</a>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card">
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('Contact') }}</th>
                                <th>{{ __('Lead') }}</th>
                                <th>{{ __('Created') }}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($clients as $client)
                                <tr>
                                    <td>{{ $client->contact?->name }}</td>
                                    <td>{{ $client->lead ? '#'.$client->lead->id : '—' }}</td>
                                    <td>{{ $client->created_at?->toDateString() }}</td>
                                    <td class="text-right text-nowrap">
                                        <a href="{{ route('admin.clients.edit', $client) }}" class="btn btn-sm btn-secondary">{{ __('Edit') }}</a>
                                        <form action="{{ route('admin.clients.destroy', $client) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">{{ __('Delete') }}</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4">{{ __('No clients yet. Clients are created when a lead is converted.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{ $clients->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>
@stop
