@extends('layouts.admin.admin')

@section('content')
<div id="content" class="main-content">
    <div class="container">
        <div class="row layout-top-spacing">
            <div class="col-lg-12 col-12 layout-spacing">
                <div class="statbox widget box box-shadow">
                    <div class="widget-header">
                        <div class="row align-items-center">
                            <div class="col-md-6 col-12">
                                <h4>Election 2027 - 2031</h4>
                            </div>
                            <div class="col-md-6 col-12 text-md-right mt-2 mt-md-0">
                                <a href="{{ url('election-2027-2031') }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary btn-sm mr-2">
                                    <i class="fas fa-external-link-alt mr-1"></i> View Public Page
                                </a>
                                <a href="{{ route('admin.election.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus mr-1"></i> Add Notice / Document
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="widget-content widget-content-area">
                        @include('layouts.admin.alerts')

                        @if ($elections->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width: 60px;">Order</th>
                                            <th>Category</th>
                                            <th>Title</th>
                                            <th>Date &amp; Time</th>
                                            <th>Document</th>
                                            <th>Status</th>
                                            <th style="width: 170px; text-align: center;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($elections as $item)
                                            <tr>
                                                <td>{{ $item->display_order }}</td>
                                                <td><span class="adm-event-badge is-blue">{{ $item->category }}</span></td>
                                                <td>
                                                    <div class="adm-cell-main">{{ $item->title }}</div>
                                                    @if ($item->description)
                                                        <div class="adm-cell-sub">{{ \Illuminate\Support\Str::limit(trim(strip_tags($item->description)), 90) }}</div>
                                                    @endif
                                                </td>
                                                <td style="white-space: nowrap;">
                                                    @if ($item->formatted_published_time)
                                                        <div><strong>{{ $item->formatted_published_time }}</strong></div>
                                                    @endif
                                                    <div>{{ $item->formatted_published_date ?: '—' }}</div>
                                                </td>
                                                <td>
                                                    @if ($item->document_file)
                                                        <a href="{{ url($item->document_file) }}" target="_blank" rel="noopener noreferrer">
                                                            <i class="fas fa-file-pdf mr-1"></i> View File
                                                        </a>
                                                    @else
                                                        <small>No file attached</small>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($item->is_active)
                                                        <span class="adm-event-badge is-green">Published</span>
                                                    @else
                                                        <span class="adm-event-badge is-amber">Hidden</span>
                                                    @endif
                                                </td>
                                                <td style="text-align: center; white-space: nowrap;">
                                                    <a href="{{ route('admin.election.edit', $item->id) }}" class="btn btn-primary btn-sm mr-1">Edit</a>
                                                    <form action="{{ route('admin.election.destroy', $item->id) }}" method="POST" id="delete-election_{{ $item->id }}" style="display:inline-block;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn btn-danger btn-sm" onclick="deleteEntry(event,'delete-election_{{ $item->id }}')">Delete</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="adm-empty-state">
                                <i class="fas fa-vote-yea"></i>
                                <p>No Election 2027 - 2031 notices or documents added yet. Click <strong>Add Notice / Document</strong> to publish Election Notices, Electoral College PDFs, Nomination Forms, or Schedules.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
