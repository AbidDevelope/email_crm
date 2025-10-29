@extends('users.layouts.master')
@section('content')
     <div class="content-wrapper">
          <div class="content">

            <!-- Products Inventory -->
            <div class="card card-default">
              <div class="card-header">
                <h2>Manage Leads</h2>

                <a
                  class="btn btn-success"
                  href="{{ route('lead.add') }}"
                ><i class="mdi mdi-plus-outline icon">add</i>
                </a>
              </div>
              <div class="card-body">
                <div class="collapse" id="collapse-data-tables">
                  <pre class="language-html mb-4">

      </pre>
                </div>
                <table
                  id="productsTable"
                  class="table table-hover table-product"
                  style="width: 100%"
                >
                  <thead>
                  <tr>
                    <th>Sr No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>country</th>
                    <th>last Follow Up</th>
                    <th>Follow Up Counts</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($leads as $index => $lead)
                    <tr>
                      <td>{{ $index + 1 }}</td>
                      <td>{{ $lead->name }}</td>
                      <td>{{ $lead->email }}</td>
                      <td>{{ $lead->country ?? 'NA' }}</td>
                      <td>{{ \Carbon\Carbon::parse($lead->last_followup_sent_at)->format('d-m-Y') }}</td>
                      <td>{{ $lead->followup_count }}</td>
                      <td>
                          @if ($lead->status == 'abstract')
                            <span class="badge badge-warning">Abstract</span>
                          @elseif ($lead->status == 'registration')
                            <span class="badge badge-success">Registration</span>
                          @endif
                        </td>
                      <td>
                        <div class="dropdown">
                          <a class="dropdown-toggle icon-burger-mini" href="#" role="button"
                             id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true"
                             aria-expanded="false" data-display="static">
                          </a>
                          <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuLink">
                            <a class="dropdown-item" href="{{ route('lead/view', $lead->id) }}">View</a>
                            <a class="dropdown-item" href="{{ route('lead/edit', $lead->id) }}">Edit</a>
                            <a class="dropdown-item" href="{{ route('lead/delete', $lead->id) }}">Delete</a>
                          </div>
                        </div>
                      </td>
                    </tr>
                  @empty
                  <tr>
                      <td class="text-center" colspan="7">No Data available</td>
                  </tr>
                  @endforelse
                </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
@endsection