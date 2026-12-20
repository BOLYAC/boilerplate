@extends('backend.app')

@section('content')
<div class="content-wrapper">
    <div class="content">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1>{{ __('Leads') }}</h1>
                <a href="{{ route('admin.leads.create') }}" class="btn btn-primary">{{ __('Add lead') }}</a>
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
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Source') }}</th>
                                <th>{{ __('Source ID') }}</th>
                                <th>{{ __('Created') }}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($leads as $lead)
                                <tr>
                                    <td>{{ $lead->contact?->name }}</td>
                                    <td>{{ __($lead->status) }}</td>
                                    <td>{{ $lead->source }}</td>
                                    <td>{{ $lead->source_id }}</td>
                                    <td>{{ $lead->created_at?->toDateString() }}</td>
                                    <td class="text-right text-nowrap">
                                        <a href="{{ route('admin.leads.edit', $lead) }}" class="btn btn-sm btn-secondary">{{ __('Edit') }}</a>
                                        <form action="{{ route('admin.leads.destroy', $lead) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">{{ __('Delete') }}</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6">{{ __('No leads yet.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{ $leads->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>
@stop
