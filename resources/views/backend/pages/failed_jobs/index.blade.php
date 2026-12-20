@extends('backend.app')

@section('content')
<div class="content-wrapper">
    <div class="content">
        <div class="container-fluid">
            <h1 class="mb-3">{{ __('Failed Jobs') }}</h1>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card">
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('ID') }}</th>
                                <th>{{ __('Connection') }}</th>
                                <th>{{ __('Queue') }}</th>
                                <th>{{ __('Exception') }}</th>
                                <th>{{ __('Failed at') }}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($jobs as $job)
                                <tr>
                                    <td>{{ $job->id }}</td>
                                    <td>{{ $job->connection }}</td>
                                    <td>{{ $job->queue }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit(\Illuminate\Support\Str::before($job->exception, "\n"), 150) }}</td>
                                    <td>{{ $job->failed_at }}</td>
                                    <td class="text-right">
                                        <form action="{{ route('admin.failed-jobs.retry', $job->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-secondary">{{ __('Retry') }}</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6">{{ __('No failed jobs.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{ $jobs->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>
@stop
