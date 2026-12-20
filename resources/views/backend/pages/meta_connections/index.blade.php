@extends('backend.app')

@section('content')
<div class="content-wrapper">
    <div class="content">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1>{{ __('Meta Connections') }}</h1>
                <a href="{{ route('admin.meta-connections.create') }}" class="btn btn-primary">{{ __('Add connection') }}</a>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card">
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('Platform') }}</th>
                                <th>{{ __('Name') }}</th>
                                <th>{{ __('Page ID') }}</th>
                                <th>{{ __('WABA ID') }}</th>
                                <th>{{ __('Phone Number ID') }}</th>
                                <th>{{ __('Token expires') }}</th>
                                <th>{{ __('Active') }}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($connections as $connection)
                                <tr>
                                    <td>{{ __($connection->platform) }}</td>
                                    <td>{{ $connection->name }}</td>
                                    <td>{{ $connection->page_id }}</td>
                                    <td>{{ $connection->waba_id }}</td>
                                    <td>{{ $connection->phone_number_id }}</td>
                                    <td>{{ $connection->token_expires_at?->toDateString() }}</td>
                                    <td>{{ $connection->active ? __('Yes') : __('No') }}</td>
                                    <td class="text-right text-nowrap">
                                        <a href="{{ route('admin.meta-connections.edit', $connection) }}" class="btn btn-sm btn-secondary">{{ __('Edit') }}</a>
                                        <form action="{{ route('admin.meta-connections.destroy', $connection) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">{{ __('Delete') }}</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8">{{ __('No connections yet.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{ $connections->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>
@stop
