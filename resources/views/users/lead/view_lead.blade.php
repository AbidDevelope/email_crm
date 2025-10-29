@extends('users.layouts.master')
@section('content')
    <div class="content-wrapper">
        <div class="content">

            <div class="row justify-content-center">
                <div class="col-md-8">

                    <h2 class="mb-4 text-center">Lead Details</h2>

                    <div class="card shadow border-0">

                        <div class="card-body">

                            <div class="mb-3">
                                <strong>Name:</strong>
                                <span class="ms-2">{{ $lead->name }}</span>
                            </div>

                            <div class="mb-3">
                                <strong>Email:</strong>
                                <span class="ms-2">{{ $lead->email }}</span>
                            </div>

                            <div class="mb-3">
                                <strong>Mobile:</strong>
                                <span class="ms-2">{{ $lead->mobile ?? 'NA' }}</span>
                            </div>


                            <div class="mb-3">
                                <strong>Country:</strong>
                                <span class="ms-2">{{ $lead->country ?? 'NA' }}</span>
                            </div>

                            <div class="mb-3">
                                <strong>Follow-up Date:</strong>
                                <span
                                    class="ms-2">{{ \Carbon\Carbon::parse($lead->last_followup_sent_at)->format('d M Y') }}</span>
                            </div>

                            <div class="mb-3">
                                <strong>Status:</strong>
                                <span class="ms-2">
                                    @if ($lead->status === 'abstract')
                                        <span class="badge badge-warning text-dark">Abstract</span>
                                    @elseif($lead->status === 'registration')
                                        <span class="badge badge-success">Registration</span>
                                    @else
                                        <span class="badge badge-secondary">{{ ucfirst($lead->status) }}</span>
                                    @endif
                                </span>
                            </div>


                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
