@extends('layouts.app')
@section('title', 'Chart of Accounts')
@section('page-title', 'Chart of Accounts')

@section('content')
<div class="page-toolbar">
    <form action="{{ route('chart-of-accounts.index') }}" method="GET" class="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
        @include('partials.search-input')
        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
        <input type="hidden" name="sort_order" value="{{ request('sort_order') }}">
        @include('partials.list-toolbar')
    </form>
</div>

<div class="page-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    @include('partials.sortable-th', ['column' => 'code', 'label' => 'Code'])
                    @include('partials.sortable-th', ['column' => 'name', 'label' => 'Name'])
                    @include('partials.sortable-th', ['column' => 'type', 'label' => 'Type'])
                </tr>
            </thead>
            <tbody>
                @forelse($accounts as $account)
                <tr>
                    <td>{{ $account->code }}</td>
                    <td>{{ $account->name }}</td>
                    <td>
                        @php
                            $typeColors = ['asset' => 'primary', 'liability' => 'warning', 'equity' => 'info', 'revenue' => 'success', 'expense' => 'danger'];
                            $typeColor = $typeColors[strtolower($account->type ?? '')] ?? 'secondary';
                        @endphp
                        <span class="badge bg-{{ $typeColor }}">{{ ucfirst($account->type) }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center py-4 text-muted">No accounts. Run: php artisan db:seed --class=ChartOfAccountSeeder</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('partials.pagination', ['paginator' => $accounts])
@endsection
