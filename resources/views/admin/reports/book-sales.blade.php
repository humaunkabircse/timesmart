@extends('layouts.admin')

@section('title', 'Book Sales Report')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">Book Sales Report</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.reports.book-sales') }}" method="GET" class="mb-4">
                        <div class="row gy-2 gx-2 align-items-center">
                            <div class="col-auto">
                                <label for="start_date" class="visually-hidden">Start Date</label>
                                <input type="date" class="form-control" id="start_date" name="start_date"
                                    value="{{ request('start_date') }}">
                            </div>
                            <div class="col-auto">
                                <label for="end_date" class="visually-hidden">End Date</label>
                                <input type="date" class="form-control" id="end_date" name="end_date"
                                    value="{{ request('end_date') }}">
                            </div>
                            <div class="col-auto">
                                <label for="search" class="visually-hidden">Search</label>
                                <input type="text" class="form-control" id="search" name="search"
                                    placeholder="Search book name..." value="{{ request('search') }}">
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-primary"><i class="ri-search-line me-1"></i>
                                    Filter</button>
                                <a href="{{ route('admin.reports.book-sales') }}" class="btn btn-secondary">Reset</a>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>Book Name</th>
                                    <th>Version</th>
                                    <th>Total Sales (Qty)</th>
                                    <th>Total Revenue (৳)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($records as $record)
                                    <tr>
                                        <td>
                                            @if($record->book_name)
                                                {{ $record->book_name }}
                                            @elseif($record->subject)
                                                {{ $record->subject->name }}
                                            @elseif($record->handnote)
                                                {{ $record->handnote->title }}
                                            @else
                                                Unknown Book
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ ucfirst($record->book_version) }}</span>
                                        </td>
                                        <td>{{ $record->total_sales }}</td>
                                        <td>{{ number_format($record->total_revenue, 0) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">No book sales records found for the selected
                                            criteria.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="2">Total:</th>
                                    <th>{{ $records->sum('total_sales') }}</th>
                                    <th>{{ number_format($records->sum('total_revenue'), 0) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $records->links('pagination::bootstrap-5') }}
                    </div>
                </div> <!-- end card-body-->
            </div> <!-- end card-->
        </div> <!-- end col -->
    </div>
@endsection